<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'cafe_id',
        'name',
        'description',
    ];

    /**
     * Get the cafe that owns the gallery.
     */
    public function cafe(): BelongsTo
    {
        return $this->belongsTo(Cafe::class);
    }

    /**
     * Get the gallery images for the gallery.
     */
    public function galleryImages(): HasMany
    {
        return $this->hasMany(GalleryImage::class)->orderBy('display_order');
    }
} 