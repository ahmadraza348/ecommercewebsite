<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminProfileController extends Controller
{
    public function show()
    {
        $data['admin'] = Auth::guard('admin')->user();
        return view("admin.profile.show", $data);
    }
    public function edit()
    {
        $data['admin'] = Auth::guard('admin')->user();
        return view("admin.profile.edit", $data);
    }
    public function submit(request $request)
    {
        $admin = Auth::guard('admin')->user();
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        $admin->gender = $request->gender;
        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->image;
            $imagename = time() . '.image.' . $image->getClientOriginalExtension();
            $request->image->move('product', $imagename);
            $admin->image = $imagename;
        }

        $admin->save();

        return redirect()->route('admin.profile.show')->with('message', 'Profile Updated Successfully');
    }
}
