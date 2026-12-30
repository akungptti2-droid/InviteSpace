@props(['theme', 'viewerTier', 'liked' => false])

@php
    $plan = $theme->minimumPlan();
    $tierBadgeStyle = match ($theme->minimumTier()) {
        'exclusive' => 'bg-ink text-gold border-gold/40',
        'eksklusif' => 'bg-forest text-ivory border-forest',
        'premium' => 'bg-gold/15 text-gold-dark border-gold/30',
        default => 'bg-linen text-muted border-sand',
    };
@endphp

<article class="group bg-white rounded-3xl border border-sand/90 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col"
         data-category="{{ $theme->category->slug }}">
    {{-- Top Mockup Preview Frame (Aspect 3:4 Portrait like our-wedding.link/design) --}}
    <div class="relative p-3.5 pb-0 bg-linear-to-b from-linen/70 to-white">
        <div class="relative aspect-[3/4] rounded-[22px] overflow-hidden border border-sand/80 shadow-md">
            <x-theme-artwork :theme="$theme" />

            {{-- Top Left Badges --}}
            <div class="absolute top-3 left-3 z-20 flex flex-col items-start gap-1.5">
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border backdrop-blur-md shadow-xs {{ $tierBadgeStyle }}">
                    {{ $plan['name'] }}
                </span>
                @if ($theme->badge && !in_array($theme->badge, ['Eksklusif', 'Exclusive', 'Premium', 'Basic']))
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/95 text-ink shadow-xs">
                        {{ $theme->badge }}
                    </span>
                @endif
            </div>

            {{-- Top Right Wishlist / Like Button --}}
            <button type="button"
                    onclick="toggleThemeLike(this, '{{ route('themes.like', $theme) }}')"
                    class="absolute top-3 right-3 z-20 inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full text-xs font-semibold border backdrop-blur-md shadow-xs transition cursor-pointer {{ $liked ? 'text-rose-600 border-rose-200 bg-rose-50' : 'text-muted border-white/70 bg-white/90 hover:text-rose-600' }}"
                    title="Simpan ke Favorit">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="{{ $liked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                </svg>
                <span data-like-count>{{ $theme->likes_count }}</span>
            </button>

            {{-- Hover Overlay Action --}}
            <div class="absolute inset-0 z-10 bg-ink/45 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col items-center justify-center gap-2.5 p-5">
                <a href="{{ route('demo.show', $theme) }}"
                   class="w-full py-2.5 px-4 rounded-full bg-white text-ink hover:bg-gold hover:text-white text-xs font-bold tracking-wide text-center shadow-lg transition flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Coba Live Demo</span>
                </a>
                <a href="{{ route('catalog.show', $theme) }}"
                   class="w-full py-2.5 px-4 rounded-full bg-forest/95 text-ivory hover:bg-ink text-xs font-semibold tracking-wide text-center shadow-lg transition">
                    Lihat Detail &amp; Pesan
                </a>
            </div>
        </div>
    </div>

    {{-- Bottom Metadata & Quick Actions --}}
    <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between gap-2 text-[11px] text-muted">
                <span class="font-medium text-gold-dark">{{ $theme->category->name }}</span>
                <span class="font-mono text-[10px] opacity-75">{{ $theme->code }}</span>
            </div>

            <a href="{{ route('catalog.show', $theme) }}" class="block mt-1 group/title">
                <h3 class="font-editorial text-xl font-semibold text-ink group-hover/title:text-gold-dark transition leading-snug">
                    {{ $theme->name }}
                </h3>
            </a>

            @unless ($theme->allowsTier($viewerTier))
                <p class="mt-2 text-xs font-semibold text-gold-dark">🔒 Tersedia di paket {{ $plan['name'] }}</p>
            @endunless

            {{-- Color Palette Swatches + Price --}}
            <div class="mt-3 flex items-center justify-between gap-2">
                <div class="flex items-center gap-1" title="Palet Warna Tema">
                    @foreach (($theme->color_palette ?? []) as $hex)
                        <span class="w-4 h-4 rounded-full border border-black/15 shadow-2xs" style="background-color: {{ $hex }};"></span>
                    @endforeach
                </div>
                <div class="text-right">
                    <span class="text-sm font-bold text-ink">{{ \App\Models\Package::priceLabel($plan['price']) }}</span>
                </div>
            </div>
        </div>

        {{-- Persistent Mobile/Desktop Action Buttons --}}
        <div class="mt-4 pt-3.5 border-t border-linen grid grid-cols-2 gap-2">
            <a href="{{ route('demo.show', $theme) }}"
               class="py-2 px-3 rounded-xl border border-sand hover:border-gold text-ink hover:text-gold-dark text-xs font-semibold text-center transition">
                Pratinjau
            </a>
            <a href="{{ route('catalog.show', $theme) }}"
               class="py-2 px-3 rounded-xl bg-forest hover:bg-ink text-ivory text-xs font-semibold text-center transition">
                Pilih Desain
            </a>
        </div>
    </div>
</article>
