@props(['plan', 'editor' => false])

<div class="rounded-2xl border border-sand bg-ivory p-4 text-xs text-ink space-y-2">
    <strong>Paket {{ $plan['name'] }} · Maksimal {{ $plan['photos'] }} foto</strong>
    @foreach (['music', 'gift', 'personal', 'cartoon'] as $feature)
        @unless ($plan[$feature])
            <p>🔒 {{ \App\Models\Package::unlockMessage($feature) }}</p>
        @endunless
    @endforeach
    @unless ($plan['technical_cap'])
        <p>{{ \App\Models\Package::limitMessage($plan, 'photos') }}</p>
        <a class="font-bold text-forest underline" href="{{ $editor ? route('dashboard.index') : route('home').'#harga' }}">Lihat pilihan naik paket</a>
    @endunless
</div>
