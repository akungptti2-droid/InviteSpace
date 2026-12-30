<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Package;
use App\Models\RsvpWish;
use App\Models\Theme;
use App\Services\QrCodeSvgService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvitationController extends Controller
{
    public function show(Request $request, Invitation $invitation): View|Response
    {
        $invitation->load(['package', 'theme.category', 'theme.package', 'order.package', 'galleries']);

        $isOwnerOrAdmin = $request->user() && (
            $request->user()->isAdmin()
            || ($invitation->order && $invitation->order->user_id === $request->user()->id)
        );

        $preview = $isOwnerOrAdmin && $request->boolean('preview');
        if (! $invitation->isAccessiblePublicly() && ! $preview) {
            return response()->view('invitation.expired', compact('invitation'), 410);
        }

        if (! $isOwnerOrAdmin) {
            $invitation->increment('views_count');
        }

        $theme = clone $invitation->theme;
        if (! $invitation->legacy_package) {
            $theme->couple_names = $invitation->couple_names;
            $theme->event_date = $invitation->formatted_event_date;
            $theme->event_venue = $invitation->locations_json[0]['venue'] ?? $theme->event_venue;
            $theme->thumbnail_image = $invitation->galleries->first()?->url ?? $theme->thumbnail_image;
        }
        $package = $invitation->effectivePackage();

        $plan = $invitation->rules();
        $guestName = $plan['personal'] && is_string($request->query('to')) ? trim($request->query('to')) : '';
        if ($guestName === '') {
            $guestName = 'Bapak/Ibu/Saudara/i';
        }

        $wishes = $invitation->approvedWishes()->take(50)->get();
        $rsvpStats = [
            'total' => $invitation->rsvpWishes()->count(),
            'hadir' => $invitation->rsvpWishes()->where('attendance', 'hadir')->count(),
            'tidak_hadir' => $invitation->rsvpWishes()->where('attendance', 'tidak_hadir')->count(),
            'ragu' => $invitation->rsvpWishes()->where('attendance', 'ragu')->count(),
        ];

        $groomName = $invitation->groom_name;
        $brideName = $invitation->bride_name;
        $musicCatalog = Theme::musicCatalog();
        $music = $invitation->resolvedMusicProfile();

        return view('demo.show', [
            'mode' => 'client',
            'preview' => $preview,
            'remainingGuests' => $plan['guests'] === null ? null : max(0, $plan['guests'] - $invitation->rsvpWishes()->sum('guest_count')),
            'plan' => $plan,
            'invitation' => $invitation,
            'package' => $package,
            'theme' => $theme,
            'guestName' => $guestName,
            'wishes' => $wishes,
            'rsvpStats' => $rsvpStats,
            'groomName' => $groomName,
            'brideName' => $brideName,
            'musicCatalog' => $musicCatalog,
            'activeMusic' => $music,
        ]);
    }

    public function storeRsvp(Request $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        return DB::transaction(function () use ($request, $invitation): JsonResponse|RedirectResponse {
            return $this->recordRsvp($request, Invitation::lockForUpdate()->findOrFail($invitation->id));
        }, 3);
    }

    private function recordRsvp(Request $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        if (! $invitation->isAccessiblePublicly()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Masa aktif undangan telah berakhir.'], 410)
                : back()->withErrors(['rsvp' => 'Masa aktif undangan telah berakhir.']);
        }

        $package = $invitation->effectivePackage();
        if ($invitation->legacy_package && ! $package->allow_rsvp) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Fitur RSVP tidak aktif pada paket ini.'], 403)
                : back()->withErrors(['rsvp' => 'Fitur RSVP tidak aktif pada paket ini.']);
        }

        // Honeypot check (bot protection)
        if (filled($request->input('website'))) {
            return $request->expectsJson()
                ? response()->json(['status' => 'ok'], 201)
                : back();
        }

        $this->rejectUnexpectedFields($request, ['guest_name', 'guest_count', 'message', 'attendance', 'website']);
        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:100'],
            'attendance' => ['required', 'in:hadir,tidak_hadir,ragu'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:'.config('packages.guests_per_response')],
            'message' => ['required', 'string', 'max:500'],
        ], [
            'guest_count.*' => 'Jumlah tamu harus antara 1 dan '.config('packages.guests_per_response').' orang per jawaban.',
            'guest_name.required' => 'Mohon tuliskan nama Anda.',
            'message.required' => 'Mohon tuliskan ucapan & doa untuk mempelai.',
        ]);

        $plan = $invitation->rules();
        if ($plan['guests'] !== null && $invitation->rsvpWishes()->sum('guest_count') + $validated['guest_count'] > $plan['guests']) {
            throw ValidationException::withMessages(['guest_count' => Package::limitMessage($plan, 'guests')]);
        }

        // Duplicate prevention within last 5 minutes
        $isDuplicate = RsvpWish::where('invitation_id', $invitation->id)
            ->where('guest_name', $validated['guest_name'])
            ->where('message', $validated['message'])
            ->where('created_at', '>=', now()->subMinutes(5))
            ->exists();

        if ($isDuplicate) {
            $msg = 'Ucapan serupa baru saja dikirim. Terima kasih atas konfirmasi Anda.';

            return $request->expectsJson()
                ? response()->json(['message' => $msg], 422)
                : back()->withErrors(['message' => $msg]);
        }

        $ipHash = hash('sha256', (string) $request->ip().config('app.key'));
        $isApproved = ! $invitation->moderate_wishes;

        $wish = RsvpWish::create([
            'invitation_id' => $invitation->id,
            'theme_id' => $invitation->theme_id,
            'guest_name' => $validated['guest_name'],
            'attendance' => $validated['attendance'],
            'guest_count' => $validated['guest_count'],
            'message' => $validated['message'],
            'is_approved' => $isApproved,
            'ip_hash' => $ipHash,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'pending_moderation' => ! $isApproved,
                'wish' => [
                    'id' => $wish->id,
                    'guest_name' => $wish->guest_name,
                    'attendance' => $wish->attendance,
                    'attendance_label' => $wish->attendance_label,
                    'guest_count' => $wish->guest_count,
                    'message' => $wish->message,
                    'created_at' => $wish->created_at->diffForHumans(),
                ],
                'stats' => [
                    'total' => $invitation->rsvpWishes()->count(),
                    'hadir' => $invitation->rsvpWishes()->where('attendance', 'hadir')->count(),
                    'tidak_hadir' => $invitation->rsvpWishes()->where('attendance', 'tidak_hadir')->count(),
                    'ragu' => $invitation->rsvpWishes()->where('attendance', 'ragu')->count(),
                ],
            ], 201);
        }

        $flash = $isApproved
            ? 'Terima kasih! Ucapan dan konfirmasi kehadiran Anda telah tersimpan.'
            : 'Terima kasih! Konfirmasi Anda tersimpan dan ucapan menunggu persetujuan mempelai.';

        return back()->with('rsvp_success', $flash);
    }

    public function qr(Request $request, Invitation $invitation, QrCodeSvgService $qrService): Response
    {
        $url = route('invitations.show', $invitation);
        $size = min(max((int) $request->query('size', 280), 120), 640);
        $svg = $qrService->generateSvg($url, $size);

        $headers = [
            'Content-Type' => 'image/svg+xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ];

        if ($request->boolean('download')) {
            $headers['Content-Disposition'] = 'attachment; filename="qr-'.$invitation->slug.'.svg"';
        }

        return response($svg, 200, $headers);
    }

    public function exportCsv(Request $request, Invitation $invitation): StreamedResponse
    {
        $user = $request->user();
        abort_unless(
            $user && ($user->isAdmin() || ($invitation->order && $invitation->order->user_id === $user->id)),
            403
        );

        $filename = 'rekap-rsvp-'.$invitation->slug.'.csv';
        $wishes = $invitation->rsvpWishes()->orderBy('created_at')->get();

        return response()->streamDownload(function () use ($wishes): void {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM so Microsoft Excel reads Indonesian characters properly
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['No', 'Nama Tamu', 'Status Kehadiran', 'Jumlah Tamu', 'Ucapan & Doa', 'Tampil Publik', 'Waktu Kirim']);

            foreach ($wishes as $idx => $wish) {
                fputcsv($out, [
                    $idx + 1,
                    $wish->guest_name,
                    $wish->attendance_label,
                    $wish->guest_count,
                    $wish->message,
                    $wish->is_approved ? 'Ya' : 'Menunggu/Disembunyikan',
                    $wish->created_at?->timezone('Asia/Jakarta')->format('Y-m-d H:i').' WIB',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
