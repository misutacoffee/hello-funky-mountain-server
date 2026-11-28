<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = [
            'name' => config('app.default_user_name', 'Administration'),
            'email' => config('app.default_user_email', 'admin@hellofunkymountain.com'),
            'email_verified_at' => now(),
            'password' => Hash::make(config('app.default_user_password', 'password')),
            'is_active' => true, 
            'is_approved' => true, 
            'uuid' => Str::uuid(), 
            'remember_token' => Str::random(10),
        ];
        $user = User::create($user);
        $role = Role::where('name', 'sudo')->firstOrFail();
        $user->roles()->attach($role->uuid);
    }
}
