<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;



class AdminController extends Controller
{
    public function admin_show()
    {
        $data['admins'] = Admin::all();
        return view('admin.manage_admins.show', $data);
    }
    public function admin_create()
    {
        $data['roles'] = Role::all();
        return view('admin.manage_admins.create', $data);
    }

    public function admin_submit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:admins',
            'password' => 'required|min:8',
            'role' => 'required',
        ]);

        $admin = new Admin;
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->password = Hash::make($request->password);
        $admin->save();
        $role = Role::findOrFail($request->role);
        $admin->assignRole($role);

        Alert::success('Success', 'Administrator registered successfully');
        return redirect()->route('admin.show');
    }


    public function change_status($id)
    {
        $getStatus = Admin::select('status')->where('id', $id)->first();
        if ($getStatus->status == 1) {
            $status = 0;
        } else {
            $status = 1;
        }
        Admin::where('id', $id)->update(['status' => $status]);
        return redirect()->back()->with('message', ' Admin Status Changes Successfully!');
    }

    public function edit_admin($id)
    {
        $data['admin_data'] = Admin::findOrFail($id);
        $data['roles'] = Role::all();
        return view("admin.manage_admins.edit", $data);
    }
    public function update_admin(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8',
            'role' => 'required',
        ]);

        $admin = Admin::find($id);
        $admin->name = $request->name;
        $admin->email = $request->email;

        // Only update the password if a new one is provided
        if ($request->password) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        $role = Role::findOrFail($request->role);
        $admin->syncRoles([$role->id]); // Replace assignRole with syncRoles to update roles

        Alert::success('Success', 'System User updated successfully');
        return redirect()->route('admin.show');
    }

    public function delete_admin($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();
        Alert::success('Success', 'System User Deleted successfully');
        return redirect()->route('admin.show');
    }
}
