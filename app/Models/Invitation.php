<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invitation extends Model
{
    protected $fillable = [
        'order_id',
        'theme_id',
        'slug',
        'groom_name',
        'groom_full_name',
        'groom_parents',
        'groom_instagram',
        'bride_name',
        'bride_full_name',
        'bride_parents',
        'bride_instagram',
        'opening_quote',
        'quote_source',
        'akad_at',
        'reception_at',
        'timezone',
        'locations_json',
        'love_story_json',
        'bank_accounts_json',
        'music_preset',
        'allow_youtube_music',
        'moderate_wishes',
        'status',
        'published_at',
        'active_until',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'akad_at' => 'datetime',
            'reception_at' => 'datetime',
            'published_at' => 'datetime',
            'active_until' => 'datetime',
            'locations_json' => 'array',
            'love_story_json' => 'array',
            'bank_accounts_json' => 'array',
            'allow_youtube_music' => 'boolean',
            'moderate_wishes' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(InvitationGallery::class)->orderBy('sort_order')->orderBy('id');
    }

    public function rsvpWishes(): HasMany
    {
        return $this->hasMany(RsvpWish::class)->latest();
    }

    public function approvedWishes(): HasMany
    {
        return $this->hasMany(RsvpWish::class)->where('is_approved', true)->latest();
    }

    public function scopeLive(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where(fn ($q) => $q->whereNull('active_until')->orWhere('active_until', '>=', now()));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getCoupleNamesAttribute(): string
    {
        return "{$this->groom_name} & {$this->bride_name}";
    }

    public function effectivePackage(): ?Package
    {
        return $this->order?->package ?? $this->theme?->package;
    }

    public function isExpired(): bool
    {
        if ($this->status === 'expired') {
            return true;
        }

        return $this->active_until !== null && $this->active_until->isPast();
    }

    public function isAccessiblePublicly(): bool
    {
        return $this->status === 'active' && ! $this->isExpired();
    }

    public function getTimezoneLabelAttribute(): string
    {
        return match ($this->timezone) {
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default => 'WIB',
        };
    }

    public function getEventIsoForCountdownAttribute(): ?string
    {
        $target = $this->akad_at ?? $this->reception_at;
        if (! $target) {
            return null;
        }

        return $target->copy()->timezone($this->timezone ?: 'Asia/Jakarta')->toIso8601String();
    }

    public function getFormattedEventDateAttribute(): string
    {
        $target = $this->akad_at ?? $this->reception_at;
        if (! $target) {
            return $this->theme?->event_date ?? '-';
        }

        return $target->copy()
            ->timezone($this->timezone ?: 'Asia/Jakarta')
            ->locale('id')
            ->translatedFormat('l, d F Y');
    }

    public function resolvedMusicProfile(): array
    {
        $catalog = Theme::musicCatalog();
        $preset = $this->music_preset;

        if ($preset && isset($catalog[$preset])) {
            $track = $catalog[$preset];
            if ($track['type'] === 'youtube' && ! $this->allow_youtube_music) {
                $synthKey = $track['synth_preset'] ?? 'canon-in-d';

                return $catalog[$synthKey] ?? $catalog['canon-in-d'];
            }

            return $track;
        }

        $themeCategory = $this->theme?->category?->slug;

        return $themeCategory === 'adat-tradisional'
            ? $catalog['gamelan-pelog']
            : $catalog['canon-in-d'];
    }
}

