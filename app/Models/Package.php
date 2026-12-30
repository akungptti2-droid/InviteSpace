<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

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

    public static function tiers(): array
    {
        return config('packages.tiers');
    }

    public static function rank(string $slug): int
    {
        $rank = array_search($slug, array_keys(self::tiers()), true);

        return $rank === false ? -1 : $rank;
    }

    public function rules(): array
    {
        return self::tiers()[$this->slug] ?? self::tiers()['basic'];
    }

    public function expiresAt(Carbon $publishedAt): Carbon
    {
        return $publishedAt->copy()->addMonthsNoOverflow($this->rules()['months']);
    }

    public function getPriceAttribute(?int $value): int
    {
        return $this->rules()['price'];
    }

    public static function priceLabel(int $price): string
    {
        return 'Rp '.number_format($price, 0, ',', '.');
    }

    public static function unlockMessage(string $feature): string
    {
        foreach (self::tiers() as $plan) {
            if ($plan[$feature]) {
                return config("packages.features.$feature")." tersedia mulai paket {$plan['name']}.";
            }
        }

        return 'Fitur ini belum tersedia.';
    }

    public static function limitMessage(array $plan, string $key): string
    {
        $unit = $key === 'photos' ? 'foto' : 'tamu RSVP';
        $message = "Batas paket {$plan['name']} adalah {$plan[$key]} {$unit}.";
        foreach (self::tiers() as $next) {
            if ($next[$key] === null || $next[$key] > $plan[$key]) {
                return $message." Naik ke paket {$next['name']} untuk menambah kuota.";
            }
        }

        return $message.' Batas teknis sudah tercapai.';
    }

    public static function viewerTier(?User $user): string
    {
        if ($user?->isAdmin()) {
            return array_key_last(self::tiers());
        }

        if ($user) {
            $invitations = Invitation::with(['package', 'theme.package', 'order.package'])
                ->whereHas('order', fn ($query) => $query->whereBelongsTo($user))
                ->live()->get();
            $slugs = $invitations->map(fn (Invitation $invitation) => $invitation->effectivePackage()?->slug);
            $paid = $user->orders()->where('payment_status', 'paid')->doesntHave('invitation')->with('package')->get();
            $slugs = $slugs->concat($paid->pluck('package.slug'));
            foreach (array_reverse(array_keys(self::tiers())) as $slug) {
                if ($slugs->contains($slug)) {
                    return $slug;
                }
            }
        }

        return array_key_first(self::tiers());
    }

    public function getFormattedPriceAttribute(): string
    {
        return self::priceLabel($this->price);
    }

    public function getFormattedOriginalPriceAttribute(): ?string
    {
        if (! $this->original_price) {
            return null;
        }

        return 'Rp '.number_format($this->original_price, 0, ',', '.');
    }
}
