@extends('layouts.app')

@section('title', $theme->name . ' — Detail Desain InviteSpace')

@section('content')
    <section class="py-10 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav class="text-xs text-muted flex flex-wrap items-center gap-2 mb-8">
                <a href="{{ route('home') }}" class="hover:text-ink transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('catalog.index') }}" class="hover:text-ink transition">Katalog Desain</a>
                <span>/</span>
                <a href="{{ route('catalog.index', ['category' => $theme->category->slug]) }}" class="hover:text-ink transition">{{ $theme->category->name }}</a>
                <span>/</span>
                <span class="text-ink font-semibold">{{ $theme->name }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                {{-- Left Column: Interactive Device Preview Showcase --}}
                <div class="lg:col-span-5 space-y-5">
                    <div class="bg-linen/80 rounded-[36px] p-6 sm:p-8 border border-sand flex flex-col items-center">
                        {{-- Mode Switcher --}}
                        <div class="inline-flex rounded-full bg-white border border-sand p-1 mb-6 text-xs font-semibold">
                            <button type="button" id="btnPreviewMobile" onclick="setPreviewMode('mobile')"
                                    class="px-4 py-1.5 rounded-full bg-forest text-ivory transition cursor-pointer">
                                Tampilan ponsel
                            </button>
                            <button type="button" id="btnPreviewCard" onclick="setPreviewMode('card')"
                                    class="px-4 py-1.5 rounded-full text-muted hover:text-ink transition cursor-pointer">
                                Kartu Penuh
                            </button>
                        </div>

                        {{-- Device Mockup Container --}}
                        <div id="previewFrame" class="w-[270px] sm:w-[300px] rounded-[42px] bg-ink p-2.5 phone-shadow transition-all duration-300">
                            <div class="relative aspect-[9/16] rounded-[34px] overflow-hidden">
                                <x-theme-artwork :theme="$theme" />
                                @if ($plan['decorations'] && ($theme->identity()['cover_ornaments'] ?? true))
                                    <x-wedding-ornaments :plan="$plan" :theme="$theme" />
                                @endif
                            </div>
                        </div>

                        {{-- Quick Preview Actions --}}
                        <div class="mt-6 w-full flex flex-wrap items-center justify-center gap-3">
                            <a href="{{ route('demo.show', $theme) }}"
                               class="flex-1 min-w-[180px] py-3 px-5 rounded-full bg-forest hover:bg-ink text-ivory text-xs font-bold text-center shadow-md transition flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                                </svg>
                                <span>Buka pratinjau interaktif</span>
                            </a>

                            @php $isLiked = in_array($theme->id, $likedThemeIds); @endphp
                            <button type="button"
                                    onclick="toggleThemeLike(this, '{{ route('themes.like', $theme) }}')"
                                    class="px-4 py-3 rounded-full text-xs font-semibold border transition flex items-center gap-1.5 cursor-pointer {{ $isLiked ? 'text-rose-600 border-rose-200 bg-rose-50' : 'text-muted border-sand bg-white hover:text-rose-600' }}">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                </svg>
                                <span data-like-count>{{ $theme->likes_count }}</span>
                            </button>
                        </div>
                    </div>

                    <x-package-locks :plan="$plan" />
                    @if ($plan['personal'])
                    <div class="bg-white rounded-3xl p-6 border border-sand">
                        <h3 class="text-sm font-bold text-ink flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-gold"></span>
                            Uji Coba Nama Tamu Kustom
                        </h3>
                        <p class="text-xs text-muted mt-1">
                            Ketik nama tamu untuk melihat bagaimana undangan ini menyapa tamu Anda secara personal di halaman sampul.
                        </p>
                        <div class="mt-3 flex gap-2">
                            <input type="text" id="guestTesterInput" value="Bpk. Hendra Wijaya & Ibu"
                                   class="flex-1 px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/70 text-xs text-ink focus:outline-none focus:border-gold focus:bg-white">
                            <button type="button" onclick="openGuestDemo()"
                                    class="px-4 py-2.5 rounded-xl bg-ink hover:bg-forest text-ivory text-xs font-semibold shrink-0 transition cursor-pointer">
                                Coba tautan →
                            </button>
                        </div>
                        <div class="mt-2.5 flex items-center justify-between gap-2 bg-linen/70 rounded-xl px-3 py-2 text-[11px] text-muted">
                            <code id="generatedGuestUrl" class="truncate">{{ route('demo.show', $theme) }}?to=Bpk.+Hendra+Wijaya+%26+Ibu</code>
                            <button type="button" onclick="copyGuestUrl(this)" class="text-gold-dark font-semibold shrink-0 hover:underline cursor-pointer">Salin</button>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Right Column: Details, Specs & Direct Order Form --}}
                <div class="lg:col-span-7 space-y-6">
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-sand">
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-forest text-ivory">
                                Kelas {{ $plan['name'] }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-linen text-gold-dark">
                                {{ $theme->category->name }}
                            </span>
                            @unless ($theme->allowsTier($viewerTier))
                                <span class="text-xs text-gold-dark font-semibold">🔒 Tersedia di paket {{ $plan['name'] }}</span>
                            @endunless
                            @if ($theme->badge && !in_array($theme->badge, ['Eksklusif', 'Exclusive', 'Premium', 'Basic']))
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gold/15 text-gold-dark">
                                    {{ $theme->badge }}
                                </span>
                            @endif
                            <span class="text-xs text-muted font-mono ml-auto">{{ $theme->code }} • {{ number_format($theme->views_count) }} dilihat</span>
                        </div>

                        <h1 class="font-editorial text-4xl sm:text-5xl font-semibold text-ink leading-tight">
                            {{ $theme->name }}
                        </h1>

                        <p class="text-sm sm:text-base text-muted mt-3 leading-relaxed">
                            {{ $theme->description }}
                        </p>

                        {{-- Price & Color Palette & Typography Row --}}
                        <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 rounded-2xl bg-ivory/80 border border-sand/80">
                            <div>
                                <p class="text-[11px] uppercase tracking-wider text-muted font-semibold">Harga Paket</p>
                                <p class="text-2xl font-bold text-ink mt-1">{{ \App\Models\Package::priceLabel($plan['price']) }}</p>
                                <p class="text-xs text-muted">{{ $plan['months'] }} bulan sejak terbit</p>
                            </div>
                            <div>
                                <p class="text-[11px] uppercase tracking-wider text-muted font-semibold">Palet Warna</p>
                                <div class="flex items-center gap-2 mt-2">
                                    @foreach (($theme->color_palette ?? []) as $hex)
                                        <div class="flex flex-col items-center">
                                            <span class="w-6 h-6 rounded-full border border-black/15 shadow-2xs" style="background-color: {{ $hex }};" title="{{ $hex }}"></span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div>
                                <p class="text-[11px] uppercase tracking-wider text-muted font-semibold">Tipografi &amp; Nuansa</p>
                                <p class="text-sm font-semibold text-ink mt-1.5">{{ $theme->font_display }}</p>
                                <p class="text-xs text-muted">{{ $theme->is_dark ? 'Mode Gelap Elegan' : 'Mode Terang Bersih' }}</p>
                            </div>
                        </div>

                        @if ($plan['music'])
                        @php
                            $music = $theme->music_profile;
                            $musicGroups = collect($musicCatalog)->groupBy('group', true);
                        @endphp
                        <div class="mt-4 p-4 rounded-2xl bg-linen/70 border border-sand space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div id="detailMusicDisc" class="w-10 h-10 rounded-full bg-forest text-gold flex items-center justify-center text-sm shadow-xs shrink-0">
                                        ♫
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] uppercase tracking-wider font-bold text-gold-dark">Lagu Latar Indonesia Bawaan Tema</p>
                                        <p id="detailMusicTitle" class="text-sm font-bold text-ink truncate">{{ $music['title'] }} — {{ $music['artist'] }}</p>
                                        <p id="detailMusicSubtitle" class="text-xs text-muted truncate">{{ $music['subtitle'] }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" id="detailMusicBtn" onclick="toggleDetailMusicPreview()"
                                            class="px-4 py-2 rounded-full bg-forest hover:bg-ink text-ivory text-xs font-semibold transition cursor-pointer">
                                        ▶ Putar Lagu
                                    </button>
                                    <button type="button" id="detailDrawerBtn" onclick="toggleDetailDrawer()"
                                            class="px-3 py-2 rounded-full bg-white hover:bg-ivory border border-sand text-xs font-semibold text-ink transition cursor-pointer">
                                        Player
                                    </button>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 pt-2 border-t border-sand/70">
                                <label for="detailMusicSelect" class="text-[11px] font-semibold text-muted shrink-0">Coba Lagu Indo Lainnya:</label>
                                <select id="detailMusicSelect"
                                        onchange="changeDetailMusicTrack(this.value)"
                                        class="flex-1 px-3 py-2 rounded-xl border border-sand bg-white text-xs font-medium text-ink focus:outline-none focus:border-gold cursor-pointer">
                                    @foreach ($musicGroups as $groupLabel => $tracks)
                                        <optgroup label="{{ $groupLabel }}">
                                            @foreach ($tracks as $presetKey => $track)
                                                <option value="{{ $presetKey }}" {{ $music['preset'] === $presetKey ? 'selected' : '' }}>
                                                    ♫ {{ $track['title'] }} — {{ $track['artist'] }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        @endif
                        {{-- Included Features --}}
                        <div class="mt-6">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-ink mb-3">Fitur pada paket minimum {{ $plan['name'] }}</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach ([...config('packages.included'), ...array_filter(config('packages.features'), fn ($key) => $plan[$key], ARRAY_FILTER_USE_KEY), 'Galeri hingga '.$plan['photos'].' foto', $plan['guests'] === null ? 'RSVP tanpa batas' : 'RSVP hingga '.$plan['guests'].' tamu'] as $feat)
                                    <div class="flex items-center gap-2.5 text-sm text-ink/85">
                                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                            </svg>
                                        </span>
                                        <span>{{ $feat }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Direct Order Form for This Theme --}}
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-sand shadow-xs">
                        <div class="flex items-center justify-between gap-4 mb-5">
                            <div>
                                <h2 class="font-editorial text-3xl font-semibold text-ink">Pesan Desain {{ $theme->name }}</h2>
                                <p class="text-xs text-muted mt-1">Isi data singkat berikut untuk memesan tema ini secara langsung.</p>
                            </div>
                            <span class="hidden sm:inline-flex px-3 py-1 rounded-full bg-linen text-xs font-semibold text-forest">
                                Aktif Cepat
                            </span>
                        </div>

                        <form action="{{ route('orders.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="theme_id" value="{{ $theme->id }}">
                            <input type="hidden" name="order_type" value="template">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-ink mb-1.5">Nama Pemesan *</label>
                                    <input type="text" name="customer_name" required value="{{ old('customer_name') }}" placeholder="Nama lengkap Anda"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-ink mb-1.5">Nomor WhatsApp *</label>
                                    <input type="text" name="whatsapp" required value="{{ old('whatsapp') }}" placeholder="0812xxxxxxxx"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-ink mb-1.5">Nama Kedua Mempelai *</label>
                                    <input type="text" name="couple_names" required value="{{ old('couple_names') }}" placeholder="Contoh: Raka & Kirana"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-ink mb-1.5">Tanggal Acara</label>
                                    <input type="date" name="event_date" value="{{ old('event_date') }}"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-ink mb-1.5">Pilih Paket</label>
                                    <select name="package_id" class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white">
                                        @foreach ($packages as $pkg)
                                            <option value="{{ $pkg->id }}" {{ $pkg->slug === $theme->minimumTier() ? 'selected' : '' }}>
                                                {{ $pkg->name }} — {{ $pkg->formatted_price }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-ink mb-1.5">Email (Opsional)</label>
                                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white">
                                </div>
                            </div>

                            <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                            <div>
                                <label class="block text-xs font-semibold text-ink mb-1.5">Kode Referral Mitra (Opsional)</label>
                                <input type="text" name="referral_code" value="{{ old('referral_code') }}" placeholder="Contoh: MUA-TEGAL01"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm uppercase focus:outline-none focus:border-gold focus:bg-white">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-ink mb-1.5">Catatan Tambahan (Musik, Amplop Digital, dll.)</label>
                                <textarea name="notes" rows="2" placeholder="Tulis permintaan khusus jika ada..."
                                          class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white">{{ old('notes') }}</textarea>
                            </div>

                            <button type="submit"
                                    class="w-full py-3.5 rounded-xl bg-forest hover:bg-ink text-ivory font-semibold text-sm shadow-md transition cursor-pointer">
                                Konfirmasi Pemesanan Tema Ini
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Related Designs --}}
            @if ($relatedThemes->isNotEmpty())
                <div class="mt-20 pt-14 border-t border-sand">
                    <div class="flex items-end justify-between gap-4 mb-8">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-gold-dark">Rekomendasi Serupa</span>
                            <h2 class="font-editorial text-3xl sm:text-4xl font-semibold text-ink mt-1">Desain Lain yang Mungkin Anda Suka</h2>
                        </div>
                        <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-forest hover:text-gold-dark">Lihat Semua →</a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($relatedThemes as $related)
                            <x-theme-card :viewer-tier="$viewerTier" :theme="$related" :liked="in_array($related->id, $likedThemeIds)" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    @if ($plan['music'])
    {{-- Floating Mini Indonesian Song Player Drawer (always mounted with real dimensions for YouTube IFrame API) --}}
    <div id="detailMusicDrawer"
         class="fixed bottom-5 right-5 z-40 w-72 sm:w-80 rounded-3xl bg-ink/95 backdrop-blur-md text-ivory border border-white/15 shadow-2xl p-3.5 transition-all duration-300 opacity-0 pointer-events-none translate-y-3">
        <div class="flex items-center justify-between gap-2 mb-2.5">
            <div class="min-w-0">
                <p class="text-[9px] uppercase tracking-widest text-gold font-bold">Pratinjau Lagu Indonesia</p>
                <p id="detailDrawerTitle" class="text-xs font-bold text-white truncate">{{ $music['title'] }} — {{ $music['artist'] }}</p>
            </div>
            <button type="button" onclick="toggleDetailDrawer(false)"
                    title="Sembunyikan (Lagu tetap berjalan)"
                    class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 text-ivory/80 hover:text-white flex items-center justify-center text-xs shrink-0 cursor-pointer">
                ✕
            </button>
        </div>

        <div class="relative w-full aspect-video rounded-2xl overflow-hidden bg-black border border-white/10">
            <div id="ytDetailMount" class="w-full h-full"></div>
            <div id="detailOfflineOverlay" class="hidden absolute inset-0 bg-ink/90 flex-col items-center justify-center text-center p-3">
                <span class="text-2xl text-gold">♫</span>
                <p class="text-xs font-semibold text-white mt-1">Musik latar</p>
            </div>
        </div>

        <div class="mt-2.5 flex items-center justify-between gap-2">
            <div class="flex items-center gap-1.5">
                <button type="button" onclick="detailPlayer.prevTrack()" title="Lagu Sebelumnya"
                        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-ivory text-xs flex items-center justify-center cursor-pointer transition">
                    ⏮
                </button>
                <button type="button" id="detailDrawerPlayBtn" onclick="toggleDetailMusicPreview()"
                        class="px-3.5 h-8 rounded-full bg-gold hover:bg-white text-ink font-bold text-[11px] flex items-center justify-center cursor-pointer transition">
                    ▶ Putar
                </button>
                <button type="button" onclick="detailPlayer.nextTrack()" title="Lagu Berikutnya"
                        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-ivory text-xs flex items-center justify-center cursor-pointer transition">
                    ⏭
                </button>
            </div>
            <label class="flex items-center gap-1.5 text-[10px] text-ivory/75">
                <span>🔊</span>
                <input type="range" min="0" max="100" value="80"
                       oninput="detailPlayer.setVolume(this.value)"
                       aria-label="Volume Lagu"
                       class="w-16 accent-gold cursor-pointer">
            </label>
        </div>
    </div>
    @endif
