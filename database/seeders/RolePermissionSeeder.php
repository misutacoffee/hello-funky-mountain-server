<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissionUuids = Permission::pluck('uuid')->toArray();
        $role = Role::where('name', 'sudo')->firstOrFail();
        $role->permissions()->sync($permissionUuids);
    }
}
