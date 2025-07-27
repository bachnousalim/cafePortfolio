<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::firstOrCreate(['slug' => 'admin'], [
            'name' => 'Administrator',
        ]);

        Role::firstOrCreate(['slug' => 'client'], [
            'name' => 'Client',
        ]);
    }
} 