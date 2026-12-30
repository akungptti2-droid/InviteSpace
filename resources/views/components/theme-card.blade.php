@props(['theme', 'viewerTier', 'liked' => false, 'floatDelay' => 0, 'shimmerDelay' => 0.5])

@php
    $plan = $theme->minimumPlan();
    $bgClass = match($theme->category->slug) {
        'minimalis' => 'bg-[#F9F7F2]',
        'floral' => 'bg-[#F2F5F2]',
        'elegan-luxury' => 'bg-[#F7F4F0]',
        'adat-tradisional' => 'bg-[#F9F4F0]',
        'animasi-3d' => 'bg-[#F2F6F9]',
        default => 'bg-linen',
    };
@endphp

<article data-theme-card @if ($plan['cartoon']) data-theme-motion @endif
         class="theme-card-shimmer group relative flex h-full flex-col overflow-hidden rounded-[2rem] border border-[#E5DDD0] bg-white shadow-[0_12px_32px_-8px_rgba(44,62,53,0.12)] transition-all duration-500 ease-out hover:-translate-y-2 hover:shadow-[0_24px_48px_-12px_rgba(44,62,53,0.22)]"
         data-category="{{ $theme->category->slug }}"
         style="--card-float-delay: {{ $floatDelay }}s; --card-shimmer-delay: {{ $shimmerDelay }}s;">
    <div class="template-preview relative {{ $bgClass }} transition-colors duration-500">
        <a href="{{ route('demo.show', $theme) }}" aria-label="Pratinjau {{ $theme->name }}" 
           class="template-print drop-shadow-[0_16px_28px_rgba(0,0,0,0.22)] transition-all duration-700 ease-out">
            <x-theme-artwork :theme="$theme" :scatter="$plan['cartoon']" />
        </a>
        
        <div class="absolute top-4 left-4 z-10 flex flex-col gap-2">
            <span class="inline-flex items-center rounded-full bg-white/40 px-3 py-1.5 text-[10px] font-bold tracking-widest text-pine uppercase shadow-[0_4px_12px_rgba(0,0,0,0.05)] backdrop-blur-md border border-white/40">
                {{ $plan['name'] }}
            </span>
        </div>

        <button type="button"
                aria-label="Simpan {{ $theme->name }} ke favorit" aria-pressed="{{ $liked ? 'true' : 'false' }}"
                onclick="toggleThemeLike(this, '{{ route('themes.like', $theme) }}')"
                class="absolute top-4 right-4 z-10 flex size-10 items-center justify-center rounded-full border shadow-sm backdrop-blur-md transition-all duration-300 {{ $liked ? 'text-pine border-gold bg-white/90' : 'text-muted border-transparent bg-white/60 hover:bg-white hover:text-pine' }}"
                title="Simpan ke Favorit">
            <svg class="size-4.5" viewBox="0 0 24 24" fill="{{ $liked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
            </svg>
            <span class="sr-only" data-like-count>{{ $theme->likes_count }}</span>
        </button>
    </div>

    <div class="@container flex flex-1 flex-col p-5">
        <div class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider text-muted/80 uppercase">
            <span class="text-gold">{{ $theme->category->name }}</span>
            <span>{{ $theme->code }}</span>
        </div>
        
        <a href="{{ route('catalog.show', $theme) }}" class="block mt-2 group/title">
            <h3 class="font-editorial whitespace-nowrap text-[min(1.25rem,8.5cqi)] tracking-tight leading-snug font-semibold text-pine transition-colors duration-300 group-hover/title:text-gold">
                {{ $theme->name }}
            </h3>
        </a>

        @if ($theme->badge && !in_array($theme->badge, ['Eksklusif', 'Exclusive', 'Premium', 'Basic']))
            <p class="mt-2 text-xs text-muted leading-relaxed line-clamp-1 italic">{{ $theme->badge }}</p>
        @endif
        
        @unless ($theme->allowsTier($viewerTier))
            <p class="mt-1.5 flex items-center gap-1.5 text-[11px] font-medium text-muted/70">
                <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 00-2.25 2.25z" />
                </svg>
                Tersedia di paket {{ $plan['name'] }}
            </p>
        @endunless

        <div class="mt-6 flex items-center justify-between gap-4">
            <div class="flex -space-x-1">
                @foreach (($theme->color_palette ?? []) as $hex)
                    <span class="size-5 rounded-full border-2 border-white shadow-sm ring-1 ring-black/5" style="background-color: {{ $hex }};"></span>
                @endforeach
            </div>
            <span class="text-base font-extrabold text-pine tracking-tight tabular-nums">{{ \App\Models\Package::priceLabel($plan['price']) }}</span>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-3">
            <a href="{{ route('demo.show', $theme) }}"
               class="inline-flex h-11 items-center justify-center rounded-full border-2 border-sage/30 px-4 text-xs font-bold text-pine transition-all duration-300 hover:border-pine hover:bg-linen">
                Pratinjau
            </a>
            <a href="{{ route('catalog.show', $theme) }}"
               class="inline-flex h-11 items-center justify-center rounded-full bg-gradient-to-r from-[#2C3E35] to-[#3E584B] px-4 text-xs font-bold text-white shadow-[0_4px_12px_rgba(44,62,53,0.15)] transition-all duration-300 hover:scale-[1.02] hover:shadow-[0_8px_20px_rgba(44,62,53,0.25)]">
                Pilih Desain
            </a>
        </div>
    </div>
</article>
