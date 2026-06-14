<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Super Admin', 'email' => 'super@admin.com', 'password' => 'password', 'role' => 'Super Admin'],
            ['name' => 'Admin',       'email' => 'admin@admin.com', 'password' => 'password', 'role' => 'Admin'],
            ['name' => 'Teacher',     'email' => 'teacher@teacher.com', 'password' => 'password', 'role' => 'Teacher'],
        ];

        foreach ($users as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);
            $user->roles()->attach(Role::where('name', $data['role'])->first());
        }
    }
}