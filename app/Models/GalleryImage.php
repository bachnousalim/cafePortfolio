<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\HasImages;

class GalleryImage extends Model
{
    use HasFactory, HasImages;

    protected $fillable = [
        'gallery_id',
        'image',
        'title',
        'description',
        'display_order',
    ];

    /**
     * Get the gallery that owns the gallery image.
     */
    public function gallery(): BelongsTo
    {
        return $this->belongsTo(Gallery::class);
    }

    /**
     * Get the cafe that owns the gallery image through the gallery.
     */
    public function cafe()
    {
        return $this->gallery->cafe();
    }
} 