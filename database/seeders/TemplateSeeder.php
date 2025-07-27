<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create all available templates
        Template::create([
            'name' => 'Modern Cafe',
            'slug' => 'modern',
            'description' => 'A clean, modern design for cafes with a contemporary style.',
            'config' => [
                'colors' => [
                    'primary' => '#4A6741',
                    'secondary' => '#D4A373',
                    'accent' => '#A8A29E',
                    'background' => '#FEFAE0',
                    'text' => '#3C3C3C',
                    'text-light' => '#6B7280',
                ],
                'fonts' => [
                    'heading' => 'Playfair Display, serif',
                    'body' => 'Raleway, sans-serif',
                ],
            ],
            'is_active' => true,
        ]);

        Template::create([
            'name' => 'Classic Cafe',
            'slug' => 'classic',
            'description' => 'A traditional, elegant design for cafes with a classic ambiance.',
            'config' => [
                'colors' => [
                    'primary' => '#5E3023',
                    'secondary' => '#D5BDA3',
                    'accent' => '#A8A29E',
                    'background' => '#F5F5F5',
                    'text' => '#2D2D2D',
                    'text-light' => '#6B7280',
                ],
                'fonts' => [
                    'heading' => 'Playfair Display, serif',
                    'body' => 'Source Sans Pro, sans-serif',
                ],
            ],
            'is_active' => true,
        ]);

        Template::create([
            'name' => 'Minimal Cafe',
            'slug' => 'minimal',
            'description' => 'A clean, minimalist design focusing on simplicity and content.',
            'config' => [
                'colors' => [
                    'primary' => '#333333',
                    'secondary' => '#DDDDDD',
                    'accent' => '#A8A29E',
                    'background' => '#FFFFFF',
                    'text' => '#222222',
                    'text-light' => '#6B7280',
                ],
                'fonts' => [
                    'heading' => 'Inter, sans-serif',
                    'body' => 'Inter, sans-serif',
                ],
            ],
            'is_active' => true,
        ]);

        Template::create([
            'name' => 'Elegant Cafe',
            'slug' => 'elegant',
            'description' => 'A sophisticated and elegant design with refined typography.',
            'config' => [
                'colors' => [
                    'primary' => '#2C3E50',
                    'secondary' => '#E74C3C',
                    'accent' => '#3498DB',
                    'background' => '#ECF0F1',
                    'text' => '#2C3E50',
                    'text-light' => '#7F8C8D',
                ],
                'fonts' => [
                    'heading' => 'Cormorant Garamond, serif',
                    'body' => 'Source Sans Pro, sans-serif',
                ],
            ],
            'is_active' => true,
        ]);

        Template::create([
            'name' => 'Artisan Cafe',
            'slug' => 'artisan',
            'description' => 'A handcrafted, artisanal design with authentic character.',
            'config' => [
                'colors' => [
                    'primary' => '#8B4513',
                    'secondary' => '#D2691E',
                    'accent' => '#CD853F',
                    'background' => '#FFF8DC',
                    'text' => '#8B4513',
                    'text-light' => '#A0522D',
                ],
                'fonts' => [
                    'heading' => 'Crimson Text, serif',
                    'body' => 'Source Sans Pro, sans-serif',
                ],
            ],
            'is_active' => true,
        ]);

        Template::create([
            'name' => 'Cozy Cafe',
            'slug' => 'cozy',
            'description' => 'A warm and inviting design perfect for comfortable cafes.',
            'config' => [
                'colors' => [
                    'primary' => '#92400E',
                    'secondary' => '#F59E0B',
                    'accent' => '#D97706',
                    'background' => '#FFFBEB',
                    'text' => '#92400E',
                    'text-light' => '#B45309',
                ],
                'fonts' => [
                    'heading' => 'Merriweather, serif',
                    'body' => 'Open Sans, sans-serif',
                ],
            ],
            'is_active' => true,
        ]);

        Template::create([
            'name' => 'Rustic Cafe',
            'slug' => 'rustic',
            'description' => 'An authentic, rustic design with natural elements.',
            'config' => [
                'colors' => [
                    'primary' => '#78716C',
                    'secondary' => '#A8A29E',
                    'accent' => '#57534E',
                    'background' => '#FAFAF9',
                    'text' => '#78716C',
                    'text-light' => '#A8A29E',
                ],
                'fonts' => [
                    'heading' => 'Libre Baskerville, serif',
                    'body' => 'Source Sans Pro, sans-serif',
                ],
            ],
            'is_active' => true,
        ]);

        Template::create([
            'name' => 'Urban Cafe',
            'slug' => 'urban',
            'description' => 'A modern, urban design with contemporary city vibes.',
            'config' => [
                'colors' => [
                    'primary' => '#1F2937',
                    'secondary' => '#3B82F6',
                    'accent' => '#60A5FA',
                    'background' => '#111827',
                    'text' => '#F9FAFB',
                    'text-light' => '#9CA3AF',
                ],
                'fonts' => [
                    'heading' => 'Montserrat, sans-serif',
                    'body' => 'Roboto, sans-serif',
                ],
            ],
            'is_active' => true,
        ]);

        Template::create([
            'name' => 'Vintage Cafe',
            'slug' => 'vintage',
            'description' => 'A retro, vintage design with nostalgic charm.',
            'config' => [
                'colors' => [
                    'primary' => '#92400E',
                    'secondary' => '#D97706',
                    'accent' => '#F59E0B',
                    'background' => '#FFFBEB',
                    'text' => '#92400E',
                    'text-light' => '#B45309',
                ],
                'fonts' => [
                    'heading' => 'Cinzel, serif',
                    'body' => 'Source Serif Pro, serif',
                ],
            ],
            'is_active' => true,
        ]);
    }
} 