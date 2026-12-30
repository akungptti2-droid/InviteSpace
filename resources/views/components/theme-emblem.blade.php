@props(['symbol', 'names' => ''])
@if (in_array($symbol, ['wayang', 'gunungan'], true))
    <img src="{{ asset('images/themes/jawa-wayang.png') }}" alt="Wayang Jawa"
         data-emblem="{{ $symbol }}" {{ $attributes->class('wayang-art object-contain') }}>
@else
<svg {{ $attributes }} data-emblem="{{ $symbol }}" aria-hidden="true" viewBox="0 0 120 80" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round">
@switch($symbol)
    @case('pearls')
        <path d="M2 46Q31 52 60 18Q89 52 118 46M7 54Q29 62 60 31Q91 62 113 54"/>
        @foreach ([0,1] as $side)
            <g transform="{{ $side ? 'translate(120) scale(-1 1)' : '' }}">
                @foreach ([[10,46,2],[22,44,3],[34,39,4],[46,31,5]] as [$x,$y,$r])
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $r }}" fill="#fff7ea"/>
                @endforeach
            </g>
        @endforeach
        <path d="M60 10L69 22 60 34 51 22Z" fill="currentColor"/>
        <path d="M60 36V43M60 44Q46 62 60 65Q74 62 60 44" fill="#fff7ea"/>
        @break
    @case('octagram')
        <g transform="translate(60 40)">
            <rect x="-25" y="-25" width="50" height="50"/>
            <rect x="-25" y="-25" width="50" height="50" transform="rotate(45)"/>
            @for ($i = 0; $i < 8; $i++)
                <path transform="rotate({{ 45*$i }})" d="M0 -4Q-10 -13 0 -24Q10 -13 0 -4Z"/>
            @endfor
            <circle r="4" fill="currentColor"/>
        </g>
        <path d="M5 40H20M100 40H115"/>
        @break
    @case('bars')
        <path d="M4 26H116M4 40H74M4 54H92" stroke-width="4"/>
        @break
    @case('sprig')
        @foreach ([0,1] as $side)
            <g transform="{{ $side ? 'translate(120) scale(-1 1)' : '' }}">
                <path d="M66 72Q19 63 12 11M37 58Q1 59 4 30Q23 37 37 58M23 40Q16 19 35 13Q42 29 23 40M47 63Q28 45 41 35Q51 45 47 63"/>
                <path d="M11 12Q2 4 5 2Q19 1 11 12M24 53L12 41M24 35L32 21" fill="currentColor"/>
            </g>
        @endforeach
        <path d="M60 52Q32 29 50 24Q45 3 60 17Q75 3 70 24Q88 29 60 52Z"/>
        <path d="M60 66V31M60 47L49 30M60 47L71 30"/>
        @break
    @case('gadang')
        <path fill="currentColor" d="M3 4Q29 42 37 11Q60 46 83 11Q91 42 117 4L103 39H17Z"/>
        <path d="M13 40H107M20 41L24 65H96L100 41M22 59H98M29 66V74M91 66V74M49 41V65M71 41V65M53 65V48L60 43 67 48V65"/>
        <path stroke="var(--paper)" d="M13 22Q29 41 38 23Q60 48 82 23Q91 41 107 22"/>
        @foreach ([28,39,81,92] as $x)
            <path transform="translate({{ $x }} 50)" d="M0 -6L4 0 0 6 -4 0Z"/>
        @endforeach
        @break
    @case('mosque')
        <path d="M25 66H95M35 60V43Q23 30 60 12Q97 30 85 43V60M31 44H89M48 65V55Q49 49 60 46Q71 49 72 55V65M60 12V4"/>
        @foreach ([16,104] as $x)
            <path transform="translate({{ $x }})" d="M-4 66V25H4V66M-7 25L0 8 7 25ZM-7 35H7M-7 53H7M0 10V3" fill="currentColor"/>
        @endforeach
        <path d="M37 39Q36 30 60 17Q84 30 83 39Z" fill="currentColor"/>
        @break
    @case('crescent')
        <path fill="currentColor" d="M58 8A32 32 0 1 0 82 54A28 28 0 0 1 58 8ZM80 11L84 21 95 22 86 28 89 39 80 32 71 39 74 28 65 22 76 21Z"/>
        @break
    @case('seal')
        <circle cx="60" cy="40" r="32"/><circle cx="60" cy="40" r="28" stroke-dasharray="1 3"/>
        <path d="M2 40L18 30 28 40 18 50ZM92 40L102 30 118 40 102 50ZM60 1L66 8 60 15 54 8Z"/>
        <text x="60" y="48" text-anchor="middle" font-size="22" stroke="none" fill="currentColor">{{ collect(explode('&', $names))->map(fn ($name) => mb_strtoupper(mb_substr(trim($name), 0, 1)))->join('') }}</text>
        @break
    @case('stamp')
        <path stroke-width="4" stroke-dasharray="2 5" d="M18 8H82V72H18Z"/><path d="M23 13H77V67H23ZM24 63L46 31 57 47 68 38 76 59"/>
        <circle cx="86" cy="37" r="24"/><circle cx="86" cy="37" r="18" stroke-dasharray="2 3"/>
        @foreach ([26,35,44] as $y)
            <path d="M1 {{ $y }}q12 -8 23 0t23 0t23 0"/>
        @endforeach
        @break
    @case('clock')
        <circle cx="60" cy="43" r="30"/><circle cx="60" cy="43" r="25" stroke-dasharray="1 5.54"/><circle cx="60" cy="7" r="6"/><path d="M60 21V43L75 52M53 12H67"/>
        @break
    @case('key')
        <circle cx="34" cy="39" r="18"/><circle cx="34" cy="39" r="11"/><path d="M52 36H105V55H97V45H89V52H82V42H52Z"/>
        @break
    @case('candle')
        @foreach ([32,60,88] as $x)
            <g transform="translate({{ $x }} {{ $x===60 ? 0 : 14 }})">
                <path d="M-10 61V26H10V61M-15 62H15M0 27V18M-10 29Q0 43 0 31T10 33"/>
                <path class="flame" fill="currentColor" d="M0 22Q-10 19 3 2Q2 10 5 15Q7 21 0 22"/>
            </g>
        @endforeach
        @break
    @case('bouquet')
    @case('bloom')
    @case('rose')
        <path d="M2 56Q37 25 60 55Q83 25 118 56M7 53Q6 23 30 31L13 48M113 53Q114 23 90 31L107 48M18 47Q24 74 44 58Z M102 47Q96 74 76 58Z"/>
        @foreach ([32,88,60] as $x)
            <g transform="translate({{ $x }} {{ $x===60 ? 33 : 44 }}) scale({{ $x===60 ? 1 : .62 }})" fill="{{ $symbol==='rose' ? '#8d213a' : 'var(--panel)' }}">
                @for ($i=0;$i<8;$i++)
                    <ellipse cy="-13" rx="10" ry="15" transform="rotate({{ $i*45 }})"/>
                @endfor
                <circle r="11" fill="currentColor"/><path stroke="var(--panel)" d="M0 0q-6 -6 -6 0t11 4q5 -10 -6 -11"/>
            </g>
        @endforeach
        @break
    @case('janur')
        <path fill="currentColor" d="M52 76Q53 15 21 8Q49 4 60 35Q82 8 105 10Q65 30 59 76ZM44 40L20 25 50 33ZM70 47L98 28 72 38Z"/>
        <path d="M33 14V63M88 19V57" stroke-width="5" stroke-dasharray="1 6"/>
        @break
    @case('keris')
    @case('rings')
        <circle cx="46" cy="45" r="23" stroke-width="4"/><circle cx="74" cy="45" r="23" stroke-width="4"/>
        @if ($symbol==='keris')
            <path fill="currentColor" d="M55 3Q67 0 62 15L75 11 65 21Q54 25 64 35T61 53L59 72Q53 58 57 50T55 34L55 20 45 15 57 14Z"/>
        @else
            <path d="M60 28L46 13 52 6H68L74 13ZM46 13H74M54 13L60 28 66 13"/>
        @endif
        @break
    @case('heart')
        <path fill="#f36b97" d="M60 70L18 32C0 3 45 -7 60 23C75 -7 120 3 102 32Z"/><path d="M25 25Q28 12 41 16M7 42V60M0 51H14M110 42V60M103 51H117" stroke-width="4"/>
        @break
    @case('pixel')
        <path fill="#fc7692" stroke-width="4" d="M20 16H30V6H50V16H70V6H90V16H100V40H90V50H80V60H70V70H50V60H40V50H30V40H20Z"/>
        <path d="M32 30V20H44" stroke="white" stroke-width="6"/>
        @break
    @default
        <path d="M4 40H48M72 40H116M60 30L66 40 60 50 54 40Z" stroke-width="1"/>
@endswitch
</svg>
@endif
