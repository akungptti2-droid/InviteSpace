@props(['theme', 'viewerTier', 'liked' => false])

@php
    $plan = $theme->minimumPlan();
@endphp

<article data-theme-card @if ($plan['cartoon']) data-theme-motion @endif
         class="group flex h-full flex-col overflow-hidden rounded-2xl border border-sand/80 bg-surface shadow-[0_1px_3px_rgba(0,0,0,0.04)] transition-all duration-300 hover:-translate-y-1 hover:border-sage hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.1),0_8px_10px_-6px_rgba(0,0,0,0.1)]"
         data-category="{{ $theme->category->slug }}">
    <div class="template-preview">
        <a href="{{ route('demo.show', $theme) }}" aria-label="Pratinjau {{ $theme->name }}" class="template-print group-hover:scale-[1.02] transition-transform duration-500">
            <x-theme-artwork :theme="$theme" :scatter="$plan['cartoon']" />
        </a>
        <span class="absolute top-3 left-3 rounded-lg bg-surface/95 px-3 py-2 text-[10px] font-bold tracking-wider text-pine uppercase shadow-sm">
            {{ $plan['name'] }}
        </span>
        <button type="button"
                aria-label="Simpan {{ $theme->name }} ke favorit" aria-pressed="{{ $liked ? 'true' : 'false' }}"
                onclick="toggleThemeLike(this, '{{ route('themes.like', $theme) }}')"
                class="absolute top-3 right-3 flex min-h-10 items-center gap-1.5 rounded-xl border px-3 text-xs font-semibold shadow-sm hover:border-pine {{ $liked ? 'text-pine border-gold bg-ivory' : 'text-muted border-transparent bg-surface/95 hover:text-pine' }}"
                title="Simpan ke Favorit">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="{{ $liked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
            </svg>
            <span data-like-count>{{ $theme->likes_count }}</span>
        </button>
    </div>

    <div class="flex flex-1 flex-col p-5">
        <div>
            <div class="flex items-center justify-between gap-2 text-[11px] font-semibold text-muted">
                <span class="text-pine">{{ $theme->category->name }}</span>
                <span>{{ $theme->code }}</span>
            </div>
            <a href="{{ route('catalog.show', $theme) }}" class="block mt-1 min-h-[2.2rem] flex items-center group/title">
                <h3 class="w-full truncate font-editorial text-[1.65rem] leading-[1.1] font-semibold text-pine transition group-hover/title:text-ink">
                    {{ $theme->name }}
                </h3>
            </a>

            @if ($theme->badge && !in_array($theme->badge, ['Eksklusif', 'Exclusive', 'Premium', 'Basic']))
                <p class="mt-2 text-xs text-muted">{{ $theme->badge }}</p>
            @endif
            @unless ($theme->allowsTier($viewerTier))
                <p class="mt-2 text-xs text-muted">Tersedia di paket {{ $plan['name'] }}</p>
            @endunless
        </div>
        <div class="mt-auto flex flex-wrap items-center justify-between gap-2 pt-5">
            <div class="flex items-center gap-1" title="Palet Warna Tema">
                @foreach (($theme->color_palette ?? []) as $hex)
                    <span class="w-4 h-4 rounded-full border border-black/15 shadow-2xs" style="background-color: {{ $hex }};"></span>
                @endforeach
            </div>
            <div class="text-right">
                <span class="text-sm font-bold text-ink">{{ \App\Models\Package::priceLabel($plan['price']) }}</span>
            </div>
        </div>

        <div class="mt-4 pt-3.5 border-t border-linen grid grid-cols-2 gap-2">
            <a href="{{ route('demo.show', $theme) }}"
               aria-label="Pratinjau {{ $theme->name }}" class="secondary-action min-h-11 px-1 text-xs">
                Pratinjau
            </a>
            <a href="{{ route('catalog.show', $theme) }}"
               aria-label="Pilih desain {{ $theme->name }}" class="primary-action min-h-11 px-1 text-xs">
                Pilih Desain
            </a>
        </div>
    </div>
</article>
