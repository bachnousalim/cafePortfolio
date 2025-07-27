<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Traits\HasImages;

class Cafe extends Model
{
    use HasFactory, HasImages;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'zip_code',
        'country',
        'website',
        'opening_hours',
        'logo',
        'cover_image',
        'is_published',
    ];

    protected $casts = [
        'opening_hours' => 'array',
        'is_published' => 'boolean',
    ];

    /**
     * Get the user that owns the cafe.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the templates for the cafe.
     */
    public function templates(): BelongsToMany
    {
        return $this->belongsToMany(Template::class, 'cafe_template')
            ->withPivot('is_active', 'custom_config')
            ->withTimestamps();
    }

    /**
     * Get the active template for the cafe.
     */
    public function activeTemplate()
    {
        return $this->templates()->wherePivot('is_active', true)->first();
    }

    /**
     * Get the menu categories for the cafe.
     */
    public function menuCategories(): HasMany
    {
        return $this->hasMany(MenuCategory::class);
    }

    /**
     * Get the galleries for the cafe.
     */
    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    /**
     * Get the social links for the cafe.
     */
    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class);
    }

    /**
     * Get the menu items for the cafe.
     */
    public function menuItems()
    {
        return $this->hasManyThrough(MenuItem::class, MenuCategory::class);
    }

    /**
     * Get the gallery images for the cafe.
     */
    public function galleryImages()
    {
        return $this->hasManyThrough(GalleryImage::class, Gallery::class);
    }
} 