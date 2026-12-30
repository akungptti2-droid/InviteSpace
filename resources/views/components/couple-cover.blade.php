@props(['invitation' => null])

<div data-couple-cover class="flex items-start gap-4 rounded-2xl border border-sand bg-ivory/60 p-4 text-xs">
    <img @if ($invitation) src="{{ $invitation->cover_photo_url }}" @else hidden @endif
         alt="Pratinjau sampul {{ $invitation?->couple_names ?? 'pasangan' }}"
         class="h-28 w-20 shrink-0 rounded-xl border border-sand bg-white object-cover object-top">
    <div class="min-w-0 flex-1 space-y-2">
        <label class="block font-semibold text-ink">
            Foto Mempelai / Cover
            @if (!$invitation)
                <span class="font-normal text-muted">(opsional)</span>
            @endif
            <input type="file" name="cover_photo" accept="image/jpeg,image/png,image/webp" @required($invitation !== null)
                   class="mt-2 block w-full text-muted file:mr-2 file:cursor-pointer file:rounded-lg file:bg-white file:px-3 file:py-2 file:font-semibold file:text-forest file:border file:border-sand">
        </label>
        <p class="text-muted leading-relaxed">JPG, PNG, atau WebP hingga {{ config('packages.image_mb') }} MB. Foto sampul tidak mengurangi kuota galeri.</p>
        @if ($invitation)
            <button type="submit" class="rounded-xl bg-forest px-4 py-2 font-semibold text-white hover:bg-ink cursor-pointer">Ganti Foto Mempelai</button>
        @else
            <p class="text-muted">Kosongkan untuk memakai sampul bawaan tema.</p>
        @endif
    </div>
</div>

@pushOnce('scripts')
    <script>
        document.querySelectorAll('[data-couple-cover]').forEach(container => {
            const input = container.querySelector('input');
            const preview = container.querySelector('img');
            const original = preview.getAttribute('src');
            let selectedUrl;

            input.addEventListener('change', () => {
                if (selectedUrl) URL.revokeObjectURL(selectedUrl);
                const file = input.files[0];
                selectedUrl = file ? URL.createObjectURL(file) : null;
                const source = selectedUrl || original;
                preview.hidden = !source;
                if (source) preview.src = source;
                else preview.removeAttribute('src');
            });
        });
    </script>
@endpushOnce
