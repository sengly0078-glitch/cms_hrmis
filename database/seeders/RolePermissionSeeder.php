<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Role
        $adminRole = Role::create(['name' => 'admin']);
        $editRole = Role::create(['name' => 'edit']);
        // $createRole = Role::create(['name' => 'create']);
        $userRole = Role::create(['name' => 'user']);

        //Permission
        $viewUser = Permission::create(['name' => 'view-user']);
        $editUser = Permission::create(['name' => 'edit-user']);
        // $createUser = Permission::create(['name' => 'create-user']);
        $deleteUser = Permission::create(['name' => 'delete-user']);

        //assign permission to role
        $adminRole->givePermissionTo([$viewUser, $editUser, $deleteUser]);
        $editRole->givePermissionTo([$viewUser, $editUser]);
        $userRole->givePermissionTo([$viewUser]);

        // ផ្ដល់សិទ្ធិ admin ដល់ User ដំបូង (root@gmail.com) របស់អ្នកដោយផ្ទាល់
        $rootUser = User::where('email', 'root@gmail.com')->first();
        if ($rootUser) {
            $rootUser->assignRole('admin');
        }

        // assign roles ដល់ Users ផ្សេងទៀតតាមតម្រូវការ
        $user = User::where('email', '!=', 'root@gmail.com')->orderBy('id')->get();

        foreach ($user as $key => $value) {
            if ($key < 3) {
                $value->assignRole('admin');
            } elseif ($key < 6) {
                $value->assignRole('edit');
            } else {
                $value->assignRole('user');
            }
        }
    }
}
