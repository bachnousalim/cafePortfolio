<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Cafe;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Storage;

class DiagnoseImageStorage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:diagnose {cafe_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Diagnose image storage issues for cafes and menu items';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $cafeId = $this->argument('cafe_id');
        
        if ($cafeId) {
            $this->diagnoseCafe($cafeId);
        } else {
            $this->diagnoseAllCafes();
        }
    }

    private function diagnoseCafe($cafeId)
    {
        $cafe = Cafe::find($cafeId);
        
        if (!$cafe) {
            $this->error("Café avec l'ID {$cafeId} non trouvé.");
            return;
        }

        $this->info("=== Diagnostic pour le café: {$cafe->name} (ID: {$cafe->id}) ===");

        // Vérifier la structure des dossiers
        $this->checkDirectoryStructure($cafe->id);

        // Vérifier les éléments de menu
        $this->checkMenuItems($cafe);

        // Vérifier les images du café
        $this->checkCafeImages($cafe);
    }

    private function diagnoseAllCafes()
    {
        $cafes = Cafe::all();
        
        $this->info("=== Diagnostic pour tous les cafés ===");
        
        foreach ($cafes as $cafe) {
            $this->line("\n--- Café: {$cafe->name} (ID: {$cafe->id}) ---");
            $this->checkDirectoryStructure($cafe->id);
        }
    }

    private function checkDirectoryStructure($cafeId)
    {
        $basePath = "cafes/{$cafeId}";
        $directories = [
            "{$basePath}/logos",
            "{$basePath}/covers", 
            "{$basePath}/menu",
            "{$basePath}/gallery",
            "{$basePath}/misc"
        ];

        $this->line("Vérification de la structure des dossiers pour le café {$cafeId}:");
        
        foreach ($directories as $directory) {
            $exists = Storage::disk('public')->exists($directory);
            $status = $exists ? '✅' : '❌';
            $this->line("  {$status} {$directory}");
            
            if ($exists) {
                $files = Storage::disk('public')->files($directory);
                $count = count($files);
                $this->line("    📁 {$count} fichier(s) trouvé(s)");
                
                foreach ($files as $file) {
                    $size = Storage::disk('public')->size($file);
                    $this->line("      📄 {$file} ({$size} bytes)");
                }
            }
        }
    }

    private function checkMenuItems($cafe)
    {
        $menuItems = $cafe->menuCategories->flatMap->menuItems;
        
        $this->line("\nVérification des éléments de menu:");
        
        foreach ($menuItems as $item) {
            $this->line("  📋 {$item->name} (ID: {$item->id})");
            
            if ($item->image) {
                $exists = Storage::disk('public')->exists($item->image);
                $status = $exists ? '✅' : '❌';
                $this->line("    {$status} Image: {$item->image}");
                
                if ($exists) {
                    $size = Storage::disk('public')->size($item->image);
                    $url = Storage::disk('public')->url($item->image);
                    $this->line("      📏 Taille: {$size} bytes");
                    $this->line("      🔗 URL: {$url}");
                }
            } else {
                $this->line("    ⚠️  Aucune image");
            }
        }
    }

    private function checkCafeImages($cafe)
    {
        $this->line("\nVérification des images du café:");
        
        if ($cafe->logo) {
            $exists = Storage::disk('public')->exists($cafe->logo);
            $status = $exists ? '✅' : '❌';
            $this->line("  {$status} Logo: {$cafe->logo}");
        } else {
            $this->line("  ⚠️  Aucun logo");
        }
        
        if ($cafe->cover_image) {
            $exists = Storage::disk('public')->exists($cafe->cover_image);
            $status = $exists ? '✅' : '❌';
            $this->line("  {$status} Image de couverture: {$cafe->cover_image}");
        } else {
            $this->line("  ⚠️  Aucune image de couverture");
        }
    }
} 