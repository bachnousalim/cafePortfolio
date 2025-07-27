<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $clientRole = Role::where('slug', 'client')->first();

        // Create admin user
        User::firstOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'is_active' => true,
        ]);

        // Create a test client user
        User::firstOrCreate(['email' => 'client@example.com'], [
            'name' => 'Test Client',
            'email' => 'client@example.com',
            'password' => Hash::make('password'),
            'role_id' => $clientRole->id,
            'is_active' => true,
        ]);
    }
} 