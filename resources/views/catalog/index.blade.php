@extends('layouts.app')

@section('title', 'Katalog Desain Undangan Digital — InviteSpace')

@section('content')
    {{-- Catalog Header Banner --}}
    <section class="bg-linear-to-b from-linen/90 via-ivory to-ivory pt-10 pb-10 border-b border-sand/80 grain-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs text-muted flex items-center gap-2 mb-4">
                <a href="{{ route('home') }}" class="hover:text-ink transition">Beranda</a>
                <span>/</span>
                <span class="text-ink font-semibold">Katalog Desain</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gold/15 text-gold-dark text-xs font-bold uppercase tracking-wider">
                        {{ $totalActiveThemes }} Koleksi Desain Siap Pakai
                    </span>
                    <h1 class="font-editorial text-4xl sm:text-5xl lg:text-[54px] font-semibold text-ink mt-3 leading-[1.06]">
                        Katalog Desain Undangan Digital
                    </h1>
                    <p class="text-sm sm:text-base text-muted mt-3 leading-relaxed">
                        Temukan tema pernikahan ideal Anda—mulai dari Minimalis, Floral, Adat Nusantara, Islami, Vintage, Dark &amp; Moody, hingga 3D Interaktif. Semua desain bisa langsung dicoba melalui tombol <strong>Live Preview</strong>.
                    </p>
                </div>

                {{-- Search Box --}}
                <form action="{{ route('catalog.index') }}" method="GET" class="w-full lg:w-[380px]">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if (request('package'))
                        <input type="hidden" name="package" value="{{ request('package') }}">
                    @endif
                    @if (request('tone'))
                        <input type="hidden" name="tone" value="{{ request('tone') }}">
                    @endif
                    @if (request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif

                    <div class="relative flex items-center">
                        <svg class="w-4 h-4 text-muted absolute left-4 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Cari nama tema, adat, warna, kode..."
                               class="w-full pl-11 pr-24 py-3.5 rounded-full bg-white border border-sand text-sm text-ink placeholder:text-muted/70 shadow-2xs focus:outline-none focus:border-gold transition">
                        <button type="submit"
                                class="absolute right-1.5 px-4 py-2 rounded-full bg-forest hover:bg-ink text-ivory text-xs font-semibold transition cursor-pointer">
                            Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- Sticky Category & Filter Bar (Inspired by our-wedding.link/design) --}}
    <section class="sticky top-[73px] z-30 bg-ivory/95 backdrop-blur-md border-b border-sand/80 py-4 shadow-2xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3.5">
            {{-- Row 1: Category Pills --}}
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-0.5">
                <a href="{{ route('catalog.index', array_filter(request()->except(['category', 'page']))) }}"
                   class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition {{ !request('category') ? 'bg-forest text-ivory border-forest shadow-xs' : 'bg-white text-muted border-sand hover:border-gold hover:text-ink' }}">
                    Semua Kategori <span class="opacity-75 ml-1">({{ $totalActiveThemes }})</span>
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('catalog.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}"
                       class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition {{ request('category') === $category->slug ? 'bg-forest text-ivory border-forest shadow-xs' : 'bg-white text-muted border-sand hover:border-gold hover:text-ink' }}">
                        {{ $category->name }} <span class="opacity-70 ml-1">({{ $category->themes_count }})</span>
                    </a>
                @endforeach
            </div>

            {{-- Row 2: Package Tier Pills + Tone + Sort Controls --}}
            <div class="flex flex-wrap items-center justify-between gap-3 pt-1 border-t border-sand/50">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-[11px] font-semibold text-muted mr-1">Kelas Paket:</span>
                    <a href="{{ route('catalog.index', array_filter(request()->except(['package', 'page']))) }}"
                       class="px-3 py-1 rounded-full text-[11px] font-semibold transition {{ !request('package') ? 'bg-ink text-ivory' : 'bg-white text-muted border border-sand hover:border-gold' }}">
                        Semua
                    </a>
                    @foreach ($packages as $pkg)
                        <a href="{{ route('catalog.index', array_merge(request()->except('page'), ['package' => $pkg->slug])) }}"
                           class="px-3 py-1 rounded-full text-[11px] font-semibold transition {{ request('package') === $pkg->slug ? 'bg-gold text-ink' : 'bg-white text-muted border border-sand hover:border-gold' }}">
                            {{ $pkg->name }}
                        </a>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-2.5 ml-auto">
                    {{-- Tone Filter --}}
                    <div class="inline-flex rounded-full bg-white border border-sand p-0.5 text-[11px] font-semibold">
                        <a href="{{ route('catalog.index', array_filter(request()->except(['tone', 'page']))) }}"
                           class="px-2.5 py-1 rounded-full transition {{ !request('tone') ? 'bg-linen text-ink' : 'text-muted hover:text-ink' }}">
                            Semua
                        </a>
                        <a href="{{ route('catalog.index', array_merge(request()->except('page'), ['tone' => 'light'])) }}"
                           class="px-2.5 py-1 rounded-full transition {{ request('tone') === 'light' ? 'bg-linen text-ink' : 'text-muted hover:text-ink' }}">
                            Terang
                        </a>
                        <a href="{{ route('catalog.index', array_merge(request()->except('page'), ['tone' => 'dark'])) }}"
                           class="px-2.5 py-1 rounded-full transition {{ request('tone') === 'dark' ? 'bg-ink text-ivory' : 'text-muted hover:text-ink' }}">
                            Gelap
                        </a>
                    </div>

                    {{-- Sort Dropdown --}}
                    <form action="{{ route('catalog.index') }}" method="GET" class="flex items-center gap-1.5">
                        @foreach (request()->except(['sort', 'page']) as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                        <label for="sortSelect" class="text-[11px] text-muted font-medium hidden sm:inline">Urutkan:</label>
                        <select id="sortSelect" name="sort" onchange="this.form.submit()"
                                class="text-xs font-semibold bg-white border border-sand rounded-full px-3.5 py-1.5 text-ink focus:outline-none focus:border-gold cursor-pointer">
                            <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Terpopuler</option>
                            <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="most_liked" {{ $sort === 'most_liked' ? 'selected' : '' }}>Paling Disukai</option>
                            <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Catalog Grid Results --}}
    <section class="py-10 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Results Summary & Active Filter Reset --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-7">
                <p class="text-sm text-muted">
                    Menampilkan <strong class="text-ink">{{ $themes->count() }}</strong> dari <strong class="text-ink">{{ $themes->total() }}</strong> desain undangan
                    @if (request('q'))
                        untuk pencarian <span class="text-ink font-semibold">"{{ request('q') }}"</span>
                    @endif
                </p>

                @if (request()->hasAny(['q', 'category', 'package', 'tone', 'sort']))
                    <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-rose-700 hover:underline flex items-center gap-1">
                        <span>✕ Reset Semua Filter</span>
                    </a>
                @endif
            </div>

            @if ($themes->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach ($themes as $theme)
                        <x-theme-card :viewer-tier="$viewerTier" :theme="$theme" :liked="in_array($theme->id, $likedThemeIds)" />
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if ($themes->hasPages())
                    <div class="mt-12 flex justify-center">
                        {{ $themes->links() }}
                    </div>
                @endif
            @else
                {{-- Empty State --}}
                <div class="bg-white rounded-3xl border border-sand p-12 text-center max-w-lg mx-auto my-8">
                    <div class="w-16 h-16 rounded-full bg-linen text-gold-dark flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                    </div>
                    <h3 class="font-editorial text-2xl font-semibold text-ink">Desain Belum Ditemukan</h3>
                    <p class="text-sm text-muted mt-2">
                        Tidak ada tema yang cocok dengan kombinasi filter Anda. Coba reset filter atau konsultasikan desain custom bersama tim InviteSpace.
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('catalog.index') }}" class="px-5 py-2.5 rounded-full bg-forest text-ivory text-xs font-semibold">
                            Tampilkan Semua Desain
                        </a>
                        <button type="button" onclick="openCustomOrderModal()" class="px-5 py-2.5 rounded-full border border-sand text-ink text-xs font-semibold hover:border-gold cursor-pointer">
                            Request Desain Custom
                        </button>
                    </div>
                </div>
            @endif

            {{-- Bottom Custom Design CTA --}}
            <div class="mt-16 rounded-3xl bg-white border border-sand p-7 sm:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-gold-dark">Belum menemukan gaya yang pas?</span>
                    <h3 class="font-editorial text-2xl sm:text-3xl font-semibold text-ink mt-1">
                        Wujudkan Desain Custom Eksklusif Sesuai Konsep Pernikahan Anda
                    </h3>
                    <p class="text-sm text-muted mt-1.5">
                        Mulai dari palet warna khusus, ilustrasi gedung acara, hingga ornamen adat daerah pribadi.
                    </p>
                </div>
                <button type="button" onclick="openCustomOrderModal()"
                        class="shrink-0 px-7 py-3.5 rounded-full bg-forest hover:bg-ink text-ivory text-sm font-semibold shadow-sm transition cursor-pointer">
                    Ajukan Desain Custom →
                </button>
            </div>
        </div>
    </section>
@endsection
