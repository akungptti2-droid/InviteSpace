@extends('layouts.app')

@section('title', 'InviteSpace — Website Undangan Digital Elegan & Katalog Desain')

@section('content')
    @php
        $heroMain = $featuredThemes->firstWhere('category.slug', 'elegan-luxury') ?? $featuredThemes->first();
    @endphp
    <section class="wedding-hero" style="background: linear-gradient(180deg, #FAF7F2 0%, #F3EDE3 100%);" aria-labelledby="heroTitle">
        <div class="site-width hero-layout">
            <div class="hero-copy animate-fade-up">
                <p class="eyebrow">Undangan pernikahan digital</p>
                <h1 id="heroTitle" lang="en" class="font-editorial">
                    Every Love Story <br>Deserves a <br><em>Beautiful Invitation.</em>
                </h1>
                <p class="hero-intro">
                    Abadikan kisah cinta Anda dalam undangan pernikahan digital yang personal, elegan, dan mudah dibagikan.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('catalog.index') }}" class="primary-action">
                        Buat Undangan
                        <svg aria-hidden="true" class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 12h16m-7-7 7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="#katalog-unggulan" class="secondary-action">
                        <svg aria-hidden="true" class="size-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>
                        </svg>
                        Lihat Template
                    </a>
                </div>
            </div>

            <div class="hero-portrait">
                <div class="portrait-arch">
                    <img src="{{ asset('images/prewedding/minimalis/couple-2.jpg') }}"
                         alt="Pasangan pengantin berbusana putih dan krem dengan buket bunga lili" fetchpriority="high" class="size-full object-cover">
                </div>

                <img class="hero-flowers" src="{{ asset('images/botanical.svg') }}" alt="" width="1024" height="1536">
                @if ($heroMain)
                    <a href="{{ route('demo.show', $heroMain) }}" class="invitation-phone animate-float"
                        aria-label="Buka contoh undangan {{ $heroMain->couple_names }}">

                        <div class="phone-paper" aria-hidden="true">
                            <x-botanical-sprig class="w-1/4 text-gold" />
                            <span>The Wedding of</span>
                            <strong>
                                @foreach (explode(' & ', $heroMain->couple_names) as $name)
                                    @unless ($loop->first) <small>&amp;</small> @endunless
                                    {{ $name }}
                                @endforeach
                            </strong>
                            <time>{{ $heroMain->event_date }}</time>
                            <span class="phone-open">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                                Buka Undangan
                            </span>
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <section id="katalog-unggulan" class="collection-section section-space border-y border-sand bg-surface">
        <div class="site-width">
            <x-section-heading label="Pilihan kami">Koleksi <em>Template</em></x-section-heading>
            <div id="landingCategoryTabs" class="template-filters" role="group" aria-label="Filter koleksi template">
                <button type="button" data-filter="all" class="landing-tab-btn" aria-pressed="true">Semua Unggulan</button>
                @foreach ($categories as $category)
                    <button type="button" data-filter="{{ $category->slug }}" class="landing-tab-btn" aria-pressed="false">{{ $category->name }}</button>
                @endforeach
            </div>

            {{-- Themes Grid --}}
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="landingThemesGrid">
                @foreach ($allPreviewThemes as $index => $theme)
                    <div class="landing-theme-item catalog-reveal {{ $index >= 8 ? 'hidden' : '' }}" data-category="{{ $theme->category->slug }}" data-featured="{{ $index < 8 ? '1' : '0' }}" style="--card-reveal-delay: {{ ($index % 4) * 0.09 }}s;">
                        <x-theme-card :viewer-tier="$viewerTier" :theme="$theme" :liked="in_array($theme->id, $likedThemeIds)"
                                      :float-delay="-($index % 4) * 0.6"
                                      :shimmer-delay="0.6 + ($index % 4) * 0.35" />
                    </div>
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('catalog.index') }}" class="primary-action">Lihat semua {{ $stats['themes_count'] }} desain <span aria-hidden="true">→</span></a>
            </div>
            <details class="group mt-6">
                <summary class="mx-auto w-fit cursor-pointer list-none py-3 text-center text-sm font-semibold text-pine">
                    Jelajahi {{ $stats['categories_count'] }} kategori <span class="ml-1 inline-block group-open:rotate-180" aria-hidden="true">⌄</span>
                </summary>
                <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-8">
                    @foreach ($categories as $category)
                        <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="overflow-hidden rounded-xl bg-ivory pb-3 text-center text-sm text-pine hover:shadow-panel">
                            <img src="{{ $allPreviewThemes->firstWhere('category_id', $category->id)?->thumbnail_image ?: asset('images/real/floral-peonies.jpg') }}"
                                 alt="" loading="lazy" class="mb-3 aspect-square w-full object-cover object-[50%_35%]">
                            <span class="block font-semibold">{{ $category->name }}</span>
                            <span class="text-xs">{{ $category->themes_count }} desain</span>
                        </a>
                    @endforeach
                </div>
            </details>
        </div>
    </section>

    <section id="fitur" class="section-space">
        <div class="site-width grid items-center gap-10 lg:grid-cols-[.85fr_1.4fr] lg:gap-20">
            <div>
                <x-section-heading label="Fitur undangan" :centered="false">Dari undangan pertama <em>sampai hari H</em></x-section-heading>
                <a href="#harga" class="mt-6 inline-block text-sm font-semibold text-pine underline decoration-gold underline-offset-8">Lihat pilihan paket →</a>
                <img src="{{ asset('images/real/couple-bouquet.jpg') }}" loading="lazy" alt="Buket mawar pengantin" class="mt-9 aspect-[3/2] w-full rounded-2xl object-cover object-[center_66%]">
            </div>
            <dl class="grid gap-x-9 gap-y-6 sm:grid-cols-2">
                @foreach ([
                    'Sapaan personal' => 'Sertakan nama tamu di tautan agar mereka disapa saat membuka undangan.',
                    'RSVP dan buku tamu' => 'Lihat jumlah tamu yang akan hadir dan baca pesan mereka dari dasbor.',
                    'Lokasi dan jadwal' => 'Tamu bisa menyimpan tanggal acara dan membuka petunjuk arah di Google Maps.',
                    'Galeri foto' => 'Pilih foto berdua untuk sampul dan susun momen favorit di galeri.',
                    'Musik dan animasi' => 'Musik mengikuti desain di Premium dan Exclusive. Di Exclusive, ornamen ikut bergerak, seperti janur pada tema Jawa.',
                    'Amplop digital' => 'Cantumkan nomor rekening atau gambar QRIS untuk tamu yang ingin mengirim hadiah.',
                    'Hitung mundur' => 'Tampilkan sisa waktu menuju akad atau resepsi sesuai zona waktu acara.',
                    'Tautan dan kode QR' => 'Bagikan tautan lewat WhatsApp atau cetak kode QR pada kartu undangan.',
                ] as $feature => $description)
                    <div class="border-t border-sand pt-4">
                        <dt class="font-editorial text-2xl font-semibold text-pine sm:text-[1.75rem]">{{ $feature }}</dt>
                        <dd class="text-sm text-muted leading-relaxed mt-1">{{ $description }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="steps section-space relative isolate overflow-hidden bg-pine text-ivory">
        <img src="{{ asset('images/botanical.svg') }}" class="pointer-events-none absolute -top-28 -right-20 -z-10 w-80 rotate-180 opacity-20" alt="" loading="lazy">
        <div class="site-width">
            <x-section-heading label="Cara kerja">Tiga langkah menuju <em>hari bahagia</em></x-section-heading>
            <ol class="mt-12 grid gap-8 md:grid-cols-3 md:gap-12">
                @foreach ([
                    'Pilih desain' => 'Cari tema yang sesuai dengan acara Anda, lalu buka contohnya di ponsel.',
                    'Kirim detail acara' => 'Isi formulir pemesanan. Siapkan nama mempelai, jadwal, lokasi, dan foto untuk undangan.',
                    'Bagikan undangan' => 'Periksa nama, tanggal, dan lokasi. Setelah aktif, kirim tautan undangan ke tamu Anda.',
                ] as $step => $copy)
                    <li class="border-t border-soft/40 pt-5">
                        <span class="font-editorial text-4xl italic text-gold" aria-hidden="true">0{{ $loop->iteration }}.</span>
                        <h3 class="font-editorial mt-3 text-3xl font-semibold">{{ $step }}</h3>
                        <p class="mt-3 max-w-sm text-sm leading-7 text-ivory/90">{{ $copy }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section id="harga" class="section-space">
        <div class="site-width">
            <x-section-heading label="Paket harga" class="mb-10 max-w-xl">
                Pilih <em>paket</em> Anda
                <x-slot:description>Sekali bayar untuk satu undangan. Masa aktif dimulai saat undangan terbit.</x-slot:description>
            </x-section-heading>

            <div class="grid gap-3 md:grid-cols-3 md:gap-5">
                @foreach ($packages as $package)
                    @php $plan = $package->rules(); @endphp
                    <article class="flex items-center justify-between gap-3 rounded-2xl border p-4 shadow-panel sm:p-6 md:flex-col md:items-stretch md:gap-5 {{ $plan['popular'] ? 'border-pine bg-pine text-ivory' : 'border-sand bg-surface text-pine' }}">
                        <div>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                <h3 class="font-editorial text-3xl font-semibold">{{ $package->name }}</h3>
                                @if ($plan['popular'])
                                    <span class="rounded-lg bg-soft px-2 py-1 text-[10px] font-bold text-ink">Paling Populer</span>
                                @endif
                            </div>
                            <p class="mt-1 flex flex-wrap items-baseline gap-x-2 md:mt-3">
                                <strong class="text-base tabular-nums sm:text-lg">{{ $package->formatted_price }}</strong>
                                <span class="text-xs">{{ $plan['months'] }} bulan</span>
                            </p>
                        </div>
                        <button type="button" onclick="openCustomOrderModal({ orderType: 'template', packageId: '{{ $package->id }}', notes: 'Saya tertarik dengan paket {{ $package->name }}.' })"
                                class="primary-action shrink-0 gap-1 px-4 {{ $plan['popular'] ? 'border-ivory bg-ivory text-pine hover:border-soft hover:bg-soft' : '' }}">
                            Pesan <span class="sr-only md:not-sr-only">{{ $package->name }}</span>
                        </button>
                    </article>
                @endforeach
            </div>

            <details class="group mt-6">
                <summary class="secondary-action mx-auto flex w-fit cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                    <span class="group-open:hidden">Bandingkan paket</span>
                    <span class="hidden group-open:inline">Sembunyikan perbandingan</span>
                    <svg aria-hidden="true" class="size-4 shrink-0 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m5 8 5 5 5-5"/>
                    </svg>
                </summary>
                <div class="mt-6 overflow-clip rounded-2xl border border-sand bg-surface shadow-panel">
                    <table class="package-table w-full table-fixed border-separate border-spacing-0 text-center text-xs text-ink md:text-sm"
                           style="--package-count: {{ $packages->count() }}">
                        <caption class="sr-only">Perbandingan harga, masa aktif dan fitur paket InviteSpace</caption>
                        <thead>
                            <tr>
                                <th scope="col" class="bg-surface px-3 py-3 text-left md:px-5 lg:px-7">
                                    <div class="flex items-center justify-between gap-2 md:flex-col md:items-start md:gap-4">
                                        <span class="font-editorial text-base font-bold leading-tight text-pine min-[375px]:text-xl lg:text-2xl xl:text-3xl">Per undangan</span>
                                        <label class="flex min-h-10 shrink-0 cursor-pointer items-center rounded-full border border-sand px-3 text-xs font-semibold text-pine hover:bg-ivory has-focus-visible:outline-2 has-focus-visible:outline-offset-2 motion-reduce:hidden">
                                            <input type="checkbox" class="peer sr-only" aria-label="Jeda animasi paket">
                                            <span class="inline-flex items-center gap-2 peer-checked:hidden">
                                                <svg aria-hidden="true" class="size-3" viewBox="0 0 12 12" fill="currentColor"><path d="M2 1h3v10H2zm5 0h3v10H7z"/></svg>
                                                Jeda animasi
                                            </span>
                                            <span class="hidden items-center gap-2 peer-checked:inline-flex">
                                                <svg aria-hidden="true" class="size-3" viewBox="0 0 12 12" fill="currentColor"><path d="M2 1l9 5-9 5z"/></svg>
                                                Lanjutkan
                                            </span>
                                        </label>
                                    </div>
                                </th>
                                @foreach ($packages as $package)
                                    <th scope="col" class="package-heading {{ $package->rules()['popular'] ? 'bg-pine text-ivory' : 'bg-surface text-pine' }}"
                                        style="--package-index: {{ $loop->index }}" data-package="{{ $package->slug }}">
                                        @if ($package->rules()['popular'])
                                            <span class="absolute top-0 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-b-lg bg-soft px-2 py-1 text-[9px] font-bold text-ink sm:px-4 sm:text-[11px]">Paling Populer</span>
                                        @endif
                                        <svg class="package-envelope" aria-hidden="true" viewBox="0 0 112 80" fill="none" stroke="var(--color-ink)" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round">
                                            <ellipse cx="56" cy="75" rx="30" ry="3" fill="currentColor" stroke="none" opacity=".12"/>
                                            <path fill="var(--envelope)" d="M25 37 53 17Q56 15 59 17L87 37V68H25Z"/>
                                            <g class="package-letter">
                                                <rect x="31" y="12" width="50" height="45" rx="3" fill="var(--color-surface)"/>
                                                <path fill="var(--color-gold)" stroke="none" d="M56 32C53 30 47 26 49 22Q51 17 56 21Q61 17 63 22C65 26 59 30 56 32Z"/>
                                                <path d="M41 37h30m-25 5h20"/>
                                            </g>
                                            <path fill="var(--envelope)" d="M25 37 56 56 87 37V67Q87 70 84 70H28Q25 70 25 67Z"/>
                                            <path d="m26 69 22-18m38 18L64 51"/>
                                            <path class="package-rays" stroke="currentColor" stroke-width="2.5" d="m13 27 6 3m-2-14 5 6m6-13 2 6m69 12-6 3m2-14-5 6m-6-13-2 6"/>
                                        </svg>
                                        <span class="block font-editorial text-base leading-tight font-bold min-[375px]:text-xl sm:text-3xl lg:text-4xl">{{ $package->name }}</span>
                                        <span class="mt-1 block font-bold tabular-nums min-[375px]:text-sm sm:text-lg lg:text-xl">{{ $package->formatted_price }}</span>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (['months' => 'Masa aktif sejak terbit', 'categories' => 'Kategori tema', 'photos' => 'Galeri', 'guests' => 'Tamu RSVP', ...config('packages.features')] as $key => $label)
                                <tr>
                                    <th scope="row">{{ $label }}</th>
                                    @foreach ($packages as $package)
                                        @php $plan = $package->rules(); @endphp
                                        <td class="{{ $plan['popular'] ? 'bg-pine/5' : '' }}">
                                            @switch($key)
                                                @case('months')
                                                    {{ $plan['months'] }} bulan
                                                    @break
                                                @case('categories')
                                                    <span class="text-[11px] leading-relaxed text-muted sm:text-xs lg:text-sm">{{ $categories->whereIn('slug', $plan['categories'])->pluck('name')->join(', ') }}</span>
                                                    @break
                                                @case('photos')
                                                    {{ $plan['technical_cap'] ? 'Tanpa kuota paket, batas teknis ' : '' }}{{ $plan['photos'] }} foto
                                                    @break
                                                @case('guests')
                                                    {{ $plan['guests'] === null ? 'Tanpa batas' : $plan['guests'].' tamu' }}
                                                    @break
                                                @default
                                                    <span class="sr-only">{{ $plan[$key] ? 'Ya' : 'Tidak' }}</span>
                                                    @if ($plan[$key])
                                                        <svg aria-hidden="true" class="mx-auto size-5 rounded-full bg-pine text-surface sm:size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.3">
                                                            <path d="m6.5 12 3.5 3.5 7.5-7.5"/>
                                                        </svg>
                                                    @else
                                                        <span aria-hidden="true" class="mx-auto block h-0.5 w-3.5 rounded-full bg-muted/60"></span>
                                                    @endif
                                            @endswitch
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-5 space-y-2 text-sm leading-relaxed text-muted">
                    <p><strong>Semua paket</strong> mencakup {{ collect(config('packages.included'))->map(fn ($label) => str_starts_with($label, 'RSVP') ? $label : lcfirst($label))->join(', ') }} serta animasi gulir standar.</p>
                    <p>Tema berlabel Exclusive memerlukan paket Exclusive, termasuk dalam kategori yang juga tersedia di paket lain. Kuota RSVP menghitung jumlah orang dari semua jawaban, maksimal {{ config('packages.guests_per_response') }} orang per jawaban.</p>
                    <p>QRIS berupa gambar milik mempelai. Konfirmasi pembayaran QRIS otomatis dan pencatatan kedatangan tamu (check-in) segera hadir.</p>
                    <a href="{{ route('catalog.index') }}" class="inline-block font-bold text-pine underline">Bandingkan desain di katalog</a>
                </div>
            </details>
        </div>
    </section>

    <section class="site-width overflow-hidden border-y border-sand bg-surface lg:rounded-2xl lg:border-x">
        <div class="flex flex-col gap-6 py-9 lg:flex-row lg:items-center lg:justify-between lg:py-12">
            <div class="max-w-2xl">
                <span class="eyebrow">Desain custom</span>
                <h2 class="font-editorial mt-3 text-4xl font-semibold text-pine">Punya sketsa atau warna favorit?</h2>
                <p class="mt-3 text-sm leading-7 text-muted">Kirim referensi Anda. Tim kami bisa menggambar lokasi acara, merancang monogram, dan menyesuaikan warna undangan dengan dekorasi resepsi.</p>
            </div>
            <div class="flex flex-col items-start gap-4 lg:items-center">
                <button type="button" onclick="openCustomOrderModal()" class="primary-action">Konsultasi Desain Custom ↗</button>
                <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-pine hover:underline">Bandingkan dengan katalog</a>
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="site-width">
            <x-section-heading label="Testimoni" class="mb-10">Cerita <em>pasangan</em></x-section-heading>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($testimonials as $item)
                    <div class="flex min-w-0 flex-col justify-between rounded-2xl border border-sand bg-surface p-6 shadow-panel">
                        <div>
                            <div role="img" aria-label="{{ $item->rating }} dari 5 bintang" class="mb-5 flex items-center gap-1 text-gold">
                                @for ($s = 0; $s < $item->rating; $s++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <p class="font-editorial text-[1.35rem] leading-snug font-medium break-words italic text-pine">“{{ $item->quote }}”</p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-linen flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-pine text-ivory font-editorial font-bold flex items-center justify-center text-sm shrink-0">
                                {{ $item->avatar_initials }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-ink truncate">{{ $item->couple_name }}</p>
                                <p class="text-[11px] text-muted truncate">{{ $item->city }} • {{ $item->theme_used }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="faq" class="section-space border-t border-sand bg-surface">
        <div class="site-width grid items-start gap-8 lg:grid-cols-[.72fr_1.28fr] lg:gap-16">
            <div>
                <x-section-heading label="FAQ" :centered="false">Pertanyaan yang <em>sering diajukan</em></x-section-heading>
                <x-botanical-sprig class="mt-8 hidden w-20 text-sage lg:block" />
            </div>
            <div class="divide-y divide-sand border-y border-sand" id="faqAccordion">
                @foreach ($faqs as $idx => $faq)
                    <div class="py-1">
                        <button type="button"
                                onclick="toggleFaq(this)" aria-controls="faq-{{ $idx }}" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                class="w-full py-5 text-left flex items-center justify-between gap-4 font-semibold text-sm sm:text-base text-ink hover:text-pine transition cursor-pointer">
                            <span>{{ $faq->question }}</span>
                            <svg class="w-5 h-5 shrink-0 text-pine transition-transform duration-200 {{ $idx === 0 ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>
                        <div id="faq-{{ $idx }}" class="faq-panel pr-5 pb-5 text-sm text-muted leading-relaxed {{ $idx === 0 ? '' : 'hidden' }}">
                            {{ match ($faq->question) {
                                'Apakah nama tamu undangan bisa dikustomisasi secara otomatis?' => \App\Models\Package::unlockMessage('personal'),
                                'Berapa lama masa aktif website undangan digital saya?' => 'Masa aktif dihitung sejak terbit. '.$packages->map(fn ($pkg) => $pkg->name.' '.$pkg->rules()['months'].' bulan')->join(', ').'.',
                                default => $faq->answer,
                            } }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Landing page instant category tab filtering
    document.querySelectorAll('.landing-tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter;
            document.querySelectorAll('.landing-tab-btn').forEach(tab => {
                tab.setAttribute('aria-pressed', String(tab === btn));
            });

            document.querySelectorAll('.landing-theme-item').forEach(card => {
                if (filter === 'all') {
                    card.classList.toggle('hidden', card.dataset.featured !== '1');
                } else {
                    card.classList.toggle('hidden', card.dataset.category !== filter);
                }
            });
        });
    });

    // FAQ Accordion toggle
    function toggleFaq(button) {
        const panel = button.nextElementSibling;
        const icon = button.querySelector('svg');
        const isOpen = !panel.classList.contains('hidden');

        document.querySelectorAll('#faqAccordion .faq-panel').forEach(p => p.classList.add('hidden'));
        document.querySelectorAll('#faqAccordion button').forEach(item => item.setAttribute('aria-expanded', String(item === button && !isOpen)));
        document.querySelectorAll('#faqAccordion svg').forEach(i => i.classList.remove('rotate-180'));

        if (!isOpen) {
            panel.classList.remove('hidden');
            icon.classList.add('rotate-180');
        }
    }
</script>
@endpush
