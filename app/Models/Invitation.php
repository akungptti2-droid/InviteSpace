<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Invitation extends Model
{
    protected $fillable = [
        'order_id',
        'package_id',
        'qris_path',
        'cover_photo_path',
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
        'music_path',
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
            'legacy_package' => 'boolean',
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

    public function getCoverPhotoUrlAttribute(): string
    {
        if ($this->cover_photo_path) {
            return Storage::disk('public')->url($this->cover_photo_path);
        }

        return $this->theme->thumbnail_image ?: '/images/real/couple-bouquet.jpg';
    }

    public function getCoupleNamesAttribute(): string
    {
        return "{$this->groom_name} & {$this->bride_name}";
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function rules(): array
    {
        $package = $this->effectivePackage();
        $plan = $package->rules();
        if (! $this->legacy_package) {
            return $plan;
        }

        return [
            ...$plan,
            'photos' => $package->photo_limit,
            'guests' => null,
            'music' => (bool) $package->allow_music,
            'personal' => true,
            'gift' => (bool) $package->allow_gift_envelope,
            'decorations' => false,
            'cartoon' => false,
            'watermark' => true,
        ];
    }

    public function hasLockedContent(): bool
    {
        $plan = $this->rules();

        return (! $plan['music'] && (filled($this->music_preset) || filled($this->music_path)))
            || (! $plan['gift'] && ($this->bank_accounts_json || $this->qris_path));
    }

    public function effectivePackage(): Package
    {
        return $this->package ?? $this->order?->package ?? $this->theme->package;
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

    public function resolvedMusicProfile(): ?array
    {
        if (! $this->rules()['music'] || $this->music_preset === 'none') {
            return null;
        }

        if ($this->music_preset === 'custom' && $this->music_path) {
            return [
                'preset' => 'custom',
                'type' => 'audio',
                'title' => 'MP3 Pilihan',
                'artist' => $this->couple_names,
                'subtitle' => 'Musik pilihan mempelai',
                'group' => 'Musik undangan',
                'url' => Storage::disk('public')->url($this->music_path),
            ];
        }

        return Theme::musicCatalog()[$this->music_preset] ?? $this->theme->music_profile;
    }
}