@endsection

@push('scripts')
@if ($plan['music'])
<script src="/js/wedding-music.js?v={{ filemtime(public_path('js/wedding-music.js')) }}"></script>
<script>
    const detailMusicCatalog = @json($musicCatalog);
    const detailPlayer = window.InviteSpaceMusic.createPlayer(@json($theme->music_profile['preset']), {
        tracks: detailMusicCatalog,
        mountElementId: 'ytDetailMount'
    });

    let detailDrawerOpen = false;
    function toggleDetailDrawer(forceState) {
        const drawer = document.getElementById('detailMusicDrawer');
        detailDrawerOpen = typeof forceState === 'boolean' ? forceState : !detailDrawerOpen;
        if (drawer) {
            drawer.classList.toggle('opacity-0', !detailDrawerOpen);
            drawer.classList.toggle('pointer-events-none', !detailDrawerOpen);
            drawer.classList.toggle('translate-y-3', !detailDrawerOpen);
            drawer.classList.toggle('opacity-100', detailDrawerOpen);
            drawer.classList.toggle('pointer-events-auto', detailDrawerOpen);
            drawer.classList.toggle('translate-y-0', detailDrawerOpen);
        }
    }

    detailPlayer.onStateChange(({ isPlaying, isLoading, preset, title, artist, subtitle, type }) => {
        const btn = document.getElementById('detailMusicBtn');
        const drawerPlayBtn = document.getElementById('detailDrawerPlayBtn');
        const disc = document.getElementById('detailMusicDisc');
        const titleEl = document.getElementById('detailMusicTitle');
        const subEl = document.getElementById('detailMusicSubtitle');
        const drawerTitle = document.getElementById('detailDrawerTitle');
        const selectEl = document.getElementById('detailMusicSelect');
        const offlineOverlay = document.getElementById('detailOfflineOverlay');

        const fullTitle = artist ? `${title} — ${artist}` : title;
        if (titleEl) titleEl.textContent = fullTitle;
        if (subEl) subEl.textContent = isLoading ? 'Memuat lagu Indonesia...' : subtitle;
        if (drawerTitle) drawerTitle.textContent = fullTitle;
        if (selectEl && selectEl.value !== preset) selectEl.value = preset;

        if (btn) {
            btn.textContent = isLoading ? 'Memuat...' : (isPlaying ? '❚❚ Jeda Lagu' : '▶ Putar Lagu');
        }
        if (drawerPlayBtn) {
            drawerPlayBtn.textContent = isLoading ? 'Memuat...' : (isPlaying ? '❚❚ Jeda' : '▶ Putar');
        }
        if (offlineOverlay) {
            const isOfflineMode = type !== 'youtube';
            offlineOverlay.classList.toggle('hidden', !isOfflineMode);
            offlineOverlay.classList.toggle('flex', isOfflineMode);
        }
        if (disc) {
            disc.classList.toggle('animate-spin', isPlaying);
            disc.style.animationDuration = '5s';
        }
    });

    function toggleDetailMusicPreview() {
        const wasStopped = !detailPlayer.isPlaying && !detailPlayer.isLoading;
        detailPlayer.toggle();
        if (wasStopped) {
            toggleDetailDrawer(true);
        }
    }

    function changeDetailMusicTrack(preset) {
        detailPlayer.setPreset(preset, true);
        toggleDetailDrawer(true);
    }

