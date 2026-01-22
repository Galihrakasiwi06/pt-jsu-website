<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin JSU',
            'email' => 'admin@jayasatwaunggul.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        User::create([
            'name' => 'Staff Admin',
            'email' => 'staff@jayasatwaunggul.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }
}
