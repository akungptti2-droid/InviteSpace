<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Package;
use App\Models\Theme;
use App\Models\User;
use App\Services\WebpImageService;
use Database\Seeders\InviteSpaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class InvitationPackageTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(InviteSpaceSeeder::class);
        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->owner = User::factory()->create(['role' => 'client']);
    }

    private function orderData(string $tier, string $theme = 'ivory-linen-whisper'): array
    {
        return [
            'customer_name' => 'Mira',
            'couple_names' => 'Mira & Tito',
            'whatsapp' => '08123456789',
            'order_type' => 'template',
            'theme_id' => Theme::where('slug', $theme)->firstOrFail()->id,
            'package_id' => Package::where('slug', $tier)->firstOrFail()->id,
        ];
    }

    private function publish(string $tier, array $fields = [], string $theme = 'ivory-linen-whisper'): Invitation
    {
        $order = $this->orderData($tier, $theme);
        $this->actingAs($this->owner)->post('/order', $order)->assertSessionHasNoErrors()->assertSessionHas('order_success');
        $this->actingAs($this->admin)->post('/dashboard/invitations', [
            'order_id' => $this->owner->orders()->sole()->id,
            'theme_id' => $order['theme_id'],
            'slug' => 'mira-tito',
            'groom_name' => 'Tito',
            'bride_name' => 'Mira',
            'akad_at' => '2027-02-01T08:00',
            'reception_at' => '2027-02-01T11:00',
            'timezone' => 'Asia/Jakarta',
            'venue_akad' => 'Masjid Agung',
            'venue_reception' => 'Gedung Merpati',
            'status' => 'active',
            ...$fields,
        ])->assertSessionHasNoErrors()->assertSessionHas('dashboard_success');

        $this->actingAs($this->owner);

        return Invitation::where('slug', 'mira-tito')->firstOrFail();
    }

    public function test_basic_keeps_both_events_and_ignores_premium_data_even_when_present(): void
    {
        $invitation = $this->publish('basic');
        $invitation->update(['music_preset' => 'canon-in-d', 'bank_accounts_json' => [['bank' => 'Rahasia', 'number' => '987654', 'holder' => 'Mira']]]);
        $this->get('/design?category=animasi-3d')->assertOk()->assertSee('Tersedia di paket Exclusive');
        $this->get('/u/mira-tito?to=Arjuna')->assertOk()
            ->assertSee('08.00 WIB')->assertSee('11.00 WIB')->assertSee('Gedung Merpati')
            ->assertSee('Dibuat dengan InviteSpace')->assertSee('sec-rsvp')
            ->assertDontSee('Arjuna')->assertDontSee('wedding-music.js')->assertDontSee('musicPlayerDrawer')
            ->assertDontSee('sec-gift')->assertDontSee('Rahasia')->assertDontSee('data-wedding-scene')
            ->assertDontSee('Naik ke paket');
        $this->get('/u/mira-tito?preview=1')->assertSee('Naik ke paket Premium');
        $this->actingAs(User::factory()->create())->get('/u/mira-tito?preview=1')->assertDontSee('Naik ke paket');
    }

    #[TestWith(['premium', 'al-qamar-arch-gold', false])]
    #[TestWith(['exclusive', 'pixel-love-adventure', true])]
    public function test_paid_features_and_animation_follow_the_order(string $tier, string $theme, bool $animated): void
    {
        Storage::fake('public');
        $invitation = $this->publish($tier, [
            'music_preset' => 'gamelan-pelog',
            'bank' => 'Bank Melati',
            'number' => '00112233',
            'holder' => 'Mira',
            'qris' => UploadedFile::fake()->image('kode.png'),
        ], $theme);
        Storage::disk('public')->assertExists($invitation->qris_path);
        $page = $this->get('/u/mira-tito?to=Arjuna')->assertOk()
            ->assertSee('Arjuna')->assertSee('Bank Melati')->assertSee('00112233')
            ->assertSee('QRIS mempelai')->assertSee('Gending Kebo Giro Lembut')
            ->assertSee('wedding-music.js')->assertDontSee('Dibuat dengan');
        $catalog = $this->get('/design?category=animasi-3d')->assertOk();
        if ($animated) {
            $page->assertSee('data-wedding-scene')->assertSee('wedding-float')->assertSee('wedding-sparkle');
            $catalog->assertDontSee('Tersedia di paket Exclusive');
        } else {
            $page->assertDontSee('data-wedding-scene')->assertSee('wedding-bloom');
            $catalog->assertSee('Tersedia di paket Exclusive');
        }
    }

    #[TestWith(['joglo-kencana-jawa', 'gunungan', 'joglo', 'Sugeng Rawuh'])]
    #[TestWith(['songket-mahligai-nusantara', 'gadang', 'gonjong', 'Salamaik Datang'])]
    #[TestWith(['al-qamar-arch-gold', 'mosque', 'mihrab', 'Walimatul Ursy'])]
    #[TestWith(['ivory-linen-whisper', 'line', 'square', 'Undangan Pernikahan'])]
    #[TestWith(['peony-watercolor-blush', 'bouquet', 'oval', 'Cinta Bersemi'])]
    #[TestWith(['emerald-royal-crest', 'seal', 'double', 'Undangan Kehormatan'])]
    #[TestWith(['heirloom-wax-seal', 'stamp', 'film', 'Sepucuk Undangan'])]
    #[TestWith(['glasshouse-botanical-3d', 'heart', 'bubble', 'Petualangan Berdua'])]
    #[TestWith(['pixel-love-adventure', 'pixel', 'pixel', 'Petualangan Berdua'])]
    #[TestWith(['champagne-pearl-gala', 'pearls', 'arch', 'Undangan Kehormatan'])]
    #[TestWith(['sakinah-olive-serenity', 'octagram', 'window', 'Walimatul Ursy'])]
    #[TestWith(['monochrome-editorial', 'bars', 'asymmetric', 'Undangan Pernikahan'])]
    #[TestWith(['french-toile-porcelain', 'sprig', 'scallop', 'Cinta Bersemi'])]
    #[TestWith(['terracotta-solace', 'key', 'negative', 'Sepucuk Undangan'])]
    #[TestWith(['noir-rose-botanical', 'rose', 'faceted', 'Dalam Temaram'])]
    #[TestWith(['midnight-velvet-orchid', 'candle', 'gothic', 'Dalam Temaram'])]
    public function test_theme_survives_a_custom_cover_in_the_catalog_editor_and_invitation(string $slug, string $emblem, string $frame, string $greeting): void
    {
        $disk = Storage::fake('public');
        $invitation = $this->publish('exclusive', ['cover_photo' => UploadedFile::fake()->image('pasangan.jpg')], $slug);
        $photo = $disk->url($invitation->cover_photo_path);
        $invitation->galleries()->create(['file_path_webp' => 'galleries/momen.webp']);

        $catalog = $this->get('/design/'.$slug);
        $dashboard = $this->get('/dashboard')->assertSee($photo);
        $preview = $this->get('/u/mira-tito?preview=1')->assertSee($photo)->assertSee('Tito & Mira');
        foreach ([$catalog, $dashboard, $preview] as $page) {
            $page->assertOk()->assertSee('data-emblem="'.$emblem.'"', false)
                ->assertSee('data-frame="'.$frame.'"', false)->assertSee($greeting);
        }

        $preview->assertSeeInOrder(['id="sec-couple"', 'theme-rule', 'id="sec-event"', 'event-icon', 'id="sec-gallery"', 'theme-rule', 'galleries/momen.webp', 'id="sec-rsvp"', 'theme-rule', '<footer', 'theme-rule'], false);
    }

    public function test_wayang_illustration_is_used_in_the_catalog_and_split_cover(): void
    {
        $this->assertFileExists(public_path('images/themes/jawa-wayang.png'));
        $this->get('/design?category=adat-tradisional')->assertOk()
            ->assertSee('images/themes/jawa-wayang.png')->assertSee('alt="Wayang Jawa"', false);
        $this->get('/demo/joglo-kencana-jawa')->assertOk()
            ->assertSeeInOrder(['class="gates"', 'images/themes/jawa-wayang.png', 'images/themes/jawa-wayang.png', 'class="crest"', 'images/themes/jawa-wayang.png'], false)
            ->assertDontSee('data-puppet')->assertDontSee('class="mountain"', false);
    }

    public function test_joglo_uses_local_music_and_a_clean_cover_unless_music_is_overridden(): void
    {
        $this->publish('exclusive', [], 'joglo-kencana-jawa');
        $this->assertFileExists(public_path('audio/gending-jawa.mp3'));
        foreach (['/design/joglo-kencana-jawa', '/demo/joglo-kencana-jawa', '/u/mira-tito'] as $url) {
            $this->get($url)->assertOk()->assertSee('images/themes/jawa-wayang.png')
                ->assertSee('Sugeng Rawuh')->assertSee('gending-jawa.mp3')
                ->assertDontSee('wedding-bloom')->assertDontSee('data-wedding-scene')
                ->assertDontSee('wedding-couple')->assertDontSee('wedding-rings');
        }

        $this->get('/dashboard')->assertOk()->assertSee('Gending Jawa (Default tema Jawa)')
            ->assertSee('Instrumental Romantis')->assertSee('Tanpa Musik')->assertSee('name="music_file"', false);
        $this->patch('/dashboard/invitations/mira-tito', ['music_preset' => 'canon-in-d'])->assertSessionHasNoErrors();
        $this->get('/u/mira-tito')->assertSee('Canon in D Major')->assertDontSee('gending-jawa.mp3');
        $this->patch('/dashboard/invitations/mira-tito', ['music_preset' => 'none'])->assertSessionHasNoErrors();
        $this->get('/u/mira-tito')->assertOk()->assertDontSee('wedding-music.js')->assertDontSee('musicPlayerDrawer');
    }

    public function test_uploaded_mp3_can_be_muted_reselected_and_replaced(): void
    {
        $disk = Storage::fake('public');
        $audio = file_get_contents(public_path('audio/gending-jawa.mp3'));
        $invitation = $this->publish('premium', [
            'music_file' => UploadedFile::fake()->createWithContent('lagu.mp3', $audio)->size(10240),
        ]);
        $original = $invitation->music_path;
        $disk->assertExists($original);
        $this->get('/u/mira-tito')->assertOk()->assertSee(basename($original));

        $url = '/dashboard/invitations/mira-tito';
        $this->patch($url, ['music_preset' => 'none'])->assertSessionHasNoErrors();
        $this->get('/u/mira-tito')->assertDontSee(basename($original))->assertDontSee('wedding-music.js');
        $this->patch($url, ['music_preset' => 'custom'])->assertSessionHasNoErrors();
        $this->get('/u/mira-tito')->assertSee(basename($original));
        $this->patch($url, ['music_file' => new UploadedFile(public_path('audio/gending-jawa.mp3'), 'baru.mp3', test: true)])
            ->assertSessionHasNoErrors();
        $disk->assertMissing($original);
        $disk->assertExists($invitation->refresh()->music_path);
        $this->get('/u/mira-tito')->assertSee(basename($invitation->music_path));
    }

    public function test_music_rejects_invalid_and_oversize_files_and_unavailable_tracks(): void
    {
        $disk = Storage::fake('public');
        $this->publish('premium');
        $url = '/dashboard/invitations/mira-tito';
        $this->patch($url, ['music_preset' => 'custom'])->assertSessionHasErrors('music_preset');
        foreach ([
            UploadedFile::fake()->create('palsu.mp3', 10, 'text/plain'),
            UploadedFile::fake()->create('lagu.wav', 32, 'audio/mpeg'),
            UploadedFile::fake()->create('besar.mp3', 10241, 'audio/mpeg'),
        ] as $file) {
            $this->patch($url, ['music_file' => $file])->assertSessionHasErrors('music_file');
        }
        $disk->assertDirectoryEmpty('invitation-music');
    }

    public function test_uploaded_cover_is_resized_and_used_only_on_its_own_invitation(): void
    {
        $disk = Storage::fake('public');
        $invitation = $this->publish('basic', [
            'cover_photo' => UploadedFile::fake()->image('pasangan.jpg', 1600, 2400)->size(5120),
        ]);
        $path = $invitation->cover_photo_path;
        $disk->assertExists($path);
        $this->assertStringEndsWith('.webp', $path);
        [$width, $height, $type] = getimagesize($disk->path($path));
        $this->assertSame([800, 1200, IMAGETYPE_WEBP], [$width, $height, $type]);
        $this->assertSame(0, $invitation->galleries()->count());

        $url = $disk->url($path);
        $template = '/images/templates/is-min-01/cover.webp';
        $this->get('/u/mira-tito')->assertOk()
            ->assertSee('src="'.$url.'" alt="Tito &amp; Mira"', false)
            ->assertSee('src="'.$url.'" alt="Foto pasangan Tito &amp; Mira"', false)
            ->assertDontSee($template);
        $this->get('/demo/ivory-linen-whisper')->assertOk()->assertSee($template)->assertDontSee($path);
        $this->get('/u/nadia-rafi')->assertOk()->assertSee($template)->assertDontSee($path);
        $this->actingAs($this->admin)->get('/dashboard')->assertOk()->assertSee('Foto Mempelai / Cover')
            ->assertSee('Ganti Foto Mempelai')->assertSee($url)->assertSee('name="cover_photo"', false);
    }

    public function test_cover_and_gallery_keep_original_files_when_webp_conversion_is_unavailable(): void
    {
        $disk = Storage::fake('public');
        if (function_exists('imagewebp')) {
            $this->partialMock(WebpImageService::class)->shouldReceive('supportsWebp')->andReturn(false);
        }

        $jpeg = file_get_contents(public_path('images/real/couple-classic.jpg'));
        $webp = file_get_contents(public_path('images/templates/is-min-02/cover.webp'));
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $invitation = $this->publish('basic', [
            'cover_photo' => UploadedFile::fake()->createWithContent('pasangan.jpg', $jpeg),
        ]);
        $original = $invitation->cover_photo_path;
        $this->assertStringEndsWith('.jpg', $original);
        $this->assertSame($jpeg, $disk->get($original));

        $this->patch('/dashboard/invitations/mira-tito', [
            'cover_photo' => UploadedFile::fake()->createWithContent('baru.webp', $webp),
        ])->assertSessionHasNoErrors();
        $replacement = $invitation->refresh()->cover_photo_path;
        $disk->assertMissing($original);
        $this->assertStringEndsWith('.webp', $replacement);
        $this->assertSame($webp, $disk->get($replacement));

        $this->post('/dashboard/invitations/mira-tito/gallery', [
            'photo' => UploadedFile::fake()->createWithContent('rusak.png', 'invalid'),
        ])->assertSessionHasErrors(['photo' => 'Format gambar tidak valid. Gunakan JPG, PNG, atau WebP.']);

        $this->post('/dashboard/invitations/mira-tito/gallery', [
            'photo' => UploadedFile::fake()->createWithContent('momen.png', $png),
        ])->assertSessionHasNoErrors()->assertSessionHas('dashboard_success', 'Foto berhasil ditambahkan ke galeri Tito & Mira.');
        $galleryPath = $invitation->galleries()->sole()->file_path_webp;
        $this->assertStringEndsWith('.png', $galleryPath);
        $this->assertSame($png, $disk->get($galleryPath));
        $this->get('/u/mira-tito')->assertOk()->assertSee($disk->url($replacement))->assertSee($disk->url($galleryPath));
        $this->actingAs($this->admin)->get('/dashboard')->assertOk()->assertSee('Format asli tanpa kompresi');
    }

    public function test_portrait_gallery_photo_is_resized_to_webp_when_supported(): void
    {
        $disk = Storage::fake('public');
        $invitation = $this->publish('basic');

        $this->post('/dashboard/invitations/mira-tito/gallery', [
            'photo' => UploadedFile::fake()->image('momen.png', 900, 1800),
        ])->assertSessionHasNoErrors();

        $path = $invitation->galleries()->sole()->file_path_webp;
        $this->assertStringEndsWith('.webp', $path);
        $this->assertSame([600, 1200, IMAGETYPE_WEBP], array_slice(getimagesize($disk->path($path)), 0, 3));
    }

    public function test_template_cover_is_independent_of_gallery_and_replacement_removes_only_the_previous_upload(): void
    {
        $disk = Storage::fake('public');
        $invitation = $this->publish('basic');
        $invitation->galleries()->create(['file_path_webp' => 'galleries/momen.webp']);
        $this->get('/u/mira-tito')->assertOk()
            ->assertSee('src="/images/templates/is-min-01/cover.webp" alt="Foto pasangan Tito &amp; Mira"', false)
            ->assertSee('galleries/momen.webp');

        $url = '/dashboard/invitations/mira-tito';
        $this->patch($url, ['cover_photo' => UploadedFile::fake()->image('lama.png')])->assertSessionHasNoErrors();
        $oldPath = $invitation->refresh()->cover_photo_path;
        $disk->assertExists($oldPath);
        $this->actingAs($this->admin)->patch($url, [
            'cover_photo' => UploadedFile::fake()->image('baru.webp', 1800, 900),
        ])->assertSessionHasNoErrors();
        $newPath = $invitation->refresh()->cover_photo_path;
        $disk->assertMissing($oldPath);
        $disk->assertExists($newPath);
        $this->assertSame([1200, 600], array_slice(getimagesize($disk->path($newPath)), 0, 2));
        $this->patch($url, ['theme_id' => $invitation->theme_id])->assertSessionHasNoErrors();
        $this->get('/u/mira-tito')->assertOk()->assertSee($newPath)->assertDontSee($oldPath)->assertSee('galleries/momen.webp');
        $this->assertSame('/images/templates/is-min-01/cover.webp', $invitation->theme->thumbnail_image);
    }

    public function test_invalid_and_unauthorized_cover_changes_preserve_the_existing_photo(): void
    {
        $disk = Storage::fake('public');
        $invitation = $this->publish('basic', ['cover_photo' => UploadedFile::fake()->image('asli.jpg')]);
        $original = $invitation->cover_photo_path;
        $url = '/dashboard/invitations/mira-tito';
        $this->patch($url, ['cover_photo' => UploadedFile::fake()->image('besar.png')->size(5121)])
            ->assertSessionHasErrors(['cover_photo' => 'Ukuran foto mempelai maksimal 5 MB.']);
        $this->patch($url, ['cover_photo' => UploadedFile::fake()->image('animasi.gif')])
            ->assertSessionHasErrors(['cover_photo' => 'Gunakan foto mempelai berformat JPG, PNG, atau WebP.']);
        $this->patch($url, ['cover_photo_path' => 'galleries/momen.webp'])->assertSessionHasErrors('cover_photo_path');
        $this->actingAs(User::factory()->create())->patch($url, [
            'cover_photo' => UploadedFile::fake()->image('lain.jpg'),
        ])->assertForbidden();
        $this->assertSame($original, $invitation->refresh()->cover_photo_path);
        $this->assertSame([$original], $disk->allFiles());
    }

    #[TestWith(['basic', 3])]
    #[TestWith(['premium', 10])]
    #[TestWith(['exclusive', 30])]
    public function test_gallery_accepts_last_photo_and_rejects_overflow(string $tier, int $limit): void
    {
        Storage::fake('public');
        $invitation = $this->publish($tier, ['cover_photo' => UploadedFile::fake()->image('pasangan.png')]);
        for ($i = 1; $i < $limit; $i++) {
            $invitation->galleries()->create(['file_path_webp' => "galeri/$i.webp"]);
        }
        $url = '/dashboard/invitations/mira-tito/gallery';
        $this->post($url, ['photo' => UploadedFile::fake()->image('last.png')])->assertSessionHasNoErrors();
        $this->post($url, ['photo' => UploadedFile::fake()->image('extra.png')])
            ->assertSessionHasErrors('photo');
        $this->assertStringContainsString("$limit foto", session('errors')->first('photo'));
        $this->patch('/dashboard/invitations/mira-tito', ['cover_photo' => UploadedFile::fake()->image('baru.jpg')])
            ->assertSessionHasNoErrors();
        $this->assertSame($limit, $invitation->galleries()->count());
        $invitation->galleries()->create(['file_path_webp' => 'overflow.webp', 'sort_order' => $limit + 1]);
        $this->get('/u/mira-tito')->assertOk()->assertDontSee('overflow.webp');
    }

    #[TestWith(['basic', 100])]
    #[TestWith(['premium', 500])]
    #[TestWith(['exclusive', null])]
    public function test_rsvp_counts_every_guest_and_returns_422_at_the_limit(string $tier, ?int $limit): void
    {
        $invitation = $this->publish($tier);
        $data = ['guest_name' => 'Ayu', 'attendance' => 'hadir', 'guest_count' => 2, 'message' => 'Bahagia selalu'];
        for ($left = ($limit ?? 500) - 2; $left > 0; $left -= 10) {
            $invitation->rsvpWishes()->create([...$data, 'guest_count' => min(10, $left), 'guest_name' => "Tamu $left"]);
        }
        $this->postJson('/u/mira-tito/rsvp', $data)->assertCreated();
        $response = $this->postJson('/u/mira-tito/rsvp', [...$data, 'guest_name' => 'Bima']);
        if ($limit === null) {
            $response->assertCreated();
        } else {
            $response->assertUnprocessable()->assertJsonValidationErrors('guest_count')->assertSee("$limit tamu RSVP");
            $this->get('/u/mira-tito')->assertOk()->assertSee("Kuota $limit tamu RSVP telah terpenuhi")->assertDontSee('id="rsvpForm"', false);
            $this->assertSame($limit, (int) $invitation->rsvpWishes()->sum('guest_count'));
        }
    }

    public function test_tampered_order_edit_and_publication_are_rejected(): void
    {
        $this->post('/order', $this->orderData('premium', 'pixel-love-adventure'))->assertSessionHasErrors('package_id');
        $this->post('/order', [...$this->orderData('basic'), 'total_amount' => 1, 'payment_status' => 'paid'])
            ->assertSessionHasErrors(['total_amount', 'payment_status']);
        $invitation = $this->publish('basic', ['status' => 'draft']);
        $url = '/dashboard/invitations/mira-tito';
        $target = $this->orderData('exclusive', 'pixel-love-adventure');
        $this->patch($url, ['package_id' => $target['package_id'], 'legacy_package' => true, 'personal' => true])
            ->assertSessionHasErrors(['package_id', 'legacy_package', 'personal']);
        $this->patch($url, [
            'bank' => 'Bank Melati',
            'music_preset' => 'canon-in-d',
            'music_file' => UploadedFile::fake()->create('lagu.mp3', 16, 'audio/mpeg'),
        ])->assertSessionHasErrors(['bank', 'music_preset', 'music_file']);
        $this->patch($url.'/package', ['package_id' => $target['package_id']])->assertForbidden();
        $this->actingAs(User::factory()->create())->patch($url, [])->assertForbidden();
        $this->actingAs($this->admin)->patch($url, ['publish' => 1, 'theme_id' => $target['theme_id']])->assertSessionHasErrors('theme_id');
        $this->assertNull($invitation->refresh()->published_at);
        $this->assertSame('basic', $invitation->effectivePackage()->slug);
    }

    public function test_old_draft_cannot_publish_locked_data_without_explicit_removal(): void
    {
        $disk = Storage::fake('public');
        $invitation = $this->publish('basic', ['status' => 'draft', 'cover_photo' => UploadedFile::fake()->image('asli.jpg')]);
        $invitation->update(['music_preset' => 'canon-in-d']);
        $url = '/dashboard/invitations/mira-tito';
        $this->actingAs($this->admin)->patch($url, [
            'publish' => 1, 'cover_photo' => UploadedFile::fake()->image('pengganti.png'),
        ])->assertSessionHasErrors('publish');
        $this->assertSame([$invitation->cover_photo_path], $disk->allFiles());
        $this->assertSame('draft', $invitation->refresh()->status);
        $this->assertSame('canon-in-d', $invitation->music_preset);
        $this->patch($url, ['publish' => 1, 'remove_locked' => 1])->assertSessionHasNoErrors();
        $this->assertSame('active', $invitation->refresh()->status);
        $this->assertNull($invitation->music_preset);
    }

    public function test_publishing_starts_calendar_months_and_upgrade_preserves_data_and_denies_downgrade(): void
    {
        $this->travelTo(now()->setDate(2026, 7, 1)->startOfDay());
        $invitation = $this->publish('basic', ['status' => 'draft']);
        $this->travelTo(now()->setDate(2026, 8, 31));
        $url = '/dashboard/invitations/mira-tito';
        $this->actingAs($this->admin)->patch($url, ['publish' => 1])->assertSessionHasNoErrors();
        $this->assertSame('2027-02-28', $invitation->refresh()->active_until->toDateString());
        $this->patch($url.'/package', ['package_id' => $this->orderData('premium')['package_id']])->assertSessionHasNoErrors();
        $this->assertSame('2027-08-31', $invitation->refresh()->active_until->toDateString());
        $this->assertSame(99000, $invitation->order->total_amount);
        $this->patch($url.'/package', ['package_id' => $this->orderData('basic')['package_id']])->assertSessionHasErrors('package_id');
        $this->get('/u/mira-tito?to=Andra')->assertOk()->assertSee('Andra')->assertSee('Gedung Merpati')->assertSee('wedding-music.js');
        $this->travelTo($invitation->active_until->copy()->addSecond());
        $this->get('/u/mira-tito')->assertStatus(410)->assertSee('Masa aktif berakhir')->assertSee('memperpanjang');
        $this->postJson('/u/mira-tito/rsvp', [])->assertStatus(410);
    }

    public function test_existing_publication_keeps_original_terms_until_an_upgrade(): void
    {
        $invitation = $this->publish('basic');
        $invitation->effectivePackage()->update(['allow_music' => true, 'photo_limit' => 6]);
        $invitation->forceFill(['legacy_package' => true, 'package_id' => null, 'active_until' => now()->addDays(45)])->save();
        $this->get('/u/mira-tito?to=Andra')->assertOk()->assertSee('Andra')->assertSee('wedding-music.js')->assertSee('Dibuat dengan penuh cinta');
        $this->actingAs($this->admin)->patch('/dashboard/invitations/mira-tito/package', [
            'package_id' => $this->orderData('exclusive')['package_id'],
        ])->assertSessionHasNoErrors();
        $this->assertFalse($invitation->refresh()->legacy_package);
        $this->get('/u/mira-tito')->assertSee('data-wedding-scene')->assertDontSee('Dibuat dengan');
    }

    public function test_each_advertised_category_has_an_eligible_template_and_ornamental_themes_stay_exclusive(): void
    {
        $themes = Theme::with(['package', 'category'])->active()->get();
        foreach (Package::tiers() as $slug => $plan) {
            $available = $themes->filter(fn (Theme $theme): bool => $theme->allowsTier($slug));
            $this->assertEqualsCanonicalizing($plan['categories'], $available->pluck('category.slug')->unique()->values()->all());
        }
        $this->get('/design?category=floral&package=basic')->assertSee('Peony Watercolor Blush')->assertDontSee('French Toile Porcelain');
        $this->get('/design/emerald-royal-crest')->assertSee('Tersedia di paket Exclusive');
        $this->get('/design/sakinah-olive-serenity')->assertSee('Tersedia di paket Premium');
    }

    public function test_editor_unlocks_after_confirmation_and_never_uses_demo_accounts(): void
    {
        $this->publish('basic');
        $url = '/dashboard/invitations/mira-tito';
        $this->get('/dashboard')->assertOk()->assertSee('Ajukan naik ke Premium')
            ->assertDontSee('name="music_preset"', false)->assertDontSee('name="bank"', false);
        $this->actingAs($this->admin)->patch($url.'/package', ['package_id' => $this->orderData('premium')['package_id']])->assertSessionHasNoErrors();
        $this->actingAs($this->owner)->get('/dashboard')->assertOk()->assertSee('name="music_preset"', false)->assertSee('name="bank"', false);
        $this->get('/u/mira-tito')->assertDontSee('sec-gift')->assertDontSee('8290451290');
        $this->patch($url, ['music_preset' => 'musik-tidak-terdaftar'])->assertSessionHasErrors('music_preset');
        $this->patch($url, ['music_preset' => 'canon-in-d', 'bank' => 'Bank Mawar', 'number' => '11223344', 'holder' => 'Mira'])
            ->assertSessionHasNoErrors();
        $this->get('/u/mira-tito')->assertSee('Canon in D Major')->assertSee('Bank Mawar');
        $this->patch($url, ['theme_id' => $this->orderData('exclusive', 'glasshouse-botanical-3d')['theme_id']])->assertSessionHasErrors('theme_id');
    }

    public function test_comparison_table_shows_every_limit_and_feature_in_package_order(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $document = new \DOMDocument;
        $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $rows = (new \DOMXPath($document))->query('//section[@id="harga"]//tbody/tr');
        $values = [];
        foreach ($rows as $row) {
            $cells = $row->getElementsByTagName('td');
            $values[trim($row->getElementsByTagName('th')->item(0)->textContent)] = array_map(
                fn (\DOMNode $cell): string => trim($cell->textContent), iterator_to_array($cells)
            );
        }
        $this->assertSame(['6 bulan', '12 bulan', '24 bulan'], $values['Masa aktif sejak terbit']);
        $this->assertSame(['3 foto', '10 foto', 'Tanpa kuota paket, batas teknis 30 foto'], $values['Galeri']);
        $this->assertSame(['100 tamu', '500 tamu', 'Tanpa batas'], $values['Tamu RSVP']);
        foreach (config('packages.features') as $key => $label) {
            $this->assertSame(array_values(array_map(fn (array $plan): string => $plan[$key] ? 'Ya' : 'Tidak', Package::tiers())), $values[$label]);
        }
    }

    public function test_prices_and_checkout_follow_live_configuration(): void
    {
        config(['packages.tiers.basic.price' => 51000, 'packages.tiers.basic.photos' => 4, 'packages.tiers.basic.months' => 7]);
        $this->get('/')->assertOk()->assertSee('Rp 51.000')->assertSee('4 foto')->assertSee('7 bulan')
            ->assertSee('Paling Populer')->assertSee('segera hadir')->assertSee('batas teknis 30 foto')->assertDontSee('Rp 75.000');
        $this->get('/design/ivory-linen-whisper')->assertOk()->assertSee('Rp 51.000')->assertSee('Maksimal 4 foto');
        $invitation = $this->publish('basic');
        $this->assertSame(51000, $invitation->order->total_amount);
        $this->assertTrue($invitation->published_at->addMonthsNoOverflow(7)->equalTo($invitation->active_until));
    }
}
