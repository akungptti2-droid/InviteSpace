@props(['label' => null, 'centered' => true])

@php
    $classes = $centered ? 'mx-auto text-center' : '';
@endphp

<div class="section-heading @if ($centered) mx-auto @else @endif">
    @if ($label)
        <span class="eyebrow">
            {{ $label }}
        </span>
    @endif
    <h2 class="font-editorial mt-3 text-4xl leading-[1.04] font-semibold tracking-[-.035em] text-pine sm:text-5xl">
        {{ $slot }}
        @if ($description ?? null)
            <p class="mt-3 text-base leading-relaxed text-muted">{{ $description }}</p>
        @endif
    </h2>
</div>
