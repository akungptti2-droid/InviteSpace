@props(['theme', 'compact' => false, 'hideButton' => false])

@php
    $fontClass = match ($theme->font_display) {
        'Playfair Display' => 'font-playfair',
        'Cinzel' => 'font-cinzel',
        default => 'font-editorial',
    };
    $coupleParts = array_map('trim', explode('&', $theme->couple_names));
    $firstPartner = $coupleParts[0] ?? 'Ardi';
    $secondPartner = $coupleParts[1] ?? 'Nabila';
    $initials = strtoupper(substr($firstPartner, 0, 1) . ' & ' . substr($secondPartner, 0, 1));
    $versioned = static function (string $path): string {
        if (!str_starts_with($path, '/images/')) {
            return $path;
        }
        $file = public_path(ltrim($path, '/'));
        return file_exists($file) && is_file($file) ? $path.'?v='.filemtime($file) : $path;
    };
    $photo = $versioned($theme->thumbnail_image ?: '/images/real/couple-bouquet.jpg');
    $texture = $versioned(config('invitespace.artwork_textures')[$theme->artwork_style] ?? '');

    // Determine authentic layout archetype per theme style (just like real our-wedding.link templates!)
    $layoutType = match ($theme->artwork_style) {
        'photo-ivory', 'floral-watercolor', 'islamic-madinah', 'french-toile', '3d-glasshouse' => 'arch-editorial',
        'minimalist-mono', 'vintage-parchment' => 'magazine-frame',
        'game-pixel' => 'retro-game',
        default => 'cinematic-fullbleed',
    };
@endphp

