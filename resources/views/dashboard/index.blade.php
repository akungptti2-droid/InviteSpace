@extends('layouts.app')

@section('title', 'Dashboard Katalog & Pesanan — InviteSpace')

@section('content')
    <section class="py-10 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-gold-dark">Panel Manajemen Sistem</span>
                    <h1 class="font-editorial text-4xl sm:text-5xl font-semibold text-ink mt-1">Dashboard InviteSpace</h1>
                    <p class="text-sm text-muted mt-1">Kelola katalog desain undangan digital, pantau pesanan masuk, dan publikasikan tema baru.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('catalog.index') }}" class="px-5 py-2.5 rounded-full border border-sand bg-white hover:border-gold text-xs font-semibold text-ink transition">
                        Lihat Katalog Publik →
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 rounded-full border border-sand bg-white hover:border-rose-300 hover:text-rose-700 text-xs font-semibold text-ink transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            {{-- Flash Success --}}
            @if (session('dashboard_success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs">✓</span>
                    <span>{{ session('dashboard_success') }}</span>
                </div>
            @endif

            {{-- Metrics Grid --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-3xl p-6 border border-sand">
                    <p class="text-xs font-semibold text-muted uppercase tracking-wider">Desain Aktif</p>
                    <p class="font-editorial text-4xl font-bold text-ink mt-2">{{ $stats['active_themes'] }} <span class="text-base font-sans font-normal text-muted">/ {{ $stats['themes'] }}</span></p>
                </div>
                <div class="bg-white rounded-3xl p-6 border border-sand">
                    <p class="text-xs font-semibold text-muted uppercase tracking-wider">Total Pesanan</p>
                    <p class="font-editorial text-4xl font-bold text-ink mt-2">{{ $stats['orders'] }} <span class="text-xs font-sans font-semibold text-gold-dark">({{ $stats['pending_orders'] }} pending)</span></p>
                </div>
                <div class="bg-white rounded-3xl p-6 border border-sand">
                    <p class="text-xs font-semibold text-muted uppercase tracking-wider">Total RSVP Demo</p>
                    <p class="font-editorial text-4xl font-bold text-ink mt-2">{{ $stats['rsvps'] }}</p>
                </div>
                <div class="bg-white rounded-3xl p-6 border border-sand">
                    <p class="text-xs font-semibold text-muted uppercase tracking-wider">Undangan Klien Aktif</p>
                    <p class="font-editorial text-4xl font-bold text-ink mt-2">{{ $stats['active_invitations'] }} <span class="text-base font-sans font-normal text-muted">/ {{ $stats['invitations'] }}</span></p>
                </div>
            </div>

            {{-- Main Two-Column Section: Orders Table + Add Theme Form --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Orders Management --}}
                <div class="lg:col-span-7 bg-white rounded-3xl border border-sand overflow-hidden">
                    <div class="p-6 border-b border-linen flex items-center justify-between">
                        <div>
                            <h2 class="font-editorial text-2xl font-semibold text-ink">Pesanan &amp; Konsultasi Masuk</h2>
                            <p class="text-xs text-muted mt-0.5">Ubah status pengerjaan undangan pelanggan secara langsung.</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-linen text-xs font-semibold text-ink">{{ $orders->count() }} Terbaru</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-ivory/90 text-muted uppercase tracking-wider border-b border-linen">
                                <tr>
                                    <th class="px-5 py-3.5">Kode &amp; Pemesan</th>
                                    <th class="px-5 py-3.5">Pasangan &amp; Tema</th>
                                    <th class="px-5 py-3.5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-linen">
                                @forelse ($orders as $order)
                                    <tr class="hover:bg-ivory/40 transition">
                                        <td class="px-5 py-4 align-top">
                                            <span class="font-mono font-bold text-ink block">{{ $order->order_code }}</span>
                                            <span class="text-ink font-medium block mt-0.5">{{ $order->customer_name }}</span>
                                            <span class="text-muted block">{{ $order->whatsapp }}</span>
                                        </td>
                                        <td class="px-5 py-4 align-top">
                                            <span class="font-semibold text-ink block">{{ $order->couple_names }}</span>
                                            <span class="text-gold-dark font-medium block mt-0.5">
                                                {{ $order->theme?->name ?? 'Permintaan Desain Custom' }}
                                            </span>
                                            @if ($order->package)
                                                <span class="text-[11px] text-muted">Paket {{ $order->package->name }} ({{ $order->formatted_total }}) {{ $order->package->rules()['priority'] ? '· Prioritas bantuan admin' : '' }}</span>
                                            @endif
                                            @if ($order->notes)
                                                <p class="text-[11px] text-muted mt-1 line-clamp-2 italic">"{{ $order->notes }}"</p>
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 align-top">
                                            <form action="{{ route('dashboard.orders.status', $order) }}" method="POST" class="space-y-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" onchange="this.form.submit()"
                                                        class="w-full px-2.5 py-1.5 rounded-lg border text-xs font-semibold cursor-pointer {{ $order->status === 'selesai' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : ($order->status === 'diproses' ? 'bg-amber-50 border-amber-200 text-amber-800' : 'bg-linen border-sand text-ink') }}">
                                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                                                    <option value="diproses" {{ $order->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                                    <option value="selesai" {{ $order->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                </select>
                                                <select name="payment_status" onchange="this.form.submit()"
                                                        class="w-full px-2.5 py-1 rounded-lg border text-[11px] font-semibold cursor-pointer {{ $order->payment_status === 'paid' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800' }}">
                                                    <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                                                    <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Lunas</option>
                                                </select>
                                            </form>
                                            @if ($order->referral_code)
                                                <span class="block text-[10px] font-mono text-gold-dark mt-1">Ref: {{ $order->referral_code }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-5 py-8 text-center text-muted">Belum ada pesanan masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Add New Theme Form --}}
                <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-sand">
                    <h2 class="font-editorial text-2xl font-semibold text-ink">Tambah Desain Katalog Baru</h2>
                    <p class="text-xs text-muted mt-0.5">Publikasikan template undangan digital baru langsung ke halaman katalog.</p>

                    <form action="{{ route('dashboard.themes.store') }}" method="POST" class="mt-5 space-y-3.5 text-xs">
                        @csrf
                        <div>
                            <label class="block font-semibold text-ink mb-1">Nama Tema *</label>
                            <input type="text" name="name" required placeholder="Contoh: Botanical Sage Elegance"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 focus:outline-none focus:border-gold focus:bg-white">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-ink mb-1">Kategori *</label>
                                <select name="category_id" class="w-full px-3 py-2.5 rounded-xl border border-sand bg-ivory/60">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-ink mb-1">Kelas Paket *</label>
                                <select name="package_id" class="w-full px-3 py-2.5 rounded-xl border border-sand bg-ivory/60">
                                    @foreach ($packages as $pkg)
                                        <option value="{{ $pkg->id }}">{{ $pkg->name }} ({{ $pkg->formatted_price }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-ink mb-1">Gaya Visual Artwork *</label>
                                <select name="artwork_style" class="w-full px-3 py-2.5 rounded-xl border border-sand bg-ivory/60">
                                    <option value="photo-ivory">Ivory Linen Photo</option>
                                    <option value="photo-islamic">Islamic Gold Arch Photo</option>
                                    <option value="photo-terracotta">Terracotta Arch Photo</option>
                                    <option value="floral-watercolor">Floral Watercolor</option>
                                    <option value="luxury-emerald">Luxury Emerald Crest</option>
                                    <option value="adat-joglo">Adat Joglo Jawa</option>
                                    <option value="3d-glasshouse">3D Glasshouse</option>
                                    <option value="dark-midnight">Midnight Velvet</option>
                                    <option value="french-toile">French Toile Blue</option>
                                    <option value="vintage-parchment">Vintage Wax Seal</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-ink mb-1">Badge Label</label>
                                <input type="text" name="badge" placeholder="Terbaru / Best Seller"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-ink mb-1">Contoh Nama Pasangan *</label>
                                <input type="text" name="couple_names" required value="Rafi & Melati"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60">
                            </div>
                            <div>
                                <label class="block font-semibold text-ink mb-1">Contoh Tanggal *</label>
                                <input type="text" name="event_date" required value="Sabtu, 19 Desember 2026"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60">
                            </div>
                        </div>

                        <div>
                            <label class="block font-semibold text-ink mb-1">Contoh Venue *</label>
                            <input type="text" name="event_venue" required value="The Dharmawangsa, Jakarta Selatan"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60">
                        </div>

                        <div class="grid grid-cols-3 gap-2.5">
                            <div>
                                <label class="block font-semibold text-ink mb-1">Warna Latar</label>
                                <input type="color" name="bg_color" value="#F7F4EE" class="w-full h-9 rounded-lg border border-sand cursor-pointer">
                            </div>
                            <div>
                                <label class="block font-semibold text-ink mb-1">Warna Aksen</label>
                                <input type="color" name="accent_color" value="#B88E4A" class="w-full h-9 rounded-lg border border-sand cursor-pointer">
                            </div>
                            <div>
                                <label class="block font-semibold text-ink mb-1">Warna Teks</label>
                                <input type="color" name="text_color" value="#1C1917" class="w-full h-9 rounded-lg border border-sand cursor-pointer">
                            </div>
                        </div>

                        <label class="flex items-center gap-2 text-xs text-ink cursor-pointer">
                            <input type="checkbox" name="is_dark" value="1" class="rounded border-sand">
                            <span>Tema bernuansa gelap (Dark Mode)</span>
                        </label>

                        <div>
                            <label class="block font-semibold text-ink mb-1">Deskripsi Singkat *</label>
                            <textarea name="description" rows="2" required placeholder="Jelaskan keunggulan visual tema ini..."
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60"></textarea>
                        </div>

                        <button type="submit" class="w-full py-3 rounded-xl bg-forest hover:bg-ink text-ivory font-semibold text-xs transition cursor-pointer">
                            + Publikasikan ke Katalog
                        </button>
                    </form>
                </div>
            </div>

            {{-- Client Invitations Publishing & Gallery Management --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7 bg-white rounded-3xl border border-sand overflow-hidden">
                    <div class="p-6 border-b border-linen flex items-center justify-between">
                        <div>
                            <h2 class="font-editorial text-2xl font-semibold text-ink">Undangan Klien Terbit (/u/slug)</h2>
                            <p class="text-xs text-muted mt-0.5">Kelola galeri sesuai kuota paket, unduh QR SVG, dan ekspor RSVP CSV.</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-linen text-xs font-semibold text-ink">{{ $invitations->count() }}</span>
                    </div>
                    <div class="divide-y divide-linen">
                        @forelse ($invitations as $inv)
                            @php
                                $pkg = $inv->effectivePackage();
                                $photoLimit = $inv->rules()['photos'];
                            @endphp
                            <div class="p-5 space-y-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $inv->isAccessiblePublicly() ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
                                                {{ $inv->isAccessiblePublicly() ? 'Aktif' : ($inv->isExpired() ? 'Berakhir' : 'Draf') }}
                                            </span>
                                            <span class="text-xs font-semibold text-gold-dark">{{ $pkg?->name ?? '-' }}</span>
                                            <span class="text-[11px] text-muted">• {{ $inv->timezone_label }} • {{ $inv->rsvp_wishes_count }} RSVP</span>
                                        </div>
                                        <h3 class="font-editorial text-2xl font-semibold text-ink mt-1">{{ $inv->couple_names }}</h3>
                                        <p class="text-[11px] font-mono text-muted">/u/{{ $inv->slug }} • {{ $inv->active_until ? 'hingga ' . $inv->active_until->copy()->timezone($inv->timezone)->format('d M Y H.i').' '.$inv->timezone_label : 'Draf' }}</p>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('invitations.show', $inv) }}" target="_blank" rel="noopener"
                                           class="px-3 py-1.5 rounded-full bg-forest text-ivory text-[11px] font-semibold">Buka ↗</a>
                                        <a href="{{ route('invitations.qr', ['invitation' => $inv, 'download' => 1]) }}"
                                           class="px-3 py-1.5 rounded-full border border-sand text-ink text-[11px] font-semibold hover:border-gold">QR SVG</a>
                                        <a href="{{ route('dashboard.invitations.export-csv', $inv) }}"
                                           class="px-3 py-1.5 rounded-full bg-gold text-ink text-[11px] font-bold">CSV</a>
                                    </div>
                                </div>

                                <x-invitation-editor :invitation="$inv" :themes="$themes" :packages="$packages" :music-catalog="$musicCatalog" />
                                <div class="p-3.5 rounded-2xl bg-ivory/80 border border-sand space-y-2.5">
                                    <div class="flex items-center justify-between text-[11px]">
                                        <span class="font-semibold text-ink">Galeri ({{ $inv->galleries->count() }} / {{ $photoLimit }} foto)</span>
                                        <span class="text-muted">{{ $supportsWebp ? 'WebP hingga '.\App\Services\WebpImageService::MAX_DIMENSION.' px' : 'Format asli tanpa kompresi' }}</span>
                                    </div>
                                    @if ($inv->galleries->isNotEmpty())
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($inv->galleries as $photo)
                                                <div class="relative group w-14 h-14 rounded-lg overflow-hidden border border-sand">
                                                    <img src="{{ $photo->url }}" alt="" class="w-full h-full object-cover">
                                                    <form action="{{ route('dashboard.galleries.destroy', $photo) }}" method="POST" class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-white text-xs font-bold cursor-pointer" title="Hapus Foto">✕</button>
                                                    </form>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                </div>
                            </div>
                        @empty
                            <p class="p-6 text-center text-xs text-muted">Belum ada undangan klien terbit.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Form Terbitkan Undangan Klien Baru --}}
                <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-sand">
                    <h2 class="font-editorial text-2xl font-semibold text-ink">Terbitkan Undangan Klien</h2>
                    <p class="text-xs text-muted mt-0.5">Buat tautan unik <code>/u/slug</code> dari pesanan masuk.</p>

                    <form action="{{ route('dashboard.invitations.store') }}" method="POST" id="new-invitation" enctype="multipart/form-data" class="mt-4 space-y-3 text-xs">
                        @csrf
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-ink mb-1">Hubungkan Pesanan</label>
                                <select name="order_id" class="w-full px-3 py-2 rounded-xl border border-sand bg-ivory/60">
                                    <option value="">Ikuti paket minimum tema</option>
                                    @foreach ($availableOrders as $ord)
                                        @if ($ord->package)
                                            <option data-tier="{{ $ord->package->slug }}" data-theme="{{ $ord->theme_id }}" value="{{ $ord->id }}">{{ $ord->order_code }} · {{ $ord->package->name }} ({{ $ord->couple_names }})</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-ink mb-1">Tema *</label>
                                <select name="theme_id" required class="w-full px-3 py-2 rounded-xl border border-sand bg-ivory/60">
                                    @foreach ($themes as $t)
                                        @if ($t->is_active)
                                            <option data-tier="{{ $t->minimumTier() }}" data-allowed="{{ implode(',', array_filter(array_keys(config('packages.tiers')), fn ($slug) => $t->allowsTier($slug))) }}" value="{{ $t->id }}">{{ $t->name }} ({{ $t->minimumPlan()['name'] }})</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-ink mb-1">Slug URL *</label>
                                <input type="text" name="slug" required placeholder="budi-ani" class="w-full px-3 py-2 rounded-xl border border-sand bg-ivory/60 lowercase">
                            </div>
                            <div>
                                <label class="block font-semibold text-ink mb-1">Status *</label>
                                <select name="status" class="w-full px-3 py-2 rounded-xl border border-sand bg-ivory/60">
                                    <option value="active">Aktif (Terbit)</option>
                                    <option value="draft">Draf</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-ink mb-1">Panggilan Pria *</label>
                                <input type="text" name="groom_name" required placeholder="Rafi" class="w-full px-3 py-2 rounded-xl border border-sand bg-ivory/60">
                            </div>
                            <div>
                                <label class="block font-semibold text-ink mb-1">Panggilan Wanita *</label>
                                <input type="text" name="bride_name" required placeholder="Nadia" class="w-full px-3 py-2 rounded-xl border border-sand bg-ivory/60">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-ink mb-1">Waktu Akad *</label>
                                <input type="datetime-local" name="akad_at" required class="w-full px-3 py-2 rounded-xl border border-sand bg-ivory/60">
                            </div>
                            <div>
                                <label class="block font-semibold text-ink mb-1">Zona Waktu *</label>
                                <select name="timezone" class="w-full px-3 py-2 rounded-xl border border-sand bg-ivory/60">
                                    <option value="Asia/Jakarta">WIB (Asia/Jakarta)</option>
                                    <option value="Asia/Makassar">WITA (Asia/Makassar)</option>
                                    <option value="Asia/Jayapura">WIT (Asia/Jayapura)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block font-semibold text-ink mb-1">Lokasi Akad *</label>
                            <input type="text" name="venue_akad" required placeholder="Masjid Agung Kota Tegal" class="w-full px-3 py-2 rounded-xl border border-sand bg-ivory/60">
                        </div>

                        <div>
                            <label class="block font-semibold text-ink mb-1">Waktu resepsi</label>
                            <input type="datetime-local" name="reception_at" class="mb-3 w-full px-3 py-2 rounded-xl border border-sand bg-ivory/60">
                            <label class="block font-semibold text-ink mb-1">Lokasi resepsi</label>
                            <input type="text" name="venue_reception" placeholder="Gedung Resepsi" class="w-full px-3 py-2 rounded-xl border border-sand bg-ivory/60">
                        </div>

                        <x-couple-cover />

                        <p data-plan-summary class="text-forest font-semibold"></p>
                        <x-package-options :music-catalog="$musicCatalog" />
                        <script>
                            const packageRules = @json(config('packages.tiers'));
                            const creator = document.getElementById('new-invitation');
                            const orderSelect = creator.elements.order_id;
                            const themeSelect = creator.elements.theme_id;
                            function syncInvitationOptions() {
                                const ordered = orderSelect.selectedOptions[0]?.dataset.tier;
                                for (const option of themeSelect.options) {
                                    option.disabled = !!ordered && !option.dataset.allowed.split(',').includes(ordered);
                                    option.dataset.label ??= option.textContent;
                                    option.textContent = option.disabled ? '🔒 ' + option.dataset.label : option.dataset.label;
                                }
                                if (themeSelect.selectedOptions[0]?.disabled) {
                                    themeSelect.value = [...themeSelect.options].find(option => !option.disabled)?.value || '';
                                }
                                const plan = packageRules[ordered || themeSelect.selectedOptions[0]?.dataset.tier];
                                if (!plan) return;
                                creator.querySelector('[data-plan-summary]').textContent = plan.name + ' · ' + plan.months + ' bulan · Maksimal ' + plan.photos + ' foto';
                                creator.querySelectorAll('[data-feature]').forEach(el => {
                                    el.hidden = el.disabled = !plan[el.dataset.feature];
                                });
                                creator.querySelectorAll('[data-lock]').forEach(el => el.hidden = plan[el.dataset.lock]);
                            }
                            orderSelect.addEventListener('change', () => {
                                const theme = orderSelect.selectedOptions[0]?.dataset.theme;
                                if (theme) themeSelect.value = theme;
                                syncInvitationOptions();
                            });
                            themeSelect.addEventListener('change', syncInvitationOptions);
                            syncInvitationOptions();
                        </script>

                        <label class="flex items-center gap-2 text-[11px] text-ink cursor-pointer">
                            <input type="checkbox" name="moderate_wishes" value="1" class="rounded border-sand">
                            <span>Aktifkan moderasi sebelum ucapan tampil publik</span>
                        </label>

                        <button type="submit" class="w-full py-3 rounded-xl bg-forest hover:bg-ink text-ivory font-semibold text-xs transition cursor-pointer">
                            + Terbitkan Undangan Klien
                        </button>
                    </form>
                </div>
            </div>

            {{-- Moderation Table for Recent Wishes --}}
            <div class="bg-white rounded-3xl border border-sand overflow-hidden">
                <div class="p-6 border-b border-linen">
                    <h2 class="font-editorial text-2xl font-semibold text-ink">Moderasi RSVP &amp; Buku Tamu Terbaru</h2>
                    <p class="text-xs text-muted mt-0.5">Sembunyikan atau hapus ucapan yang tidak pantas sebelum/sesudah tampil.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-ivory text-muted uppercase tracking-wider border-b border-linen">
                            <tr>
                                <th class="px-5 py-3">Tamu &amp; Sumber</th>
                                <th class="px-5 py-3">Ucapan</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-linen">
                            @forelse ($recentWishes as $wish)
                                <tr>
                                    <td class="px-5 py-3 align-top">
                                        <span class="font-semibold text-ink block">{{ $wish->guest_name }}</span>
                                        <span class="text-[11px] text-muted">{{ $wish->invitation ? '/u/' . $wish->invitation->slug : 'Demo: ' . ($wish->theme?->name ?? '-') }} • {{ $wish->attendance_label }}</span>
                                    </td>
                                    <td class="px-5 py-3 align-top text-ink/85">{{ $wish->message }}</td>
                                    <td class="px-5 py-3 align-top">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $wish->is_approved ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $wish->is_approved ? 'Tampil' : 'Disembunyikan' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 align-top text-right whitespace-nowrap space-x-2">
                                        <form action="{{ route('dashboard.wishes.toggle', $wish) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="font-semibold underline text-ink cursor-pointer">
                                                {{ $wish->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('dashboard.wishes.destroy', $wish) }}" method="POST" class="inline" onsubmit="return confirm('Hapus ucapan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-semibold underline text-rose-700 cursor-pointer">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-6 text-center text-muted">Belum ada ucapan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- All Themes Inventory Table --}}
            <div class="bg-white rounded-3xl border border-sand overflow-hidden">
                <div class="p-6 border-b border-linen flex items-center justify-between">
                    <div>
                        <h2 class="font-editorial text-2xl font-semibold text-ink">Daftar Seluruh Desain Katalog</h2>
                        <p class="text-xs text-muted mt-0.5">Kelola visibilitas tema dan buka pratinjau langsung.</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-ivory/90 text-muted uppercase tracking-wider border-b border-linen">
                            <tr>
                                <th class="px-5 py-3">Kode</th>
                                <th class="px-5 py-3">Nama Desain</th>
                                <th class="px-5 py-3">Kategori</th>
                                <th class="px-5 py-3">Paket &amp; Harga</th>
                                <th class="px-5 py-3">Views / Suka</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-linen">
                            @foreach ($themes as $theme)
                                <tr class="hover:bg-ivory/40">
                                    <td class="px-5 py-3.5 font-mono text-muted">{{ $theme->code }}</td>
                                    <td class="px-5 py-3.5 font-semibold text-ink">{{ $theme->name }}</td>
                                    <td class="px-5 py-3.5 text-muted">{{ $theme->category->name }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="font-semibold text-ink">{{ $theme->minimumPlan()['name'] }}</span>
                                        <span class="text-muted">({{ \App\Models\Package::priceLabel($theme->minimumPlan()['price']) }})</span>
                                    </td>
                                    <td class="px-5 py-3.5 text-muted">{{ number_format($theme->views_count) }} / ♥ {{ $theme->likes_count }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $theme->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
                                            {{ $theme->is_active ? 'Aktif' : 'Disembunyikan' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('demo.show', $theme) }}" class="text-gold-dark hover:underline font-semibold">Demo</a>
                                        <form action="{{ route('dashboard.themes.toggle', $theme) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-xs font-semibold text-ink hover:text-gold-dark underline cursor-pointer">
                                                {{ $theme->is_active ? 'Arsipkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
