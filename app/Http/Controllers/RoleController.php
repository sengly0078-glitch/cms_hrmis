<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $data = [
            'data' => Role::with('permissions')->paginate(10),
            'permission' => Permission::all()
        ];
        return view('admin.role.index')->with($data);
    }

    public function store(Request $request)
    {
        // return $request->all();
        // $this->validate($request, [
        //     'name' => 'required|unique:roles,name',
        //     'permission' => 'required'
        // ]);

        $role = Role::create([
            'name' => $request->name,
        ]);

        // get permission 
        $permissions = Permission::whereIn('id', $request->input('permission'))->get();

        // enter as collection to syncPermissions
        $role->syncPermissions($permissions);

        $notification = [
            'message' => 'Role created successfully!',
            'alert-type' => 'success',
        ];
        return redirect()->route('role.index')->with($notification);
    }

    public function update(Request $request, $id)
    {

        $role = Role::findOrFail($id);

        // Update Permissions (Sync)
        $permissionIDs = array_map(function ($value) {
            return (int) $value;
        }, $request->input('permission'));

        $role->syncPermissions($permissionIDs);

        $notification = [
            'message' => 'Role updated successfully!',
            'alert-type' => 'success',
        ];
        return redirect()->route('role.index')->with($notification);
    }

    public function delete($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        $notification = [
            'message' => 'Role updated successfully!',
            'alert-type' => 'success',
        ];
        return redirect()->route('role.index')->with($notification);
    }
}
