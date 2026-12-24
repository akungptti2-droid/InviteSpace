<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'price',
        'original_price',
        'badge',
        'features',
        'photo_limit',
        'location_limit',
        'active_days',
        'revision_limit',
        'allow_love_story',
        'allow_music',
        'allow_gift_envelope',
        'allow_rsvp',
        'allow_client_dashboard',
        'is_popular',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'is_popular' => 'boolean',
            'allow_love_story' => 'boolean',
            'allow_music' => 'boolean',
            'allow_gift_envelope' => 'boolean',
            'allow_rsvp' => 'boolean',
            'allow_client_dashboard' => 'boolean',
        ];
    }

    public function themes(): HasMany
    {
        return $this->hasMany(Theme::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedOriginalPriceAttribute(): ?string
    {
        if (! $this->original_price) {
            return null;
        }

        return 'Rp ' . number_format($this->original_price, 0, ',', '.');
    }
}
