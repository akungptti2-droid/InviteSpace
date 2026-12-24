<?php

use App\Models\Invitation;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('invitations:cleanup', function () {
    $graceDays = (int) config('invitespace.grace_period_days', 30);

    // 1. Nonaktifkan undangan yang melewati active_until
    $expiredCount = Invitation::where('status', 'active')
        ->whereNotNull('active_until')
        ->where('active_until', '<', now())
        ->update(['status' => 'expired']);

    // 2. Hapus foto WebP & data pribadi RSVP setelah masa tenggang 30 hari (UU PDP 27/2022)
    $purgedCount = 0;
    Invitation::with('galleries')
        ->where('status', 'expired')
        ->whereNotNull('active_until')
        ->where('active_until', '<', now()->subDays($graceDays))
        ->chunkById(50, function ($invitations) use (&$purgedCount): void {
            foreach ($invitations as $invitation) {
                foreach ($invitation->galleries as $photo) {
                    if ($photo->file_path_webp && ! str_starts_with($photo->file_path_webp, '/')) {
                        Storage::disk('public')->delete($photo->file_path_webp);
                    }
                    $photo->delete();
                }

                $invitation->rsvpWishes()->delete();
                $invitation->update([
                    'groom_full_name' => 'Diarsipkan',
                    'groom_parents' => null,
                    'groom_instagram' => null,
                    'bride_full_name' => 'Diarsipkan',
                    'bride_parents' => null,
                    'bride_instagram' => null,
                    'bank_accounts_json' => null,
                    'love_story_json' => null,
                    'locations_json' => null,
                    'active_until' => null,
                ]);
                $purgedCount++;
            }
        });

    $this->info("Cleanup selesai: {$expiredCount} undangan dinonaktifkan, {$purgedCount} undangan dibersihkan.");
})->purpose('Nonaktifkan undangan kedaluwarsa dan bersihkan data pribadi pasca masa tenggang');

Schedule::command('invitations:cleanup')->dailyAt('02:00');
