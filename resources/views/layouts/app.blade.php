<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'InviteSpace — Platform Undangan Digital Elegan & Katalog Desain')</title>
    <meta name="description" content="@yield('meta_description', 'InviteSpace adalah platform pembuatan undangan pernikahan digital elegan, interaktif, dan siap pakai dengan puluhan pilihan desain minimalis, floral, adat, Islami, hingga 3D.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-ivory text-ink min-h-screen flex flex-col selection:bg-gold/25 selection:text-ink">

    {{-- Top Announcement Strip --}}
    <div class="bg-forest text-ivory/90 text-xs py-2 px-4">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center sm:justify-between gap-2">
            <p class="flex items-center gap-2">
                <span class="inline-flex h-1.5 w-1.5 rounded-full bg-gold"></span>
                <span>InviteSpace — <strong>{{ config('invitespace.tagline') }}</strong> • Paket mulai {{ \App\Models\Package::priceLabel(min(array_column(config('packages.tiers'), 'price'))) }}</span>
            </p>
            <a href="{{ route('catalog.index') }}" class="underline underline-offset-4 hover:text-gold transition font-medium">
                Jelajahi Katalog Desain →
            </a>
        </div>
    </div>

    {{-- Sticky Main Navbar --}}
    <header class="sticky top-0 z-40 bg-ivory/90 backdrop-blur-md border-b border-sand/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-18 flex items-center justify-between gap-4">
                {{-- Brand Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-forest text-ivory flex items-center justify-center shadow-sm group-hover:bg-ink transition">
                        <svg class="w-5 h-5 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <path d="M3 8l9 6 9-6" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                            <path d="M12 11.5c1.1-1.3 2.8-.6 2.4.8-.3 1.1-2.4 2.5-2.4 2.5s-2.1-1.4-2.4-2.5c-.4-1.4 1.3-2.1 2.4-.8z" fill="currentColor" stroke="none"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <span class="font-editorial text-2xl font-semibold tracking-tight text-ink block">Invite<span class="text-gold">Space</span></span>
                        <span class="text-[10px] uppercase tracking-[0.2em] text-muted block -mt-0.5">Digital Invitations</span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden lg:flex items-center gap-7 text-sm font-medium text-muted">
                    <a href="{{ route('home') }}" class="hover:text-ink transition {{ request()->routeIs('home') ? 'text-ink font-semibold' : '' }}">Beranda</a>
                    <a href="{{ route('catalog.index') }}" class="hover:text-ink transition flex items-center gap-1.5 {{ request()->routeIs('catalog.*') ? 'text-ink font-semibold' : '' }}">
                        Katalog Desain
                        <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-gold/15 text-gold-dark font-semibold">16+</span>
                    </a>
                    <a href="{{ route('home') }}#fitur" class="hover:text-ink transition">Fitur</a>
                    <a href="{{ route('home') }}#harga" class="hover:text-ink transition">Paket Harga</a>
                    <a href="{{ route('home') }}#faq" class="hover:text-ink transition">FAQ</a>
                    <a href="{{ route('dashboard.index') }}" class="hover:text-ink transition {{ request()->routeIs('dashboard.*') ? 'text-ink font-semibold' : '' }}">
                        @auth Dashboard @else Masuk @endauth
                    </a>
                </nav>

                {{-- Right Actions --}}
                <div class="hidden md:flex items-center gap-3">
                    <button type="button" onclick="openCustomOrderModal()" class="px-4 py-2 text-sm font-medium text-ink border border-sand bg-white hover:border-gold hover:text-gold-dark rounded-full transition cursor-pointer">
                        Desain Custom
                    </button>
                    <a href="{{ route('catalog.index') }}" class="px-5 py-2.5 text-sm font-semibold text-ivory bg-forest hover:bg-ink rounded-full shadow-sm transition flex items-center gap-2">
                        <span>Pilih Desain</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                </div>

                {{-- Mobile Menu Toggle --}}
                <button type="button" id="mobileMenuBtn" class="lg:hidden p-2 rounded-xl border border-sand bg-white text-ink hover:border-gold transition cursor-pointer" aria-label="Buka Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div id="mobileMenu" class="hidden lg:hidden border-t border-sand bg-white px-4 py-4 space-y-2 shadow-lg">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-linen text-ink font-semibold' : 'text-muted hover:bg-ivory' }}">Beranda</a>
            <a href="{{ route('catalog.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('catalog.*') ? 'bg-linen text-ink font-semibold' : 'text-muted hover:bg-ivory' }}">Katalog Desain</a>
            <a href="{{ route('home') }}#fitur" class="block px-3 py-2 rounded-lg text-sm font-medium text-muted hover:bg-ivory">Fitur Unggulan</a>
            <a href="{{ route('home') }}#harga" class="block px-3 py-2 rounded-lg text-sm font-medium text-muted hover:bg-ivory">Paket Harga</a>
            <a href="{{ route('home') }}#faq" class="block px-3 py-2 rounded-lg text-sm font-medium text-muted hover:bg-ivory">FAQ</a>
            <a href="{{ route('dashboard.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard.*') ? 'bg-linen text-ink font-semibold' : 'text-muted hover:bg-ivory' }}">@auth Dashboard @else Masuk @endauth</a>
            <div class="pt-3 border-t border-sand flex flex-col gap-2">
                <button type="button" onclick="openCustomOrderModal()" class="w-full py-2.5 text-sm font-medium text-ink border border-sand rounded-full hover:border-gold cursor-pointer">
                    Konsultasi Desain Custom
                </button>
                <a href="{{ route('catalog.index') }}" class="w-full py-2.5 text-sm font-semibold text-center text-ivory bg-forest rounded-full">
                    Jelajahi Katalog Desain
                </a>
            </div>
        </div>
    </header>

    {{-- Global Order Success Alert --}}
    @if (session('order_success'))
        @php $orderInfo = session('order_success'); @endphp
        <div id="orderSuccessToast" class="fixed bottom-5 right-5 z-50 max-w-md w-[calc(100%-2.5rem)] bg-forest text-ivory rounded-2xl p-5 shadow-2xl border border-gold/40 animate-fade-up">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-full bg-gold/20 text-gold flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-semibold text-sm text-gold">Pesanan Berhasil Diterima!</h4>
                        <button type="button" onclick="document.getElementById('orderSuccessToast').remove()" class="text-ivory/60 hover:text-ivory cursor-pointer">&times;</button>
                    </div>
                    <p class="text-xs text-ivory/85 mt-1 leading-relaxed">
                        Terima kasih <strong>{{ $orderInfo['customer_name'] }}</strong>! Pesanan untuk <strong>{{ $orderInfo['couple_names'] }}</strong> ({{ $orderInfo['theme_name'] }}) tercatat dengan kode:
                    </p>
                    <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 bg-white/10 rounded-lg px-3 py-2">
                        <span class="font-mono text-sm font-bold tracking-wider text-gold">{{ $orderInfo['code'] }}</span>
                        @if (!empty($orderInfo['wa_url']))
                            <a href="{{ $orderInfo['wa_url'] }}" target="_blank" rel="noopener"
                               class="px-3 py-1 rounded-full bg-emerald-500 hover:bg-emerald-400 text-ink text-xs font-bold transition">
                                Konfirmasi via WA ↗
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Validation Errors Banner --}}
    @if ($errors->any())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 w-full">
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-4 text-sm">
                <p class="font-semibold mb-1">Mohon periksa kembali data yang Anda masukkan:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Page Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-ink text-ivory/80 mt-24 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="lg:col-span-1">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-white/10 text-gold flex items-center justify-center">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <path d="M3 8l9 6 9-6" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                            </svg>
                        </div>
                        <span class="font-editorial text-2xl font-semibold text-white">Invite<span class="text-gold">Space</span></span>
                    </a>
                    <p class="mt-4 text-sm text-ivory/65 leading-relaxed">
                        Platform undangan pernikahan digital modern Indonesia. Hadirkan kesan pertama tak terlupakan dengan desain editorial, fitur RSVP real-time, dan kemudahan berbagi dalam satu tautan.
                    </p>
                    <div class="mt-5 flex flex-wrap items-center gap-2 text-xs text-ivory/60">
                        <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/10">HTTPS Secure</span>
                        <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/10">Mobile-First</span>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Navigasi</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-gold transition">Beranda</a></li>
                        <li><a href="{{ route('catalog.index') }}" class="hover:text-gold transition">Katalog Desain</a></li>
                        <li><a href="{{ route('home') }}#fitur" class="hover:text-gold transition">Fitur Lengkap</a></li>
                        <li><a href="{{ route('home') }}#harga" class="hover:text-gold transition">Daftar Paket Harga</a></li>
                        <li><a href="{{ route('pages.terms') }}" class="hover:text-gold transition">Syarat Layanan</a></li>
                        <li><a href="{{ route('pages.privacy') }}" class="hover:text-gold transition">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('dashboard.index') }}" class="hover:text-gold transition">Dashboard Katalog</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Kategori Populer</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('catalog.index', ['category' => 'minimalis']) }}" class="hover:text-gold transition">Minimalis Editorial</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'floral']) }}" class="hover:text-gold transition">Floral & Botani</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'elegan-luxury']) }}" class="hover:text-gold transition">Elegan & Luxury</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'adat-tradisional']) }}" class="hover:text-gold transition">Adat & Nusantara</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'animasi-3d']) }}" class="hover:text-gold transition">Animasi & 3D</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Layanan & Konsultasi</h4>
                    <p class="text-sm text-ivory/65 leading-relaxed mb-4">
                        Butuh rekomendasi tema atau ingin membuat desain custom sesuai dekorasi pernikahan Anda?
                    </p>
                    <button type="button" onclick="openCustomOrderModal()" class="w-full py-2.5 px-4 rounded-xl bg-gold hover:bg-gold-dark text-ink font-semibold text-sm transition cursor-pointer">
                        Ajukan Desain Custom
                    </button>
                    <p class="mt-3 text-xs text-ivory/50">Senin – Minggu • 08.00 – 21.00 WIB</p>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-ivory/50">
                <p>&copy; {{ date('Y') }} InviteSpace — {{ config('invitespace.tagline') }}.</p>
                <a class="hover:text-gold transition" href="{{ config('invitespace.whatsapp_url') }}{{ rawurlencode('Halo InviteSpace, saya ingin berkonsultasi tentang undangan digital.') }}">WhatsApp admin {{ config('invitespace.whatsapp_display') }}</a>
                <p>{{ config('invitespace.city') }} • {{ config('invitespace.business_email') }}</p>
            </div>
        </div>
    </footer>

    {{-- Global Custom Order Modal --}}
    <div id="customOrderModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-ink/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-sand max-h-[90vh] overflow-y-auto relative">
            <button type="button" onclick="closeCustomOrderModal()" class="absolute top-5 right-5 w-9 h-9 rounded-full bg-ivory hover:bg-linen flex items-center justify-center text-muted hover:text-ink transition cursor-pointer" aria-label="Tutup">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gold/15 text-gold-dark text-xs font-semibold">
                Layanan Personal InviteSpace
            </span>
            <h3 class="font-editorial text-3xl font-semibold text-ink mt-3">Konsultasi & Pesan Undangan</h3>
            <p class="text-sm text-muted mt-1">Isi detail rencana acara Anda, pesanan akan langsung tercatat di sistem InviteSpace.</p>

            <form action="{{ route('orders.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="order_type" id="modalOrderType" value="custom">
                <input type="hidden" name="package_id" id="modalPackageId" value="">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1.5">Nama Pemesan *</label>
                        <input type="text" name="customer_name" required placeholder="Contoh: Rania Putri" class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1.5">No. WhatsApp *</label>
                        <input type="text" name="whatsapp" required placeholder="0812xxxxxxxx" class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1.5">Nama Pasangan *</label>
                        <input type="text" name="couple_names" required placeholder="Contoh: Rania & Dimas" class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1.5">Rencana Tanggal Acara</label>
                        <input type="date" name="event_date" class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white transition">
                    </div>
                </div>

                <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1.5">Email (Opsional)</label>
                        <input type="email" name="email" placeholder="nama@email.com" class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1.5">Kode Referral Mitra (Opsional)</label>
                        <input type="text" name="referral_code" placeholder="Contoh: MUA-TEGAL01" class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm uppercase focus:outline-none focus:border-gold focus:bg-white transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink mb-1.5">Catatan Konsep / Pilihan Tema</label>
                    <textarea name="notes" rows="3" id="modalOrderNotes" placeholder="Ceritakan konsep warna, adat, atau tema yang diinginkan..." class="w-full px-3.5 py-2.5 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white transition"></textarea>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-forest hover:bg-ink text-ivory font-semibold text-sm shadow-sm transition cursor-pointer">
                    Kirim Permintaan Sekarang
                </button>
            </form>
        </div>
    </div>

    {{-- Base Scripts --}}
    <script>
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Custom Order Modal Controls
        function openCustomOrderModal(options = {}) {
            const modal = document.getElementById('customOrderModal');
            if (!modal) return;
            document.getElementById('modalOrderType').value = options.orderType || 'custom';
            document.getElementById('modalPackageId').value = options.packageId || '';
            if (options.notes) {
                document.getElementById('modalOrderNotes').value = options.notes;
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeCustomOrderModal() {
            const modal = document.getElementById('customOrderModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        document.getElementById('customOrderModal')?.addEventListener('click', (e) => {
            if (e.target.id === 'customOrderModal') closeCustomOrderModal();
        });

        // Wishlist / Like Toggle via AJAX
        async function toggleThemeLike(btn, url) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            btn.disabled = true;
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!response.ok) return;
                const data = await response.json();
                const countEl = btn.querySelector('[data-like-count]');
                const iconEl = btn.querySelector('svg');
                if (countEl) countEl.textContent = data.likes_count;
                if (data.liked) {
                    btn.classList.add('text-rose-600', 'border-rose-200', 'bg-rose-50');
                    btn.classList.remove('text-muted', 'bg-white/90');
                    iconEl?.setAttribute('fill', 'currentColor');
                } else {
                    btn.classList.remove('text-rose-600', 'border-rose-200', 'bg-rose-50');
                    btn.classList.add('text-muted', 'bg-white/90');
                    iconEl?.setAttribute('fill', 'none');
                }
            } catch (err) {
                console.error(err);
            } finally {
                btn.disabled = false;
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
