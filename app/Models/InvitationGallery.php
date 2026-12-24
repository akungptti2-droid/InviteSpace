<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class InvitationGallery extends Model
{
    protected $fillable = [
        'invitation_id',
        'file_path_webp',
        'caption',
        'sort_order',
    ];

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function getUrlAttribute(): string
    {
        if (str_starts_with($this->file_path_webp, '/') || str_starts_with($this->file_path_webp, 'http')) {
            return $this->file_path_webp;
        }

        return Storage::disk('public')->url($this->file_path_webp);
    }
}

