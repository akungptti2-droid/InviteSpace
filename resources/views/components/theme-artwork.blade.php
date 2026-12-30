@props(['theme', 'compact' => false])

@php
    $versioned = static function (string $path): string {
        if (!str_starts_with($path, '/images/')) {
            return $path;
        }
        $file = public_path(ltrim($path, '/'));
        return file_exists($file) && is_file($file) ? $path.'?v='.filemtime($file) : $path;
    };
    $photo = $versioned($theme->thumbnail_image ?: '/images/real/couple-bouquet.jpg');
    $style = $theme->identity();
@endphp
<div class="theme-print stationery" data-theme="{{ $style['key'] }}" data-pattern="{{ $style['pattern'] }}"
     data-layout="{{ $style['layout'] }}" data-frame="{{ $style['frame'] }}" style="{{ $style['css'] }}">
    @if ($style['frame'] === 'mihrab')
        <x-theme-emblem class="moon" symbol="crescent" />
    @endif
    <x-theme-emblem class="print-emblem" :symbol="$style['emblem']" :names="$theme->couple_names" />
    <span>{{ $style['labels']['welcome'] }}</span>
    <div class="portrait"><img src="{{ $photo }}" loading="lazy" alt="{{ $theme->name }}"></div>
    <strong>{{ $theme->couple_names }}</strong>
    @unless ($compact)
        <small>{{ $theme->event_date }}</small>
    @endunless
</div>
