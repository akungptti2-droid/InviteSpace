@extends('layouts.app')

@section('title', 'Katalog Desain Undangan Digital — InviteSpace')

@section('content')
    {{-- Catalog Header Banner --}}
    <section class="botanical-panel bg-ivory py-8 sm:py-12 border-b border-sand/80">

        <div class="site-width">
            <nav class="text-xs text-muted flex items-center gap-2 mb-4">
                <a href="{{ route('home') }}" class="hover:text-ink transition">Beranda</a>
                <span>/</span>
                <span class="text-ink font-semibold">Katalog Desain</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-3xl">
                    <span class="eyebrow">{{ $totalActiveThemes }} desain siap pakai</span>
                    <h1 class="font-editorial text-4xl sm:text-5xl lg:text-[54px] font-semibold tracking-tight text-balance text-pine mt-3 leading-[1.06]">
                        Katalog Desain <em>Undangan Digital</em>
                    </h1>
                    <p class="text-sm text-muted mt-3 leading-relaxed">
                        Pilih gaya favorit Anda, lalu buka pratinjau untuk mencoba undangannya.
                    </p>
                </div>

                {{-- Search Box --}}
                <form action="{{ route('catalog.index') }}" method="GET" class="w-full lg:max-w-[340px] xl:max-w-[380px] rounded-xl shadow-panel">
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
                               name="q" aria-label="Cari tema undangan"
                               value="{{ request('q') }}"
                               placeholder="Cari tema atau kode…"
                               class="w-full pl-11 pr-24 py-3.5 rounded-xl bg-surface border border-sand text-sm text-ink shadow-2xs focus:outline-none focus:border-pine transition">
                        <button type="submit"
                                class="absolute right-1.5 px-4 py-2.5 rounded-xl bg-pine hover:bg-pine text-ivory text-xs font-semibold transition cursor-pointer">
                            Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="lg:sticky lg:top-[var(--header-height)] z-30 bg-surface border-b border-sand/80 py-4 shadow-2xs">
        <div class="site-width space-y-3.5">
            {{-- Row 1: Category Pills --}}
            <div role="group" aria-label="Kategori" class="flex items-center gap-2 overflow-x-auto pb-2 [scrollbar-width:thin] [scrollbar-color:var(--color-soft)_transparent]">
                <a href="{{ route('catalog.index', array_filter(request()->except(['category', 'page']))) }}"
                   class="catalog-filter min-h-11 shrink-0 px-4" @if (!request('category')) aria-current="true" @endif>
                    Semua Kategori <span class="ml-1">({{ $totalActiveThemes }})</span>
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('catalog.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}"
                       class="catalog-filter min-h-11 shrink-0 px-4" @if (request('category') === $category->slug) aria-current="true" @endif>
                        {{ $category->name }} <span class="ml-1">({{ $category->themes_count }})</span>
                    </a>
                @endforeach
            </div>

            {{-- Row 2: Package Tier Pills + Tone + Sort Controls --}}
            <div class="flex flex-wrap items-center justify-between gap-3 pt-1 border-t border-sand/50">
                <div class="flex items-center gap-1.5 max-sm:w-full max-sm:overflow-x-auto max-sm:pb-1" role="group" aria-label="Kelas paket">
                    <span class="hidden text-xs font-semibold text-muted mr-1 sm:block">Kelas Paket</span>
                    <a href="{{ route('catalog.index', array_filter(request()->except(['package', 'page']))) }}"
                       class="catalog-filter max-sm:flex-1 max-sm:px-1.5" @if (!request('package')) aria-current="true" @endif>
                        Semua
                    </a>
                    @foreach ($packages as $pkg)
                        <a href="{{ route('catalog.index', array_merge(request()->except('page'), ['package' => $pkg->slug])) }}"
                           class="catalog-filter max-sm:flex-1 max-sm:px-1.5" @if (request('package') === $pkg->slug) aria-current="true" @endif>
                            {{ $pkg->name }}
                        </a>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-2.5 lg:ml-auto">
                    {{-- Tone Filter --}}
                    <div role="group" aria-label="Nuansa desain" class="inline-flex rounded-xl bg-surface border border-sand p-0.5 text-xs font-semibold">
                        <a href="{{ route('catalog.index', array_filter(request()->except(['tone', 'page']))) }}"
                           class="catalog-filter border-transparent" @if (!request('tone')) aria-current="true" @endif>
                            Semua
                        </a>
                        <a href="{{ route('catalog.index', array_merge(request()->except('page'), ['tone' => 'light'])) }}"
                           class="catalog-filter border-transparent" @if (request('tone') === 'light') aria-current="true" @endif>
                            Terang
                        </a>
                        <a href="{{ route('catalog.index', array_merge(request()->except('page'), ['tone' => 'dark'])) }}"
                           class="catalog-filter border-transparent" @if (request('tone') === 'dark') aria-current="true" @endif>
                            Gelap
                        </a>
                    </div>

                    {{-- Sort Dropdown --}}
                    <form action="{{ route('catalog.index') }}" method="GET" class="flex items-center gap-1.5">
                        @foreach (request()->except(['sort', 'page']) as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                        <label for="sortSelect" class="text-xs text-muted font-medium max-sm:sr-only">Urutkan:</label>
                        <select id="sortSelect" name="sort" onchange="this.form.submit()"
                                class="text-xs font-semibold bg-surface border border-sand rounded-xl px-3.5 py-1.5 text-ink focus:outline-none focus:border-pine cursor-pointer">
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
    <section class="py-10 sm:py-10">
        <div class="site-width">
            {{-- Results Summary & Active Filter Reset --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-7">
                <p class="min-w-0 text-sm break-words text-muted">
                    Menampilkan <strong class="text-ink">{{ $themes->count() }}</strong> dari <strong class="text-ink">{{ $themes->total() }}</strong> desain undangan
                    @if (request('q'))
                        untuk pencarian <span class="text-ink font-semibold">"{{ request('q') }}"</span>
                    @endif
                </p>

                @if (request()->hasAny(['q', 'category', 'package', 'tone', 'sort']))
                    <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-ink hover:underline flex items-center gap-1">
                        <span>✕ Reset Semua Filter</span>
                    </a>
                @endif
            </div>

            @if ($themes->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach ($themes as $index => $theme)
                        <div class="catalog-reveal" style="--card-reveal-delay: {{ ($index % 4) * 0.09 }}s;">
                            <x-theme-card :viewer-tier="$viewerTier" :theme="$theme" :liked="in_array($theme->id, $likedThemeIds)"
                                          :float-delay="-($index % 4) * 0.6"
                                          :shimmer-delay="0.6 + ($index % 4) * 0.35" />
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if ($themes->hasPages())
                    <div class="catalog-pagination mt-12 flex justify-center">
                        {{ $themes->links() }}
                    </div>
                @endif
            @else
                {{-- Empty State --}}
                <div class="bg-surface rounded-2xl border border-sand p-6 sm:p-12 text-center max-w-lg mx-auto my-8">
                    <div class="w-16 h-16 rounded-xl bg-linen text-pine flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                    </div>
                    <h3 class="font-editorial text-2xl font-semibold text-ink">Desain Belum Ditemukan</h3>
                    <p class="text-sm text-muted mt-2">
                        Tidak ada tema yang cocok dengan kombinasi filter Anda. Coba reset filter atau konsultasikan desain custom bersama tim InviteSpace.
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('catalog.index') }}" class="px-5 py-2.5 rounded-xl bg-pine text-ivory text-xs font-semibold">
                            Tampilkan Semua Desain
                        </a>
                        <button type="button" onclick="openCustomOrderModal()" class="px-5 py-2.5 rounded-xl border border-sand text-ink text-xs font-semibold hover:border-pine cursor-pointer">
                            Request Desain Custom
                        </button>
                    </div>
                </div>
            @endif

            {{-- Bottom Custom Design CTA --}}
            <div class="mt-16 rounded-2xl botanical-panel bg-linen border border-sand p-7 sm:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-ink">Belum menemukan gaya yang pas?</span>
                    <h3 class="font-editorial text-2xl sm:text-3xl font-semibold text-ink mt-1">
                        Rancang undangan sesuai konsep pernikahan Anda
                    </h3>
                    <p class="text-sm text-muted mt-1.5">
                        Mulai dari palet warna khusus, ilustrasi gedung acara, hingga ornamen adat daerah pribadi.
                    </p>
                </div>
                <button type="button" onclick="openCustomOrderModal()"
                        class="primary-action shrink-0">
                    Ajukan Desain Custom →
                </button>
            </div>
        </div>
    </section>
@endsection
