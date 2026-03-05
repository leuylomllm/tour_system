<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // -----------------------------
        // 1️⃣ Create Roles
        // -----------------------------
        $roles = ['admin', 'manager', 'staff'];
        foreach ($roles as $role) {
            Role::firstOrCreate([
                'name' => $role,
                'guard_name' => 'web',
            ]);
        }

        // -----------------------------
        // 2️⃣ Create Permissions
        // -----------------------------
        $permissions = ['create tours', 'edit tours', 'delete tours'];
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // -----------------------------
        // 3️⃣ Assign Permissions to Admin
        // -----------------------------
        $adminRole = Role::where('name', 'admin')->first();
        $adminRole->syncPermissions($permissions);

        // -----------------------------
        // 4️⃣ Create Admin User
        // -----------------------------
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'], // avoid duplicates
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'), // you can change this
            ]
        );

        // Assign Admin Role
        $adminUser->assignRole('admin');
    }
}