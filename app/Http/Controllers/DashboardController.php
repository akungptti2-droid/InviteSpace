<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Invitation;
use App\Models\InvitationGallery;
use App\Models\Order;
use App\Models\Package;
use App\Models\RsvpWish;
use App\Models\Theme;
use App\Services\WebpImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isClient()) {
            $myOrders = Order::with(['theme', 'package', 'invitation.galleries', 'invitation.rsvpWishes'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();

            $myInvitations = Invitation::with(['theme', 'order.package', 'galleries', 'rsvpWishes'])
                ->whereHas('order', fn ($q) => $q->where('user_id', $user->id))
                ->latest()
                ->get();

            return view('dashboard.client', compact('user', 'myOrders', 'myInvitations'));
        }

        $stats = [
            'themes' => Theme::count(),
            'active_themes' => Theme::active()->count(),
            'orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'invitations' => Invitation::count(),
            'active_invitations' => Invitation::live()->count(),
            'rsvps' => RsvpWish::count(),
            'total_views' => Theme::sum('views_count') + Invitation::sum('views_count'),
        ];

        $orders = Order::with(['theme', 'package', 'invitation'])->latest()->take(20)->get();
        $invitations = Invitation::with(['theme', 'order.package', 'galleries'])->withCount('rsvpWishes')->latest()->get();
        $themes = Theme::with(['category', 'package'])->latest()->get();
        $categories = Category::orderBy('sort_order')->get();
        $packages = Package::orderBy('sort_order')->get();
        $recentWishes = RsvpWish::with(['invitation', 'theme'])->latest()->take(20)->get();
        $musicCatalog = Theme::musicCatalog();

        return view('dashboard.index', compact(
            'stats',
            'orders',
            'invitations',
            'themes',
            'categories',
            'packages',
            'recentWishes',
            'musicCatalog'
        ));
    }

    public function storeTheme(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
            'package_id' => ['required', 'exists:packages,id'],
            'artwork_style' => ['required', 'string', 'max:50'],
            'badge' => ['nullable', 'string', 'max:30'],
            'couple_names' => ['required', 'string', 'max:100'],
            'event_date' => ['required', 'string', 'max:80'],
            'event_venue' => ['required', 'string', 'max:150'],
            'bg_color' => ['required', 'string', 'max:20'],
            'accent_color' => ['required', 'string', 'max:20'],
            'text_color' => ['required', 'string', 'max:20'],
            'description' => ['required', 'string', 'max:500'],
            'is_dark' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($validated['name']);
        $baseSlug = $slug;
        $counter = 1;
        while (Theme::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $code = 'IS-NEW-' . str_pad((string) (Theme::count() + 1), 2, '0', STR_PAD_LEFT);
        while (Theme::where('code', $code)->exists()) {
            $code = 'IS-NEW-' . strtoupper(Str::random(3));
        }

        $isDark = (bool) ($validated['is_dark'] ?? false);

        Theme::create([
            'category_id' => $validated['category_id'],
            'package_id' => $validated['package_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'code' => $code,
            'badge' => $validated['badge'] ?: 'Terbaru',
            'artwork_style' => $validated['artwork_style'],
            'thumbnail_image' => match ($validated['artwork_style']) {
                'photo-ivory' => '/images/real/couple-bouquet.jpg',
                'photo-islamic' => '/images/real/traditional-wedding.jpg',
                'photo-terracotta' => '/images/real/couple-garden.jpg',
                'floral-watercolor' => '/images/real/floral-peonies.jpg',
                'luxury-emerald' => '/images/real/luxury-ballroom.jpg',
                'adat-joglo' => '/images/real/indo-bride-headpiece.jpg',
                '3d-glasshouse' => '/images/real/indo-bride-white.jpg',
                'dark-midnight' => '/images/real/couple-classic.jpg',
                'french-toile' => '/images/real/couple-outdoor.jpg',
                'vintage-parchment' => '/images/real/reception-hall.jpg',
                default => '/images/real/couple-bouquet.jpg',
            },
            'bg_color' => $validated['bg_color'],
            'surface_color' => $isDark ? '#1E2028' : '#FFFFFF',
            'accent_color' => $validated['accent_color'],
            'text_color' => $validated['text_color'],
            'color_palette' => [$validated['bg_color'], $validated['accent_color'], $validated['text_color']],
            'font_display' => 'Cormorant Garamond',
            'couple_names' => $validated['couple_names'],
            'event_date' => $validated['event_date'],
            'event_venue' => $validated['event_venue'],
            'description' => $validated['description'],
            'features' => ['Nama Tamu Custom', 'Countdown WIB/WITA/WIT', 'Google Maps', 'QR Code SVG'],
            'is_dark' => $isDark,
            'is_featured' => false,
            'is_new' => true,
            'is_active' => true,
            'music_preset' => 'akad-payung-teduh',
        ]);

        return back()->with('dashboard_success', 'Tema baru "' . $validated['name'] . '" berhasil ditambahkan ke katalog InviteSpace!');
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,diproses,selesai'],
            'payment_status' => ['nullable', 'in:unpaid,paid'],
        ]);

        $order->update(array_filter($validated, fn ($v) => $v !== null));

        return back()->with('dashboard_success', "Status pesanan {$order->order_code} diperbarui menjadi {$validated['status']}.");
    }

    public function toggleThemeStatus(Theme $theme): RedirectResponse
    {
        $theme->update(['is_active' => ! $theme->is_active]);

        $label = $theme->is_active ? 'diaktifkan' : 'disembunyikan dari katalog';

        return back()->with('dashboard_success', "Tema {$theme->name} berhasil {$label}.");
    }

    public function storeInvitation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['nullable', 'exists:orders,id'],
            'theme_id' => ['required', 'exists:themes,id'],
            'slug' => ['required', 'string', 'max:80', 'regex:/^[a-z0-9-]+$/', 'unique:invitations,slug'],
            'groom_name' => ['required', 'string', 'max:60'],
            'groom_full_name' => ['nullable', 'string', 'max:120'],
            'groom_parents' => ['nullable', 'string', 'max:200'],
            'bride_name' => ['required', 'string', 'max:60'],
            'bride_full_name' => ['nullable', 'string', 'max:120'],
            'bride_parents' => ['nullable', 'string', 'max:200'],
            'akad_at' => ['required', 'date'],
            'reception_at' => ['nullable', 'date'],
            'timezone' => ['required', 'in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura'],
            'venue_akad' => ['required', 'string', 'max:150'],
            'address_akad' => ['nullable', 'string', 'max:255'],
            'maps_akad' => ['nullable', 'url', 'max:400'],
            'venue_reception' => ['nullable', 'string', 'max:150'],
            'address_reception' => ['nullable', 'string', 'max:255'],
            'maps_reception' => ['nullable', 'url', 'max:400'],
            'music_preset' => ['nullable', 'string', 'max:60'],
            'allow_youtube_music' => ['nullable', 'boolean'],
            'moderate_wishes' => ['nullable', 'boolean'],
            'status' => ['required', 'in:draft,active,expired'],
        ]);

        $reserved = config('invitespace.reserved_slugs', []);
        if (in_array(strtolower($validated['slug']), $reserved, true)) {
            return back()->withErrors(['slug' => 'Slug tersebut tidak dapat digunakan karena dipesan oleh sistem.'])->withInput();
        }

        $order = ! empty($validated['order_id']) ? Order::with('package')->find($validated['order_id']) : null;
        $theme = Theme::with('package')->findOrFail($validated['theme_id']);
        $package = $order?->package ?? $theme->package;

        $locations = [
            [
                'label' => 'Akad Nikah',
                'venue' => $validated['venue_akad'],
                'address' => $validated['address_akad'] ?? $validated['venue_akad'],
                'maps_url' => $validated['maps_akad'] ?? ('https://maps.google.com/?q=' . urlencode($validated['venue_akad'])),
                'time_range' => null,
            ],
        ];

        $maxLocations = $package?->location_limit ?? 1;
        if ($maxLocations >= 2 && ! empty($validated['venue_reception'])) {
            $locations[] = [
                'label' => 'Resepsi Pernikahan',
                'venue' => $validated['venue_reception'],
                'address' => $validated['address_reception'] ?? $validated['venue_reception'],
                'maps_url' => $validated['maps_reception'] ?? ('https://maps.google.com/?q=' . urlencode($validated['venue_reception'])),
                'time_range' => null,
            ];
        }

        $activeDays = $package?->active_days ?? 90;
        $isPublishing = $validated['status'] === 'active';

        $invitation = Invitation::create([
            'order_id' => $order?->id,
            'theme_id' => $theme->id,
            'slug' => strtolower($validated['slug']),
            'groom_name' => $validated['groom_name'],
            'groom_full_name' => $validated['groom_full_name'] ?? $validated['groom_name'],
            'groom_parents' => $validated['groom_parents'] ?? null,
            'bride_name' => $validated['bride_name'],
            'bride_full_name' => $validated['bride_full_name'] ?? $validated['bride_name'],
            'bride_parents' => $validated['bride_parents'] ?? null,
            'akad_at' => $validated['akad_at'],
            'reception_at' => $validated['reception_at'] ?? $validated['akad_at'],
            'timezone' => $validated['timezone'],
            'locations_json' => $locations,
            'music_preset' => $validated['music_preset'] ?: 'canon-in-d',
            'allow_youtube_music' => (bool) ($validated['allow_youtube_music'] ?? false),
            'moderate_wishes' => (bool) ($validated['moderate_wishes'] ?? false),
            'status' => $validated['status'],
            'published_at' => $isPublishing ? now() : null,
            'active_until' => $isPublishing ? now()->addDays($activeDays) : null,
        ]);

        if ($order && $isPublishing) {
            $order->update(['status' => 'selesai']);
        }

        return back()->with('dashboard_success', 'Undangan klien "/u/' . $invitation->slug . '" berhasil dibuat!');
    }

    public function uploadGallery(Request $request, Invitation $invitation, WebpImageService $webpService): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:120'],
        ], [
            'photo.mimes' => 'Format foto wajib JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $package = $invitation->effectivePackage();
        $photoLimit = $package?->photo_limit ?? 6;
        $currentCount = $invitation->galleries()->count();

        if ($currentCount >= $photoLimit) {
            return back()->withErrors([
                'photo' => "Kuota foto paket {$package?->name} penuh (maksimal {$photoLimit} foto).",
            ]);
        }

        try {
            $webpPath = $webpService->storeAsWebp($request->file('photo'), 'galleries/' . $invitation->id);
        } catch (RuntimeException $e) {
            return back()->withErrors(['photo' => $e->getMessage()]);
        }

        $invitation->galleries()->create([
            'file_path_webp' => $webpPath,
            'caption' => $request->input('caption') ?: 'Momen Bahagia ' . $invitation->couple_names,
            'sort_order' => $currentCount + 1,
        ]);

        return back()->with('dashboard_success', 'Foto berhasil dikonversi ke WebP dan ditambahkan ke galeri ' . $invitation->couple_names . '.');
    }

    public function deleteGalleryPhoto(InvitationGallery $gallery): RedirectResponse
    {
        if ($gallery->file_path_webp && ! str_starts_with($gallery->file_path_webp, '/')) {
            Storage::disk('public')->delete($gallery->file_path_webp);
        }
        $gallery->delete();

        return back()->with('dashboard_success', 'Foto galeri berhasil dihapus.');
    }

    public function toggleWishApproval(Request $request, RsvpWish $wish): RedirectResponse
    {
        $user = $request->user();
        $ownsWish = $wish->invitation && $wish->invitation->order && $wish->invitation->order->user_id === $user->id;
        abort_unless($user->isAdmin() || $ownsWish, 403);

        $wish->update(['is_approved' => ! $wish->is_approved]);

        $label = $wish->is_approved ? 'ditampilkan kembali' : 'disembunyikan';

        return back()->with('dashboard_success', "Ucapan dari {$wish->guest_name} berhasil {$label}.");
    }

    public function deleteWish(Request $request, RsvpWish $wish): RedirectResponse
    {
        $user = $request->user();
        $ownsWish = $wish->invitation && $wish->invitation->order && $wish->invitation->order->user_id === $user->id;
        abort_unless($user->isAdmin() || $ownsWish, 403);

        $wish->delete();

        return back()->with('dashboard_success', 'Ucapan berhasil dihapus.');
    }
}
