@php
    $isClient = ($mode ?? 'demo') === 'client' && isset($invitation);
    $fontClass = match ($theme->font_display) {
        'Playfair Display' => 'font-playfair',
        'Cinzel' => 'font-cinzel',
        default => 'font-editorial',
    };
    $isIslamic = $theme->category->slug === 'islami';
    $isAdat = $theme->category->slug === 'adat-tradisional';
    $surfaceBorder = $theme->is_dark ? 'rgba(255,255,255,0.12)' : 'rgba(28,25,23,0.10)';
    $mutedColor = $theme->is_dark ? 'rgba(247,241,227,0.74)' : 'rgba(28,25,23,0.68)';
    $music = $activeMusic ?? $theme->music_profile;
    $musicGroups = collect($musicCatalog)->groupBy('group');

    $legacy = $isClient && $invitation->legacy_package;
    $allowLoveStory = $legacy && $package->allow_love_story;
    $allowMusic = $plan['music'];
    $allowGift = $plan['gift'] && (!$isClient || !empty($invitation->bank_accounts_json) || $invitation->qris_path);
    $allowRsvp = !$legacy || $package->allow_rsvp;
    $maxLocations = $legacy ? $package->location_limit : 2;
    $photoLimit = $plan['photos'];

    $displayCouple = $isClient ? $invitation->couple_names : $theme->couple_names;
    $displayDate = $isClient ? $invitation->formatted_event_date : $theme->event_date;
    $tzLabel = $isClient ? $invitation->timezone_label : 'WIB';
    $countdownIso = $isClient ? $invitation->event_iso_for_countdown : null;
    $rsvpAction = $isClient ? route('invitations.rsvp', $invitation) : route('demo.rsvp', $theme);

    $groomFullName = $isClient ? ($invitation->groom_full_name ?: $groomName) : ($groomName . ' Pratama, S.Kom');
    $groomParents = $isClient ? ($invitation->groom_parents ?: 'Putra Tercinta Kedua Orang Tua') : 'Putra Pertama dari Bapak H. Ahmad Santoso & Ibu Hj. Ratna Dewi';
    $brideFullName = $isClient ? ($invitation->bride_full_name ?: $brideName) : ($brideName . ' Putri Maharani, S.Ds');
    $brideParents = $isClient ? ($invitation->bride_parents ?: 'Putri Tercinta Kedua Orang Tua') : 'Putri Kedua dari Bapak Ir. Bambang Kusuma & Ibu Siti Rahayu';

    $coverPhoto = ($isClient && $invitation->galleries->isNotEmpty())
        ? $invitation->galleries->first()->url
        : ($theme->thumbnail_image ?: '/images/real/couple-bouquet.jpg');

    if ($isClient) {
        $groomPhoto = '/images/real/groom-portrait.jpg';
        $bridePhoto = match (true) {
            $isAdat || $isIslamic => '/images/real/indo-bride-headpiece.jpg',
            $theme->artwork_style === '3d-glasshouse' => '/images/real/indo-bride-white.jpg',
            $theme->artwork_style === 'minimalist-mono' => '/images/real/bride-portrait.jpg',
            default => '/images/real/indo-bride-white.jpg',
        };
        $venuePhoto = match (true) {
            $theme->category->slug === 'elegan-luxury' => '/images/real/luxury-ballroom.jpg',
            $isAdat => '/images/real/floral-venue.jpg',
            default => '/images/real/reception-hall.jpg',
        };
    } else {
        $groomPhoto = null;
        $bridePhoto = null;
        $venuePhoto = null;
    }

    if ($isClient && $invitation->galleries->isNotEmpty()) {
        $galleryPhotos = $invitation->galleries->take($photoLimit)->map(fn ($g) => [
            'src' => $g->url,
            'caption' => $g->caption ?: 'Momen Spesial ' . $displayCouple,
        ])->values()->all();
    } else {
        $galleryPhotos = [];
    }

    $locations = ($isClient && ! empty($invitation->locations_json))
        ? array_slice($invitation->locations_json, 0, $maxLocations)
        : [
            [
                'label' => $isIslamic ? 'Akad Nikah' : 'Pemberkatan / Akad',
                'venue' => $theme->event_venue,
                'address' => $theme->event_venue,
                'maps_url' => 'https://maps.google.com/?q=' . urlencode($theme->event_venue),
                'time_range' => '08.00 – 10.00 WIB',
            ],
            [
                'label' => 'Resepsi Pernikahan',
                'venue' => $theme->event_venue,
                'address' => $theme->event_venue,
                'maps_url' => 'https://maps.google.com/?q=' . urlencode($theme->event_venue),
                'time_range' => '11.00 – 14.00 WIB',
            ],
        ];
    $primaryVenue = $locations[0]['venue'] ?? $theme->event_venue;

    $loveStories = ($isClient && ! empty($invitation->love_story_json))
        ? $invitation->love_story_json
        : [
            ['year' => '2022 • Awal Pertemuan', 'text' => 'Dipertemukan secara tak terduga dalam sebuah proyek kolaborasi kreatif, obrolan hangat yang berubah menjadi rasa nyaman.'],
            ['year' => '2024 • Lamaran & Komitmen', 'text' => 'Melewati suka dan duka bersama, saling menguatkan dalam doa hingga akhirnya mengikat komitmen di hadapan kedua keluarga.'],
            ['year' => '2026 • Menuju Pelaminan', 'text' => 'Dengan restu penuh orang tua dan keluarga besar, kami siap mengucap janji suci dan memulai lembaran hidup baru selamanya.'],
        ];

    $bankAccounts = $isClient
        ? ($invitation->bank_accounts_json ?? [])
        : [
            ['bank' => 'BANK BCA', 'number' => '8290451290', 'holder' => $groomName . ' Pratama'],
            ['bank' => 'MANDIRI', 'number' => '131009845210', 'holder' => $brideName . ' Putri Maharani'],
        ];

    $groomHandle = $isClient && $invitation->groom_instagram
        ? $invitation->groom_instagram
        : '@' . strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $groomName)) . '.pratama';
    $brideHandle = $isClient && $invitation->bride_instagram
        ? $invitation->bride_instagram
        : '@' . strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $brideName)) . '.maharani';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $isClient ? 'Undangan Pernikahan ' . $displayCouple : 'Pratinjau ' . $theme->name . ' — ' . $displayCouple }}{{ !$isClient || $plan['watermark'] ? ' | InviteSpace' : '' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes slowZoom {
            0% { transform: scale(1); }
            100% { transform: scale(1.08); }
        }
        .ken-burns {
            animation: slowZoom 18s ease-in-out infinite alternate;
        }
        .reveal-block {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal-block.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="min-h-screen antialiased" style="background-color: {{ $theme->bg_color }}; color: {{ $theme->text_color }};">

    {{-- Top Floating InviteSpace Demo Bar (Only shown in demo mode) --}}
    @if (!$isClient)
    <div class="fixed top-0 inset-x-0 z-50 bg-ink/92 backdrop-blur-md text-ivory border-b border-white/10 px-4 py-2.5">
        <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="flex items-center gap-3">
                <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-1.5 text-ivory/80 hover:text-gold transition font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    <span>Katalog</span>
                </a>
                <span class="text-white/25">|</span>
                <span class="font-semibold text-white truncate max-w-[160px] sm:max-w-none">{{ $theme->name }}</span>
                <span class="hidden sm:inline-block px-2 py-0.5 rounded-full bg-gold/20 text-gold text-[10px] font-bold uppercase">{{ $theme->package->name }}</span>
            </div>

            <div class="flex items-center gap-2">
                @if ($allowMusic)
                <select id="musicPresetSelect"
                        onchange="changeWeddingTrack(this.value)"
                        title="Pilih Lagu Pernikahan Indonesia"
                        class="hidden md:block max-w-[240px] px-2.5 py-1.5 rounded-full bg-white/10 hover:bg-white/15 border border-white/15 text-ivory text-[11px] font-medium focus:outline-none cursor-pointer">
                    @foreach ($musicGroups as $groupLabel => $tracks)
                        <optgroup label="{{ $groupLabel }}" class="text-ink font-semibold">
                            @foreach ($tracks as $presetKey => $track)
                                <option value="{{ $presetKey }}" class="text-ink" {{ $music['preset'] === $presetKey ? 'selected' : '' }}>
                                    ♫ {{ $track['title'] }} — {{ $track['artist'] }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                <button type="button" id="musicToggleBtn" onclick="toggleWeddingMusic()"
                        class="px-3 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-ivory text-[11px] font-medium transition cursor-pointer flex items-center gap-1.5">
                    <span id="musicIndicator" class="w-2 h-2 rounded-full bg-white/40"></span>
                    <span id="musicLabel" class="max-w-[140px] truncate">{{ $music['title'] }} — {{ $music['artist'] }}</span>
                </button>
                @endif
                <a href="{{ route('catalog.show', $theme) }}"
                   class="px-3.5 py-1.5 rounded-full bg-gold hover:bg-white text-ink font-bold text-[11px] transition">
                    Gunakan Tema Ini
                </a>
            </div>
        </div>
    </div>
    @endif

    {{-- 1. FULLSCREEN CINEMATIC ENVELOPE COVER OVERLAY --}}
    <div id="invitationCover"
         class="fixed inset-0 z-40 pt-12 flex items-center justify-center p-3 sm:p-5 transition-all duration-700"
         style="background-color: {{ $theme->bg_color }};">
        <div class="relative w-full max-w-md h-[86vh] max-h-[740px] rounded-[36px] overflow-hidden shadow-2xl border"
             style="border-color: {{ $surfaceBorder }};">
            {{-- Full-bleed background photograph with gentle Ken Burns zoom --}}
            <img src="{{ $coverPhoto }}" alt="{{ $theme->couple_names }}"
                 class="absolute inset-0 w-full h-full object-cover object-top {{ $legacy || $plan['decorations'] ? 'ken-burns' : '' }}">
            <div class="absolute inset-0 bg-linear-to-b from-black/45 via-black/15 to-black/85"></div>
            <div class="absolute inset-3.5 rounded-[28px] border border-white/30 pointer-events-none"></div>

            @if ($plan['decorations'])
                <x-wedding-ornaments :theme="$theme" :plan="$plan" />
            @endif

            {{-- Top Wedding Header --}}
            <div class="relative z-20 pt-9 px-6 text-center text-white">
                <p class="text-[10px] uppercase tracking-[0.32em] text-white/85 font-medium">
                    {{ $isIslamic ? 'Walimatul Ursy' : ($isAdat ? 'Pawiwahan & Resepsi' : 'Pernikahan') }}
                </p>
                <h1 class="{{ $fontClass }} text-4xl sm:text-5xl font-semibold mt-2 drop-shadow-md leading-tight">
                    {{ $groomName }} <span class="italic font-normal" style="color: {{ $theme->accent_color }};">&amp;</span> {{ $brideName }}
                </h1>
                <p class="text-[11px] tracking-[0.2em] uppercase text-white/85 mt-2">{{ $displayDate }}</p>
            </div>

            {{-- Bottom Personal Guest Greeting & Open CTA --}}
            <div class="absolute inset-x-0 bottom-0 z-20 p-6 sm:p-8 text-center text-white">
                <div class="bg-black/35 backdrop-blur-md border border-white/20 rounded-3xl p-5">
                    <p class="text-[10px] uppercase tracking-[0.24em] text-white/75">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                    <p class="font-editorial text-2xl sm:text-[26px] font-bold text-white mt-1">{{ $guestName }}</p>
                    <p class="text-[11px] text-white/80 mt-1 leading-relaxed">
                        Tanpa mengurangi rasa hormat, kami mengundang Anda hadir merayakan hari bahagia kami.
                    </p>

                    @if ($allowMusic)
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-medium mt-3 mb-4 bg-white/12 border border-white/20 text-white/90">
                        <span>♫</span>
                        <span id="coverTrackLabel">{{ $music['title'] }} — {{ $music['artist'] }}</span>
                    </div>
                    @endif

                    <div>
                        <button type="button" onclick="openInvitation()"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full text-xs font-bold uppercase tracking-widest shadow-xl transition hover:scale-105 cursor-pointer"
                                style="background-color: {{ $theme->accent_color }}; color: {{ $theme->is_dark ? '#141210' : '#FFFFFF' }};">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 01-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 001.183 1.981l6.478 3.488m8.839 2.51l-4.66-2.51m0 0l-1.023-.55a2.25 2.25 0 00-2.134 0l-1.022.55m0 0l-4.661 2.51m16.5 1.615a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V8.844a2.25 2.25 0 011.183-1.98l7.5-4.04a2.25 2.25 0 012.134 0l7.5 4.04a2.25 2.25 0 011.183 1.98V19.5z"/>
                            </svg>
                            <span>Buka Undangan</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. MAIN REALISTIC DIGITAL INVITATION BODY --}}
    <main id="invitationContent" class="max-w-xl mx-auto px-4 pt-20 pb-36 space-y-8 opacity-0 transition-opacity duration-700">

        @if ($preview)
            <x-package-locks :plan="$plan" :editor="$isClient" />
        @endif

        {{-- Section A: Editorial Hero Photo + Live Countdown + Sacred Quote --}}
        <section id="sec-home" class="rounded-[34px] overflow-hidden border shadow-xl relative"
                 style="background-color: {{ $theme->surface_color }}; border-color: {{ $surfaceBorder }};">
            <div class="h-[480px] relative overflow-hidden">
                <x-theme-artwork :theme="$theme" :hideButton="true" />
            </div>

            <div class="p-6 sm:p-8 text-center">
                <p class="text-[11px] uppercase tracking-[0.26em] font-semibold" style="color: {{ $theme->accent_color }};">
                    Menuju Hari Bahagia
                </p>
                <div class="grid grid-cols-4 gap-2.5 mt-4" id="countdownGrid">
                    @foreach (['days' => 'Hari', 'hours' => 'Jam', 'minutes' => 'Menit', 'seconds' => 'Detik'] as $key => $label)
                        <div class="rounded-2xl py-3.5 px-2 border shadow-2xs" style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }};">
                            <p id="cd-{{ $key }}" class="{{ $fontClass }} text-2xl sm:text-3xl font-bold" style="color: {{ $theme->accent_color }};">00</p>
                            <p class="text-[10px] uppercase tracking-wider mt-0.5 font-medium" style="color: {{ $mutedColor }};">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-7 pt-6 border-t" style="border-color: {{ $surfaceBorder }};">
                    <span class="text-xl" style="color: {{ $theme->accent_color }};">“</span>
                    <p class="text-xs sm:text-sm leading-relaxed italic px-2 -mt-2" style="color: {{ $mutedColor }};">
                        @if ($isIslamic)
                            Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.
                        @else
                            Dua jiwa yang dipertemukan oleh takdir, bersatu dalam janji suci untuk saling menjaga, mengasihi, dan bertumbuh bersama hingga akhir hayat.
                        @endif
                    </p>
                    <p class="text-[11px] font-bold uppercase tracking-widest mt-3" style="color: {{ $theme->accent_color }};">
                        {{ $isIslamic ? '— QS. Ar-Rum : 21 —' : '— ' . $theme->couple_names . ' —' }}
                    </p>
                </div>
            </div>
        </section>

        {{-- Section B: Real Portrait Bride & Groom Profiles --}}
        <section id="sec-couple" class="reveal-block rounded-[34px] p-7 sm:p-9 border text-center"
                 style="background-color: {{ $theme->surface_color }}; border-color: {{ $surfaceBorder }};">
            <p class="text-[11px] uppercase tracking-[0.26em] font-semibold" style="color: {{ $theme->accent_color }};">
                {{ $isIslamic ? 'Assalamu\'alaikum Wr. Wb.' : 'Mempelai Berbahagia' }}
            </p>
            <h2 class="{{ $fontClass }} text-3xl sm:text-4xl font-semibold mt-2">Putra &amp; Putri Terbaik</h2>
            <p class="text-xs sm:text-sm mt-2 leading-relaxed max-w-md mx-auto" style="color: {{ $mutedColor }};">
                Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan resepsi pernikahan putra-putri kami:
            </p>

            <div class="mt-8 space-y-6">
                @if ($isClient)
                {{-- Groom Card with Real Portrait --}}
                <div class="p-6 rounded-3xl border" style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }};">
                        <div class="w-36 h-44 mx-auto rounded-t-full rounded-b-2xl overflow-hidden border-2 shadow-lg"
                             style="border-color: {{ $theme->accent_color }};">
                            @if ($groomPhoto)
                                <img src="{{ $groomPhoto }}" alt="Mempelai Pria {{ $groomName }}" class="w-full h-full object-cover object-top">
                            @else
                                <div class="w-full h-full flex items-center justify-center font-bold text-4xl leading-none"
                                     style="background-color: {{ $theme->accent_color }}; color: #FFFFFF;">
                                    {{ strtoupper(substr($groomName, 0, 1) . substr($brideName, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                    <span class="inline-block mt-4 text-[10px] uppercase tracking-[0.2em] font-semibold" style="color: {{ $theme->accent_color }};">Mempelai Pria</span>
                    <h3 class="{{ $fontClass }} text-3xl font-semibold mt-1">{{ $groomFullName }}</h3>
                    <p class="text-xs mt-2 leading-relaxed" style="color: {{ $mutedColor }};">
                        <strong style="color: {{ $theme->text_color }};">{{ $groomParents }}</strong>
                    </p>
                    <span class="mt-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-medium border"
                          style="border-color: {{ $surfaceBorder }}; color: {{ $mutedColor }};">
                        <span>Instagram</span> • <strong>{{ $groomHandle }}</strong>
                    </span>
                </div>

                <div class="{{ $fontClass }} text-4xl italic font-light" style="color: {{ $theme->accent_color }};">&amp;</div>

                {{-- Bride Card with Real Portrait --}}
                <div class="p-6 rounded-3xl border" style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }};">
                        <div class="w-36 h-44 mx-auto rounded-t-full rounded-b-2xl overflow-hidden border-2 shadow-lg"
                             style="border-color: {{ $theme->accent_color }};">
                            @if ($bridePhoto)
                                <img src="{{ $bridePhoto }}" alt="Mempelai Wanita {{ $brideName }}" class="w-full h-full object-cover object-top">
                            @else
                                <div class="w-full h-full flex items-center justify-center font-bold text-4xl leading-none"
                                     style="background-color: {{ $theme->accent_color }}; color: #FFFFFF;">
                                    {{ strtoupper(substr($groomName, 0, 1) . substr($brideName, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                    <span class="inline-block mt-4 text-[10px] uppercase tracking-[0.2em] font-semibold" style="color: {{ $theme->accent_color }};">Mempelai Wanita</span>
                    <h3 class="{{ $fontClass }} text-3xl font-semibold mt-1">{{ $brideFullName }}</h3>
                    <p class="text-xs mt-2 leading-relaxed" style="color: {{ $mutedColor }};">
                        <strong style="color: {{ $theme->text_color }};">{{ $brideParents }}</strong>
                    </p>
                    <span class="mt-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-medium border"
                          style="border-color: {{ $surfaceBorder }}; color: {{ $mutedColor }};">
                        <span>Instagram</span> • <strong>{{ $brideHandle }}</strong>
                    </span>
                </div>
                @else
                {{-- Demo Couple Frame: use the template cover once, then show both names below it. --}}
                <div class="p-5 sm:p-7 rounded-3xl border" style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }};">
                    <div class="relative mx-auto w-full max-w-sm aspect-[3/4] rounded-[28px] overflow-hidden border-2 shadow-xl"
                         style="border-color: {{ $theme->accent_color }};">
                        <img src="{{ $coverPhoto }}" alt="Foto pasangan {{ $displayCouple }}"
                             class="w-full h-full object-cover object-top">
                        <div class="absolute inset-0 bg-linear-to-t from-black/65 via-transparent to-black/10"></div>
                        <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6 text-white text-center">
                            <p class="text-[10px] uppercase tracking-[0.24em] text-white/80">{{ $theme->name }}</p>
                            <p class="{{ $fontClass }} text-2xl sm:text-3xl font-semibold mt-1 drop-shadow-md">
                                {{ $groomName }} <span class="italic font-normal" style="color: {{ $theme->accent_color }};">&amp;</span> {{ $brideName }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-[1fr_auto_1fr] items-start gap-3 text-center">
                        <div class="min-w-0">
                            <span class="inline-block text-[10px] uppercase tracking-[0.2em] font-semibold" style="color: {{ $theme->accent_color }};">Mempelai Pria</span>
                            <h3 class="{{ $fontClass }} text-2xl sm:text-3xl font-semibold mt-1 break-words">{{ $groomFullName }}</h3>
                            <p class="text-xs mt-2 leading-relaxed" style="color: {{ $mutedColor }};">
                                <strong style="color: {{ $theme->text_color }};">{{ $groomParents }}</strong>
                            </p>
                            <span class="mt-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-medium border max-w-full"
                                  style="border-color: {{ $surfaceBorder }}; color: {{ $mutedColor }};">
                                <span>Instagram</span> • <strong class="truncate">{{ $groomHandle }}</strong>
                            </span>
                        </div>

                        <div class="{{ $fontClass }} text-3xl sm:text-4xl italic font-light pt-5" style="color: {{ $theme->accent_color }};">&amp;</div>

                        <div class="min-w-0">
                            <span class="inline-block text-[10px] uppercase tracking-[0.2em] font-semibold" style="color: {{ $theme->accent_color }};">Mempelai Wanita</span>
                            <h3 class="{{ $fontClass }} text-2xl sm:text-3xl font-semibold mt-1 break-words">{{ $brideFullName }}</h3>
                            <p class="text-xs mt-2 leading-relaxed" style="color: {{ $mutedColor }};">
                                <strong style="color: {{ $theme->text_color }};">{{ $brideParents }}</strong>
                            </p>
                            <span class="mt-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-medium border max-w-full"
                                  style="border-color: {{ $surfaceBorder }}; color: {{ $mutedColor }};">
                                <span>Instagram</span> • <strong class="truncate">{{ $brideHandle }}</strong>
                            </span>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </section>

        {{-- Section C: Event Schedule with Real Venue Banner & Dresscode --}}
        <section id="sec-event" class="reveal-block rounded-[34px] overflow-hidden border text-center"
                 style="background-color: {{ $theme->surface_color }}; border-color: {{ $surfaceBorder }};">
            {{-- Real Venue Photo Header --}}
            <div class="h-44 relative overflow-hidden"
                 style="background-color: {{ $theme->bg_color }};">
                @if ($venuePhoto)
                    <img src="{{ $venuePhoto }}" alt="{{ $theme->event_venue }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <span class="text-xs uppercase tracking-widest font-bold"
                              style="color: {{ $theme->accent_color }};">
                            {{ strtoupper(substr($theme->event_venue, 0, 1) . substr($theme->event_venue, -1)) }}
                        </span>
                    </div>
                @endif
                <div class="absolute inset-0 bg-linear-to-t from-black/85 via-black/45 to-black/15 flex flex-col justify-end p-6 text-white text-left">
                    <p class="text-[10px] uppercase tracking-[0.25em] text-gold font-semibold drop-shadow-xs">Catat Tanggalnya</p>
                    <h2 class="{{ $fontClass }} text-3xl font-semibold drop-shadow-md">Rangkaian Acara &amp; Lokasi</h2>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <div class="grid grid-cols-1 {{ count($locations) > 1 ? 'sm:grid-cols-2' : '' }} gap-4 text-left">
                    @foreach ($locations as $loc)
                        <div class="p-5 rounded-2xl border" style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }};">
                            <span class="text-[10px] uppercase tracking-widest font-bold px-2.5 py-1 rounded-full"
                                  style="background-color: {{ $theme->accent_color }}22; color: {{ $theme->accent_color }};">
                                {{ $loc['label'] ?? 'Acara Pernikahan' }}
                            </span>
                            @php
                                $event = $isClient ? ($loop->first ? $invitation->akad_at : $invitation->reception_at) : null;
                                $localEvent = $event?->copy()->timezone($invitation->timezone)->locale('id');
                            @endphp
                            <p class="font-bold text-sm mt-3">{{ $localEvent?->translatedFormat('l, d F Y') ?? $displayDate }}</p>
                            @if (!empty($loc['time_range']))
                                <p class="text-xs mt-1 font-medium" style="color: {{ $theme->accent_color }};">{{ $loc['time_range'] }}</p>
                            @else
                                <p class="text-xs mt-1 font-medium" style="color: {{ $theme->accent_color }};">{{ $localEvent?->format('H.i') }} {{ $tzLabel }}</p>
                            @endif
                            <p class="text-xs font-semibold mt-3">{{ $loc['venue'] ?? $theme->event_venue }}</p>
                            <p class="text-[11px] mt-0.5 leading-relaxed" style="color: {{ $mutedColor }};">{{ $loc['address'] ?? '' }}</p>
                            @if (!empty($loc['maps_url']))
                                <a href="{{ $loc['maps_url'] }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1 text-[11px] font-bold mt-2.5 hover:underline"
                                   style="color: {{ $theme->accent_color }};">
                                    Petunjuk Arah ↗
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- Embedded Google Maps Preview --}}
                <div class="mt-5 rounded-2xl overflow-hidden border h-52" style="border-color: {{ $surfaceBorder }};">
                    <iframe title="Peta Lokasi {{ $primaryVenue }}"
                            src="https://maps.google.com/maps?q={{ urlencode($primaryVenue) }}&t=&z=14&ie=UTF8&iwloc=&output=embed"
                            class="w-full h-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

                {{-- Dresscode Guide --}}
                <div class="mt-5 p-4 rounded-2xl border flex flex-wrap items-center justify-between gap-3"
                     style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }};">
                    <div class="text-left">
                        <p class="text-[10px] uppercase tracking-wider font-bold" style="color: {{ $theme->accent_color }};">Busana Tamu</p>
                        <p class="text-xs mt-0.5" style="color: {{ $mutedColor }};">Busana Formal / Batik / Nuansa Warna Acara</p>
                    </div>
                    <div class="flex items-center gap-1.5">
                        @foreach (($theme->color_palette ?? []) as $hex)
                            <span class="w-6 h-6 rounded-full shadow-xs {{ $theme->is_dark ? 'ring-1 ring-white/40' : 'border border-black/20' }}" style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="https://maps.google.com/?q={{ urlencode($primaryVenue) }}" target="_blank" rel="noopener"
                       class="px-5 py-2.5 rounded-full text-xs font-bold transition shadow-sm"
                       style="background-color: {{ $theme->accent_color }}; color: {{ $theme->is_dark ? '#141210' : '#FFFFFF' }};">
                        Petunjuk Google Maps ↗
                    </a>
                    <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text={{ urlencode('Pernikahan ' . $displayCouple) }}&location={{ urlencode($primaryVenue) }}"
                       target="_blank" rel="noopener"
                       class="px-5 py-2.5 rounded-full text-xs font-semibold border transition"
                       style="border-color: {{ $theme->accent_color }}; color: {{ $theme->accent_color }};">
                        Simpan ke Kalender
                    </a>
                </div>
            </div>
        </section>

        {{-- Section D: Real Prewedding Photo Gallery with Lightbox Zoom --}}
        @if (count($galleryPhotos) > 0)
        <section id="sec-gallery" class="reveal-block rounded-[34px] p-6 sm:p-8 border"
                 style="background-color: {{ $theme->surface_color }}; border-color: {{ $surfaceBorder }};">
            <div class="text-center mb-6">
                <p class="text-[11px] uppercase tracking-[0.26em] font-semibold" style="color: {{ $theme->accent_color }};">Our Moments</p>
                <h2 class="{{ $fontClass }} text-3xl sm:text-4xl font-semibold mt-1">Galeri Prewedding</h2>
                <p class="text-xs mt-1" style="color: {{ $mutedColor }};">Klik foto untuk memperbesar momen bahagia kami.</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                @foreach ($galleryPhotos as $gIdx => $gp)
                    <button type="button" onclick="openLightbox({{ $gIdx }})"
                            class="group relative overflow-hidden rounded-2xl border cursor-pointer {{ $gIdx === 0 || $gIdx === 3 ? 'aspect-[3/4]' : 'aspect-square sm:aspect-[3/4]' }}"
                            style="border-color: {{ $surfaceBorder }};">
                        <img src="{{ $gp['src'] }}" alt="{{ $gp['caption'] }}"
                             class="w-full h-full object-cover object-top transition duration-500 group-hover:scale-110" loading="lazy">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition flex items-end p-2.5">
                            <span class="text-[10px] text-white font-medium opacity-0 group-hover:opacity-100 transition text-left leading-tight">
                                {{ $gp['caption'] }}
                            </span>
                        </div>
                    </button>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Section E: Love Story Timeline (Feature Gated) --}}
        @if ($allowLoveStory)
        <section class="reveal-block rounded-[34px] p-7 sm:p-9 border"
                 style="background-color: {{ $theme->surface_color }}; border-color: {{ $surfaceBorder }};">
            <div class="text-center mb-7">
                <p class="text-[11px] uppercase tracking-[0.26em] font-semibold" style="color: {{ $theme->accent_color }};">Our Journey</p>
                <h2 class="{{ $fontClass }} text-3xl font-semibold mt-1">Kisah Cinta Kami</h2>
            </div>

            <div class="space-y-5">
                @foreach ($loveStories as $story)
                    <div class="flex items-start gap-4 p-4 rounded-2xl border" style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }};">
                        @if (!empty($story['img']))
                            <img src="{{ $story['img'] }}" alt="{{ $story['year'] }}" class="w-16 h-20 rounded-xl object-cover shrink-0 shadow-xs" loading="lazy">
                        @endif
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider" style="color: {{ $theme->accent_color }};">{{ $story['year'] }}</h4>
                            <p class="text-xs mt-1.5 leading-relaxed" style="color: {{ $mutedColor }};">{{ $story['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Section F: Digital Envelope (Feature Gated) --}}
        @if ($allowGift)
        <section id="sec-gift" class="reveal-block rounded-[34px] p-7 sm:p-9 border text-center"
                 style="background-color: {{ $theme->surface_color }}; border-color: {{ $surfaceBorder }};">
            <p class="text-[11px] uppercase tracking-[0.26em] font-semibold" style="color: {{ $theme->accent_color }};">Hadiah Pernikahan</p>
            <h2 class="{{ $fontClass }} text-3xl font-semibold mt-1">Amplop Digital</h2>
            <p class="text-xs sm:text-sm mt-2 max-w-md mx-auto leading-relaxed" style="color: {{ $mutedColor }};">
                Doa restu Anda merupakan karunia terindah bagi kami. Namun jika memberi adalah ungkapan tanda kasih, Anda dapat menggunakan informasi berikut.
            </p>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-left">
                @if ($isClient && $invitation->qris_path)
                    <img class="mx-auto max-w-full rounded-xl" src="{{ asset('storage/'.$invitation->qris_path) }}" alt="QRIS mempelai">
                @endif
                @foreach ($bankAccounts as $idx => $acc)
                    <div class="rounded-2xl p-5 text-white shadow-xl relative overflow-hidden flex flex-col justify-between min-h-[188px]"
                         style="background: {{ $idx % 2 === 0 ? 'linear-gradient(135deg, #0D2E6B 0%, #164EA6 55%, #0A224F 100%)' : 'linear-gradient(135deg, #0F1F3D 0%, #1C3764 55%, #8E6E2D 100%)' }};">
                        <div class="pointer-events-none absolute -right-10 -top-10 w-36 h-36 rounded-full bg-white/10"></div>
                        <div class="flex items-center justify-between">
                            <span class="font-bold tracking-widest text-sm {{ $idx % 2 === 1 ? 'text-amber-300' : '' }}">{{ $acc['bank'] }}</span>
                            <svg class="w-9 h-7 opacity-90" viewBox="0 0 42 30" fill="none">
                                <rect x="1" y="1" width="40" height="28" rx="5" fill="#E5C068" stroke="#F8E2A0" stroke-width="1"/>
                                <path d="M1 11 H41 M1 19 H41 M15 1 V29 M27 1 V29" stroke="#B68B30" stroke-width="1"/>
                            </svg>
                        </div>
                        <div class="my-4">
                            <p class="font-mono text-lg font-bold tracking-[0.14em] drop-shadow-xs">{{ $acc['number'] }}</p>
                            <p class="text-[11px] text-white/85 uppercase tracking-wider mt-1">{{ $acc['holder'] }}</p>
                        </div>
                        <button type="button" onclick="copyBankNumber(this, '{{ preg_replace('/\D+/', '', $acc['number']) }}')"
                                class="w-full py-2 rounded-xl bg-white/15 hover:bg-white/25 backdrop-blur-xs text-[11px] font-semibold text-white transition cursor-pointer border border-white/20">
                            Salin Nomor Rekening
                        </button>
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Section G: Live Interactive RSVP & Guestbook (Feature Gated) --}}
        @if ($allowRsvp)
        <section id="sec-rsvp" class="reveal-block rounded-[34px] p-7 sm:p-9 border"
                 style="background-color: {{ $theme->surface_color }}; border-color: {{ $surfaceBorder }};">
            <div class="text-center">
                <p class="text-[11px] uppercase tracking-[0.26em] font-semibold" style="color: {{ $theme->accent_color }};">Buku Tamu &amp; RSVP</p>
                <h2 class="{{ $fontClass }} text-3xl sm:text-4xl font-semibold mt-1">Ucapan &amp; Konfirmasi Kehadiran</h2>
            </div>

            <div class="grid grid-cols-3 gap-3 mt-6 text-center">
                <div class="p-3 rounded-2xl border" style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }};">
                    <p id="stat-hadir" class="text-xl font-bold" style="color: {{ $theme->accent_color }};">{{ $rsvpStats['hadir'] }}</p>
                    <p class="text-[11px]" style="color: {{ $mutedColor }};">Hadir</p>
                </div>
                <div class="p-3 rounded-2xl border" style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }};">
                    <p id="stat-ragu" class="text-xl font-bold">{{ $rsvpStats['ragu'] }}</p>
                    <p class="text-[11px]" style="color: {{ $mutedColor }};">Masih Ragu</p>
                </div>
                <div class="p-3 rounded-2xl border" style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }};">
                    <p id="stat-tidak" class="text-xl font-bold">{{ $rsvpStats['tidak_hadir'] }}</p>
                    <p class="text-[11px]" style="color: {{ $mutedColor }};">Berhalangan</p>
                </div>
            </div>

            @if (($remainingGuests ?? null) === 0)
                <p class="mt-6 text-center text-sm">Kuota {{ $plan['guests'] }} tamu RSVP telah terpenuhi. Silakan hubungi mempelai untuk konfirmasi.</p>
            @else
            <form id="rsvpForm" action="{{ $rsvpAction }}" method="POST" class="mt-6 space-y-3.5">
                @csrf
                <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Anda</label>
                    <input type="text" name="guest_name" required
                           value="{{ $guestName !== 'Bapak/Ibu/Saudara/i' ? $guestName : '' }}"
                           placeholder="Tulis nama Anda..."
                           class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none"
                           style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }}; color: {{ $theme->text_color }};">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Konfirmasi Kehadiran</label>
                        <select name="attendance" class="w-full px-3 py-2.5 rounded-xl border text-sm focus:outline-none"
                                style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }}; color: {{ $theme->text_color }};">
                            <option value="hadir">Akan Hadir</option>
                            <option value="ragu">Masih Ragu</option>
                            <option value="tidak_hadir">Berhalangan Hadir</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Jumlah Tamu</label>
                        <select name="guest_count" class="w-full px-3 py-2.5 rounded-xl border text-sm focus:outline-none"
                                style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }}; color: {{ $theme->text_color }};">
                            @for ($guests = 1; $guests <= min($remainingGuests ?? PHP_INT_MAX, config('packages.guests_per_response')); $guests++)
                                <option value="{{ $guests }}" @selected($guests === 2)>{{ $guests }} orang</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Ucapan &amp; Doa</label>
                    <textarea name="message" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..."
                              class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none"
                              style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }}; color: {{ $theme->text_color }};"></textarea>
                </div>

                <button type="submit" id="rsvpSubmitBtn"
                        class="w-full py-3 rounded-xl text-xs font-bold uppercase tracking-wider shadow-md transition cursor-pointer"
                        style="background-color: {{ $theme->accent_color }}; color: {{ $theme->is_dark ? '#141210' : '#FFFFFF' }};">
                    Kirim Ucapan &amp; Konfirmasi
                </button>
                <p id="rsvpFeedback" class="hidden text-xs text-center font-semibold pt-1" style="color: {{ $theme->accent_color }};"></p>
            </form>
            @endif

            <div id="wishesList" class="mt-7 space-y-3 max-h-[380px] overflow-y-auto pr-1">
                @foreach ($wishes as $wish)
                    <div class="p-4 rounded-2xl border" style="background-color: {{ $theme->bg_color }}; border-color: {{ $surfaceBorder }};">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-bold">{{ $wish->guest_name }}</p>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold"
                                  style="background-color: {{ $theme->accent_color }}22; color: {{ $theme->accent_color }};">
                                {{ $wish->attendance_label }} • {{ $wish->guest_count }} org
                            </span>
                        </div>
                        <p class="text-xs mt-1.5 leading-relaxed" style="color: {{ $mutedColor }};">{{ $wish->message }}</p>
                        <p class="text-[10px] mt-2 opacity-55">{{ $wish->created_at->diffForHumans() }}</p>
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Footer Credit --}}
        <footer class="text-center pt-4 pb-8">
            <p class="{{ $fontClass }} text-3xl font-semibold">{{ $displayCouple }}</p>
            <p class="text-xs mt-1.5" style="color: {{ $mutedColor }};">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.</p>
            @if ($legacy)
            <p class="text-[11px] mt-4 opacity-60">Dibuat dengan penuh cinta menggunakan <a href="{{ route('home') }}" class="underline"><strong>InviteSpace</strong></a></p>
            @elseif ($plan['watermark'])
                <p class="text-[11px] mt-4 opacity-60">Dibuat dengan InviteSpace</p>
            @endif
        </footer>
    </main>

    {{-- Fullscreen Gallery Lightbox Modal --}}
    @if (count($galleryPhotos) > 0)
    <div id="galleryLightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/90 backdrop-blur-md p-4">
        <button type="button" onclick="closeLightbox()" class="absolute top-5 right-5 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white text-xl flex items-center justify-center cursor-pointer">&times;</button>
        <button type="button" onclick="stepLightbox(-1)" class="absolute left-3 sm:left-6 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white text-lg flex items-center justify-center cursor-pointer">&#8249;</button>
        <div class="max-w-2xl w-full flex flex-col items-center">
            <img id="lightboxImg" src="" alt="" class="max-h-[78vh] w-auto rounded-2xl shadow-2xl object-contain">
            <p id="lightboxCaption" class="text-white/85 text-xs sm:text-sm mt-3 text-center"></p>
        </div>
        <button type="button" onclick="stepLightbox(1)" class="absolute right-3 sm:right-6 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white text-lg flex items-center justify-center cursor-pointer">&#8250;</button>
    </div>
    @endif

    @if ($allowMusic)
    {{-- Expandable Mini Indonesian Song Player Drawer (always mounted with real dimensions for YouTube IFrame API) --}}
    <div id="musicPlayerDrawer"
         class="fixed bottom-36 right-4 sm:right-6 z-40 w-72 sm:w-80 rounded-3xl bg-ink/95 backdrop-blur-md text-ivory border border-white/15 shadow-2xl p-3.5 transition-all duration-300 opacity-0 pointer-events-none translate-y-3">
        <div class="flex items-center justify-between gap-2 mb-2.5">
            <div class="min-w-0">
                <p class="text-[9px] uppercase tracking-widest text-gold font-bold">Lagu Pernikahan Indonesia</p>
                <p id="drawerTrackTitle" class="text-xs font-bold text-white truncate">{{ $music['title'] }}</p>
                <p id="drawerTrackSubtitle" class="text-[10px] text-ivory/70 truncate">{{ $music['subtitle'] }}</p>
            </div>
            <button type="button" onclick="toggleMusicDrawer(false)"
                    title="Kecilkan Pemutar (Lagu tetap berjalan)"
                    class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 text-ivory/80 hover:text-white flex items-center justify-center text-xs shrink-0 cursor-pointer">
                ✕
            </button>
        </div>

        {{-- Live Compact YouTube Embed Frame --}}
        <div class="relative w-full aspect-video rounded-2xl overflow-hidden bg-black border border-white/10">
            <div id="ytDemoMount" class="w-full h-full"></div>
            <div id="offlineSynthOverlay" class="hidden absolute inset-0 bg-ink/90 flex-col items-center justify-center text-center p-3">
                <span class="text-2xl text-gold">♫</span>
                <p class="text-xs font-semibold text-white mt-1">Mode Instrumen Offline</p>
                <p class="text-[10px] text-ivory/65 mt-0.5">Memutar audio instrumen bawaan</p>
            </div>
        </div>

        {{-- Pemutar lagu tetap 1 per template (tidak ada switcher ganti lagu) --}}
        <div class="mt-2.5 flex items-center justify-center gap-2">
            <button type="button" id="drawerPlayBtn" onclick="toggleWeddingMusic()" title="Putar / Jeda Lagu"
                    class="px-3.5 h-8 rounded-full bg-gold hover:bg-white text-ink font-bold text-[11px] flex items-center justify-center cursor-pointer transition">
                ▶ Putar
            </button>
            <label class="flex items-center gap-1.5 text-[10px] text-ivory/75">
                <span>🔊</span>
                <input type="range" min="0" max="100" value="80"
                       oninput="weddingPlayer.setVolume(this.value)"
                       aria-label="Volume Lagu"
                       class="w-16 accent-gold cursor-pointer">
            </label>
        </div>
    </div>

    {{-- Floating Spinning Vinyl Music Control Pill --}}
    <div id="floatingMusicFab"
         class="fixed bottom-20 right-4 sm:right-6 z-40 hidden items-center gap-1.5 pl-2 pr-2 py-1.5 rounded-full bg-ink/92 backdrop-blur-md text-ivory border border-white/15 shadow-2xl">
        <button type="button" onclick="toggleWeddingMusic()"
                title="Putar / Jeda Lagu Pernikahan"
                class="flex items-center gap-2 pr-1 cursor-pointer">
            <span id="vinylDisc" class="w-8 h-8 rounded-full flex items-center justify-center border-2 border-gold/60 bg-ink text-gold text-xs shrink-0">
                ♫
            </span>
            <span class="text-left leading-tight hidden sm:block">
                <span id="fabTrackTitle" class="block text-[11px] font-bold text-white max-w-[140px] truncate">{{ $music['title'] }}</span>
                <span id="fabTrackSubtitle" class="block text-[9px] text-ivory/65 max-w-[140px] truncate">{{ $music['artist'] }}</span>
            </span>
        </button>
        <button type="button" id="drawerToggleBtn" onclick="toggleMusicDrawer()"
                title="Ganti Lagu Indo & Mini Player"
                class="px-2.5 py-1.5 rounded-full bg-white/10 hover:bg-gold hover:text-ink text-[10px] font-semibold text-ivory transition cursor-pointer">
            Pemutar ▴
        </button>
    </div>

    @endif
    {{-- Bottom Mobile-Style Navigation Dock --}}
    <nav id="bottomDock" class="fixed bottom-4 left-1/2 -translate-x-1/2 z-30 hidden bg-ink/92 backdrop-blur-md text-ivory rounded-full px-2.5 py-2 shadow-2xl border border-white/15 items-center gap-0.5 text-[11px] font-semibold">
        <a href="#sec-home" class="px-2.5 py-1.5 rounded-full hover:bg-white/15 transition">Sampul</a>
        <a href="#sec-couple" class="px-2.5 py-1.5 rounded-full hover:bg-white/15 transition">Mempelai</a>
        <a href="#sec-event" class="px-2.5 py-1.5 rounded-full hover:bg-white/15 transition">Acara</a>
        @if (count($galleryPhotos) > 0)
        <a href="#sec-gallery" class="px-2.5 py-1.5 rounded-full hover:bg-white/15 transition">Galeri</a>
        @endif
        @if ($allowGift)
        <a href="#sec-gift" class="px-2.5 py-1.5 rounded-full hover:bg-white/15 transition">Hadiah</a>
        @endif
        @if ($allowRsvp)
        <a href="#sec-rsvp" class="px-3 py-1.5 rounded-full bg-gold text-ink transition">RSVP</a>
        @endif
    </nav>

    @if ($allowMusic)
    <script src="/js/wedding-music.js?v={{ filemtime(public_path('js/wedding-music.js')) }}"></script>
    <script>
        // 0. Indonesian Wedding Song Player (YouTube Full Vocal + Offline Synth Backup)
        const weddingMusicCatalog = @json($musicCatalog);
        const weddingPlayer = window.InviteSpaceMusic.createPlayer(@json($music['preset']), {
            tracks: weddingMusicCatalog,
            mountElementId: 'ytDemoMount'
        });

        let musicDrawerOpen = false;
        function toggleMusicDrawer(forceState) {
            const drawer = document.getElementById('musicPlayerDrawer');
            const toggleBtn = document.getElementById('drawerToggleBtn');
            musicDrawerOpen = typeof forceState === 'boolean' ? forceState : !musicDrawerOpen;

            if (drawer) {
                drawer.classList.toggle('opacity-0', !musicDrawerOpen);
                drawer.classList.toggle('pointer-events-none', !musicDrawerOpen);
                drawer.classList.toggle('translate-y-3', !musicDrawerOpen);
                drawer.classList.toggle('opacity-100', musicDrawerOpen);
                drawer.classList.toggle('pointer-events-auto', musicDrawerOpen);
                drawer.classList.toggle('translate-y-0', musicDrawerOpen);
            }
            if (toggleBtn) {
                toggleBtn.textContent = musicDrawerOpen ? 'Tutup ▾' : 'Buka ▾';
            }
        }

        weddingPlayer.onStateChange(({ isPlaying, isLoading, preset, title, artist, subtitle, type }) => {
            const indicator = document.getElementById('musicIndicator');
            const label = document.getElementById('musicLabel');
            const vinyl = document.getElementById('vinylDisc');
            const fabTitle = document.getElementById('fabTrackTitle');
            const fabSub = document.getElementById('fabTrackSubtitle');
            const drawerTitle = document.getElementById('drawerTrackTitle');
            const drawerSub = document.getElementById('drawerTrackSubtitle');
            const drawerPlayBtn = document.getElementById('drawerPlayBtn');
            const coverTrackLabel = document.getElementById('coverTrackLabel');
            const topSelect = document.getElementById('musicPresetSelect');
            const drawerSelect = document.getElementById('drawerMusicSelect');
            const offlineOverlay = document.getElementById('offlineSynthOverlay');

            const fullTitle = artist ? `${title} — ${artist}` : title;
            if (topSelect && topSelect.value !== preset) topSelect.value = preset;
            if (drawerSelect && drawerSelect.value !== preset) drawerSelect.value = preset;
            if (coverTrackLabel) coverTrackLabel.textContent = fullTitle;

            if (label) {
                label.textContent = isLoading
                    ? `Memuat ${title}...`
                    : (isPlaying ? `♫ ${fullTitle}` : `Jeda • ${title}`);
            }
            if (fabTitle) fabTitle.textContent = title;
            if (fabSub) {
                fabSub.textContent = isLoading
                    ? 'Memuat lagu...'
                    : (isPlaying ? `Diputar • ${artist || subtitle}` : `Dijeda • ${artist || subtitle}`);
            }
            if (drawerTitle) drawerTitle.textContent = fullTitle;
            if (drawerSub) {
                drawerSub.textContent = isLoading
                    ? 'Menghubungkan pemutar lagu...'
                    : (isPlaying ? `Sedang diputar • ${subtitle}` : `Dijeda • ${subtitle}`);
            }
            if (drawerPlayBtn) {
                drawerPlayBtn.textContent = isLoading ? 'Memuat...' : (isPlaying ? '❚❚ Jeda' : '▶ Putar');
            }
            if (offlineOverlay) {
                const isOfflineMode = type === 'synth';
                offlineOverlay.classList.toggle('hidden', !isOfflineMode);
                offlineOverlay.classList.toggle('flex', isOfflineMode);
            }

            if (isPlaying || isLoading) {
                indicator?.classList.remove('bg-white/40');
                indicator?.classList.add('bg-gold', 'animate-pulse');
            } else {
                indicator?.classList.add('bg-white/40');
                indicator?.classList.remove('bg-gold', 'animate-pulse');
            }

            if (isPlaying) {
                vinyl?.classList.add('animate-spin');
                if (vinyl) vinyl.style.animationDuration = '5s';
            } else {
                vinyl?.classList.remove('animate-spin');
            }
        });

        function toggleWeddingMusic() { weddingPlayer.toggle(); }
        function changeWeddingTrack(preset) { weddingPlayer.setPreset(preset, true); }

    </script>
    @endif
    <script>
        // 1. Open Cover Animation & Auto-Start Theme Wedding Music
        function openInvitation() {
            const cover = document.getElementById('invitationCover');
            const content = document.getElementById('invitationContent');
            const dock = document.getElementById('bottomDock');


            cover.classList.add('opacity-0', '-translate-y-8', 'pointer-events-none');
            setTimeout(() => cover.classList.add('hidden'), 650);
            content.classList.remove('opacity-0');
            dock.classList.remove('hidden');
            dock.classList.add('flex');
            @if ($allowMusic)
            const fab = document.getElementById('floatingMusicFab');
            fab.classList.remove('hidden');
            fab.classList.add('flex');
            weddingPlayer.start();
            @endif
            initScrollReveal();
        }

        // Scroll Reveal Animations
        function initScrollReveal() {
            const blocks = document.querySelectorAll('.reveal-block');
            if (!('IntersectionObserver' in window)) {
                blocks.forEach(b => b.classList.add('is-visible'));
                return;
            }
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            blocks.forEach(b => observer.observe(b));
        }

        // 2. Live Countdown Timer (Reads real event ISO date & timezone in client mode)
        const serverTargetIso = @json($countdownIso);
        const targetDate = serverTargetIso ? new Date(serverTargetIso) : new Date(Date.now() + 48 * 24 * 60 * 60 * 1000);
        function updateCountdown() {
            const diff = Math.max(0, targetDate - new Date());
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const minutes = Math.floor((diff / (1000 * 60)) % 60);
            const seconds = Math.floor((diff / 1000) % 60);
            document.getElementById('cd-days').textContent = String(days).padStart(2, '0');
            document.getElementById('cd-hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('cd-minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('cd-seconds').textContent = String(seconds).padStart(2, '0');
        }
        updateCountdown();
        setInterval(updateCountdown, 1000);

        // 3. Lightbox Gallery Controls
        const galleryItems = @json($galleryPhotos);
        let currentLightboxIdx = 0;

        function openLightbox(idx) {
            currentLightboxIdx = idx;
            const modal = document.getElementById('galleryLightbox');
            renderLightbox();
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeLightbox() {
            const modal = document.getElementById('galleryLightbox');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        function stepLightbox(dir) {
            currentLightboxIdx = (currentLightboxIdx + dir + galleryItems.length) % galleryItems.length;
            renderLightbox();
        }
        function renderLightbox() {
            const item = galleryItems[currentLightboxIdx];
            document.getElementById('lightboxImg').src = item.src;
            document.getElementById('lightboxCaption').textContent = `${item.caption} (${currentLightboxIdx + 1}/${galleryItems.length})`;
        }
        document.getElementById('galleryLightbox')?.addEventListener('click', (e) => {
            if (e.target.id === 'galleryLightbox') closeLightbox();
        });

        @if ($allowGift)
        // 4. Copy Bank Account Number
        function copyBankNumber(btn, number) {
            navigator.clipboard.writeText(number).then(() => {
                const orig = btn.textContent;
                btn.textContent = '✓ Nomor Rekening Tersalin!';
                setTimeout(() => btn.textContent = orig, 2000);
            });
        }

        @endif
        // 5. AJAX RSVP & Wish Submission (Persisted in Laravel SQLite!)
        const rsvpForm = document.getElementById('rsvpForm');
        rsvpForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = document.getElementById('rsvpSubmitBtn');
            const feedback = document.getElementById('rsvpFeedback');
            const formData = new FormData(rsvpForm);
            submitBtn.disabled = true;
            submitBtn.textContent = 'Mengirim...';

            try {
                const res = await fetch(rsvpForm.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const data = await res.json();
                if (!res.ok) {
                    feedback.textContent = data.message || 'Gagal mengirim ucapan, mohon cek isian Anda.';
                    feedback.classList.remove('hidden');
                    return;
                }

                document.getElementById('stat-hadir').textContent = data.stats.hadir;
                document.getElementById('stat-ragu').textContent = data.stats.ragu;
                document.getElementById('stat-tidak').textContent = data.stats.tidak_hadir;

                const list = document.getElementById('wishesList');
                const card = document.createElement('div');
                card.className = 'p-4 rounded-2xl border animate-fade-up';
                card.style.backgroundColor = @json($theme->bg_color);
                card.style.borderColor = @json($surfaceBorder);

                const header = document.createElement('div');
                header.className = 'flex items-center justify-between gap-2';
                const nameEl = document.createElement('p');
                nameEl.className = 'text-xs font-bold';
                nameEl.textContent = data.wish.guest_name;
                const badgeEl = document.createElement('span');
                badgeEl.className = 'px-2 py-0.5 rounded-full text-[10px] font-semibold';
                badgeEl.style.backgroundColor = @json($theme->accent_color) + '22';
                badgeEl.style.color = @json($theme->accent_color);
                badgeEl.textContent = `${data.wish.attendance_label} • ${data.wish.guest_count} org`;
                header.append(nameEl, badgeEl);

                const msgEl = document.createElement('p');
                msgEl.className = 'text-xs mt-1.5 leading-relaxed';
                msgEl.style.color = @json($mutedColor);
                msgEl.textContent = data.wish.message;

                const timeEl = document.createElement('p');
                timeEl.className = 'text-[10px] mt-2 opacity-55';
                timeEl.textContent = data.wish.created_at;

                card.append(header, msgEl, timeEl);
                if (!data.pending_moderation) {
                    list.prepend(card);
                }

                rsvpForm.reset();
                feedback.textContent = data.pending_moderation
                    ? '✓ Terima kasih! Konfirmasi tersimpan & ucapan menunggu persetujuan mempelai.'
                    : '✓ Terima kasih! Ucapan dan RSVP Anda berhasil tersimpan.';
                feedback.classList.remove('hidden');
            } catch (err) {
                feedback.textContent = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
                feedback.classList.remove('hidden');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Kirim Ucapan & Konfirmasi';
            }
        });
    </script>
</body>
</html>
