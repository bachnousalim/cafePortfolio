<?php

use App\Http\Controllers\Admin\CafeController as AdminCafeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Client\CafeController;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\GalleryController;
use App\Http\Controllers\Client\MenuController;
use App\Http\Controllers\Client\SocialLinkController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Public portfolio routes
Route::get('/portfolio/{cafe:slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Client routes
Route::prefix('client')->middleware(['auth', \App\Http\Middleware\ClientMiddleware::class])->name('client.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Cafes
    Route::resource('cafes', CafeController::class);
    Route::put('/cafes/{cafe}/publish', [CafeController::class, 'togglePublish'])->name('cafes.publish');
    Route::get('/cafes/{cafe}/preview/{template}', [CafeController::class, 'preview'])->name('cafes.preview');
    Route::post('/cafes/{cafe}/template', [CafeController::class, 'setTemplate'])->name('cafes.template');

    // Menu
    Route::get('/cafes/{cafe}/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::post('/cafes/{cafe}/menu/categories', [MenuController::class, 'storeCategory'])->name('menu.categories.store');
    Route::put('/menu/categories/{category}', [MenuController::class, 'updateCategory'])->name('menu.categories.update');
    Route::delete('/menu/categories/{category}', [MenuController::class, 'destroyCategory'])->name('menu.categories.destroy');

    Route::post('/menu/categories/{category}/items', [MenuController::class, 'storeItem'])->name('menu.items.store');
    Route::put('/menu/items/{item}', [MenuController::class, 'updateItem'])->name('menu.items.update');
    Route::delete('/menu/items/{item}', [MenuController::class, 'destroyItem'])->name('menu.items.destroy');
    Route::put('/menu/items/{item}/availability', [MenuController::class, 'toggleItemAvailability'])->name('menu.items.availability');

    // Galleries
    Route::get('/cafes/{cafe}/galleries', [GalleryController::class, 'index'])->name('galleries.index');
    Route::post('/cafes/{cafe}/galleries', [GalleryController::class, 'store'])->name('galleries.store');
    Route::get('/galleries/{gallery}', [GalleryController::class, 'show'])->name('galleries.show');
    Route::put('/galleries/{gallery}', [GalleryController::class, 'update'])->name('galleries.update');
    Route::delete('/galleries/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy');

    Route::post('/galleries/{gallery}/images', [GalleryController::class, 'storeImage'])->name('galleries.images.store');
    Route::get('/gallery-images/{image}', [GalleryController::class, 'getImage'])->name('galleries.images.show');
    Route::put('/gallery-images/{image}', [GalleryController::class, 'updateImage'])->name('galleries.images.update');
    Route::delete('/gallery-images/{image}', [GalleryController::class, 'destroyImage'])->name('galleries.images.destroy');

    // Social Links
    Route::get('/cafes/{cafe}/social-links', [SocialLinkController::class, 'index'])->name('social_links.index');
    Route::post('/cafes/{cafe}/social-links', [SocialLinkController::class, 'store'])->name('social_links.store');
    Route::put('/social-links/{socialLink}', [SocialLinkController::class, 'update'])->name('social_links.update');
    Route::delete('/social-links/{socialLink}', [SocialLinkController::class, 'destroy'])->name('social_links.destroy');

    // Image upload routes
    Route::post('/cafes/{cafe}/logo', [ImageController::class, 'uploadCafeLogo'])->name('images.cafe.logo');
    Route::post('/cafes/{cafe}/cover', [ImageController::class, 'uploadCafeCover'])->name('images.cafe.cover');
    Route::post('/menu-items/{menuItem}/image', [ImageController::class, 'uploadMenuItemImage'])->name('images.menu_item');
    Route::post('/gallery-images/{galleryImage}/image', [ImageController::class, 'uploadGalleryImage'])->name('images.gallery');
    Route::delete('/images', [ImageController::class, 'deleteImage'])->name('images.delete');
    Route::get('/images/info', [ImageController::class, 'getImageInfo'])->name('images.info');
    Route::post('/cafes/{cafe}/cleanup-images', [ImageController::class, 'cleanupOrphanedImages'])->name('images.cleanup');
});

// Admin routes
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::resource('users', UserController::class);
    Route::put('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');

    // Templates
    Route::resource('templates', TemplateController::class);
    Route::put('/templates/{template}/toggle-active', [TemplateController::class, 'toggleActive'])->name('templates.toggle-active');
    Route::get('/templates/{template}/preview', [TemplateController::class, 'preview'])->name('templates.preview');

    // Cafes
    Route::get('/cafes', [AdminCafeController::class, 'index'])->name('cafes.index');
    Route::get('/cafes/{cafe}', [AdminCafeController::class, 'show'])->name('cafes.show');
    Route::put('/cafes/{cafe}/publish', [AdminCafeController::class, 'togglePublish'])->name('cafes.publish');
    Route::get('/cafes/{cafe}/preview', [AdminCafeController::class, 'preview'])->name('cafes.preview');
});
