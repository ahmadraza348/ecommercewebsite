<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function all_permissions()
    {
        $data['permissions'] = Permission::all();
        return view('admin.permission.all_permission', $data);
    }

    public function add_permissions()
    {
        return view('admin.permission.add_permission');
    }
    public function store_permissions(request $request)
    {
        $request->validate([
            'name' => 'required',
            'group_name' => 'required',
        ]);
        $permissions =  Permission::create([
            'name' => $request->name,
            'group_name' => $request->group_name,
            'guard_name' => 'admin',
        ]);

        Alert::success('Well Done!', 'Permission created successfully');
        return redirect(route('all.permission'));
    }

    public function edit_permissions($id)
    {

        $data['permission'] = Permission::find($id);
        return view('admin.permission.edit_permission', $data);
    }

    public function update_permissions(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'group_name' => 'required',
        ]);

        $updated_permission = [
            'name' => $request->name,
            'group_name' => $request->group_name,
        ];

        if ($permission->group_name === $updated_permission['group_name'] && $permission->name === $updated_permission['name']) {
            Alert::info('No Changes Updated', 'You have not made any changes.');
            return redirect(route('all.permission'));
        }
        $permission->name = $request->name;
        $permission->group_name = $request->group_name;
        $permission->save();

        Alert::success('Well Done!', 'Permission Updated Successfully!');
        return redirect(route('all.permission'));
    }

    public function delete_permissions($id)
    {
        $permission = Permission::findOrFail($id);
        if (!$permission) {
            Alert::error('What are you doing!', 'permission not found');
            return redirect()->back();
        }
        $permission->delete();
        Alert::success('Well Done!', 'Permission Deleted Successfully!');
        return redirect()->back();
    }



    // Roles Functions

    public function all_roles()
    {
        $data['role'] = Role::all();
        return view('admin.roles.all_role', $data);
    }

    public function add_roles()
    {
        return view('admin.roles.add_role');
    }

    public function store_roles(request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $role = Role::create([
            'name' => strtolower(str_replace('_', ' ', $request->name)),
            'guard_name' => 'admin',
        ]);


        Alert::success('Well Done!', 'Role created successfully');
        return redirect(route('all.role'));
    }


    public function edit_roles($id)
    {

        $data['role'] = Role::find($id);
        return view('admin.roles.edit_role', $data);
    }

    public function update_roles(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $request->validate([
            'name' => 'required',
        ]);

        $updated_role = [
            'name' => $request->name,
        ];

        if ($role->name === $updated_role['name']) {
            Alert::info('No Changes Updated', 'You have not made any changes.');
            return redirect(route('all.role'));
        }
        $role->name = $request->name;
        $role->save();

        Alert::success('Well Done!', 'Role Updated Successfully!');
        return redirect(route('all.role'));
    }

    public function delete_roles($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();
        Alert::success('Well Done!', 'Role Deleted Successfully!');
        return redirect()->back();
    }





    // Roles and Permissions

    public function all_roles_permissions()
    {
        $data['roles'] = Role::all();
        $data['permission_groups'] = Admin::getPermissionGroups();
        return view('admin.roles_permissions.add', $data);
    }

    public function store_roles_permissions(Request $request)
    {
        try {
            $request->validate([
                'role_id' => 'required',
                'permission' => 'required|array', // Ensure permission is an array
                'permission.*' => 'exists:permissions,id', // Validate each permission in the array
            ]);

            $role_id = $request->role_id;
            $permissions = $request->permission;

            // Check if the role already has permissions
            $existingPermissions = DB::table('role_has_permissions')
                ->where('role_id', $role_id)
                ->pluck('permission_id')
                ->toArray();

            // Compare the existing permissions with the ones being added
            $conflictingPermissions = array_intersect($permissions, $existingPermissions);

            if (!empty($conflictingPermissions)) {
                Alert::error('Stop', 'The selected Role already has some permissions! Kindly Update');
            } else {
                foreach ($permissions as $permission_id) {
                    // Insert the new entry
                    DB::table('role_has_permissions')->insert([
                        'role_id' => $role_id,
                        'permission_id' => $permission_id,
                    ]);
                }

                Alert::success('Well Done!', 'Permissions assigned to the selected role Successfully');
            }
            return redirect()->route('show.roles.permissions');
        } catch (\Throwable $th) {
            Alert::error('Error', $th->getMessage());
            return redirect()->back();
        }
    }


    public function show_roles_permissions()
    {
        $data['all_roles'] = Role::all();
        return view('admin.roles_permissions.show_roles_permissions', $data);
    }

    public function edit_roles_permissions($id)
    {
        $data['role'] = Role::findOrFail($id);
        $data['permissions'] = Permission::all();
        $data['permission_groups'] = Admin::getPermissionGroups();
        return view('admin.roles_permissions.edit', $data);
    }

    public function update_roles_permissions(request $request, $id)
    {
        $role = Role::findOrFail($id);
        $permissions = $request->permission;

        if (!empty($permissions)) {
            $role->syncPermissions($permissions);
        }
        Alert::success('Well Done!', 'Permissions updated Successfully');
        return redirect()->route('show.roles.permissions');
    }

    public function delete_roles_permissions($id)
    {
        $role = Role::findOrFail($id);
        if (!is_null($role)) {
            $role->delete();
        }
        Alert::success('Well Done!', 'Permissions Deleted Successfully');
        return redirect()->back();
    }
}
