<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Cafe;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Template;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MenuImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @test */
    public function menu_images_are_displayed_in_templates()
    {
        // Créer un utilisateur et un café
        $user = User::factory()->create();
        $cafe = Cafe::factory()->create([
            'user_id' => $user->id,
            'is_published' => true,
        ]);

        // Créer un template
        $template = Template::factory()->create([
            'name' => 'test-template',
            'is_active' => true,
        ]);

        // Associer le template au café
        $cafe->template()->associate($template);
        $cafe->save();

        // Créer une catégorie de menu
        $category = MenuCategory::factory()->create([
            'cafe_id' => $cafe->id,
            'name' => 'Test Category',
        ]);

        // Créer un élément de menu avec image
        $menuItem = MenuItem::factory()->create([
            'menu_category_id' => $category->id,
            'name' => 'Test Item',
            'price' => 10.99,
            'is_available' => true,
        ]);

        // Simuler l'upload d'une image
        $imageFile = UploadedFile::fake()->image('test-item.jpg', 400, 300);
        $menuItem->uploadImage($imageFile, 'menu', 'image');

        // Vérifier que l'image existe
        $this->assertTrue($menuItem->hasImage('image'));
        $this->assertNotNull($menuItem->getImageUrl('image'));

        // Tester l'affichage dans le template
        $response = $this->get("/portfolio/{$cafe->slug}");
        
        $response->assertStatus(200);
        $response->assertSee($menuItem->name);
        $response->assertSee($menuItem->getImageUrl('image'));
    }

    /** @test */
    public function menu_items_without_images_are_displayed_correctly()
    {
        // Créer un utilisateur et un café
        $user = User::factory()->create();
        $cafe = Cafe::factory()->create([
            'user_id' => $user->id,
            'is_published' => true,
        ]);

        // Créer un template
        $template = Template::factory()->create([
            'name' => 'test-template',
            'is_active' => true,
        ]);

        // Associer le template au café
        $cafe->template()->associate($template);
        $cafe->save();

        // Créer une catégorie de menu
        $category = MenuCategory::factory()->create([
            'cafe_id' => $cafe->id,
            'name' => 'Test Category',
        ]);

        // Créer un élément de menu sans image
        $menuItem = MenuItem::factory()->create([
            'menu_category_id' => $category->id,
            'name' => 'Test Item Without Image',
            'price' => 15.99,
            'is_available' => true,
        ]);

        // Vérifier que l'image n'existe pas
        $this->assertFalse($menuItem->hasImage('image'));
        $this->assertNull($menuItem->getImageUrl('image'));

        // Tester l'affichage dans le template
        $response = $this->get("/portfolio/{$cafe->slug}");
        
        $response->assertStatus(200);
        $response->assertSee($menuItem->name);
        // Ne devrait pas afficher d'image
        $response->assertDontSee('test-item.jpg');
    }

    /** @test */
    public function menu_image_upload_works_correctly()
    {
        $user = User::factory()->create();
        $cafe = Cafe::factory()->create([
            'user_id' => $user->id,
        ]);

        $category = MenuCategory::factory()->create([
            'cafe_id' => $cafe->id,
        ]);

        $this->actingAs($user);

        $imageFile = UploadedFile::fake()->image('menu-item.jpg', 500, 400);

        $response = $this->post(route('client.menu.items.store', $category), [
            'name' => 'Test Menu Item',
            'description' => 'Test description',
            'price' => 12.99,
            'is_available' => true,
            'image' => $imageFile,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $menuItem = MenuItem::where('name', 'Test Menu Item')->first();
        $this->assertNotNull($menuItem);
        $this->assertTrue($menuItem->hasImage('image'));
    }

    /** @test */
    public function menu_image_deletion_works_correctly()
    {
        $user = User::factory()->create();
        $cafe = Cafe::factory()->create([
            'user_id' => $user->id,
        ]);

        $category = MenuCategory::factory()->create([
            'cafe_id' => $cafe->id,
        ]);

        $menuItem = MenuItem::factory()->create([
            'menu_category_id' => $category->id,
        ]);

        // Upload une image
        $imageFile = UploadedFile::fake()->image('test.jpg', 400, 300);
        $menuItem->uploadImage($imageFile, 'menu', 'image');

        $this->assertTrue($menuItem->hasImage('image'));

        // Supprimer l'image
        $menuItem->deleteImage('image');

        $this->assertFalse($menuItem->hasImage('image'));
        $this->assertNull($menuItem->getImageUrl('image'));
    }

    /** @test */
    public function all_templates_display_menu_images()
    {
        $user = User::factory()->create();
        $cafe = Cafe::factory()->create([
            'user_id' => $user->id,
            'is_published' => true,
        ]);

        $category = MenuCategory::factory()->create([
            'cafe_id' => $cafe->id,
        ]);

        $menuItem = MenuItem::factory()->create([
            'menu_category_id' => $category->id,
            'name' => 'Test Item',
            'price' => 10.99,
            'is_available' => true,
        ]);

        // Upload une image
        $imageFile = UploadedFile::fake()->image('test.jpg', 400, 300);
        $menuItem->uploadImage($imageFile, 'menu', 'image');

        // Liste des templates à tester
        $templates = [
            'artisan', 'classic', 'cozy', 'elegant', 'minimal',
            'modern', 'rustic', 'urban', 'vintage'
        ];

        foreach ($templates as $templateName) {
            $template = Template::factory()->create([
                'name' => $templateName,
                'is_active' => true,
            ]);

            $cafe->template()->associate($template);
            $cafe->save();

            $response = $this->get("/portfolio/{$cafe->slug}");
            
            $response->assertStatus(200);
            $response->assertSee($menuItem->name);
            $response->assertSee($menuItem->getImageUrl('image'));
        }
    }
} 