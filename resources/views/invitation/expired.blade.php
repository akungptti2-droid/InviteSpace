@extends('layouts.app')

@section('title', 'Masa Aktif Undangan Berakhir — InviteSpace')

@section('content')
    <section class="py-24 px-4">
        <div class="max-w-lg mx-auto bg-white rounded-3xl p-10 border border-sand text-center shadow-sm">
            <div class="w-16 h-16 rounded-full bg-linen text-gold-dark flex items-center justify-center mx-auto text-2xl">
                ⏳
            </div>
            <h1 class="font-editorial text-4xl font-semibold text-ink mt-5">{{ $invitation->status === 'draft' ? 'Undangan belum terbit' : 'Masa aktif berakhir' }}</h1>
            <p class="text-sm text-muted mt-3 leading-relaxed">
                @if ($invitation->status === 'draft')
                    Mohon kunjungi kembali setelah undangan diterbitkan.
                @else
                    Terima kasih telah berkunjung. Pemilik undangan dapat menghubungi admin untuk memperpanjang masa aktif atau naik paket.
                @endif
            </p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}" class="px-6 py-3 rounded-full bg-forest hover:bg-ink text-ivory text-xs font-semibold transition">
                    Kembali ke Beranda
                </a>
                <a href="https://wa.me/{{ config('invitespace.whatsapp_number') }}?text={{ rawurlencode('Halo, saya ingin memperpanjang atau menaikkan paket undangan '.$invitation->slug) }}" class="px-6 py-3 rounded-full border border-sand hover:border-gold text-ink text-xs font-semibold transition">
                    Hubungi admin
                </a>
            </div>
        </div>
    </section>
@endsection

