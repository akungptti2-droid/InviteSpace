@props(['plan', 'theme'])
@php
    $floral = in_array($theme->category->slug, ['floral', 'vintage', 'animasi-3d', 'dark-moody']);
@endphp
<div aria-hidden="true" class="pointer-events-none absolute inset-0 z-10 overflow-hidden" style="perspective: 500px">
    <svg class="absolute inset-x-0 top-0 w-full drop-shadow-md" viewBox="0 0 360 146" fill="none">
        <defs>
            <linearGradient id="wedding-gold" x2="1" y2="1">
                <stop stop-color="#b88637"/><stop offset=".35" stop-color="#fff9ce"/>
                <stop offset=".6" stop-color="#d69a55"/><stop offset="1" stop-color="#fff8d2"/>
            </linearGradient>
            <g id="wedding-bloom">
                @for ($i = 0; $i < 6; $i++)
                    <ellipse rx="5" ry="10" cy="-7" transform="rotate({{ $i * 60 }})" fill="{{ $floral ? '#ffe5e6' : '#fffbed' }}" fill-opacity=".88" stroke="url(#wedding-gold)" stroke-width=".6"/>
                @endfor
                <circle r="4" fill="url(#wedding-gold)"/>
            </g>
            <g id="wedding-spray">
                <path d="M7 127 Q6 14 115 8 M13 88 Q43 74 46 49 M44 29 Q75 31 97 17" stroke="url(#wedding-gold)" stroke-width="1.5"/>
                <path d="M15 85Q5 65 12 52Q23 64 15 85M24 79Q41 63 35 49Q23 60 24 79M53 24Q67 7 81 11Q72 22 53 24" fill="url(#wedding-gold)"/>
                <use href="#wedding-bloom" x="32" y="32"/>
                @if ($floral)
                    <use href="#wedding-bloom" transform="translate(56 15) scale(.67)"/>
                    <use href="#wedding-bloom" transform="translate(13 48) scale(.58)"/>
                @endif
            </g>
        </defs>
        <use href="#wedding-spray"/>
        <use href="#wedding-spray" transform="translate(360 0) scale(-1 1)"/>
        <g stroke="url(#wedding-gold)" stroke-width="2.8" class="{{ $plan['cartoon'] ? 'wedding-rings' : '' }}">
            <circle cx="174" cy="17" r="10"/><circle cx="186" cy="17" r="10"/>
            <path d="M193 2v12m-6-6h12" stroke="white" stroke-width="1.6"/>
        </g>
    </svg>
    @if ($plan['cartoon'])
        <div data-wedding-scene class="absolute inset-0">
            @for ($i = 0; $i < 12; $i++)
                <span class="wedding-petal absolute top-0 text-rose-100" style="left: {{ ($i * 37) % 99 }}%; animation-delay: -{{ $i * 1.4 }}s; animation-duration: {{ 6 + $i % 5 }}s">{{ $i % 3 ? '❀' : '♥' }}</span>
            @endfor
            <div class="wedding-butterfly absolute left-[10%] top-1/3 flex">
                <span class="rounded-tr-full rounded-bl-full bg-amber-100"></span><span class="rounded-tl-full rounded-br-full bg-rose-100"></span>
            </div>
            @if ($theme->category->slug === 'animasi-3d')
                <svg class="wedding-cloud" viewBox="0 0 140 48" fill="white"><path d="M10 43A12 12 0 0 1 22 20A20 20 0 0 1 59 16A14 14 0 0 1 77 29A8 8 0 0 1 84 43Z"/></svg>
            @endif
            <svg class="wedding-couple absolute bottom-[43%] right-[3%] w-[28%] max-w-32 drop-shadow-lg" viewBox="0 0 132 108">
                <defs>
                    <radialGradient id="peach" cx=".4" cy=".35" r=".65">
                        <stop stop-color="#fff2d6"/><stop offset=".72" stop-color="#ffc598"/><stop offset="1" stop-color="#c57959"/>
                    </radialGradient>
                    <radialGradient id="hair" cx=".35" cy=".22" r=".7">
                        <stop stop-color="#805344"/><stop offset=".58" stop-color="#40262a"/><stop offset="1" stop-color="#21151e"/>
                    </radialGradient>
                    <g id="smile">
                        <circle r="26" fill="url(#peach)"/>
                        <ellipse rx="5" ry="3" cx="-15" cy="9" fill="#ed9386"/><ellipse rx="5" ry="3" cx="15" cy="9" fill="#ed9386"/>
                        @foreach ([-10, 10] as $x)
                            <ellipse rx="3.2" ry="4.3" cx="{{ $x }}" cy="3" fill="#351d22"/>
                            <circle r="1.1" cx="{{ $x - 1 }}" cy="2" fill="white"/>
                        @endforeach
                        <path d="M-4 12q4 5 8 0" fill="none" stroke="#914335" stroke-width="2" stroke-linecap="round"/>
                    </g>
                </defs>
                @if ($theme->artwork_style === 'game-pixel')
                    @foreach ([0,1] as $hero)
                        <g transform="translate({{ 4+64*$hero }} 9)" shape-rendering="crispEdges">
                            <path fill="{{ $hero ? '#ffeeff' : '#232a64' }}" d="M8 12H50V22H58V58H49V74H58V94H0V74H8V52H0V22H8Z"/>
                            <path fill="url(#peach)" d="M8 22H49V52H42V60H15V52H8Z"/>
                            <path fill="{{ $hero ? '#823355' : '#322340' }}" d="M0 12H8V4H50V12H58V36H50V22H34V28H18V34H8V42H0Z"/>
                            <path fill="#212040" d="M16 36H22V44H16ZM36 36H42V44H36Z"/>
                            <path fill="#dc4075" d="M24 48H34V52H24Z"/>
                            <path fill="#ffcd65" d="M10 0L20 8 29 0 38 8 48 0V14H10Z"/>
                            <path fill="#ff689b" d="M15 69H24V74H34V69H43V82H34V87H24V82H15Z"/>
                        </g>
                    @endforeach
                @else
                <path d="M63 97Q54 7 96 12Q128 8 130 91Z" fill="#fffaf8" opacity=".86"/>
                <ellipse cx="95" cy="45" rx="30" ry="34" fill="url(#hair)"/>
                <path d="M13 94Q17 57 40 57T66 94Q39 105 13 94" fill="#273044"/>
                <path d="M26 63L40 91L52 61" fill="#fff"/>
                <path d="M58 97Q94 10 127 97Q92 111 58 97" fill="#fff7ee" stroke="#eacbb6" stroke-width="2"/>
                <g transform="translate(38 39) rotate(9)">
                    <use href="#smile"/>
                    <path d="M-25 4C-47-37 11-45 25-22Q34-9 26 3L15-15Q3-4-17-6Z" fill="url(#hair)"/>
                    <path d="M-9 26L9 33V26L-9 33Z" fill="#962f47"/>
                </g>
                <g transform="translate(93 42) rotate(-9)">
                    <use href="#smile"/>
                    <path d="M-26 0Q-29-30 0-29Q29-31 27 2Q9-1-5-16Q-13-3-26 0" fill="url(#hair)"/>
                    <use href="#wedding-bloom" transform="translate(18 -19) scale(.74)"/>
                </g>
                <path d="M69 94L54 80C45 68 60 61 69 73C78 61 93 68 84 80Z" fill="#e5637c" stroke="#ffbdb9" stroke-width="2"/>
                @endif
            </svg>
        </div>
        <style>
            .wedding-couple { animation: wedding-float 3.6s ease-in-out infinite alternate; }
            .wedding-rings { transform-box: fill-box; transform-origin: center; animation: wedding-sparkle 6s linear infinite; }
            .wedding-petal { animation: wedding-fall linear infinite; }
            .wedding-butterfly { animation: wedding-flight 8s ease-in-out infinite alternate; }
            .wedding-butterfly span { width: 14px; height: 20px; transform-origin: right; animation: wedding-wings .32s ease-in-out infinite alternate; }
            .wedding-butterfly span + span { transform-origin: left; }
            @keyframes wedding-float { from { transform: perspective(300px) translateY(6px) rotateY(-14deg) } to { transform: perspective(300px) translate3d(-5px,-9px,22px) rotateY(18deg) } }
            @keyframes wedding-sparkle { 50% { opacity: .48 } to { transform: perspective(120px) rotateY(360deg) } }
            @keyframes wedding-fall { from { transform: translateY(-30px) } to { transform: translate3d(30px,105vh,10px) rotate(400deg) rotateX(280deg) } }
            @keyframes wedding-flight { 50% { transform: translate(38px,35px) rotate(22deg) } to { transform: translate(-12px,108px) rotate(-24deg) } }
            @keyframes wedding-wings { to { transform: perspective(60px) rotateY(76deg) } }
            @media (prefers-reduced-motion: reduce) {
                .wedding-rings, [data-wedding-scene] * { animation: none !important }
                .wedding-petal { display: none }
            }
        </style>
        <script>
            (() => {
                const scene = document.currentScript.parentElement.querySelector('[data-wedding-scene]');
                const frame = scene.parentElement.parentElement;
                const reduced = matchMedia('(prefers-reduced-motion: reduce)');
                frame.addEventListener('pointermove', event => {
                    if (reduced.matches) return;
                    const rect = frame.getBoundingClientRect();
                    const x = (event.clientX - rect.left) / rect.width - 0.5;
                    const y = (event.clientY - rect.top) / rect.height - 0.5;
                    scene.style.transform = 'translate3d(' + x * 24 + 'px,' + y * 16 + 'px, 8px)';
                });
            })();
        </script>
    @endif
</div>
