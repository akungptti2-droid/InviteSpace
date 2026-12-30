<?php

namespace App\Http\Controllers;

use App\Models\RsvpWish;
use App\Models\Theme;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoController extends Controller
{
    public function show(Request $request, Theme $theme): View
    {
        $theme->load(['category', 'package']);
        $plan = $theme->minimumPlan();
        $guestName = $plan['personal'] && is_string($request->query('to')) ? trim($request->query('to')) : '';
        if ($guestName === '') {
            $guestName = 'Bapak/Ibu/Saudara/i';
        }

        $wishes = $theme->rsvpWishes()->whereNull('invitation_id')->approved()->latest()->take(25)->get();

        $rsvpStats = [
            'total' => $theme->rsvpWishes()->whereNull('invitation_id')->count(),
            'hadir' => $theme->rsvpWishes()->whereNull('invitation_id')->where('attendance', 'hadir')->count(),
            'tidak_hadir' => $theme->rsvpWishes()->whereNull('invitation_id')->where('attendance', 'tidak_hadir')->count(),
            'ragu' => $theme->rsvpWishes()->whereNull('invitation_id')->where('attendance', 'ragu')->count(),
        ];

        $coupleParts = array_map('trim', explode('&', $theme->couple_names));
        $groomName = $coupleParts[0] ?? 'Ardi';
        $brideName = $coupleParts[1] ?? 'Nabila';
        $musicCatalog = Theme::musicCatalog();

        return view('demo.show', compact(
            'theme',
            'guestName',
            'wishes',
            'rsvpStats',
            'groomName',
            'brideName',
            'musicCatalog'
        ) + [
            'mode' => 'demo',
            'plan' => $plan,
            'preview' => true,
            'invitation' => null,
            'package' => null,
            'activeMusic' => $theme->music_profile,
        ]);
    }

    public function storeRsvp(Request $request, Theme $theme): JsonResponse|RedirectResponse
    {
        if (filled($request->input('website'))) {
            return $request->expectsJson()
                ? response()->json(['status' => 'ok'], 201)
                : back();
        }

        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:100'],
            'attendance' => ['required', 'in:hadir,tidak_hadir,ragu'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:'.config('packages.guests_per_response')],
            'message' => ['required', 'string', 'max:500'],
        ], [
            'guest_name.required' => 'Mohon tuliskan nama Anda.',
            'message.required' => 'Mohon tuliskan ucapan & doa untuk mempelai.',
        ]);

        $isDuplicate = RsvpWish::where('theme_id', $theme->id)
            ->whereNull('invitation_id')
            ->where('guest_name', $validated['guest_name'])
            ->where('message', $validated['message'])
            ->where('created_at', '>=', now()->subMinutes(5))
            ->exists();

        if ($isDuplicate) {
            $msg = 'Ucapan serupa baru saja dikirim.';

            return $request->expectsJson()
                ? response()->json(['message' => $msg], 422)
                : back()->withErrors(['message' => $msg]);
        }

        $wish = RsvpWish::create([
            'theme_id' => $theme->id,
            'invitation_id' => null,
            'guest_name' => $validated['guest_name'],
            'attendance' => $validated['attendance'],
            'guest_count' => $validated['guest_count'],
            'message' => $validated['message'],
            'is_approved' => true,
            'ip_hash' => hash('sha256', (string) $request->ip().config('app.key')),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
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
                    'total' => $theme->rsvpWishes()->whereNull('invitation_id')->count(),
                    'hadir' => $theme->rsvpWishes()->whereNull('invitation_id')->where('attendance', 'hadir')->count(),
                    'tidak_hadir' => $theme->rsvpWishes()->whereNull('invitation_id')->where('attendance', 'tidak_hadir')->count(),
                    'ragu' => $theme->rsvpWishes()->whereNull('invitation_id')->where('attendance', 'ragu')->count(),
                ],
            ], 201);
        }

        return back()->with('rsvp_success', 'Terima kasih! Ucapan dan konfirmasi kehadiran Anda telah tersimpan.');
    }
}
