<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class StaffPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Delete old permission (if it exists)
        Permission::where('name', 'view.tour')->delete();

        // Create permission
        $permission = Permission::firstOrCreate([
            'name' => 'view.tour',
            'guard_name' => 'web'
        ]);

        // Assign to staff role
        $role = Role::where('name', 'staff')->first();
        if ($role) {
            $role->givePermissionTo($permission);
        }

        // Clear Spatie permission cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
}