</script>
@endif
<script>
    const baseDemoUrl = @json(route('demo.show', $theme));

    function setPreviewMode(mode) {
        const frame = document.getElementById('previewFrame');
        const btnMobile = document.getElementById('btnPreviewMobile');
        const btnCard = document.getElementById('btnPreviewCard');

        if (mode === 'card') {
            frame.classList.remove('w-[270px]', 'sm:w-[300px]', 'rounded-[42px]', 'bg-ink', 'p-2.5');
            frame.classList.add('w-full', 'max-w-[380px]', 'rounded-3xl', 'bg-white', 'p-1.5');
            btnCard.classList.add('bg-forest', 'text-ivory');
            btnCard.classList.remove('text-muted');
            btnMobile.classList.remove('bg-forest', 'text-ivory');
            btnMobile.classList.add('text-muted');
        } else {
            frame.classList.add('w-[270px]', 'sm:w-[300px]', 'rounded-[42px]', 'bg-ink', 'p-2.5');
            frame.classList.remove('w-full', 'max-w-[380px]', 'rounded-3xl', 'bg-white', 'p-1.5');
            btnMobile.classList.add('bg-forest', 'text-ivory');
            btnMobile.classList.remove('text-muted');
            btnCard.classList.remove('bg-forest', 'text-ivory');
            btnCard.classList.add('text-muted');
        }
    }

    @if ($plan['personal'])
    const guestInput = document.getElementById('guestTesterInput');
    const urlPreview = document.getElementById('generatedGuestUrl');

    function buildGuestUrl() {
        const name = (guestInput?.value || '').trim();
        if (!name) return baseDemoUrl;
        return `${baseDemoUrl}?to=${encodeURIComponent(name)}`;
    }

    guestInput?.addEventListener('input', () => {
        if (urlPreview) urlPreview.textContent = buildGuestUrl();
    });

    function openGuestDemo() {
        window.location.href = buildGuestUrl();
    }

    function copyGuestUrl(btn) {
        navigator.clipboard.writeText(buildGuestUrl()).then(() => {
            const orig = btn.textContent;
            btn.textContent = 'Tersalin!';
            setTimeout(() => btn.textContent = orig, 1800);
        });
    }
    @endif
</script>
@endpush
