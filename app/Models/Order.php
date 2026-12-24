<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'user_id',
        'theme_id',
        'package_id',
        'customer_name',
        'whatsapp',
        'email',
        'couple_names',
        'event_date',
        'order_type',
        'referral_code',
        'total_amount',
        'payment_status',
        'notes',
        'status',
        'revision_used',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'total_amount' => 'integer',
            'revision_used' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function invitation(): HasOne
    {
        return $this->hasOne(Invitation::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        $amount = $this->total_amount ?: ($this->package?->price ?? 0);

        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    public function whatsappConfirmUrl(): string
    {
        $wa = preg_replace('/\D+/', '', (string) config('invitespace.whatsapp_number', '6281234567890'));
        $themeName = $this->theme?->name ?? 'Desain Kustom';
        $packageName = $this->package?->name ?? '-';
        $message = implode("\n", [
            "Halo InviteSpace, saya ingin konfirmasi pesanan undangan digital:",
            "• Kode Pesanan: {$this->order_code}",
            "• Nama Pemesan: {$this->customer_name}",
            "• Nama Pasangan: {$this->couple_names}",
            "• Paket: {$packageName} ({$this->formatted_total})",
            "• Tema: {$themeName}",
            $this->referral_code ? "• Kode Referral: {$this->referral_code}" : null,
            'Mohon informasi langkah pembayaran dan pengisian data berikutnya. Terima kasih!',
        ]);
        $cleanMessage = implode("\n", array_filter(explode("\n", $message)));

        return 'https://wa.me/' . $wa . '?text=' . rawurlencode($cleanMessage);
    }
}
