<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RsvpWish extends Model
{
    protected $fillable = [
        'theme_id',
        'invitation_id',
        'guest_name',
        'attendance',
        'guest_count',
        'message',
        'is_approved',
        'ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
            'guest_count' => 'integer',
        ];
    }

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('is_approved', true);
    }

    public function getAttendanceLabelAttribute(): string
    {
        return match ($this->attendance) {
            'hadir' => 'Akan Hadir',
            'tidak_hadir' => 'Berhalangan Hadir',
            default => 'Masih Ragu',
        };
    }
}
