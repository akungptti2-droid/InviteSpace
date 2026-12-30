@props(['style', 'names'])
<div class="theme-rule">
    @if ($style['pattern'] === 'kawung')
        <x-theme-emblem class="garland" symbol="janur" />
    @endif
    <x-theme-emblem :symbol="$style['divider']" :names="$names" />
    @if ($style['pattern'] === 'kawung')
        <span><b lang="jv-Java">ꦫꦲꦪꦸ</b> Rahayu</span>
    @elseif ($style['pattern'] === 'star')
        <span><b lang="ar" dir="rtl">مَوَدَّة وَرَحْمَة</b> Kasih dan sayang</span>
    @endif
</div>
