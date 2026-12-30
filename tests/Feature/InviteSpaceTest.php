<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Order;
use App\Models\Package;
use App\Models\RsvpWish;
use App\Models\Theme;
use App\Models\User;
use Database\Seeders\InviteSpaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InviteSpaceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(InviteSpaceSeeder::class);
    }

    public function test_landing_page_loads_with_unified_packages_and_no_fake_metrics(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('InviteSpace');
        $response->assertSee('Satu Tautan untuk Hari Bahagia');
        $response->assertSee('Ivory Linen Whisper');
        $response->assertSee('+62 819-3275-3198');
        $response->assertSee('https://wa.me/6281932753198?text=Halo%20InviteSpace');
        $response->assertSee('Rp 49.000');
        $response->assertSee('Rp 99.000');
        $response->assertSee('Rp 149.000');
        $response->assertDontSee('15.400+');
        $this->assertSame(3, Package::count());
    }

    public function test_catalog_page_and_filters_work(): void
    {
        $this->get('/design')
            ->assertStatus(200)
            ->assertSee('Katalog Desain Undangan Digital')
            ->assertSee('Al-Qamar Arch Gold');

        $this->get('/design?category=islami')
            ->assertStatus(200)
            ->assertSee('Al-Qamar Arch Gold')
            ->assertDontSee('Pixel Love Adventure');

        $this->get('/design?package=exclusive')
            ->assertStatus(200)
            ->assertSee('Emerald Royal Crest');

        $this->get('/design?q=rustic')
            ->assertStatus(200)
            ->assertSee('Terracotta Solace');
    }

    public function test_theme_detail_and_like_endpoint_work(): void
    {
        $theme = Theme::where('slug', 'ivory-linen-whisper')->firstOrFail();
        $initialLikes = $theme->likes_count;

        $this->get("/design/{$theme->slug}")
            ->assertStatus(200)
            ->assertSee($theme->name)
            ->assertSee('Tautan personal per tamu tersedia mulai paket Premium.')
            ->assertDontSee('guestTesterInput', false);

        $this->postJson("/themes/{$theme->slug}/like")
            ->assertStatus(200)
            ->assertJson([
                'liked' => true,
                'likes_count' => $initialLikes + 1,
            ]);
    }

    public function test_live_demo_and_rsvp_with_duplicate_protection_work(): void
    {
        $theme = Theme::where('slug', 'al-qamar-arch-gold')->firstOrFail();

        $this->get("/demo/{$theme->slug}?to=Bpk+Hendra")
            ->assertStatus(200)
            ->assertSee('Bpk Hendra')
            ->assertSee($theme->couple_names);

        $payload = [
            'guest_name' => 'Budi Santoso',
            'attendance' => 'hadir',
            'guest_count' => 2,
            'message' => 'Selamat menempuh hidup baru, semoga berkah selalu!',
        ];

        $this->postJson("/demo/{$theme->slug}/rsvp", $payload)
            ->assertStatus(201)
            ->assertJsonPath('status', 'ok');

        // Duplicate submission within 5 minutes should be rejected
        $this->postJson("/demo/{$theme->slug}/rsvp", $payload)
            ->assertStatus(422);

        $this->assertDatabaseHas(RsvpWish::class, [
            'theme_id' => $theme->id,
            'guest_name' => 'Budi Santoso',
            'attendance' => 'hadir',
        ]);
    }

    public function test_dashboard_requires_auth_and_enforces_roles(): void
    {
        // Unauthenticated visitors must be redirected to login
        $this->get('/dashboard')->assertRedirect(route('login'));

        $admin = User::where('email', 'admin@invitespace.id')->firstOrFail();
        $client = User::where('email', 'klien@invitespace.id')->firstOrFail();
        $theme = Theme::firstOrFail();

        $this->post('/order', [
            'theme_id' => $theme->id,
            'customer_name' => 'Siti Aminah',
            'whatsapp' => '08123456789',
            'couple_names' => 'Siti & Andi',
            'order_type' => 'template',
            'referral_code' => 'MUA-TEGAL99',
        ])->assertRedirect()->assertSessionHas('order_success.wa_url', fn (string $url): bool => str_starts_with($url, 'https://wa.me/6281932753198?text=Halo%20InviteSpace'));

        $this->assertDatabaseHas(Order::class, [
            'customer_name' => 'Siti Aminah',
            'referral_code' => 'MUA-TEGAL99',
        ]);

        // Admin sees full dashboard
        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Dashboard InviteSpace')
            ->assertSee('Siti Aminah');

        // Client sees client dashboard only and is forbidden from admin actions
        $this->actingAs($client)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Dashboard Klien')
            ->assertSee('Rafi & Nadia');

        $this->actingAs($client)
            ->post('/dashboard/themes', ['name' => 'Hack Theme'])
            ->assertStatus(403);
    }

    public function test_live_client_invitation_qr_and_csv_export_work(): void
    {
        $invitation = Invitation::where('slug', 'nadia-rafi')->firstOrFail();
        $client = User::where('email', 'klien@invitespace.id')->firstOrFail();

        $this->get('/u/nadia-rafi?to=Ibu+Sari')
            ->assertStatus(200)
            ->assertSee('Rafi & Nadia')
            ->assertSee('Ibu Sari')
            ->assertSee('Masjid Agung Kota Tegal');

        $qrResponse = $this->get('/u/nadia-rafi/qr');
        $qrResponse->assertStatus(200);
        $this->assertStringContainsString('image/svg+xml', (string) $qrResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('<svg', $qrResponse->getContent());

        $csvResponse = $this->actingAs($client)
            ->get(route('dashboard.invitations.export-csv', $invitation));
        $csvResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('Content-Type'));
    }

    public function test_legal_pages_load_successfully(): void
    {
        $this->get('/syarat-layanan')->assertStatus(200)->assertSee('Syarat & Ketentuan Layanan');
        $this->get('/kebijakan-privasi')->assertStatus(200)->assertSee('Kebijakan Privasi InviteSpace');
    }

    public function test_indonesian_wedding_songs_are_configured_for_themes_and_views(): void
    {
        $catalog = Theme::musicCatalog();
        $indoSongs = array_filter($catalog, fn (array $track): bool => $track['type'] === 'youtube');

        $this->assertGreaterThanOrEqual(10, count($indoSongs));

        $minimalistTheme = Theme::with('category')->where('slug', 'ivory-linen-whisper')->firstOrFail();
        $islamicTheme = Theme::with('category')->where('slug', 'al-qamar-arch-gold')->firstOrFail();
        $adatTheme = Theme::with('category')->where('slug', 'joglo-kencana-jawa')->firstOrFail();
        $pixelTheme = Theme::with('category')->where('slug', 'pixel-love-adventure')->firstOrFail();

        $this->assertSame('akad-payung-teduh', $minimalistTheme->music_profile['preset']);
        $this->assertSame('Payung Teduh', $minimalistTheme->music_profile['artist']);
        $this->assertSame('sepanjang-hidup-maher-zain', $islamicTheme->music_profile['preset']);
        $adatTheme->music_preset = 'menikahimu-kahitna';
        $this->assertSame('gending-jawa', $adatTheme->music_profile['preset']);
        $this->assertSame('kita-bikin-romantis-maliq', $pixelTheme->music_profile['preset']);

        $this->get("/demo/{$minimalistTheme->slug}")
            ->assertStatus(200)
            ->assertDontSee('wedding-music.js')
            ->assertSee('Musik latar pilihan tersedia mulai paket Premium.');

        $this->get("/design/{$islamicTheme->slug}")
            ->assertStatus(200)
            ->assertSee('Lagu Latar Indonesia Bawaan Tema')
            ->assertSee('Sepanjang Hidup')
            ->assertSee('Maher Zain');
    }
}
