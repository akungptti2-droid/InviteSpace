@props(['invitation', 'themes', 'packages', 'musicCatalog'])
@php
    $plan = $invitation->rules();
    $tier = $invitation->effectivePackage()->slug;
    $admin = auth()->user()->isAdmin();
    $link = route('invitations.show', $invitation);
    $count = $invitation->galleries->count();
@endphp

<div class="space-y-3 text-xs text-ink" id="editor-{{ $invitation->id }}">
    @php
        $previewTheme = clone $invitation->theme;
        $previewTheme->thumbnail_image = $invitation->cover_photo_url;
        $previewTheme->couple_names = $invitation->couple_names;
    @endphp
    <a href="{{ $link }}?preview=1" target="_blank" class="block aspect-[3/4] w-40 overflow-hidden rounded-xl">
        <x-theme-artwork :theme="$previewTheme" compact />
    </a>
    <div class="flex flex-wrap gap-3 items-center">
        <a class="font-semibold underline text-forest" href="{{ $link }}?preview=1" target="_blank" rel="noopener">Pratinjau editor</a>
        @if ($invitation->legacy_package)
            <span>Ketentuan lama tetap berlaku sampai paket diubah.</span>
        @endif
        @if ($plan['priority'])
            <span class="bg-gold/20 rounded-full px-3 py-1 font-semibold">Prioritas pengisian data oleh admin</span>
        @endif
    </div>
    @if ($plan['personal'])
        <div class="flex flex-wrap gap-2 items-center">
            <label>Nama tamu
                <input type="text" maxlength="100" class="rounded-lg border border-sand p-2" placeholder="Nama tamu"
                       oninput="this.closest('div').querySelector('output').textContent = '{{ $link }}' + (this.value.trim() ? '?to=' + encodeURIComponent(this.value.trim()) : '')">
            </label>
            <output class="break-all select-all">{{ $link }}</output>
        </div>
    @else
        <p>Tautan umum untuk semua tamu <span class="select-all break-all">{{ $link }}</span></p>
    @endif

    <details class="rounded-2xl border border-sand p-4">
        <summary class="cursor-pointer font-semibold">Sunting tema dan fitur undangan</summary>
        <form action="{{ route('dashboard.invitations.update', $invitation) }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3">
            @csrf
            @method('PATCH')
            <label class="block font-semibold">Tema
                <select name="theme_id" class="w-full rounded-xl border border-sand bg-white p-2.5">
                    @foreach ($themes as $theme)
                        @php $locked = !$theme->allowsTier($tier) && !($invitation->legacy_package && $invitation->theme_id === $theme->id); @endphp
                        @if ($theme->is_active || $theme->id === $invitation->theme_id)
                            <option value="{{ $theme->id }}" @selected($theme->id === $invitation->theme_id) @disabled($locked)>
                                {{ $theme->name }} {{ $locked ? '🔒 Tersedia di paket '.$theme->minimumPlan()['name'] : '' }}
                            </option>
                        @endif
                    @endforeach
                </select>
            </label>
            <x-package-options :invitation="$invitation" :plan="$plan" :music-catalog="$musicCatalog" />
            <button class="rounded-xl bg-forest px-4 py-2 text-white cursor-pointer">Simpan perubahan</button>
            @if ($admin && $invitation->status === 'draft')
                @if ($invitation->hasLockedContent())
                    <label class="block text-amber-800"><input type="checkbox" name="remove_locked" value="1">
                        Hapus musik atau amplop yang tidak termasuk dalam paket saat menerbitkan draf. Untuk menyimpan semuanya, naik paket dahulu.
                    </label>
                @endif
                <button name="publish" value="1" class="rounded-xl bg-gold px-4 py-2 cursor-pointer">Terbitkan undangan</button>
            @endif
        </form>
    </details>

    <form action="{{ route('dashboard.invitations.update', $invitation) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <x-couple-cover :invitation="$invitation" />
    </form>

    <p>Galeri {{ $count }} / {{ $plan['photos'] }} foto · RSVP {{ $plan['guests'] === null ? 'tanpa batas' : 'hingga '.$plan['guests'].' tamu' }}</p>
    @if ($count >= $plan['photos'])
        <p class="text-amber-800">{{ \App\Models\Package::limitMessage($plan, 'photos') }}</p>
    @else
        <p class="text-muted">JPG, PNG atau WebP, maksimal {{ config('packages.image_mb') }} MB per foto.</p>
        <form action="{{ route('dashboard.invitations.gallery.store', $invitation) }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap gap-2 items-center">
            @csrf
            <input type="file" name="photo" aria-label="Pilih foto galeri" accept="image/jpeg,image/png,image/webp" required class="min-w-0 max-w-full">
            <input type="text" name="caption" placeholder="Keterangan foto" class="p-2 rounded-lg border border-sand bg-white w-36">
            <button class="px-3 py-2 rounded-lg bg-ink text-white cursor-pointer">Unggah foto</button>
        </form>
    @endif

    @foreach ($packages as $target)
        @if (\App\Models\Package::rank($target->slug) > \App\Models\Package::rank($tier))
            @if ($admin)
                <form method="POST" action="{{ route('dashboard.invitations.upgrade', $invitation) }}">
                    @csrf
                    @method('PATCH')
                    <button class="cursor-pointer font-bold text-forest underline" name="package_id" value="{{ $target->id }}">Konfirmasi naik ke {{ $target->name }} setelah pembayaran (harga paket {{ $target->formatted_price }})</button>
                </form>
            @else
                <a class="inline-block mr-3 font-bold underline text-forest" href="{{ config('invitespace.whatsapp_url') }}{{ rawurlencode('Halo, saya ingin naik ke paket '.$target->name.' untuk undangan '.$invitation->slug.'. Mohon informasi pembayarannya.') }}">Ajukan naik ke {{ $target->name }} melalui WhatsApp</a>
            @endif
        @endif
    @endforeach
</div>
