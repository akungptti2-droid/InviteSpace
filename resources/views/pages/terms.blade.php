@extends('layouts.app')

@section('title', 'Syarat Layanan — InviteSpace')

@section('content')
    <section class="py-14 sm:py-20">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs text-muted flex items-center gap-2 mb-5">
                <a href="{{ route('home') }}" class="hover:text-ink">Beranda</a>
                <span>/</span>
                <span class="text-ink font-semibold">Syarat Layanan</span>
            </nav>

            <article class="bg-white rounded-3xl p-7 sm:p-10 border border-sand space-y-6 text-sm text-ink/85 leading-relaxed">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-gold-dark">Dokumen Legal</span>
                    <h1 class="font-editorial text-4xl font-semibold text-ink mt-1">Syarat &amp; Ketentuan Layanan</h1>
                    <p class="text-xs text-muted mt-1">Terakhir diperbarui: Desember 2026 • {{ config('invitespace.city') }}</p>
                </div>

                <div class="space-y-2">
                    <h2 class="font-bold text-base text-ink">1. Ruang Lingkup Layanan</h2>
                    <p>InviteSpace menyediakan layanan pembuatan undangan pernikahan digital berbasis website dengan tiga pilihan paket: <strong>Basic (Rp75.000)</strong>, <strong>Premium (Rp150.000)</strong>, dan <strong>Exclusive (Rp300.000)</strong>. Fitur, batas foto, jumlah lokasi peta, masa aktif, serta kuota revisi mengikuti spesifikasi paket yang tercantum pada halaman paket harga.</p>
                </div>

                <div class="space-y-2">
                    <h2 class="font-bold text-base text-ink">2. Pemesanan, Pembayaran, dan Revisi</h2>
                    <p>Pemesanan dilakukan melalui formulir di website dan dikonfirmasi melalui WhatsApp Business resmi InviteSpace. Pembayaran dilakukan di muka sebelum undangan diterbitkan. Website InviteSpace tidak menyimpan data kartu debit/kredit maupun PIN rekening klien. Kuota revisi berlaku 1× (Basic), 2× (Premium), dan 3× (Exclusive).</p>
                </div>

                <div class="space-y-2">
                    <h2 class="font-bold text-base text-ink">3. Masa Aktif dan Perubahan Jadwal</h2>
                    <p>Masa aktif undangan adalah <strong>90 hari (Basic)</strong>, <strong>180 hari (Premium)</strong>, dan <strong>365 hari (Exclusive)</strong> sejak tanggal penerbitan. Apabila terjadi perubahan tanggal atau lokasi pernikahan sebelum masa aktif berakhir, klien dapat mengajukan revisi sesuai kuota paket atau penyesuaian khusus melalui layanan pelanggan.</p>
                </div>

                <div class="space-y-2">
                    <h2 class="font-bold text-base text-ink">4. Hak Cipta Konten &amp; Musik Latar</h2>
                    <p>Klien menjamin bahwa seluruh foto, teks, dan materi yang dikirimkan kepada InviteSpace adalah milik sah klien atau telah mendapat izin pemilik hak cipta. Secara bawaan, InviteSpace menyediakan instrumen musik bebas royalti/bawaan. Apabila klien secara khusus meminta penyematan lagu pihak ketiga (mis. melalui YouTube), klien memahami bahwa pemutaran tunduk pada ketentuan platform pihak ketiga dan hak cipta masing-masing pemilik karya (UU No. 28 Tahun 2014).</p>
                </div>

                <div class="space-y-2">
                    <h2 class="font-bold text-base text-ink">5. Etika Buku Tamu &amp; Pengaduan</h2>
                    <p>Ucapan yang mengandung ujaran kebencian, spam, atau konten tidak pantas dapat disembunyikan maupun dihapus melalui fitur moderasi. Untuk pertanyaan, koreksi data, atau pengaduan layanan (sesuai UU Perlindungan Konsumen No. 8 Tahun 1999), hubungi kami di <strong>{{ config('invitespace.business_email') }}</strong>.</p>
                </div>
            </article>
        </div>
    </section>
@endsection

