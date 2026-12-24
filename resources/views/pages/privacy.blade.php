@extends('layouts.app')

@section('title', 'Kebijakan Privasi — InviteSpace')

@section('content')
    <section class="py-14 sm:py-20">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs text-muted flex items-center gap-2 mb-5">
                <a href="{{ route('home') }}" class="hover:text-ink">Beranda</a>
                <span>/</span>
                <span class="text-ink font-semibold">Kebijakan Privasi</span>
            </nav>

            <article class="bg-white rounded-3xl p-7 sm:p-10 border border-sand space-y-6 text-sm text-ink/85 leading-relaxed">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-gold-dark">Pelindungan Data Pribadi (UU PDP 27/2022)</span>
                    <h1 class="font-editorial text-4xl font-semibold text-ink mt-1">Kebijakan Privasi InviteSpace</h1>
                    <p class="text-xs text-muted mt-1">Terakhir diperbarui: Desember 2026 • {{ config('invitespace.city') }}</p>
                </div>

                <div class="space-y-2">
                    <h2 class="font-bold text-base text-ink">1. Data yang Kami Kumpulkan</h2>
                    <p>Kami hanya mengumpulkan data yang diperlukan untuk membuat dan mengelola undangan digital, yaitu: nama pemesan, nomor WhatsApp, alamat email (opsional), nama pasangan dan orang tua, jadwal/lokasi acara, foto galeri, serta data konfirmasi kehadiran (RSVP) dan ucapan dari tamu undangan.</p>
                </div>

                <div class="space-y-2">
                    <h2 class="font-bold text-base text-ink">2. Penggunaan Data</h2>
                    <p>Seluruh data pribadi hanya digunakan untuk keperluan pembuatan, penampilan, pengelolaan RSVP, dan dukungan layanan undangan pernikahan klien. InviteSpace <strong>tidak menjual, menyewakan, atau membagikan</strong> data pribadi klien maupun tamu kepada pihak ketiga untuk kepentingan iklan.</p>
                </div>

                <div class="space-y-2">
                    <h2 class="font-bold text-base text-ink">3. Keamanan &amp; Pembatasan Akses</h2>
                    <p>Kata sandi akun disimpan dalam bentuk <em>hash</em> terenkripsi, koneksi produksi dilindungi HTTPS, pengiriman formulir dilindungi token CSRF serta pembatasan frekuensi (<em>rate limiting</em>), dan alamat IP pengirim RSVP disimpan dalam bentuk <em>hash</em> searah semata-mata untuk pencegahan spam.</p>
                </div>

                <div class="space-y-2">
                    <h2 class="font-bold text-base text-ink">4. Retensi &amp; Penghapusan Data Otomatis</h2>
                    <p>Setelah masa aktif undangan berakhir (90 / 180 / 365 hari sesuai paket), undangan dinonaktifkan dari akses publik. Setelah masa tenggang <strong>30 hari</strong>, file foto galeri, data RSVP, ucapan tamu, dan data pribadi pada halaman undangan akan dihapus atau dianonimisasi secara otomatis. Klien juga dapat meminta penghapusan lebih awal melalui email <strong>{{ config('invitespace.business_email') }}</strong>.</p>
                </div>
            </article>
        </div>
    </section>
@endsection

