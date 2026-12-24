@extends('layouts.app')

@section('title', 'Masa Aktif Undangan Berakhir — InviteSpace')

@section('content')
    <section class="py-24 px-4">
        <div class="max-w-lg mx-auto bg-white rounded-3xl p-10 border border-sand text-center shadow-sm">
            <div class="w-16 h-16 rounded-full bg-linen text-gold-dark flex items-center justify-center mx-auto text-2xl">
                ⏳
            </div>
            <h1 class="font-editorial text-4xl font-semibold text-ink mt-5">Undangan Sudah Tidak Aktif</h1>
            <p class="text-sm text-muted mt-3 leading-relaxed">
                Masa aktif halaman undangan pernikahan <strong>{{ $invitation->couple_names }}</strong> telah berakhir atau undangan sedang dalam status draf. Sesuai kebijakan privasi kami, data pribadi akan diarsipkan/dihapus otomatis setelah masa tenggang 30 hari.
            </p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}" class="px-6 py-3 rounded-full bg-forest hover:bg-ink text-ivory text-xs font-semibold transition">
                    Kembali ke Beranda
                </a>
                <a href="{{ route('pages.privacy') }}" class="px-6 py-3 rounded-full border border-sand hover:border-gold text-ink text-xs font-semibold transition">
                    Lihat Kebijakan Privasi
                </a>
            </div>
        </div>
    </section>
@endsection

