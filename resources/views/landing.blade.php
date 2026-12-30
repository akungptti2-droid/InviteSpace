@extends('layouts.app')

@section('title', 'InviteSpace — Website Undangan Digital Elegan & Katalog Desain')

@section('content')
    {{-- 1. HERO SECTION --}}
    <section class="relative overflow-hidden grain-surface pt-10 pb-20 lg:pt-16 lg:pb-28 border-b border-sand/70">
        {{-- Soft ambient radial glow --}}
        <div class="pointer-events-none absolute -top-24 right-0 w-[520px] h-[520px] rounded-full bg-gold/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-0 w-[420px] h-[420px] rounded-full bg-forest/8 blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                {{-- Left Editorial Copy --}}
                <div class="lg:col-span-6 space-y-7 animate-fade-up">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-sand shadow-2xs text-xs font-medium text-muted">
                        <span class="w-2 h-2 rounded-full bg-gold"></span>
                        <span>{{ config('invitespace.tagline') }}</span>
                    </div>

                    <h1 class="font-editorial text-5xl sm:text-6xl lg:text-[66px] font-semibold text-ink leading-[1.04] tracking-tight">
                        Bagikan Momen Bahagia dalam <span class="italic text-gold-dark font-normal">Satu Tautan</span> Elegan.
                    </h1>

                    <p class="text-base sm:text-lg text-muted leading-relaxed max-w-xl">
                        <strong>InviteSpace</strong> menghadirkan koleksi desain undangan pernikahan digital bergaya editorial—dari Minimalis, Floral, Adat Nusantara, hingga 3D Interaktif. Semua paket dilengkapi RSVP dan buku tamu. Sapaan personal serta amplop digital tersedia sesuai paket.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
                        <a href="{{ route('catalog.index') }}"
                           class="px-7 py-3.5 rounded-full bg-forest hover:bg-ink text-ivory font-semibold text-sm shadow-md hover:shadow-lg transition flex items-center gap-2.5">
                            <span>Jelajahi Katalog Desain</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                        @if ($featuredThemes->isNotEmpty())
                            <a href="{{ route('demo.show', $featuredThemes->first()) }}"
                               class="px-6 py-3.5 rounded-full bg-white hover:bg-linen border border-sand text-ink font-semibold text-sm transition flex items-center gap-2">
                                <svg class="w-4 h-4 text-gold-dark" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z"/>
                                </svg>
                                <span>Coba Live Demo</span>
                            </a>
                        @endif
                    </div>

                    {{-- Trust Metrics Row (Real DB Stats Only — UU ITE & UU 8/1999 Compliant) --}}
                    <div class="grid grid-cols-3 gap-6 pt-6 border-t border-sand/90 max-w-lg">
                        <div>
                            <p class="font-editorial text-3xl sm:text-4xl font-semibold text-ink">{{ $stats['themes_count'] }}+</p>
                            <p class="text-xs text-muted mt-0.5">Desain Terkurasi</p>
                        </div>
                        <div>
                            <p class="font-editorial text-3xl sm:text-4xl font-semibold text-ink">{{ $stats['categories_count'] }}</p>
                            <p class="text-xs text-muted mt-0.5">Kategori Tema</p>
                        </div>
                        <div>
                            <p class="font-editorial text-3xl sm:text-4xl font-semibold text-ink">{{ $stats['packages_count'] }}</p>
                            <p class="text-xs text-muted mt-0.5">Paket Transparan</p>
                        </div>
                    </div>
                </div>

                {{-- Right Interactive Stacked Phone Showcase --}}
                <div class="lg:col-span-6 relative flex justify-center lg:justify-end">
                    @php
                        $heroMain = $featuredThemes->get(0);
                        $heroLeft = $featuredThemes->get(3) ?? $featuredThemes->get(1);
                        $heroRight = $featuredThemes->get(1) ?? $featuredThemes->get(2);
                    @endphp

                    <div class="relative w-full max-w-[490px] h-[490px] sm:h-[540px] flex items-center justify-center">
                        {{-- Left Tilted Card --}}
                        @if ($heroLeft)
                            <a href="{{ route('demo.show', $heroLeft) }}"
                               class="hidden sm:block absolute left-0 top-14 w-48 aspect-[3/4] rounded-[26px] border-4 border-white overflow-hidden shadow-xl -rotate-6 hover:-rotate-3 hover:scale-105 transition duration-500 animate-float-delayed z-10">
                                <x-theme-artwork :theme="$heroLeft" :compact="true" />
                            </a>
                        @endif

                        {{-- Right Tilted Card --}}
                        @if ($heroRight)
                            <a href="{{ route('demo.show', $heroRight) }}"
                               class="hidden sm:block absolute right-0 bottom-12 w-48 aspect-[3/4] rounded-[26px] border-4 border-white overflow-hidden shadow-xl rotate-6 hover:rotate-3 hover:scale-105 transition duration-500 animate-float-delayed z-10">
                                <x-theme-artwork :theme="$heroRight" :compact="true" />
                            </a>
                        @endif

                        {{-- Center Primary Smartphone Frame --}}
                        @if ($heroMain)
                            <div class="relative z-20 w-[265px] sm:w-[290px] rounded-[42px] bg-ink p-2.5 phone-shadow animate-float-slow">
                                <div class="absolute top-4 left-1/2 -translate-x-1/2 w-24 h-5 bg-ink rounded-full z-30 flex items-center justify-center">
                                    <span class="w-10 h-1 rounded-full bg-white/20"></span>
                                </div>
                                <a href="{{ route('demo.show', $heroMain) }}" class="block aspect-[9/16] rounded-[34px] overflow-hidden relative group">
                                    <x-theme-artwork :theme="$heroMain" />
                                </a>
                            </div>
                        @endif

                        {{-- Floating RSVP Live Pill --}}
                        <div class="absolute -bottom-2 left-4 sm:left-10 z-30 bg-white/95 backdrop-blur-md border border-sand rounded-2xl px-4 py-3 shadow-lg flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <p class="text-xs font-bold text-ink">RSVP &amp; Ucapan Real-time</p>
                                <p class="text-[11px] text-muted">Contoh konfirmasi kehadiran</p>
                            </div>
                        </div>

                        {{-- Floating Guest Link Pill --}}
                        <div class="hidden sm:flex absolute top-2 right-6 z-30 bg-forest text-ivory rounded-2xl px-4 py-2.5 shadow-lg items-center gap-2.5 border border-gold/30">
                            <span class="w-2 h-2 rounded-full bg-gold animate-pulse"></span>
                            <span class="text-[11px] font-medium">invitespace.id/ardi-nabila?to=<strong>Bpk.+Hendra</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. QUICK CATEGORY EXPLORER STRIP --}}
    <section class="py-14 bg-white border-b border-sand/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-gold-dark">Eksplorasi Gaya</span>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-semibold text-ink mt-1">Pilih Nuansa Sesuai Impian Anda</h2>
                </div>
                <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-forest hover:text-gold-dark transition inline-flex items-center gap-1.5">
                    Lihat Semua Kategori
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3">
                @foreach ($categories as $category)
                    <a href="{{ route('catalog.index', ['category' => $category->slug]) }}"
                       class="group p-4 rounded-2xl bg-ivory/80 hover:bg-forest border border-sand/90 hover:border-forest transition-all duration-300 flex flex-col justify-between min-h-[116px]">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white shadow-2xs transition group-hover:scale-110"
                             style="background-color: {{ $category->accent_color }};">
                            <span class="font-editorial text-lg font-bold">{{ substr($category->name, 0, 1) }}</span>
                        </div>
                        <div class="mt-3">
                            <h3 class="text-xs font-bold text-ink group-hover:text-ivory transition leading-snug">{{ $category->name }}</h3>
                            <p class="text-[11px] text-muted group-hover:text-ivory/70 mt-0.5">{{ $category->themes_count }} Desain</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. FEATURED DESIGN CATALOG PREVIEW (WITH INTERACTIVE CATEGORY TABS) --}}
    <section id="katalog-unggulan" class="py-20 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gold/15 text-gold-dark text-xs font-bold uppercase tracking-wider">
                    Katalog Pilihan InviteSpace
                </span>
                <h2 class="font-editorial text-4xl sm:text-5xl font-semibold text-ink mt-3 leading-tight">
                    Desain Undangan Digital Terfavorit
                </h2>
                <p class="text-muted text-sm sm:text-base mt-3 leading-relaxed">
                    Setiap template dirancang responsif untuk smartphone maupun desktop. Klik <strong>Live Preview</strong> untuk langsung mencoba pengalaman undangan interaktifnya.
                </p>
            </div>

            {{-- Interactive Quick Filter Pills --}}
            <div class="mt-9 flex items-center justify-start sm:justify-center gap-2 overflow-x-auto no-scrollbar pb-2" id="landingCategoryTabs">
                <button type="button" data-filter="all"
                        class="landing-tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition cursor-pointer bg-forest text-ivory border-forest">
                    Semua Unggulan
                </button>
                @foreach ($categories as $category)
                    <button type="button" data-filter="{{ $category->slug }}"
                            class="landing-tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition cursor-pointer bg-white text-muted border-sand hover:border-gold hover:text-ink">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            {{-- Themes Grid --}}
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="landingThemesGrid">
                @foreach ($allPreviewThemes as $index => $theme)
                    <div class="landing-theme-item {{ $index >= 8 ? 'hidden' : '' }}" data-category="{{ $theme->category->slug }}" data-featured="{{ $index < 8 ? '1' : '0' }}">
                        <x-theme-card :viewer-tier="$viewerTier" :theme="$theme" :liked="in_array($theme->id, $likedThemeIds)" />
                    </div>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center gap-2.5 px-8 py-4 rounded-full bg-ink hover:bg-forest text-ivory font-semibold text-sm shadow-md transition">
                    <span>Jelajahi Seluruh {{ $stats['themes_count'] }} Desain &amp; Filter Lengkap</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- 4. FEATURES SECTION (BENTO GRID) --}}
    <section id="fitur" class="py-20 lg:py-24 bg-white border-y border-sand/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-14">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-gold-dark">Fitur Lengkap</span>
                    <h2 class="font-editorial text-4xl sm:text-5xl font-semibold text-ink mt-2 leading-tight">
                        Semua yang Anda Butuhkan dalam Satu Undangan Digital
                    </h2>
                </div>
                <p class="text-sm text-muted max-w-md leading-relaxed">
                    Pilih fitur yang Anda perlukan dan bandingkan ketersediaannya di tabel harga.
                </p>
            </div>

            @php
                $featuresList = [
                    [
                        'title' => 'Sapaan personal',
                        'desc' => 'Sapa tamu dengan namanya di sampul undangan melalui tautan personal.',
                        'tag' => 'Personalisasi',
                    ],
                    [
                        'title' => 'RSVP & Buku Tamu Real-time',
                        'desc' => 'Pantau konfirmasi kehadiran (Hadir, Ragu, Tidak Hadir) beserta doa terbaik tamu secara langsung.',
                        'tag' => 'Interaktif',
                    ],
                    [
                        'title' => 'Amplop Digital Instan',
                        'desc' => 'Tampilkan nomor rekening bank dengan fitur salin sekali klik untuk kemudahan kirim hadiah.',
                        'tag' => 'Hadiah',
                    ],
                    [
                        'title' => 'Integrasi Google Maps & Kalender',
                        'desc' => 'Navigasi langsung ke lokasi akad maupun resepsi melalui Google Maps.',
                        'tag' => 'Navigasi',
                    ],
                    [
                        'title' => 'Hitung Mundur Live (Countdown)',
                        'desc' => 'Penghitung waktu mundur real-time menuju hari bahagia yang membangun antusiasme tamu.',
                        'tag' => 'Real-time',
                    ],
                    [
                        'title' => 'Galeri Foto',
                        'desc' => 'Abadikan perjalanan cinta Anda dalam galeri foto sesuai kuota paket.',
                        'tag' => 'Editorial',
                    ],
                    [
                        'title' => 'Kirim WhatsApp Lebih Praktis',
                        'desc' => 'Salin tautan undangan dari dasbor untuk dibagikan melalui WhatsApp.',
                        'tag' => 'Praktis',
                    ],
                    [
                        'title' => 'QR Code & Tautan Personal',
                        'desc' => 'Bagikan kode QR undangan. Tautan personal tersedia pada paket yang mendukungnya.',
                        'tag' => 'Praktis',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($featuresList as $idx => $feat)
                    <div class="p-6 rounded-3xl bg-ivory/75 border border-sand/90 hover:border-gold hover:bg-white hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <span class="w-10 h-10 rounded-2xl bg-forest text-gold font-editorial text-lg font-bold flex items-center justify-center">
                                    0{{ $idx + 1 }}
                                </span>
                                <span class="text-[10px] uppercase tracking-wider font-semibold px-2.5 py-1 rounded-full bg-linen text-muted">
                                    {{ $feat['tag'] }}
                                </span>
                            </div>
                            <h3 class="text-base font-bold text-ink leading-snug">{{ $feat['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-muted mt-2 leading-relaxed">{{ $feat['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. HOW IT WORKS (3 SIMPLE STEPS) --}}
    <section class="py-20 bg-linen/60 border-b border-sand/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-gold-dark">Cara Kerja</span>
                <h2 class="font-editorial text-4xl font-semibold text-ink mt-2">Siap Sebar dalam 3 Langkah Mudah</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-3xl p-7 border border-sand relative">
                    <span class="font-editorial text-5xl font-bold text-gold/30">01</span>
                    <h3 class="text-lg font-bold text-ink mt-2">Pilih Desain di Katalog</h3>
                    <p class="text-sm text-muted mt-2 leading-relaxed">
                        Filter berdasarkan gaya Minimalis, Floral, Adat, Islami, atau 3D. Coba langsung demo interaktifnya di smartphone Anda.
                    </p>
                </div>
                <div class="bg-white rounded-3xl p-7 border border-sand relative">
                    <span class="font-editorial text-5xl font-bold text-gold/30">02</span>
                    <h3 class="text-lg font-bold text-ink mt-2">Lengkapi Data &amp; Pesan</h3>
                    <p class="text-sm text-muted mt-2 leading-relaxed">
                        Kirim data kedua mempelai, jadwal acara, lokasi, foto, dan rekening amplop digital melalui form pemesanan cepat.
                    </p>
                </div>
                <div class="bg-white rounded-3xl p-7 border border-sand relative">
                    <span class="font-editorial text-5xl font-bold text-gold/30">03</span>
                    <h3 class="text-lg font-bold text-ink mt-2">Sebarkan Link Personal</h3>
                    <p class="text-sm text-muted mt-2 leading-relaxed">
                        Undangan aktif dan siap dibagikan ke kerabat serta sahabat melalui WhatsApp.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. PRICING PACKAGES SECTION --}}
    <section id="harga" class="py-20 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-gold-dark">Investasi Terbaik</span>
                <h2 class="font-editorial text-4xl sm:text-5xl font-semibold text-ink mt-2">Pilihan Paket Harga Transparan</h2>
                <p class="text-sm sm:text-base text-muted mt-3">
                    Bayar sekali, tanpa biaya langganan tersembunyi. Pilih tingkatan paket sesuai gaya desain dan kelengkapan fitur Anda.
                </p>
            </div>

            <div class="rounded-3xl border border-sand bg-white shadow-sm overflow-x-auto">
                <table class="w-full min-w-[690px] text-left text-sm text-ink">
                    <caption class="sr-only">Perbandingan harga, masa aktif dan fitur paket InviteSpace</caption>
                    <thead>
                        <tr>
                            <th scope="col" class="sticky left-0 bg-white p-4 sm:p-6">Per undangan</th>
                            @foreach ($packages as $package)
                                <th scope="col" class="p-5 w-1/4 align-bottom {{ $package->rules()['popular'] ? 'bg-forest text-white' : 'bg-ivory' }}">
                                    @if ($package->rules()['popular'])
                                        <span class="inline-block rounded-full bg-gold text-ink text-[10px] px-3 py-1">Paling Populer</span>
                                    @endif
                                    <span class="block font-editorial text-3xl">{{ $package->name }}</span>
                                    <span class="block mt-1 text-lg">{{ $package->formatted_price }}</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand">
                        @foreach (['months' => 'Masa aktif sejak terbit', 'categories' => 'Kategori tema', 'photos' => 'Galeri', 'guests' => 'Tamu RSVP', ...config('packages.features')] as $key => $label)
                            <tr>
                                <th scope="row" class="sticky left-0 bg-white p-4 sm:px-6 font-semibold text-xs sm:text-sm">{{ $label }}</th>
                                @foreach ($packages as $package)
                                    @php $plan = $package->rules(); @endphp
                                    <td class="px-5 py-4 align-top {{ $plan['popular'] ? 'bg-forest/5' : '' }}">
                                        @switch($key)
                                            @case('months')
                                                {{ $plan['months'] }} bulan
                                                @break
                                            @case('categories')
                                                {{ $categories->whereIn('slug', $plan['categories'])->pluck('name')->join(', ') }}
                                                @break
                                            @case('photos')
                                                {{ $plan['technical_cap'] ? 'Tanpa kuota paket, batas teknis ' : '' }}{{ $plan['photos'] }} foto
                                                @break
                                            @case('guests')
                                                {{ $plan['guests'] === null ? 'Tanpa batas' : $plan['guests'].' tamu' }}
                                                @break
                                            @default
                                                {{ $plan[$key] ? 'Ya' : 'Tidak' }}
                                        @endswitch
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr>
                            <th scope="row" class="sticky left-0 bg-white p-4 sm:px-6">Pilih paket</th>
                            @foreach ($packages as $package)
                                <td class="p-4 text-center">
                                    <button type="button" onclick="openCustomOrderModal({ orderType: 'template', packageId: '{{ $package->id }}', notes: 'Saya tertarik dengan paket {{ $package->name }}.' })"
                                            class="w-full cursor-pointer rounded-xl py-3 bg-forest text-ivory hover:bg-ink text-xs font-bold">Pesan {{ $package->name }}</button>
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-5 space-y-2 text-sm leading-relaxed text-muted">
                <p><strong>Semua paket</strong> mencakup {{ collect(config('packages.included'))->map(fn ($label) => str_starts_with($label, 'RSVP') ? $label : lcfirst($label))->join(', ') }} serta animasi gulir standar.</p>
                <p>Tema berlabel Exclusive memerlukan paket Exclusive, termasuk dalam kategori yang juga tersedia di paket lain. Kuota RSVP menghitung jumlah orang dari semua jawaban, maksimal {{ config('packages.guests_per_response') }} orang per jawaban.</p>
                <p>QRIS berupa gambar milik mempelai. Konfirmasi pembayaran QRIS otomatis dan pencatatan kedatangan tamu (check-in) segera hadir.</p>
                <a href="{{ route('catalog.index') }}" class="inline-block font-bold text-forest underline">Bandingkan desain di katalog</a>
            </div>
        </div>
    </section>

    {{-- 7. BESPOKE CUSTOM DESIGN BANNER (Inspired by our-wedding.link) --}}
    <section class="py-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto rounded-[36px] bg-forest text-ivory overflow-hidden relative p-8 sm:p-12 lg:p-16 shadow-xl">
            <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-gold/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/3 w-72 h-72 rounded-full bg-white/5 blur-2xl"></div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-gold/40 text-gold text-xs font-semibold">
                        Layanan Desain Custom Eksklusif
                    </span>
                    <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-white mt-4 leading-tight">
                        Ingin Desain Undangan yang 100% Personal &amp; Tidak Ada Duanya?
                    </h2>
                    <p class="text-sm sm:text-base text-ivory/80 mt-4 max-w-2xl leading-relaxed">
                        Tim desainer InviteSpace siap merancang ilustrasi venue pernikahan, monogram inisial pasangan, hingga palet warna khusus yang selaras dengan konsep dekorasi resepsi Anda.
                    </p>
                </div>
                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3">
                    <button type="button" onclick="openCustomOrderModal()"
                            class="px-7 py-4 rounded-full bg-gold hover:bg-white text-ink font-bold text-sm shadow-lg transition cursor-pointer text-center">
                        Konsultasi Desain Custom
                    </button>
                    <a href="{{ route('catalog.index') }}"
                       class="px-7 py-3.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-ivory font-semibold text-sm transition text-center">
                        Bandingkan dengan Katalog
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 8. TESTIMONIALS --}}
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-gold-dark">Cerita Pasangan</span>
                <h2 class="font-editorial text-4xl font-semibold text-ink mt-2">Ulasan &amp; Contoh Pengalaman Pengguna</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($testimonials as $item)
                    <div class="bg-white rounded-3xl p-6 border border-sand flex flex-col justify-between shadow-2xs">
                        <div>
                            <div class="flex items-center gap-1 text-gold mb-3">
                                @for ($s = 0; $s < $item->rating; $s++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <p class="text-sm text-ink/85 leading-relaxed italic">"{{ $item->quote }}"</p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-linen flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-forest text-gold font-editorial font-bold flex items-center justify-center text-sm shrink-0">
                                {{ $item->avatar_initials }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-ink truncate">{{ $item->couple_name }}</p>
                                <p class="text-[11px] text-muted truncate">{{ $item->city }} • {{ $item->theme_used }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 9. FAQ ACCORDION --}}
    <section id="faq" class="py-16 bg-white border-t border-sand/70">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-gold-dark">Tanya Jawab</span>
                <h2 class="font-editorial text-4xl font-semibold text-ink mt-2">Pertanyaan yang Sering Diajukan</h2>
            </div>

            <div class="space-y-3" id="faqAccordion">
                @foreach ($faqs as $idx => $faq)
                    <div class="rounded-2xl border border-sand bg-ivory/60 overflow-hidden">
                        <button type="button"
                                onclick="toggleFaq(this)"
                                class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-semibold text-sm sm:text-base text-ink hover:text-gold-dark transition cursor-pointer">
                            <span>{{ $faq->question }}</span>
                            <svg class="w-5 h-5 shrink-0 text-gold-dark transition-transform duration-200 {{ $idx === 0 ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>
                        <div class="faq-panel px-6 pb-5 text-sm text-muted leading-relaxed {{ $idx === 0 ? '' : 'hidden' }}">
                            {{ match ($faq->question) {
                                'Apakah nama tamu undangan bisa dikustomisasi secara otomatis?' => \App\Models\Package::unlockMessage('personal'),
                                'Berapa lama masa aktif website undangan digital saya?' => 'Masa aktif dihitung sejak terbit. '.$packages->map(fn ($pkg) => $pkg->name.' '.$pkg->rules()['months'].' bulan')->join(', ').'.',
                                default => $faq->answer,
                            } }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Landing page instant category tab filtering
    document.querySelectorAll('.landing-tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter;
            document.querySelectorAll('.landing-tab-btn').forEach(b => {
                b.classList.remove('bg-forest', 'text-ivory', 'border-forest');
                b.classList.add('bg-white', 'text-muted', 'border-sand');
            });
            btn.classList.add('bg-forest', 'text-ivory', 'border-forest');
            btn.classList.remove('bg-white', 'text-muted', 'border-sand');

            document.querySelectorAll('.landing-theme-item').forEach(card => {
                if (filter === 'all') {
                    card.classList.toggle('hidden', card.dataset.featured !== '1');
                } else {
                    card.classList.toggle('hidden', card.dataset.category !== filter);
                }
            });
        });
    });

    // FAQ Accordion toggle
    function toggleFaq(button) {
        const panel = button.nextElementSibling;
        const icon = button.querySelector('svg');
        const isOpen = !panel.classList.contains('hidden');

        document.querySelectorAll('#faqAccordion .faq-panel').forEach(p => p.classList.add('hidden'));
        document.querySelectorAll('#faqAccordion svg').forEach(i => i.classList.remove('rotate-180'));

        if (!isOpen) {
            panel.classList.remove('hidden');
            icon.classList.add('rotate-180');
        }
    }
</script>
@endpush
