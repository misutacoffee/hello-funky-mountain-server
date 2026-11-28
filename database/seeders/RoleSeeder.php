<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'admin', 
            'contract_user', 
            'dev', 
            'guest', 
            'sudo', 
            'user', 
        ];

        foreach($roles as $name){
            $role = [
                'name' => $name, 
                'is_active' => true, 
                'uuid' => Str::uuid(), 
            ];
            Role::create($role);
        }
    }
}