@if ($layoutType === 'arch-editorial')
    {{-- ARCH EDITORIAL INVITATION (Photo inside graceful arch frame over textured stationery background) --}}
    <div class="relative w-full h-full overflow-hidden select-none flex flex-col items-center justify-between text-center {{ $compact ? 'p-3' : 'p-4 sm:p-5' }}"
         style="background-color: {{ $theme->bg_color }}; color: {{ $theme->text_color }};">

        {{-- Subtle textured background image layer for ivory/islamic/terracotta --}}
        @if ($theme->artwork_style === 'photo-ivory')
            <img src="{{ $texture }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-55 pointer-events-none">
        @elseif ($theme->artwork_style === 'islamic-madinah')
            <img src="{{ $texture }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-40 pointer-events-none">
        @elseif ($theme->artwork_style === '3d-glasshouse')
            <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(180deg, #E3F1EA 0%, #F7FBF9 55%, #DFEEE6 100%);"></div>
        @elseif ($theme->artwork_style === 'floral-watercolor')
            <div class="absolute inset-0 pointer-events-none" style="background: radial-gradient(circle at 15% 12%, #F6D4DC 0%, transparent 45%), radial-gradient(circle at 85% 90%, #D9E8DB 0%, transparent 48%), #FDF8F8;"></div>
        @elseif ($theme->artwork_style === 'french-toile')
            <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(180deg, #EBF2FA 0%, #FFFFFF 55%, #E8F0F9 100%);"></div>
        @endif

        {{-- Fine Outer Stationery Border --}}
        <div class="absolute inset-2.5 rounded-2xl border pointer-events-none opacity-40" style="border-color: {{ $theme->accent_color }};"></div>

        {{-- Top Header Label --}}
        <div class="relative z-10 pt-1">
            <p class="text-[8px] sm:text-[9px] uppercase tracking-[0.28em] font-semibold opacity-75">
                {{ $theme->category->slug === 'islami' ? 'Walimatul Ursy' : 'The Wedding Of' }}
            </p>
        </div>

        {{-- Arch Framed Real Prewedding / Bridal Photograph --}}
        <div class="relative z-10 w-[76%] aspect-[4/5] my-2 rounded-t-full rounded-b-xl overflow-hidden shadow-lg border-2"
             style="border-color: {{ $theme->accent_color }}80;">
            <img src="{{ $photo }}" alt="{{ $theme->name }}"
                 class="w-full h-full object-cover object-top transition duration-700 group-hover:scale-105"
                 loading="lazy">
            <div class="absolute inset-0 bg-linear-to-t from-black/25 via-transparent to-transparent"></div>
            @if ($theme->artwork_style === '3d-glasshouse')
                {{-- Subtle Conservatory Mullion Lines --}}
                <div class="absolute inset-0 pointer-events-none border-4 border-white/35 rounded-t-full rounded-b-xl"></div>
            @endif
        </div>

        {{-- Typography Footer --}}
        <div class="relative z-10 w-full pb-1">
            <h4 class="{{ $fontClass }} {{ $compact ? 'text-lg' : 'text-xl sm:text-2xl' }} font-semibold leading-tight tracking-tight">
                {{ $firstPartner }} <span class="italic font-normal" style="color: {{ $theme->accent_color }};">&amp;</span> {{ $secondPartner }}
            </h4>
            <p class="text-[9px] sm:text-[10px] tracking-[0.14em] uppercase opacity-75 font-medium mt-1">
                {{ $theme->event_date }}
            </p>
            @if (!$hideButton && !$compact)
                <span class="mt-2 inline-flex items-center gap-1 px-3 py-1 rounded-full text-[9px] font-semibold tracking-wider uppercase shadow-xs"
                      style="background-color: {{ $theme->accent_color }}; color: #FFFFFF;">
                    Buka Undangan
                </span>
            @endif
        </div>
    </div>

@elseif ($layoutType === 'magazine-frame')
    {{-- EDITORIAL MAGAZINE / VINTAGE POLAROID INVITATION --}}
    <div class="relative w-full h-full overflow-hidden select-none flex flex-col justify-between text-center {{ $compact ? 'p-3' : 'p-4' }}"
         style="background-color: {{ $theme->bg_color }}; color: {{ $theme->text_color }};">

        @if ($theme->artwork_style === 'vintage-parchment')
            <img src="{{ $texture }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-35 pointer-events-none">
        @endif

        <div class="relative z-10 border h-full w-full flex flex-col justify-between p-2.5 sm:p-3"
             style="border-color: {{ $theme->accent_color }}55;">
            {{-- Top Masthead --}}
            <div class="flex items-center justify-between text-[8px] uppercase tracking-[0.2em] border-b pb-1.5 opacity-75"
                 style="border-color: {{ $theme->accent_color }}33;">
                <span>{{ $initials }}</span>
                <span>{{ $theme->artwork_style === 'minimalist-mono' ? 'EDITION 2026' : 'SAVE THE DATE' }}</span>
            </div>

            {{-- Couple Title Above Photo --}}
            <div class="py-1.5">
                <h4 class="{{ $fontClass }} {{ $compact ? 'text-lg' : 'text-2xl' }} font-semibold leading-none tracking-tight">
                    {{ $firstPartner }} &amp; {{ $secondPartner }}
                </h4>
            </div>

            {{-- Crisp Framed Real Photograph --}}
            <div class="relative flex-1 min-h-0 w-full overflow-hidden shadow-inner {{ $theme->artwork_style === 'vintage-parchment' ? 'rounded-sm border-4 border-white shadow-md' : 'rounded-xs' }}">
                <img src="{{ $photo }}" alt="{{ $theme->name }}"
                     class="w-full h-full object-cover object-center transition duration-700 group-hover:scale-105 {{ $theme->artwork_style === 'minimalist-mono' ? 'grayscale contrast-110' : 'sepia-[.12]' }}"
                     loading="lazy">
                @if ($theme->artwork_style === 'vintage-parchment')
                    {{-- Vintage Wax Seal Accent --}}
                    <span class="absolute bottom-2 right-2 w-7 h-7 rounded-full flex items-center justify-center text-[8px] font-bold text-white shadow-md border border-white/40"
                          style="background-color: {{ $theme->accent_color }};">{{ substr($firstPartner, 0, 1) }}{{ substr($secondPartner, 0, 1) }}</span>
                @endif
            </div>

            {{-- Bottom Date & Venue Strip --}}
            <div class="pt-2 flex items-center justify-between text-[8.5px] uppercase tracking-[0.14em] font-medium opacity-80">
                <span class="truncate">{{ $theme->event_date }}</span>
                @if (!$hideButton && !$compact)
                    <span class="font-bold underline underline-offset-2 shrink-0 ml-1" style="color: {{ $theme->accent_color }};">Buka ↗</span>
                @endif
            </div>
        </div>
    </div>

@elseif ($layoutType === 'retro-game')
    {{-- RETRO 8-BIT WEDDING QUEST CARD WITH REAL COUPLE PORTRAIT --}}
    <div class="relative w-full h-full overflow-hidden select-none flex flex-col items-center justify-between text-center {{ $compact ? 'p-3' : 'p-4' }}"
         style="background: linear-gradient(180deg, #171530 0%, #272554 65%, #1D1B3F 100%); color: #F8F7FF;">
        <div class="absolute inset-2 border-2 border-dashed border-[#7DE2D1]/50 rounded-xl pointer-events-none"></div>

        {{-- Top Arcade HUD --}}
        <div class="relative z-10 w-full flex items-center justify-between px-1.5 pt-1 text-[8px] font-mono tracking-wider text-[#7DE2D1]">
            <span>♥ LOVE 100%</span>
            <span class="text-[#F4B942]">LVL 2026</span>
        </div>

        {{-- Real Couple Photo inside Pixel Frame --}}
        <div class="relative z-10 w-[74%] aspect-square my-1.5 p-1 bg-[#F4B942] rounded-lg shadow-lg">
            <img src="{{ $photo }}" alt="{{ $theme->name }}"
                 class="w-full h-full object-cover object-top rounded-sm transition duration-700 group-hover:scale-105"
                 loading="lazy">
            <span class="absolute -bottom-2 left-1/2 -translate-x-1/2 px-2 py-0.5 rounded bg-[#F46B84] text-white text-[8px] font-mono font-bold tracking-wider shadow">
                PLAYER 1 &amp; 2
            </span>
        </div>

        {{-- Couple & Start Prompt --}}
        <div class="relative z-10 pb-1">
            <h4 class="{{ $fontClass }} {{ $compact ? 'text-lg' : 'text-xl' }} font-bold text-white leading-tight mt-1">
                {{ $firstPartner }} &amp; {{ $secondPartner }}
            </h4>
            <p class="text-[9px] font-mono text-[#7DE2D1] mt-0.5">{{ $theme->event_date }}</p>
            @if (!$hideButton && !$compact)
                <span class="mt-2 inline-block px-3.5 py-1 rounded bg-[#F4B942] text-[#171530] font-mono text-[9px] font-bold tracking-widest uppercase shadow">
                    ▶ PRESS START
                </span>
            @endif
        </div>
    </div>

@else
    {{-- FULL-BLEED CINEMATIC PHOTO INVITATION (Adat Jawa/Songket, Islami Gold, Luxury Ballroom, Dark Moody, Terracotta) --}}
    <div class="relative w-full h-full overflow-hidden select-none flex flex-col items-center justify-between text-center {{ $compact ? 'p-3.5' : 'p-5' }}"
         style="background-color: {{ $theme->bg_color }}; color: #FFFFFF;">

        {{-- Full-Bleed Real High-Res Wedding Photograph --}}
        <img src="{{ $photo }}" alt="{{ $theme->name }}"
             class="absolute inset-0 w-full h-full object-cover object-top transition duration-700 group-hover:scale-105"
             loading="lazy">

        {{-- Rich Atmospheric Gradient Overlay for Crisp Editorial Legibility --}}
        <div class="absolute inset-0"
             style="background: linear-gradient(180deg, rgba(16,14,12,0.48) 0%, rgba(16,14,12,0.08) 34%, rgba(16,14,12,0.42) 60%, rgba(16,14,12,0.92) 100%);"></div>

        {{-- Fine Ornamental Arch / Crest Frame Overlay --}}
        <div class="absolute inset-2.5 rounded-[18px] border pointer-events-none"
             style="border-color: {{ $theme->accent_color }}99;"></div>
        @if (in_array($theme->artwork_style, ['photo-islamic', 'luxury-emerald', 'adat-joglo', 'photo-terracotta']))
            <div class="absolute inset-4 rounded-t-full rounded-b-xl border pointer-events-none opacity-55"
                 style="border-color: {{ $theme->accent_color }};"></div>
        @endif

        {{-- Top Subtle Label --}}
        <div class="relative z-10 pt-2">
            <span class="inline-block px-2.5 py-0.5 rounded-full text-[8px] uppercase tracking-[0.26em] font-semibold backdrop-blur-xs border border-white/15"
                  style="background-color: rgba(0,0,0,0.42); color: #FAF6EE;">
                {{ $theme->category->slug === 'islami' ? 'Walimatul Ursy' : ($theme->category->slug === 'adat-tradisional' ? 'Pawiwahan & Resepsi' : 'The Wedding Of') }}
            </span>
        </div>

        {{-- Bottom Editorial Typography Block --}}
        <div class="relative z-10 w-full mt-auto pb-1">
            <div class="w-8 h-px mx-auto mb-2" style="background-color: {{ $theme->accent_color }};"></div>
            <h4 class="{{ $fontClass }} {{ $compact ? 'text-xl' : 'text-2xl sm:text-[26px]' }} font-semibold leading-tight tracking-tight drop-shadow-md text-[#FAF6EE]">
                {{ $firstPartner }}
                <span class="italic font-normal mx-0.5" style="color: {{ $theme->accent_color }};">&amp;</span>
                {{ $secondPartner }}
            </h4>
            <p class="text-[9.5px] tracking-[0.15em] uppercase font-medium mt-1 text-[#EFE8DA]">
                {{ $theme->event_date }}
            </p>
            @if (!$hideButton && !$compact)
                <span class="mt-2.5 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-[9.5px] font-bold tracking-wider uppercase shadow-md"
                      style="background-color: {{ $theme->accent_color }}; color: {{ $theme->is_dark ? '#141210' : '#FFFFFF' }};">
                    <span>Buka Undangan</span>
                </span>
            @endif
        </div>
    </div>
@endif
