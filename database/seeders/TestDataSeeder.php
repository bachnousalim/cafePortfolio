<?php

namespace Database\Seeders;

use App\Models\Cafe;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a test user if not exists
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'role_id' => 2, // Client role
            ]
        );

        // Create a test cafe if not exists
        $cafe = Cafe::firstOrCreate(
            ['user_id' => $user->id],
            [
                'name' => 'Café Test',
                'slug' => 'cafe-test',
                'description' => 'Un café de test pour les développements',
                'phone' => '0123456789',
                'email' => 'contact@cafetest.com',
                'address' => '123 Rue de Test',
                'city' => 'Test City',
                'state' => 'Test State',
                'zip_code' => '12345',
                'country' => 'France',
                'website' => 'https://cafetest.com',
                'is_published' => true,
            ]
        );

        // Create a test gallery if not exists
        $gallery = Gallery::firstOrCreate(
            [
                'cafe_id' => $cafe->id,
                'name' => 'Galerie Test'
            ],
            [
                'description' => 'Une galerie de test pour les développements',
            ]
        );

        echo "✅ Données de test créées:\n";
        echo "   Utilisateur: " . $user->name . " (" . $user->email . ")\n";
        echo "   Café: " . $cafe->name . "\n";
        echo "   Galerie: " . $gallery->name . "\n";
    }
} 