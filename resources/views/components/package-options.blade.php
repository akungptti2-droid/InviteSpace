@props(['invitation' => null, 'plan' => null, 'musicCatalog'])
@php
    $account = $invitation?->bank_accounts_json[0] ?? [];
    $fieldClass = 'w-full rounded-xl border border-sand bg-white p-2.5 text-xs text-ink';
@endphp

<div class="space-y-3">
    @if (!$plan || $plan['music'])
    <fieldset data-feature="music" @disabled(!($plan['music'] ?? false)) @if (!($plan['music'] ?? false)) hidden @endif>
        <label class="block font-semibold">Musik latar
            <select name="music_preset" class="{{ $fieldClass }}">
                <option value="">Musik bawaan tema</option>
                <option value="none" @selected($invitation?->music_preset === 'none')>Tanpa Musik</option>
                @if ($invitation?->music_path)
                    <option value="custom" @selected($invitation->music_preset === 'custom')>MP3 tersimpan</option>
                @endif
                @foreach ($musicCatalog as $key => $track)
                    <option value="{{ $key }}" @selected($invitation?->music_preset === $key)>
                        {{ match ($key) {
                            'gending-jawa' => 'Gending Jawa (Default tema Jawa)',
                            'canon-in-d' => 'Instrumental Romantis — '.$track['title'],
                            default => $track['title'].' — '.$track['artist'],
                        } }}
                    </option>
                @endforeach
            </select>
        </label>
        <label class="mt-2 block font-semibold">Unggah MP3 sendiri (opsional)
            <input type="file" name="music_file" accept=".mp3,audio/mpeg" class="{{ $fieldClass }}">
        </label>
        <p class="mt-1 text-xs text-muted">Maksimal 10 MB. Unggahan baru mengganti MP3 tersimpan dan langsung menjadi musik latar.</p>
    </fieldset>
    @endif
    @if (!$plan || $plan['gift'])
    <fieldset data-feature="gift" class="space-y-2" @disabled(!($plan['gift'] ?? false)) @if (!($plan['gift'] ?? false)) hidden @endif>
        <legend class="font-semibold mb-2">Amplop digital (opsional)</legend>
        <input name="bank" aria-label="Nama bank" placeholder="Nama bank" class="{{ $fieldClass }}" value="{{ $account['bank'] ?? '' }}">
        <input name="number" aria-label="Nomor rekening" placeholder="Nomor rekening" inputmode="numeric" class="{{ $fieldClass }}" value="{{ $account['number'] ?? '' }}">
        <input name="holder" aria-label="Pemilik rekening" placeholder="Nama pemilik rekening" class="{{ $fieldClass }}" value="{{ $account['holder'] ?? '' }}">
        <label class="block">Gambar QRIS mempelai (maksimal {{ config('packages.image_mb') }} MB)
            <input type="file" name="qris" accept="image/jpeg,image/png,image/webp" class="{{ $fieldClass }}">
        </label>
        @if ($invitation?->qris_path)
            <label><input type="checkbox" name="remove_qris" value="1"> Hapus QRIS dari undangan</label>
        @endif
    </fieldset>
    @endif
    @foreach (['music', 'gift', 'personal', 'cartoon'] as $feature)
        @if (!$plan || !$plan[$feature])
            <p class="text-muted" data-lock="{{ $feature }}">🔒 {{ \App\Models\Package::unlockMessage($feature) }}</p>
        @endif
    @endforeach
</div>
