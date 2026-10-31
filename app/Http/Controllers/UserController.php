<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $data = [
            'users' => User::with('roles')->paginate(10),
            'roles' => Role::all(),
        ];
        return view('admin.user.index')->with($data);
    }

    public function create()
    {
        $data = [
            'users' => User::with('roles')->get(),
            'roles' => Role::all(),
        ];
        return view('admin.user.create')->with($data);
    }
    public function store(Request $request)
    {
        // return $request->all();
        $imageName = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('upload/users'), $imageName);
            $imageName = 'upload/users/' . $imageName;
        }

        // Create the user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'type' => $request->type,
            'password' => Hash::make($request->password),
            'mobile' => $request->mobile,
            'image' => $imageName,
        ]);

        // Assign role using Spatie
        $user->assignRole($request->roles);

        $notification = [
            'message' => 'User Created Successfully',
            'alert-type' => 'success',
        ];
        return redirect()->route('user.index')->with($notification);
    }

    public function edit($id)
    {
        $data = [
            'users' => User::findOrFail($id),
            'roles' => Role::all(),
        ];
        return view('admin.user.edit')->with($data);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $imageName = $user->image;
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($user->image && file_exists(public_path($user->image))) {
                unlink(public_path($user->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('upload/users'), $imageName);
            $imageName = 'upload/users/' . $imageName;
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'type'=>$request->type,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
            'mobile' => $request->mobile,
            'image' => $imageName,
        ]);

        // Sync Spatie Role
        $user->syncRoles($request->roles);

        $notification = [
            'message' => 'User Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('user.index')->with($notification);
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);

        // Delete image file if it exists
        if ($user->image && file_exists(public_path($user->image))) {
            unlink(public_path($user->image));
        }

        $user->delete();

        $notification = [
            'message' => 'User Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('user.index')->with($notification);
    }
}
