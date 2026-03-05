<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        Permission::firstOrCreate(['name' => 'create tours']);
        Permission::firstOrCreate(['name' => 'edit tours']);
        Permission::firstOrCreate(['name' => 'delete tours']);
    }
}