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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class DashboardController extends Controller
{
    public function __construct(private readonly WebpImageService $webpService) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $themes = Theme::with(['category', 'package'])->latest()->get();
        $packages = Package::whereIn('slug', array_keys(Package::tiers()))->orderBy('sort_order')->get();
        $musicCatalog = Theme::musicCatalog();

        if ($user->isClient()) {
            $myOrders = Order::with(['theme', 'package', 'invitation.galleries', 'invitation.rsvpWishes'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();

            $myInvitations = Invitation::with(['package', 'theme.package', 'order.package', 'galleries', 'rsvpWishes'])
                ->whereHas('order', fn ($q) => $q->where('user_id', $user->id))
                ->latest()
                ->get();

            return view('dashboard.client', compact('user', 'myOrders', 'myInvitations', 'themes', 'packages', 'musicCatalog'));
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

        $orders = Order::with(['theme', 'package'])->latest()->take(20)->get();
        $availableOrders = Order::with('package')->doesntHave('invitation')->whereNotNull('package_id')->latest()->get();
        $invitations = Invitation::with(['package', 'theme.package', 'order.package', 'galleries'])->withCount('rsvpWishes')->latest()->get();
        $categories = Category::orderBy('sort_order')->get();

        $recentWishes = RsvpWish::with(['invitation', 'theme'])->latest()->take(20)->get();
        $supportsWebp = $this->webpService->supportsWebp();

        return view('dashboard.index', compact(
            'supportsWebp',
            'stats',
            'orders',
            'availableOrders',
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
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'package_id' => ['required', 'integer', 'exists:packages,id'],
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
            $slug = $baseSlug.'-'.$counter++;
        }

        $code = 'IS-NEW-'.str_pad((string) (Theme::count() + 1), 2, '0', STR_PAD_LEFT);
        while (Theme::where('code', $code)->exists()) {
            $code = 'IS-NEW-'.strtoupper(Str::random(3));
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

        return back()->with('dashboard_success', 'Tema baru "'.$validated['name'].'" berhasil ditambahkan ke katalog InviteSpace!');
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,diproses,selesai'],
            'payment_status' => ['nullable', 'in:unpaid,paid'],
        ]);

        $this->rejectUnexpectedFields($request, ['status', 'payment_status']);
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
        return DB::transaction(fn (): RedirectResponse => $this->createInvitation($request));
    }

    private function createInvitation(Request $request): RedirectResponse
    {
        $rules = [
            'order_id' => ['nullable', 'integer', 'exists:orders,id'],
            'theme_id' => ['required', 'integer', 'exists:themes,id'],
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
            'moderate_wishes' => ['nullable', 'boolean'],
            'status' => ['required', 'in:draft,active'],
        ];
        $validated = $request->validate($rules, [
            'order_id.*' => 'Silakan pilih pesanan yang tersedia.',
            'theme_id.*' => 'Silakan pilih tema yang tersedia.',
            'slug.*' => 'Gunakan alamat unik dengan huruf kecil, angka atau tanda hubung.',
            'required' => 'Mohon lengkapi semua kolom wajib.',
            'date' => 'Mohon periksa tanggal dan waktu acara.',
            'status.*' => 'Silakan pilih status draf atau aktif.',
        ]);

        $reserved = config('invitespace.reserved_slugs', []);
        if (in_array(strtolower($validated['slug']), $reserved, true)) {
            return back()->withErrors(['slug' => 'Slug tersebut tidak dapat digunakan karena dipesan oleh sistem.'])->withInput();
        }

        $order = ! empty($validated['order_id']) ? Order::with('package')->lockForUpdate()->findOrFail($validated['order_id']) : null;
        if ($order?->invitation()->exists()) {
            throw ValidationException::withMessages(['order_id' => 'Pesanan ini sudah memiliki undangan. Silakan sunting undangan tersebut.']);
        }

        $theme = Theme::with(['package', 'category'])->findOrFail($validated['theme_id']);
        $package = $order ? $order->package : Package::where('slug', $theme->minimumTier())->firstOrFail();
        $this->validateTheme($theme, $package);
        $options = $this->invitationOptions($request, $package->rules(), array_keys($rules));
        $akad = Carbon::parse($validated['akad_at'], $validated['timezone'])->setTimezone(config('app.timezone'));
        $reception = ! empty($validated['reception_at'])
            ? Carbon::parse($validated['reception_at'], $validated['timezone'])->setTimezone(config('app.timezone'))
            : null;

        $locations = [
            [
                'label' => 'Akad Nikah',
                'venue' => $validated['venue_akad'],
                'address' => $validated['address_akad'] ?? $validated['venue_akad'],
                'maps_url' => $validated['maps_akad'] ?? ('https://maps.google.com/?q='.urlencode($validated['venue_akad'])),
                'time_range' => null,
            ],
        ];

        if ($reception || ! empty($validated['venue_reception'])) {
            $validated['venue_reception'] ??= $validated['venue_akad'];
            $locations[] = [
                'label' => 'Resepsi Pernikahan',
                'venue' => $validated['venue_reception'],
                'address' => $validated['address_reception'] ?? $validated['venue_reception'],
                'maps_url' => $validated['maps_reception'] ?? ('https://maps.google.com/?q='.urlencode($validated['venue_reception'])),
                'time_range' => null,
            ];
        }

        $publishedAt = now();
        $isPublishing = $validated['status'] === 'active';

        $invitation = Invitation::create([
            ...$options,
            'package_id' => $package->id,
            'order_id' => $order?->id,
            'theme_id' => $theme->id,
            'slug' => strtolower($validated['slug']),
            'groom_name' => $validated['groom_name'],
            'groom_full_name' => $validated['groom_full_name'] ?? $validated['groom_name'],
            'groom_parents' => $validated['groom_parents'] ?? null,
            'bride_name' => $validated['bride_name'],
            'bride_full_name' => $validated['bride_full_name'] ?? $validated['bride_name'],
            'bride_parents' => $validated['bride_parents'] ?? null,
            'akad_at' => $akad,
            'reception_at' => $reception,
            'timezone' => $validated['timezone'],
            'locations_json' => $locations,
            'moderate_wishes' => (bool) ($validated['moderate_wishes'] ?? false),
            'status' => $validated['status'],
            'published_at' => $isPublishing ? $publishedAt : null,
            'active_until' => $isPublishing ? $package->expiresAt($publishedAt) : null,
        ]);

        if ($order && $isPublishing) {
            $order->update(['status' => 'selesai']);
        }

        return back()->with('dashboard_success', 'Undangan klien "/u/'.$invitation->slug.'" berhasil dibuat!');
    }

    private function validateTheme(Theme $theme, ?Package $package): void
    {
        if (! $theme->is_active || ! $package || ! $theme->allowsTier($package->slug)) {
            throw ValidationException::withMessages(['theme_id' => 'Pilih tema aktif yang sesuai. Tema ini memerlukan paket '.$theme->minimumPlan()['name'].' atau lebih tinggi.']);
        }
    }

    /** @param list<string> $otherFields */
    private function invitationOptions(Request $request, array $plan, array $otherFields, ?Invitation $invitation = null): array
    {
        $presets = [...array_keys(Theme::musicCatalog()), 'none'];
        if ($invitation?->music_path || $request->hasFile('music_file')) {
            $presets[] = 'custom';
        }

        $rules = [
            'cover_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.(config('packages.image_mb') * 1024)],
            'music_preset' => $plan['music'] ? ['nullable', 'string', Rule::in($presets)] : ['prohibited'],
            'music_file' => $plan['music']
                ? ['nullable', 'file', 'extensions:mp3', 'mimetypes:audio/mpeg,audio/mp3', 'max:10240']
                : ['prohibited'],
            'bank' => ['nullable', 'required_with:number,holder', 'string', 'max:60'],
            'number' => ['nullable', 'required_with:bank,holder', 'digits_between:4,40'],
            'holder' => ['nullable', 'required_with:bank,number', 'string', 'max:100'],
            'qris' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.(config('packages.image_mb') * 1024)],
            'remove_qris' => ['nullable', 'boolean'],
        ];
        if (! $plan['gift']) {
            foreach (['bank', 'number', 'holder', 'qris', 'remove_qris'] as $field) {
                $rules[$field] = ['prohibited'];
            }
        }
        $this->rejectUnexpectedFields($request, [...$otherFields, ...array_keys($rules)]);
        $values = $request->validate($rules, [
            'cover_photo.max' => 'Ukuran foto mempelai maksimal '.config('packages.image_mb').' MB.',
            'cover_photo.*' => 'Gunakan foto mempelai berformat JPG, PNG, atau WebP.',
            'music_file.prohibited' => Package::unlockMessage('music'),
            'music_file.max' => 'Ukuran lagu maksimal 10 MB.',
            'music_file.*' => 'Gunakan file audio MP3 yang valid hingga 10 MB.',
            'music_preset.prohibited' => Package::unlockMessage('music'),
            'music_preset.in' => 'Silakan pilih musik dari daftar yang tersedia.',
            'prohibited' => Package::unlockMessage('gift'),
            'required_with' => 'Lengkapi nama bank, nomor rekening dan nama pemilik.',
            'number.digits_between' => 'Nomor rekening harus berisi 4 sampai 40 angka.',
            'qris.prohibited' => Package::unlockMessage('gift'),
            'qris.*' => 'Gunakan gambar QRIS JPG, PNG atau WebP hingga '.config('packages.image_mb').' MB.',
        ]);

        $options = [];
        if (isset($values['cover_photo'])) {
            $options['cover_photo_path'] = $this->storeCoupleCover($values['cover_photo'], $invitation?->cover_photo_path);
        }
        if (array_key_exists('music_preset', $values)) {
            $options['music_preset'] = $values['music_preset'];
        }
        if (isset($values['music_file'])) {
            $path = $values['music_file']->storeAs('invitation-music', Str::uuid().'.mp3', 'public');
            if (! $path) {
                throw ValidationException::withMessages(['music_file' => 'Lagu gagal disimpan. Silakan coba kembali.']);
            }

            DB::afterRollBack(fn () => Storage::disk('public')->delete($path));
            $options['music_path'] = $path;
            $options['music_preset'] = 'custom';
        }
        if (array_key_exists('bank', $values)) {
            $accounts = $invitation?->bank_accounts_json ?? [];
            if (filled($values['bank'])) {
                $accounts[0] = array_intersect_key($values, array_flip(['bank', 'number', 'holder']));
            } else {
                unset($accounts[0]);
            }
            $options['bank_accounts_json'] = array_values($accounts);
        }
        if ($request->hasFile('qris')) {
            $options['qris_path'] = $request->file('qris')->store('qris', 'public');
            if (! $options['qris_path']) {
                throw ValidationException::withMessages(['qris' => 'Gambar QRIS gagal disimpan. Silakan coba kembali.']);
            }
        } elseif ($request->boolean('remove_qris')) {
            $options['qris_path'] = null;
        }

        return $options;
    }

    private function storeCoupleCover(UploadedFile $photo, ?string $oldPath): string
    {
        try {
            $path = $this->webpService->store($photo, 'couple-covers');
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages(['cover_photo' => $exception->getMessage()]);
        }

        DB::afterRollBack(fn () => Storage::disk('public')->delete($path));
        if ($oldPath && dirname($oldPath) === 'couple-covers') {
            DB::afterCommit(fn () => Storage::disk('public')->delete($oldPath));
        }

        return $path;
    }

    private function authorizeEditor(Request $request, Invitation $invitation): void
    {
        abort_unless($request->user()->isAdmin() || $invitation->order?->user_id === $request->user()->id, 403);
    }

    public function updateInvitation(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorizeEditor($request, $invitation);

        return DB::transaction(function () use ($request, $invitation): RedirectResponse {
            $invitation = Invitation::lockForUpdate()->findOrFail($invitation->id);
            $package = $invitation->effectivePackage();
            $plan = $invitation->rules();
            $validated = $request->validate([
                'theme_id' => ['sometimes', 'integer', 'exists:themes,id'],
                'publish' => ['sometimes', 'accepted'],
                'remove_locked' => ['sometimes', 'accepted'],
            ], ['theme_id.*' => 'Silakan pilih tema yang tersedia.']);
            $theme = Theme::with(['category', 'package'])->findOrFail($validated['theme_id'] ?? $invitation->theme_id);
            if (! $invitation->legacy_package || $theme->id !== $invitation->theme_id) {
                $this->validateTheme($theme, $package);
            }

            if ($request->boolean('publish')) {
                abort_unless($request->user()->isAdmin() && $invitation->status === 'draft', 403);
                $this->validateCapacity($invitation, $plan);
                $invitation->published_at = now();
                $invitation->active_until = $package->expiresAt($invitation->published_at);
                $invitation->status = 'active';
                $invitation->order?->update(['status' => 'selesai']);
            }
            $options = $this->invitationOptions($request, $plan, ['theme_id', 'publish', 'remove_locked'], $invitation);
            $oldMusic = $invitation->music_path;
            $oldQris = $invitation->qris_path;
            $invitation->fill($options);
            if ($request->boolean('publish') && $request->boolean('remove_locked')) {
                if (! $plan['music']) {
                    $invitation->music_preset = null;
                    $invitation->music_path = null;
                    $invitation->allow_youtube_music = false;
                }
                if (! $plan['gift']) {
                    $invitation->bank_accounts_json = null;
                    $invitation->qris_path = null;
                }
            }
            if ($request->boolean('publish') && $invitation->hasLockedContent()) {
                throw ValidationException::withMessages(['publish' => 'Draf masih memuat musik atau amplop digital di luar paket. Periksa draf atau naik paket sebelum terbit.']);
            }
            $invitation->package_id = $package->id;
            $invitation->theme_id = $theme->id;
            $invitation->save();
            if ($invitation->wasChanged('theme_id')) {
                $invitation->order?->update(['theme_id' => $theme->id]);
            }

            if ($oldMusic && $oldMusic !== $invitation->music_path && dirname($oldMusic) === 'invitation-music') {
                DB::afterCommit(fn () => Storage::disk('public')->delete($oldMusic));
            }
            if ($oldQris && $oldQris !== $invitation->qris_path) {
                DB::afterCommit(fn () => Storage::disk('public')->delete($oldQris));
            }

            return back()->with('dashboard_success', 'Perubahan undangan berhasil disimpan.');
        });
    }

    private function validateCapacity(Invitation $invitation, array $plan): void
    {
        if ($invitation->galleries()->count() > $plan['photos']) {
            throw ValidationException::withMessages(['photo' => Package::limitMessage($plan, 'photos').' Data tetap tersimpan.']);
        }
        if ($plan['guests'] !== null && $invitation->rsvpWishes()->sum('guest_count') > $plan['guests']) {
            throw ValidationException::withMessages(['guest_count' => Package::limitMessage($plan, 'guests').' Data tetap tersimpan.']);
        }
    }

    public function upgradeInvitation(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->rejectUnexpectedFields($request, ['package_id']);
        $data = $request->validate(['package_id' => ['required', 'integer', 'exists:packages,id']]);

        return DB::transaction(function () use ($data, $invitation): RedirectResponse {
            $invitation = Invitation::lockForUpdate()->findOrFail($invitation->id);
            $current = $invitation->effectivePackage();
            $package = Package::findOrFail($data['package_id']);
            if (Package::rank($package->slug) <= Package::rank($current->slug)) {
                throw ValidationException::withMessages(['package_id' => 'Silakan pilih paket yang lebih tinggi. Paket lebih rendah hanya untuk undangan baru.']);
            }

            $this->validateTheme($invitation->theme, $package);
            $plan = $package->rules();
            $this->validateCapacity($invitation, $plan);
            $invitation->legacy_package = false;
            $invitation->package_id = $package->id;
            if ($invitation->status !== 'draft') {
                $invitation->published_at ??= now();
                $until = $package->expiresAt($invitation->published_at);
                if ($until->isPast()) {
                    throw ValidationException::withMessages(['package_id' => 'Masa aktif paket tujuan juga sudah habis. Silakan perpanjang undangan lebih dahulu.']);
                }
                $invitation->status = 'active';
                if (! $invitation->active_until || $until->greaterThan($invitation->active_until)) {
                    $invitation->active_until = $until;
                }
            }
            $invitation->save();
            $invitation->order?->update(['package_id' => $package->id, 'total_amount' => $package->price]);

            return back()->with('dashboard_success', "Paket {$package->name} aktif. Data undangan tetap tersimpan.");
        });
    }

    public function uploadGallery(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorizeEditor($request, $invitation);
        $this->rejectUnexpectedFields($request, ['photo', 'caption']);
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.(config('packages.image_mb') * 1024)],
            'caption' => ['nullable', 'string', 'max:120'],
        ], [
            'photo.required' => 'Pilih foto yang akan diunggah.',
            'photo.image' => 'Berkas harus berupa foto JPG, PNG atau WebP.',
            'photo.mimes' => 'Format foto wajib JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal '.config('packages.image_mb').' MB.',
        ]);

        return DB::transaction(function () use ($request, $invitation): RedirectResponse {
            $invitation = Invitation::lockForUpdate()->findOrFail($invitation->id);
            $plan = $invitation->rules();
            $currentCount = $invitation->galleries()->count();
            if ($currentCount >= $plan['photos']) {
                throw ValidationException::withMessages(['photo' => Package::limitMessage($plan, 'photos')]);
            }

            try {
                $photoPath = $this->webpService->store($request->file('photo'), 'galleries/'.$invitation->id);
            } catch (RuntimeException $e) {
                return back()->withErrors(['photo' => $e->getMessage()]);
            }

            $invitation->galleries()->create([
                'file_path_webp' => $photoPath,
                'caption' => $request->input('caption') ?: 'Momen Bahagia '.$invitation->couple_names,
                'sort_order' => $invitation->galleries()->max('sort_order') + 1,
            ]);

            return back()->with('dashboard_success', 'Foto berhasil ditambahkan ke galeri '.$invitation->couple_names.'.');
        });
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
