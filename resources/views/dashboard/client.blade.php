@extends('layouts.app')

@section('title', 'Dashboard Klien — InviteSpace')

@section('content')
    <section class="py-10 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-gold-dark">Dashboard Klien</span>
                    <h1 class="font-editorial text-4xl font-semibold text-ink mt-1">Halo, {{ $user->name }}</h1>
                    <p class="text-sm text-muted mt-1">Pantau status undangan Anda, bagikan tautan &amp; QR Code, kelola ucapan tamu, dan unduh rekap CSV.</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-full border border-sand bg-white hover:border-rose-300 hover:text-rose-700 text-xs font-semibold text-ink transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>

            @if (session('dashboard_success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium">
                    ✓ {{ session('dashboard_success') }}
                </div>
            @endif

            @forelse ($myInvitations as $inv)
                @php
                    $pkg = $inv->effectivePackage();
                    $canExport = !$inv->legacy_package || $pkg?->allow_client_dashboard;
                    $invUrl = route('invitations.show', $inv);
                @endphp
                <div class="bg-white rounded-3xl border border-sand p-6 sm:p-8 space-y-6">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-linen">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $inv->isAccessiblePublicly() ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
                                    {{ $inv->isAccessiblePublicly() ? 'Aktif' : ($inv->isExpired() ? 'Berakhir' : 'Draf') }}
                                </span>
                                <span class="text-xs text-muted">Paket {{ $pkg?->name ?? '-' }}</span>
                                @if ($inv->active_until)
                                    <span class="text-xs text-muted">• Masa aktif hingga {{ $inv->active_until->copy()->timezone($inv->timezone)->format('d M Y H.i') }} {{ $inv->timezone_label }}</span>
                                @endif
                            </div>
                            <h2 class="font-editorial text-3xl font-semibold text-ink">{{ $inv->couple_names }}</h2>
                            <p class="text-xs font-mono text-gold-dark mt-1">{{ $invUrl }}</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <a href="{{ $invUrl }}" target="_blank" rel="noopener"
                               class="px-4 py-2.5 rounded-full bg-forest hover:bg-ink text-ivory text-xs font-semibold transition">
                                Buka Undangan ↗
                            </a>
                            <a href="{{ route('invitations.qr', ['invitation' => $inv, 'download' => 1]) }}"
                               class="px-4 py-2.5 rounded-full border border-sand hover:border-gold text-ink text-xs font-semibold transition">
                                Unduh QR SVG
                            </a>
                            @if ($canExport)
                                <a href="{{ route('dashboard.invitations.export-csv', $inv) }}"
                                   class="px-4 py-2.5 rounded-full bg-gold hover:bg-gold-dark text-ink text-xs font-bold transition">
                                    Ekspor Rekap CSV (Excel)
                                </a>
                            @endif
                        </div>
                    </div>

                    <x-invitation-editor :invitation="$inv" :themes="$themes" :packages="$packages" :music-catalog="$musicCatalog" />
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        {{-- QR Preview + Stats --}}
                        <div class="lg:col-span-4 space-y-4">
                            <div class="grid grid-cols-2 gap-3 text-center">
                                <div class="p-4 rounded-2xl bg-ivory border border-sand">
                                    <p class="text-2xl font-bold text-ink">{{ $inv->rsvpWishes->where('attendance', 'hadir')->count() }}</p>
                                    <p class="text-[11px] text-muted">Hadir</p>
                                </div>
                                <div class="p-4 rounded-2xl bg-ivory border border-sand">
                                    <p class="text-2xl font-bold text-ink">{{ $inv->views_count }}</p>
                                    <p class="text-[11px] text-muted">Dilihat</p>
                                </div>
                            </div>
                            <div class="p-4 rounded-2xl bg-ivory border border-sand text-center">
                                <img src="{{ route('invitations.qr', ['invitation' => $inv, 'size' => 180]) }}"
                                     alt="QR Code {{ $inv->couple_names }}"
                                     class="w-36 h-36 mx-auto rounded-xl border border-sand bg-white p-2">
                                <p class="text-[11px] text-muted mt-2">Cetak minimal 2 × 2 cm di atas latar terang.</p>
                            </div>
                        </div>

                        {{-- Wishes Moderation List --}}
                        <div class="lg:col-span-8">
                            <h3 class="text-sm font-bold text-ink mb-3">Rekap RSVP &amp; Moderasi Ucapan ({{ $inv->rsvpWishes->count() }})</h3>
                            <div class="overflow-x-auto border border-linen rounded-2xl">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-ivory text-muted uppercase tracking-wider">
                                        <tr>
                                            <th class="px-4 py-3">Tamu</th>
                                            <th class="px-4 py-3">Ucapan</th>
                                            <th class="px-4 py-3 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-linen">
                                        @forelse ($inv->rsvpWishes as $wish)
                                            <tr>
                                                <td class="px-4 py-3 align-top">
                                                    <p class="font-semibold text-ink">{{ $wish->guest_name }}</p>
                                                    <p class="text-[11px] text-muted">{{ $wish->attendance_label }} • {{ $wish->guest_count }} org</p>
                                                </td>
                                                <td class="px-4 py-3 align-top text-ink/85">{{ $wish->message }}</td>
                                                <td class="px-4 py-3 align-top text-right whitespace-nowrap space-x-2">
                                                    <form action="{{ route('dashboard.wishes.toggle', $wish) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="font-semibold underline cursor-pointer {{ $wish->is_approved ? 'text-amber-700' : 'text-emerald-700' }}">
                                                            {{ $wish->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="px-4 py-6 text-center text-muted">Belum ada RSVP atau ucapan masuk.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-3xl p-10 border border-sand text-center">
                    <h2 class="font-editorial text-2xl font-semibold text-ink">Belum Ada Undangan Terbit</h2>
                    <p class="text-sm text-muted mt-2">Pesanan Anda akan muncul di sini setelah dikonfirmasi oleh tim InviteSpace.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection

