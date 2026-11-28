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
            'sudo',
            'user', 
            'admin', 
            'dev',  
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
