@extends('layouts.app')

@section('title', 'Masuk Dashboard — InviteSpace')

@section('content')
    <section class="py-16 sm:py-24 px-4">
        <div class="max-w-md mx-auto bg-white rounded-3xl p-8 border border-sand shadow-lg">
            <div class="text-center mb-7">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gold/15 text-gold-dark text-xs font-bold uppercase tracking-wider">
                    Akses Terlindungi
                </span>
                <h1 class="font-editorial text-4xl font-semibold text-ink mt-3">Masuk ke Dashboard</h1>
                <p class="text-xs text-muted mt-1.5 leading-relaxed">
                    Gunakan akun admin atau klien InviteSpace untuk mengelola undangan, rekap RSVP, dan pesanan.
                </p>
            </div>

            <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-ink mb-1.5">Alamat Email</label>
                    <input id="email" type="email" name="email" required autofocus value="{{ old('email') }}"
                           placeholder="nama@invitespace.id"
                           class="w-full px-4 py-3 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white transition">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-ink mb-1.5">Kata Sandi</label>
                    <input id="password" type="password" name="password" required placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl border border-sand bg-ivory/60 text-sm focus:outline-none focus:border-gold focus:bg-white transition">
                </div>

                <label class="flex items-center gap-2 text-xs text-muted cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-sand">
                    <span>Ingat sesi masuk saya</span>
                </label>

                <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-forest hover:bg-ink text-ivory font-semibold text-sm shadow-sm transition cursor-pointer">
                    Masuk Sekarang
                </button>
            </form>

            @if (app()->isLocal())
                <div class="mt-6 p-4 rounded-2xl bg-linen/70 border border-sand text-[11px] text-muted space-y-1">
                    <p class="font-bold text-ink">Akun Demo Lokal:</p>
                    <p>Admin: <code class="text-ink">admin@invitespace.id</code> / <code class="text-ink">admin12345</code></p>
                    <p>Klien: <code class="text-ink">klien@invitespace.id</code> / <code class="text-ink">klien12345</code></p>
                </div>
            @endif
        </div>
    </section>
@endsection

