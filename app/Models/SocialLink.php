<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'cafe_id',
        'platform',
        'url',
        'display_order',
    ];

    /**
     * Get the cafe that owns the social link.
     */
    public function cafe(): BelongsTo
    {
        return $this->belongsTo(Cafe::class);
    }
} 