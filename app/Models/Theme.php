<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Theme extends Model
{
    protected $fillable = [
        'category_id',
        'package_id',
        'name',
        'slug',
        'code',
        'badge',
        'artwork_style',
        'thumbnail_image',
        'music_preset',
        'bg_color',
        'surface_color',
        'accent_color',
        'text_color',
        'color_palette',
        'font_display',
        'couple_names',
        'event_date',
        'event_venue',
        'description',
        'features',
        'is_dark',
        'is_featured',
        'is_new',
        'is_active',
        'views_count',
        'likes_count',
    ];

    protected function casts(): array
    {
        return [
            'color_palette' => 'array',
            'features' => 'array',
            'is_dark' => 'boolean',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function identity(): array
    {
        $registry = config('invitation-themes');
        $variant = $registry['variants'][$this->artwork_style] ?? [];
        $key = $variant['identity'] ?? $this->category->slug;
        $style = array_replace($registry['styles'][$key] ?? $registry['styles']['minimalis'], $variant);
        $style['key'] = $key;
        $style['layout'] ??= $registry['layout'];
        $style['css'] = sprintf(
            '--paper:#%s;--panel:#%s;--foil:#%s;--ink-color:#%s;--title:%s,serif;--body:%s,sans-serif;--curve:%s',
            $style['bg'], $style['surface'], $style['accent'], $style['ink'], $style['heading'], $style['body'], $style['radius']
        );

        return $style;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function minimumTier(): string
    {
        $tiers = Package::tiers();
        $minimum = in_array($this->slug, config('packages.standard_templates'), true)
            ? 0
            : Package::rank($this->package->slug);

        foreach ($tiers as $slug => $rules) {
            if (Package::rank($slug) >= $minimum && in_array($this->category->slug, $rules['categories'], true)) {
                return $slug;
            }
        }

        return array_key_last($tiers);
    }

    public function allowsTier(string $slug): bool
    {
        return Package::rank($slug) >= Package::rank($this->minimumTier())
            && in_array($this->category->slug, Package::tiers()[$slug]['categories'], true);
    }

    public function minimumPlan(): array
    {
        return Package::tiers()[$this->minimumTier()];
    }

    public function rsvpWishes(): HasMany
    {
        return $this->hasMany(RsvpWish::class)->latest();
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Curated playlist of Indonesian wedding songs (full vocals via YouTube embed)
     * plus offline instrumental fallbacks.
     *
     * @return array<string, array{
     *     preset: string,
     *     title: string,
     *     artist: string,
     *     subtitle: string,
     *     group: string,
     *     type: string,
     *     youtube_id: ?string,
     *     fallback_youtube_id: ?string,
     *     synth_preset: string,
     *     url?: string,
     * }>
     */
    public static function musicCatalog(): array
    {
        return [
            'akad-payung-teduh' => [
                'preset' => 'akad-payung-teduh',
                'title' => 'Akad',
                'artist' => 'Payung Teduh',
                'subtitle' => 'Payung Teduh • Pop Indie Wedding',
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => 'Lnjrr7ZmZmY',
                'fallback_youtube_id' => 'viW0M5R2BLo',
                'synth_preset' => 'canon-in-d',
            ],
            'teman-hidup-tulus' => [
                'preset' => 'teman-hidup-tulus',
                'title' => 'Teman Hidup',
                'artist' => 'Tulus',
                'subtitle' => 'Tulus • Pop Romantis Indonesia',
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => 'QaqoC9pZu9Q',
                'fallback_youtube_id' => 'dt4Ueda_h6Y',
                'synth_preset' => 'garden-harp',
            ],
            'janji-suci-yovie-nuno' => [
                'preset' => 'janji-suci-yovie-nuno',
                'title' => 'Janji Suci',
                'artist' => 'Yovie & Nuno',
                'subtitle' => 'Yovie & Nuno • Klasik Wedding Indo',
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => 'O7mESrvNdLE',
                'fallback_youtube_id' => 'hQ-wYw4hP84',
                'synth_preset' => 'royal-waltz',
            ],
            'menikahimu-kahitna' => [
                'preset' => 'menikahimu-kahitna',
                'title' => 'Menikahimu',
                'artist' => 'Kahitna',
                'subtitle' => 'Kahitna • Romantis Nusantara',
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => 'XCasOuavjLc',
                'fallback_youtube_id' => 'O7mESrvNdLE',
                'synth_preset' => 'gamelan-pelog',
            ],
            'sepanjang-hidup-maher-zain' => [
                'preset' => 'sepanjang-hidup-maher-zain',
                'title' => 'Sepanjang Hidup',
                'artist' => 'Maher Zain',
                'subtitle' => 'Maher Zain • Versi Bahasa Indonesia',
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => 'moZNGtKcOFg',
                'fallback_youtube_id' => null,
                'synth_preset' => 'islamic-oud',
            ],
            'sampai-jadi-debu-banda-neira' => [
                'preset' => 'sampai-jadi-debu-banda-neira',
                'title' => 'Sampai Jadi Debu',
                'artist' => 'Banda Neira',
                'subtitle' => 'Banda Neira • Folk Akustik Syahdu',
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => 'JjFeJ608VKc',
                'fallback_youtube_id' => 'qkNHIcwrNxg',
                'synth_preset' => 'vintage-musicbox',
            ],
            'penjaga-hati-nadhif' => [
                'preset' => 'penjaga-hati-nadhif',
                'title' => 'Penjaga Hati',
                'artist' => 'Nadhif Basalamah',
                'subtitle' => 'Nadhif Basalamah • Pop Modern Indo',
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => 'jia3fhBQ8qI',
                'fallback_youtube_id' => 'QaqoC9pZu9Q',
                'synth_preset' => 'fairytale-celesta',
            ],
            'cinta-luar-biasa-andmesh' => [
                'preset' => 'cinta-luar-biasa-andmesh',
                'title' => 'Cinta Luar Biasa',
                'artist' => 'Andmesh',
                'subtitle' => 'Andmesh • Pop Ballad Romantis',
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => 'FcOctsNXyjk',
                'fallback_youtube_id' => 'MAOecza31aU',
                'synth_preset' => 'moonlight-nocturne',
            ],
            'kita-bikin-romantis-maliq' => [
                'preset' => 'kita-bikin-romantis-maliq',
                'title' => 'Kita Bikin Romantis',
                'artist' => "MALIQ & D'Essentials",
                'subtitle' => "MALIQ & D'Essentials • Groove Pop Indo",
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => 'uWsRz7uApj4',
                'fallback_youtube_id' => '3U6dynVEKBU',
                'synth_preset' => 'chiptune-march',
            ],
            'kasmaran-jaz' => [
                'preset' => 'kasmaran-jaz',
                'title' => 'Kasmaran',
                'artist' => 'Jaz',
                'subtitle' => 'Jaz • Pop R&B Manis',
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => '3U6dynVEKBU',
                'fallback_youtube_id' => '4q24Qpn52CA',
                'synth_preset' => 'garden-harp',
            ],
            'kita-usahakan-rumah-itu-sal-priadi' => [
                'preset' => 'kita-usahakan-rumah-itu-sal-priadi',
                'title' => 'Kita Usahakan Rumah Itu',
                'artist' => 'Sal Priadi',
                'subtitle' => 'Sal Priadi • Indie Hangat Indonesia',
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => 'qkNHIcwrNxg',
                'fallback_youtube_id' => 'JjFeJ608VKc',
                'synth_preset' => 'vintage-musicbox',
            ],
            'cintanya-aku-tiara-arsy' => [
                'preset' => 'cintanya-aku-tiara-arsy',
                'title' => 'Cintanya Aku',
                'artist' => 'Tiara Andini & Arsy Widianto',
                'subtitle' => 'Tiara Andini & Arsy Widianto • Duet Romantis',
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => 'eAa32W5F51Y',
                'fallback_youtube_id' => 'sfuq3y_zuGw',
                'synth_preset' => 'royal-waltz',
            ],
            'jatuh-hati-raisa' => [
                'preset' => 'jatuh-hati-raisa',
                'title' => 'Jatuh Hati',
                'artist' => 'Raisa',
                'subtitle' => 'Raisa • Pop Akustik Elegan',
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => '9gY0vpjbDuA',
                'fallback_youtube_id' => 'QaqoC9pZu9Q',
                'synth_preset' => 'canon-in-d',
            ],
            'bukti-virgoun' => [
                'preset' => 'bukti-virgoun',
                'title' => 'Bukti',
                'artist' => 'Virgoun',
                'subtitle' => 'Virgoun • Pop Ballad Penuh Makna',
                'group' => 'Lagu Pernikahan Indonesia',
                'type' => 'youtube',
                'youtube_id' => 'MAOecza31aU',
                'fallback_youtube_id' => 'FcOctsNXyjk',
                'synth_preset' => 'moonlight-nocturne',
            ],
            'gending-jawa' => [
                'preset' => 'gending-jawa',
                'title' => 'Gending Jawa',
                'artist' => 'Gamelan InviteSpace',
                'subtitle' => 'Instrumen Jawa',
                'group' => 'Instrumen Latar (Offline)',
                'type' => 'audio',
                'url' => asset('audio/gending-jawa.mp3'),
                'youtube_id' => null,
                'fallback_youtube_id' => null,
                'synth_preset' => 'gamelan-pelog',
            ],
            'gamelan-pelog' => [
                'preset' => 'gamelan-pelog',
                'title' => 'Gending Kebo Giro Lembut',
                'artist' => 'Instrumen Nusantara',
                'subtitle' => 'Gamelan Pelog Jawa (Offline)',
                'group' => 'Instrumen Latar (Offline)',
                'type' => 'synth',
                'youtube_id' => null,
                'fallback_youtube_id' => null,
                'synth_preset' => 'gamelan-pelog',
            ],
            'canon-in-d' => [
                'preset' => 'canon-in-d',
                'title' => 'Canon in D Major',
                'artist' => 'Instrumen Piano',
                'subtitle' => 'Acoustic Wedding Piano (Offline)',
                'group' => 'Instrumen Latar (Offline)',
                'type' => 'synth',
                'youtube_id' => null,
                'fallback_youtube_id' => null,
                'synth_preset' => 'canon-in-d',
            ],
        ];
    }

    /**
     * Resolve the default Indonesian wedding song profile for this theme.
     *
     * @return array{
     *     preset: string,
     *     title: string,
     *     artist: string,
     *     subtitle: string,
     *     group: string,
     *     type: string,
     *     youtube_id: ?string,
     *     fallback_youtube_id: ?string,
     *     synth_preset: string,
     *     url?: string,
     * }
     */
    public function getMusicProfileAttribute(): array
    {
        $catalog = self::musicCatalog();

        $preset = config('invitation-themes.variants')[$this->artwork_style]['default_music'] ?? $this->music_preset;
        if (isset($catalog[$preset])) {
            return $catalog[$preset];
        }

        $categorySlug = $this->category?->slug ?? 'minimalis';

        $presetKey = match ($categorySlug) {
            'adat-tradisional' => 'menikahimu-kahitna',
            'islami' => 'sepanjang-hidup-maher-zain',
            'floral' => 'teman-hidup-tulus',
            'elegan-luxury' => 'janji-suci-yovie-nuno',
            'vintage' => 'sampai-jadi-debu-banda-neira',
            'dark-moody' => 'cinta-luar-biasa-andmesh',
            default => 'akad-payung-teduh',
        };

        return $catalog[$presetKey];
    }
}
