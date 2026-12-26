<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\Package;
use App\Models\RsvpWish;
use App\Models\Testimonial;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InviteSpaceSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Seed Default Accounts (Admin & Demo Client)
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@invitespace.id'],
            [
                'name' => 'Admin InviteSpace',
                'whatsapp' => '6281234567890',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );

        $clientUser = User::updateOrCreate(
            ['email' => 'klien@invitespace.id'],
            [
                'name' => 'Nadia Maharani',
                'whatsapp' => '081234567890',
                'password' => Hash::make('klien12345'),
                'role' => 'client',
            ]
        );

        // 1. Seed Categories (Terinspirasi our-wedding.link/design)
        $categoriesData = [
            [
                'name' => 'Minimalis',
                'slug' => 'minimalis',
                'description' => 'Desain bersih, tipografi editorial modern, dan ruang lega yang tak lekang oleh waktu.',
                'icon' => 'minimal',
                'accent_color' => '#8B7355',
                'sort_order' => 1,
            ],
            [
                'name' => 'Floral',
                'slug' => 'floral',
                'description' => 'Sentuhan ilustrasi bunga botani, cat air romantis, dan nuansa taman yang lembut.',
                'icon' => 'floral',
                'accent_color' => '#B86B77',
                'sort_order' => 2,
            ],
            [
                'name' => 'Elegan & Luxury',
                'slug' => 'elegan-luxury',
                'description' => 'Aksen emas, bingkai arsitektural mewah, dan kesan ballroom kelas atas.',
                'icon' => 'crown',
                'accent_color' => '#C59D5F',
                'sort_order' => 3,
            ],
            [
                'name' => 'Adat & Tradisional',
                'slug' => 'adat-tradisional',
                'description' => 'Keanggunan budaya Nusantara mulai dari Jawa, Sunda, Bali, hingga sentuhan Songket.',
                'icon' => 'heritage',
                'accent_color' => '#9A5B25',
                'sort_order' => 4,
            ],
            [
                'name' => 'Islami',
                'slug' => 'islami',
                'description' => 'Ornamen lengkung geometris Islami, warna teduh, dan doa keberkahan yang khidmat.',
                'icon' => 'crescent',
                'accent_color' => '#4E7A65',
                'sort_order' => 5,
            ],
            [
                'name' => 'Vintage',
                'slug' => 'vintage',
                'description' => 'Estetika surat klasik, kertas perkamen, renda halus, dan nuansa sepia penuh nostalgia.',
                'icon' => 'letter',
                'accent_color' => '#A06D53',
                'sort_order' => 6,
            ],
            [
                'name' => 'Animasi & 3D',
                'slug' => 'animasi-3d',
                'description' => 'Konsep visual interaktif berlapis 3D seperti Glasshouse, papercut, hingga tema unik.',
                'icon' => 'cube',
                'accent_color' => '#5C7FA3',
                'sort_order' => 7,
            ],
            [
                'name' => 'Dark & Moody',
                'slug' => 'dark-moody',
                'description' => 'Palet warna gelap dramatis, kontras elegan, dan atmosfer malam gala yang intim.',
                'icon' => 'moon',
                'accent_color' => '#334155',
                'sort_order' => 8,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 2. Seed 3 Unified Packages (Sesuai Penyatuan R&D: Harga PDF + Kelas Desain Program)
        $packagesData = [
            [
                'name' => 'Basic',
                'slug' => 'basic',
                'tagline' => 'Esensial elegan untuk akad & pernikahan sederhana',
                'price' => 75000,
                'original_price' => null,
                'badge' => null,
                'is_popular' => false,
                'sort_order' => 1,
                'photo_limit' => 6,
                'location_limit' => 1,
                'active_days' => 90,
                'revision_limit' => 1,
                'allow_love_story' => false,
                'allow_music' => false,
                'allow_gift_envelope' => false,
                'allow_rsvp' => false,
                'allow_client_dashboard' => false,
                'features' => [
                    'Akses tema kelas Basic (Minimalis & Islami dasar)',
                    'Profil mempelai, data orang tua & tautan personal ?to=',
                    'Countdown akurat (WIB / WITA / WIT)',
                    'Galeri foto terkompresi WebP hingga 6 foto',
                    '1 lokasi Google Maps (embed & petunjuk arah)',
                    'QR Code undangan SVG (siap cetak min. 2x2 cm)',
                    'Masa aktif 90 hari • 1x revisi • 2 hari kerja',
                ],
            ],
            [
                'name' => 'Premium',
                'slug' => 'premium',
                'tagline' => 'Pilihan favorit pasangan dengan fitur interaktif lengkap',
                'price' => 150000,
                'original_price' => null,
                'badge' => 'Paling Populer',
                'is_popular' => true,
                'sort_order' => 2,
                'photo_limit' => 15,
                'location_limit' => 2,
                'active_days' => 180,
                'revision_limit' => 2,
                'allow_love_story' => true,
                'allow_music' => true,
                'allow_gift_envelope' => true,
                'allow_rsvp' => true,
                'allow_client_dashboard' => false,
                'features' => [
                    'Akses tema kelas Basic & Premium (Floral, Vintage, Adat)',
                    'Galeri foto WebP hingga 15 foto & kisah cinta (Love Story)',
                    '2 lokasi Google Maps (Akad & Resepsi)',
                    'Musik latar berlisensi / instrumen bebas royalti',
                    'Amplop digital (salin nomor rekening instan)',
                    'RSVP & buku tamu digital dengan moderasi dasar',
                    'Masa aktif 180 hari • 2x revisi • 3 hari kerja',
                ],
            ],
            [
                'name' => 'Exclusive',
                'slug' => 'exclusive',
                'tagline' => 'Seluruh tema Signature, Luxury & 3D atau desain kustom',
                'price' => 300000,
                'original_price' => null,
                'badge' => 'Signature & 3D',
                'is_popular' => false,
                'sort_order' => 3,
                'photo_limit' => 30,
                'location_limit' => 3,
                'active_days' => 365,
                'revision_limit' => 3,
                'allow_love_story' => true,
                'allow_music' => true,
                'allow_gift_envelope' => true,
                'allow_rsvp' => true,
                'allow_client_dashboard' => true,
                'features' => [
                    'Akses seluruh tema (termasuk Luxury, 3D & desain kustom)',
                    'Galeri foto WebP hingga 30 foto & kisah cinta lengkap',
                    'Hingga 3 lokasi Google Maps (Akad, Resepsi, Unduh Mantu)',
                    'RSVP & buku tamu dengan moderasi penuh',
                    'Dasbor klien mandiri & ekspor rekap CSV (Excel-ready)',
                    'QR Code resolusi SVG & panduan distribusi tamu',
                    'Masa aktif 365 hari • 3x revisi • 5 hari kerja',
                ],
            ],
        ];

        $packages = [];
        foreach ($packagesData as $pkg) {
            $packages[$pkg['slug']] = Package::updateOrCreate(['slug' => $pkg['slug']], $pkg);
        }

        // 3. Seed 16 Curated Themes across all 8 categories & 4 tiers
        $themesData = [
            [
                'category' => 'minimalis',
                'package' => 'basic',
                'name' => 'Ivory Linen Whisper',
                'slug' => 'ivory-linen-whisper',
                'code' => 'IS-MIN-01',
                'badge' => 'Best Seller',
                'artwork_style' => 'photo-ivory',
                'thumbnail_image' => '/images/real/couple-bouquet.jpg',
                'music_preset' => 'akad-payung-teduh',
                'bg_color' => '#F7F4EE',
                'surface_color' => '#FFFFFF',
                'accent_color' => '#8B7355',
                'text_color' => '#26211D',
                'color_palette' => ['#F7F4EE', '#D8CFC2', '#8B7355', '#26211D'],
                'font_display' => 'Cormorant Garamond',
                'couple_names' => 'Ardi & Nabila',
                'event_date' => 'Sabtu, 18 Juli 2026',
                'event_venue' => 'Glass House Kemang, Jakarta Selatan',
                'description' => 'Keindahan quiet luxury dengan tekstur kertas linen ivory, bayangan ranting zaitun lembut, dan tata letak editorial yang menenangkan.',
                'features' => ['Cover Amplop Minimalis', 'Nama Tamu Custom', 'Countdown Live', 'Google Maps', 'RSVP & Ucapan'],
                'is_dark' => false,
                'is_featured' => true,
                'is_new' => false,
                'views_count' => 1842,
                'likes_count' => 312,
            ],
            [
                'category' => 'islami',
                'package' => 'premium',
                'name' => 'Al-Qamar Arch Gold',
                'slug' => 'al-qamar-arch-gold',
                'code' => 'IS-ISL-01',
                'badge' => 'Populer',
                'artwork_style' => 'photo-islamic',
                'thumbnail_image' => '/images/real/traditional-wedding.jpg',
                'music_preset' => 'sepanjang-hidup-maher-zain',
                'bg_color' => '#F3F4EF',
                'surface_color' => '#FFFFFF',
                'accent_color' => '#B68D40',
                'text_color' => '#1F2F28',
                'color_palette' => ['#F3F4EF', '#CFD8CE', '#B68D40', '#1F2F28'],
                'font_display' => 'Cinzel',
                'couple_names' => 'Fathan & Aisyah',
                'event_date' => 'Ahad, 09 Agustus 2026',
                'event_venue' => 'Masjid Agung Al-Azhar, Jakarta',
                'description' => 'Desain bernuansa Islami nan khidmat berhias lengkung geometris Maroko berwarna emas champagne di atas latar sage alabaster yang teduh.',
                'features' => ['Salam Pembuka & Kutipan Ar-Rum 21', 'Ornamen Lengkung Islami', 'Amplop Digital', 'Musik Nasheed Lembut', 'RSVP Real-time'],
                'is_dark' => false,
                'is_featured' => true,
                'is_new' => false,
                'views_count' => 2150,
                'likes_count' => 428,
            ],
            [
                'category' => 'vintage',
                'package' => 'premium',
                'name' => 'Terracotta Solace',
                'slug' => 'terracotta-solace',
                'code' => 'IS-VIN-01',
                'badge' => 'Terbaru',
                'artwork_style' => 'photo-terracotta',
                'thumbnail_image' => '/images/real/couple-garden.jpg',
                'music_preset' => 'teman-hidup-tulus',
                'bg_color' => '#F6EEE7',
                'surface_color' => '#FFFDFB',
                'accent_color' => '#B36A4C',
                'text_color' => '#3A261E',
                'color_palette' => ['#F6EEE7', '#E3CBB9', '#B36A4C', '#3A261E'],
                'font_display' => 'Playfair Display',
                'couple_names' => 'Raka & Kirana',
                'event_date' => 'Sabtu, 22 Agustus 2026',
                'event_venue' => 'Plataran Menteng, Jakarta Pusat',
                'description' => 'Kehangatan lengkung Mediterania bernuansa rustic hangat berpadu sentuhan warna terakota, rumput pampas kering, dan pancaran cahaya senja yang puitis.',
                'features' => ['Lengkung Mediterania Hangat', 'Timeline Kisah Cinta', 'Galeri Editorial', 'Amplop Digital', 'RSVP & Doa'],
                'is_dark' => false,
                'is_featured' => true,
                'is_new' => true,
                'views_count' => 1590,
                'likes_count' => 287,
            ],
            [
                'category' => 'elegan-luxury',
                'package' => 'exclusive',
                'name' => 'Emerald Royal Crest',
                'slug' => 'emerald-royal-crest',
                'code' => 'IS-LUX-01',
                'badge' => 'Luxury',
                'artwork_style' => 'luxury-emerald',
                'thumbnail_image' => '/images/real/luxury-ballroom.jpg',
                'music_preset' => 'janji-suci-yovie-nuno',
                'bg_color' => '#0F261F',
                'surface_color' => '#16342B',
                'accent_color' => '#D4AF37',
                'text_color' => '#F7F1E3',
                'color_palette' => ['#0F261F', '#1B4337', '#D4AF37', '#F7F1E3'],
                'font_display' => 'Cinzel',
                'couple_names' => 'Bagas & Clarissa',
                'event_date' => 'Sabtu, 05 September 2026',
                'event_venue' => 'The Ritz-Carlton Pacific Place, Jakarta',
                'description' => 'Kemewahan hijau zamrud pekat dipadukan bingkai emas foil geometris dan monogram royal untuk pesta resepsi ballroom yang megah.',
                'features' => ['Monogram Royal Emas', 'QR Check-in Buku Tamu', 'Galeri Unlimited', 'Live Streaming', 'Amplop Digital VIP'],
                'is_dark' => true,
                'is_featured' => true,
                'is_new' => false,
                'views_count' => 2640,
                'likes_count' => 519,
            ],
            [
                'category' => 'adat-tradisional',
                'package' => 'exclusive',
                'name' => 'Joglo Kencana Jawa',
                'slug' => 'joglo-kencana-jawa',
                'code' => 'IS-ADT-01',
                'badge' => 'Best Seller',
                'artwork_style' => 'adat-joglo',
                'thumbnail_image' => '/images/real/indo-bride-headpiece.jpg',
                'music_preset' => 'menikahimu-kahitna',
                'bg_color' => '#231710',
                'surface_color' => '#2E1F16',
                'accent_color' => '#D6A85C',
                'text_color' => '#F6ECDC',
                'color_palette' => ['#231710', '#4A2F1D', '#D6A85C', '#F6ECDC'],
                'font_display' => 'Cormorant Garamond',
                'couple_names' => 'Prabowo & Sekar',
                'event_date' => 'Minggu, 13 September 2026',
                'event_venue' => 'Pendopo Ndalem Pujokusuman, Yogyakarta',
                'description' => 'Menghadirkan keagungan ukiran Gunungan dan siluet Joglo klasik dalam sentuhan emas sogan yang berwibawa dan sakral.',
                'features' => ['Ornamen Gunungan & Batik Kawung', 'Musik Gamelan Lembut', 'Jadwal Siraman & Panggih', 'Amplop Digital', 'Buku Tamu'],
                'is_dark' => true,
                'is_featured' => true,
                'is_new' => false,
                'views_count' => 2310,
                'likes_count' => 465,
            ],
            [
                'category' => 'floral',
                'package' => 'premium',
                'name' => 'Peony Watercolor Blush',
                'slug' => 'peony-watercolor-blush',
                'code' => 'IS-FLR-01',
                'badge' => 'Favorit',
                'artwork_style' => 'floral-watercolor',
                'thumbnail_image' => '/images/real/floral-peonies.jpg',
                'music_preset' => 'kita-usahakan-rumah-itu-sal-priadi',
                'bg_color' => '#FDF7F7',
                'surface_color' => '#FFFFFF',
                'accent_color' => '#C16E7B',
                'text_color' => '#362328',
                'color_palette' => ['#FDF7F7', '#F2D5DA', '#C16E7B', '#6A836D'],
                'font_display' => 'Playfair Display',
                'couple_names' => 'Dimas & Larasati',
                'event_date' => 'Sabtu, 26 September 2026',
                'event_venue' => 'Gedong Putih, Bandung',
                'description' => 'Karangan bunga peony dusty rose dan dedaunan sage bergaya lukisan cat air yang lembut, manis, dan penuh romansa.',
                'features' => ['Bingkai Botani Cat Air', 'Animasi Kelopak Jatuh', 'Galeri Prewedding', 'Love Story', 'RSVP & Ucapan'],
                'is_dark' => false,
                'is_featured' => true,
                'is_new' => false,
                'views_count' => 1920,
                'likes_count' => 384,
            ],
            [
                'category' => 'animasi-3d',
                'package' => 'exclusive',
                'name' => 'Glasshouse Botanical 3D',
                'slug' => 'glasshouse-botanical-3d',
                'code' => 'IS-3D-01',
                'badge' => '3D Interaktif',
                'artwork_style' => '3d-glasshouse',
                'thumbnail_image' => '/images/real/indo-bride-white.jpg',
                'music_preset' => 'penjaga-hati-nadhif',
                'bg_color' => '#EEF5F1',
                'surface_color' => '#FFFFFF',
                'accent_color' => '#3D7A68',
                'text_color' => '#18332B',
                'color_palette' => ['#EEF5F1', '#CBE0D5', '#3D7A68', '#D9A760'],
                'font_display' => 'Cormorant Garamond',
                'couple_names' => 'Kevin & Aurelia',
                'event_date' => 'Sabtu, 10 Oktober 2026',
                'event_venue' => 'Hutan Kota by Plataran, Senayan',
                'description' => 'Terinspirasi konservatori rumah kaca modern dengan ilustrasi berlapis bergaya papercut 3D, cahaya mentari, dan nuansa negeri dongeng.',
                'features' => ['Efek Depth 3D Conservatory', 'Animasi Pembuka Pintu Kaca', 'QR Check-in VIP', 'Galeri HD', 'Amplop Digital'],
                'is_dark' => false,
                'is_featured' => true,
                'is_new' => true,
                'views_count' => 2890,
                'likes_count' => 612,
            ],
            [
                'category' => 'dark-moody',
                'package' => 'exclusive',
                'name' => 'Midnight Velvet Orchid',
                'slug' => 'midnight-velvet-orchid',
                'code' => 'IS-DRK-01',
                'badge' => 'Eksklusif',
                'artwork_style' => 'dark-midnight',
                'thumbnail_image' => '/images/real/couple-classic.jpg',
                'music_preset' => 'cinta-luar-biasa-andmesh',
                'bg_color' => '#11131A',
                'surface_color' => '#191D28',
                'accent_color' => '#C9A96E',
                'text_color' => '#F4F2ED',
                'color_palette' => ['#11131A', '#22283A', '#C9A96E', '#F4F2ED'],
                'font_display' => 'Cinzel',
                'couple_names' => 'Jonathan & Natasha',
                'event_date' => 'Sabtu, 24 Oktober 2026',
                'event_venue' => 'The Langham Ballroom, SCBD Jakarta',
                'description' => 'Elegansi malam berbintang dengan latar beludru midnight navy, siluet anggrek putih rembulan, dan garis emas tipis yang dramatis.',
                'features' => ['Mode Gelap Sinematik', 'Partikel Cahaya Bintang', 'Video Teaser Support', 'RSVP & Amplop Digital', 'Musik Piano Klasik'],
                'is_dark' => true,
                'is_featured' => true,
                'is_new' => true,
                'views_count' => 1765,
                'likes_count' => 341,
            ],
            [
                'category' => 'floral',
                'package' => 'exclusive',
                'name' => 'French Toile Porcelain',
                'slug' => 'french-toile-porcelain',
                'code' => 'IS-FLR-02',
                'badge' => 'Terbaru',
                'artwork_style' => 'french-toile',
                'thumbnail_image' => '/images/real/couple-outdoor.jpg',
                'music_preset' => 'sampai-jadi-debu-banda-neira',
                'bg_color' => '#F5F8FC',
                'surface_color' => '#FFFFFF',
                'accent_color' => '#3B5E8C',
                'text_color' => '#1A2B44',
                'color_palette' => ['#F5F8FC', '#D6E2F0', '#3B5E8C', '#1A2B44'],
                'font_display' => 'Cormorant Garamond',
                'couple_names' => 'Daniel & Michelle',
                'event_date' => 'Sabtu, 07 November 2026',
                'event_venue' => 'The Hermitage Menteng, Jakarta',
                'description' => 'Sentuhan aristokrat klasik Eropa dengan pola floral biru porselen Toile de Jouy di atas kanvas putih bersih nan anggun.',
                'features' => ['Ornamen Biru Porselen Eropa', 'Tipografi Kaligrafi Halus', 'Galeri Grid Majalah', 'Simpan ke Kalender', 'RSVP Live'],
                'is_dark' => false,
                'is_featured' => false,
                'is_new' => true,
                'views_count' => 1420,
                'likes_count' => 279,
            ],
            [
                'category' => 'adat-tradisional',
                'package' => 'premium',
                'name' => 'Songket Mahligai Nusantara',
                'slug' => 'songket-mahligai-nusantara',
                'code' => 'IS-ADT-02',
                'badge' => null,
                'artwork_style' => 'adat-songket',
                'thumbnail_image' => '/images/real/indo-couple-adat.jpg',
                'music_preset' => 'gamelan-pelog',
                'bg_color' => '#3B1117',
                'surface_color' => '#4E171F',
                'accent_color' => '#E2B86B',
                'text_color' => '#FBF3E8',
                'color_palette' => ['#3B1117', '#6E1E2A', '#E2B86B', '#FBF3E8'],
                'font_display' => 'Playfair Display',
                'couple_names' => 'Farhan & Putri',
                'event_date' => 'Minggu, 15 November 2026',
                'event_venue' => 'Gedung Dhanapala, Jakarta Pusat',
                'description' => 'Kemegahan tenun songket merah marun berbenang emas yang memancarkan keagungan adat Palembang, Minang, dan Melayu.',
                'features' => ['Pola Geometris Tenun Songket', 'Susunan Acara Adat Lengkap', 'Amplop Digital', 'Galeri Foto', 'Ucapan & Doa'],
                'is_dark' => true,
                'is_featured' => false,
                'is_new' => false,
                'views_count' => 1310,
                'likes_count' => 245,
            ],
            [
                'category' => 'minimalis',
                'package' => 'basic',
                'name' => 'Monochrome Editorial',
                'slug' => 'monochrome-editorial',
                'code' => 'IS-MIN-02',
                'badge' => null,
                'artwork_style' => 'minimalist-mono',
                'thumbnail_image' => '/images/real/bride-portrait.jpg',
                'music_preset' => 'kasmaran-jaz',
                'bg_color' => '#FAFAFA',
                'surface_color' => '#FFFFFF',
                'accent_color' => '#18181B',
                'text_color' => '#18181B',
                'color_palette' => ['#FAFAFA', '#E4E4E7', '#71717A', '#18181B'],
                'font_display' => 'Playfair Display',
                'couple_names' => 'Reza & Tania',
                'event_date' => 'Sabtu, 21 November 2026',
                'event_venue' => 'Artotel Suites Mangkuluhur, Jakarta',
                'description' => 'Gaya majalah mode hitam-putih modern yang mengedepankan keseimbangan tipografi serif besar, grid tegas, dan kesederhanaan berkelas.',
                'features' => ['Layout Majalah Fashion', 'Ringan & Super Cepat', 'Nama Tamu Unlimited', 'Google Maps', 'RSVP Instan'],
                'is_dark' => false,
                'is_featured' => false,
                'is_new' => false,
                'views_count' => 1650,
                'likes_count' => 298,
            ],
            [
                'category' => 'islami',
                'package' => 'basic',
                'name' => 'Sakinah Olive Serenity',
                'slug' => 'sakinah-olive-serenity',
                'code' => 'IS-ISL-02',
                'badge' => null,
                'artwork_style' => 'islamic-madinah',
                'thumbnail_image' => '/images/themes/islamic-arch.jpg',
                'music_preset' => 'cintanya-aku-tiara-arsy',
                'bg_color' => '#F4F6F1',
                'surface_color' => '#FFFFFF',
                'accent_color' => '#5C7354',
                'text_color' => '#253122',
                'color_palette' => ['#F4F6F1', '#D8E0D2', '#5C7354', '#253122'],
                'font_display' => 'Cormorant Garamond',
                'couple_names' => 'Ilham & Zahra',
                'event_date' => 'Ahad, 29 November 2026',
                'event_venue' => 'Masjid Raya Pondok Indah, Jakarta',
                'description' => 'Perpaduan daun zaitun hijau lembut dan bingkai kubah minimalis untuk undangan walimatul ursy yang syar\'i dan menenteramkan hati.',
                'features' => ['Opsi Tanpa Foto (Syar\'i Friendly)', 'Doa Keberkahan Pengantin', 'Peta Lokasi', 'RSVP Kehadiran', 'Bagikan via WhatsApp'],
                'is_dark' => false,
                'is_featured' => false,
                'is_new' => false,
                'views_count' => 1490,
                'likes_count' => 264,
            ],
            [
                'category' => 'vintage',
                'package' => 'premium',
                'name' => 'Heirloom Wax Seal',
                'slug' => 'heirloom-wax-seal',
                'code' => 'IS-VIN-02',
                'badge' => 'Klasik',
                'artwork_style' => 'vintage-parchment',
                'thumbnail_image' => '/images/real/reception-hall.jpg',
                'music_preset' => 'jatuh-hati-raisa',
                'bg_color' => '#F5EFE4',
                'surface_color' => '#FCF9F2',
                'accent_color' => '#8E4B3E',
                'text_color' => '#33251D',
                'color_palette' => ['#F5EFE4', '#DFD2BC', '#8E4B3E', '#33251D'],
                'font_display' => 'Cormorant Garamond',
                'couple_names' => 'Hendra & Nadya',
                'event_date' => 'Sabtu, 05 Desember 2026',
                'event_venue' => 'Hotel Majapahit, Surabaya',
                'description' => 'Menghidupkan kembali surat cinta tempo dulu dengan segel lilin burgundy, bingkai filigri halus, dan kertas perkamen hangat.',
                'features' => ['Animasi Segel Lilin Pembuka', 'Tipografi Surat Klasik', 'Kisah Cinta Nostalgia', 'Amplop Digital', 'Buku Tamu'],
                'is_dark' => false,
                'is_featured' => false,
                'is_new' => false,
                'views_count' => 1245,
                'likes_count' => 218,
            ],
            [
                'category' => 'elegan-luxury',
                'package' => 'exclusive',
                'name' => 'Champagne Pearl Gala',
                'slug' => 'champagne-pearl-gala',
                'code' => 'IS-LUX-02',
                'badge' => null,
                'artwork_style' => 'luxury-champagne',
                'thumbnail_image' => '/images/real/floral-venue.jpg',
                'music_preset' => 'bukti-virgoun',
                'bg_color' => '#FAF6F0',
                'surface_color' => '#FFFFFF',
                'accent_color' => '#C29B57',
                'text_color' => '#2A231B',
                'color_palette' => ['#FAF6F0', '#EADDC8', '#C29B57', '#2A231B'],
                'font_display' => 'Cinzel',
                'couple_names' => 'Adrian & Felicia',
                'event_date' => 'Sabtu, 12 Desember 2026',
                'event_venue' => 'Four Seasons Hotel, Jakarta',
                'description' => 'Kilau warna sampanye mutiara dan ornamen garis art-deco emas tipis untuk pesta pernikahan modern yang glamor namun tetap bersih.',
                'features' => ['Bingkai Art Deco Emas', 'Galeri Potret Full-Bleed', 'Live Streaming Embed', 'Amplop Digital', 'Export RSVP'],
                'is_dark' => false,
                'is_featured' => false,
                'is_new' => false,
                'views_count' => 1540,
                'likes_count' => 305,
            ],
            [
                'category' => 'animasi-3d',
                'package' => 'exclusive',
                'name' => 'Pixel Love Adventure',
                'slug' => 'pixel-love-adventure',
                'code' => 'IS-3D-02',
                'badge' => 'Unik & Seru',
                'artwork_style' => 'game-pixel',
                'thumbnail_image' => '/images/prewedding/retro-playful/cover.jpg',
                'music_preset' => 'kita-bikin-romantis-maliq',
                'bg_color' => '#1C1B33',
                'surface_color' => '#272648',
                'accent_color' => '#F4B942',
                'text_color' => '#F8F7FF',
                'color_palette' => ['#1C1B33', '#3D3B73', '#F4B942', '#7DE2D1'],
                'font_display' => 'Playfair Display',
                'couple_names' => 'Bimo & Chelsea',
                'event_date' => 'Minggu, 20 Desember 2026',
                'event_venue' => 'M Bloc Space Creative Hall, Jakarta',
                'description' => 'Undangan bergaya retro-arcade penuh warna di mana tamu disambut layar petualangan karakter pixel yang ceria dan tak terlupakan.',
                'features' => ['Layar Start Retro Interaktif', 'Peta Quest Lokasi Acara', 'Soundtrack Chiptune Opsional', 'Amplop Digital', 'RSVP Quest'],
                'is_dark' => true,
                'is_featured' => false,
                'is_new' => true,
                'views_count' => 2045,
                'likes_count' => 488,
            ],
            [
                'category' => 'dark-moody',
                'package' => 'exclusive',
                'name' => 'Noir Rose Botanical',
                'slug' => 'noir-rose-botanical',
                'code' => 'IS-DRK-02',
                'badge' => 'Luxury',
                'artwork_style' => 'floral-sakura',
                'thumbnail_image' => '/images/real/dark-rings.jpg',
                'music_preset' => 'canon-in-d',
                'bg_color' => '#1A1417',
                'surface_color' => '#261C21',
                'accent_color' => '#D89A9E',
                'text_color' => '#F7ECEE',
                'color_palette' => ['#1A1417', '#3B2830', '#D89A9E', '#F7ECEE'],
                'font_display' => 'Cormorant Garamond',
                'couple_names' => 'Satria & Valerie',
                'event_date' => 'Sabtu, 26 Desember 2026',
                'event_venue' => 'Ayana Resort, Jimbaran Bali',
                'description' => 'Pesona mawar rose-gold yang bermekaran di atas kanvas obsidian lembut, menghadirkan nuansa intim nan artistik untuk destinasi wedding.',
                'features' => ['Ilustrasi Mawar Rose-Gold', 'Dresscode & Panduan Tamu', 'QR Check-in Buku Tamu', 'Galeri Sinematik', 'RSVP Live'],
                'is_dark' => true,
                'is_featured' => false,
                'is_new' => false,
                'views_count' => 1390,
                'likes_count' => 271,
            ],
        ];

        $media = json_decode(file_get_contents(resource_path('data/template-media.json')), true, flags: JSON_THROW_ON_ERROR);
        $covers = array_column($media, 'cover_path', 'code');
        $seededThemes = [];
        foreach ($themesData as $item) {
            $item['thumbnail_image'] = $this->resolveCover($covers[$item['code']] ?? null, $item['thumbnail_image']);
            $categoryId = $categories[$item['category']]->id;
            $packageId = $packages[$item['package']]->id;
            unset($item['category'], $item['package']);

            $seededThemes[] = Theme::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'category_id' => $categoryId,
                    'package_id' => $packageId,
                ])
            );
        }

        // Migrate legacy package slugs (eksklusif/luxury) if upgrading an existing database
        $legacyPackageIds = Package::whereIn('slug', ['eksklusif', 'luxury'])->pluck('id');
        if ($legacyPackageIds->isNotEmpty()) {
            Theme::whereIn('package_id', $legacyPackageIds)->update(['package_id' => $packages['exclusive']->id]);
            Order::whereIn('package_id', $legacyPackageIds)->update(['package_id' => $packages['exclusive']->id]);
            Package::whereIn('id', $legacyPackageIds)->delete();
        }

        // 4. Seed sample RSVP Wishes for Live Demo experiences
        if (RsvpWish::count() === 0) {
            $sampleWishes = [
                [
                    'guest_name' => 'Dr. Hendra Wijaya & Keluarga',
                    'attendance' => 'hadir',
                    'guest_count' => 2,
                    'message' => 'Barakallahu lakuma wa baraka \'alaikuma. Semoga menjadi keluarga yang sakinah, mawaddah, warahmah hingga akhir hayat!',
                ],
                [
                    'guest_name' => 'Rina Kusuma',
                    'attendance' => 'hadir',
                    'guest_count' => 1,
                    'message' => 'Undangan digitalnya cantik banget! Tidak sabar merayakan hari bahagia kalian berdua.',
                ],
                [
                    'guest_name' => 'Andi Pratama',
                    'attendance' => 'ragu',
                    'guest_count' => 2,
                    'message' => 'Selamat menempuh hidup baru ya! Sedang menyesuaikan jadwal dinas, semoga bisa hadir langsung.',
                ],
            ];

            foreach ($seededThemes as $theme) {
                foreach ($sampleWishes as $wish) {
                    RsvpWish::create(array_merge($wish, ['theme_id' => $theme->id]));
                }
            }
        }

        // 5. Seed Sample Orders & Live Client Invitation for Dashboard preview
        if (Order::count() === 0 && count($seededThemes) >= 5) {
            $order1 = Order::create([
                'order_code' => 'INV-2026-1042',
                'user_id' => $clientUser->id,
                'theme_id' => $seededThemes[0]->id,
                'package_id' => $packages['exclusive']->id,
                'customer_name' => 'Nadia Maharani',
                'whatsapp' => '081234567890',
                'email' => 'klien@invitespace.id',
                'couple_names' => 'Nadia & Rafi',
                'event_date' => now()->addDays(45)->toDateString(),
                'order_type' => 'template',
                'total_amount' => $packages['exclusive']->price,
                'payment_status' => 'paid',
                'notes' => 'Mohon bantu aktifkan musik instrumen dan amplop BCA + Mandiri.',
                'status' => 'selesai',
            ]);

            Order::create([
                'order_code' => 'INV-2026-1043',
                'theme_id' => $seededThemes[4]->id,
                'package_id' => $packages['premium']->id,
                'customer_name' => 'Aditya Nugroho',
                'whatsapp' => '085698765432',
                'email' => 'aditya.nugroho@example.com',
                'couple_names' => 'Aditya & Ratna',
                'event_date' => now()->addDays(70)->toDateString(),
                'order_type' => 'template',
                'referral_code' => 'MUA-TEGAL01',
                'total_amount' => $packages['premium']->price,
                'payment_status' => 'paid',
                'notes' => 'Ingin tambahan jadwal akad dan resepsi di dua lokasi berbeda.',
                'status' => 'diproses',
            ]);

            Order::create([
                'order_code' => 'INV-2026-1044',
                'theme_id' => null,
                'package_id' => $packages['exclusive']->id,
                'customer_name' => 'Clarissa Gunawan',
                'whatsapp' => '081122334455',
                'email' => 'clarissa.g@example.com',
                'couple_names' => 'Clarissa & Evan',
                'event_date' => now()->addDays(120)->toDateString(),
                'order_type' => 'custom',
                'total_amount' => $packages['exclusive']->price,
                'payment_status' => 'unpaid',
                'notes' => 'Request desain custom bernuansa garden glasshouse warna sage & champagne.',
                'status' => 'pending',
            ]);

            $sampleInvitation = Invitation::updateOrCreate(
                ['slug' => 'nadia-rafi'],
                [
                    'order_id' => $order1->id,
                    'theme_id' => $seededThemes[0]->id,
                    'groom_name' => 'Rafi',
                    'groom_full_name' => 'Rafi Pratama, S.Kom',
                    'groom_parents' => 'Putra Pertama dari Bapak H. Ahmad Santoso & Ibu Hj. Ratna Dewi',
                    'groom_instagram' => '@rafi.pratama',
                    'bride_name' => 'Nadia',
                    'bride_full_name' => 'Nadia Maharani, S.Ds',
                    'bride_parents' => 'Putri Kedua dari Bapak Ir. Bambang Kusuma & Ibu Siti Rahayu',
                    'bride_instagram' => '@nadia.maharani',
                    'opening_quote' => 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya.',
                    'quote_source' => 'QS. Ar-Rum : 21',
                    'akad_at' => now()->addDays(45)->setTime(8, 0),
                    'reception_at' => now()->addDays(45)->setTime(11, 0),
                    'timezone' => 'Asia/Jakarta',
                    'locations_json' => [
                        [
                            'label' => 'Akad Nikah',
                            'venue' => 'Masjid Agung Kota Tegal',
                            'address' => 'Jl. KH. Ahmad Dahlan, Kota Tegal, Jawa Tengah',
                            'maps_url' => 'https://maps.google.com/?q=Masjid+Agung+Kota+Tegal',
                            'time_range' => '08.00 – 10.00 WIB',
                        ],
                        [
                            'label' => 'Resepsi Pernikahan',
                            'venue' => 'Pendopo Bahari Convention Hall',
                            'address' => 'Jl. Yos Sudarso No. 18, Kota Tegal, Jawa Tengah',
                            'maps_url' => 'https://maps.google.com/?q=Kota+Tegal+Jawa+Tengah',
                            'time_range' => '11.00 – 14.00 WIB',
                        ],
                    ],
                    'love_story_json' => [
                        ['year' => '2022 • Awal Pertemuan', 'text' => 'Dipertemukan dalam kegiatan kampus di Tegal, bermula dari diskusi ringan hingga menjadi teman berbagi cerita.'],
                        ['year' => '2024 • Lamaran', 'text' => 'Dengan restu kedua keluarga besar, kami mengikat komitmen menuju jenjang pernikahan.'],
                        ['year' => '2026 • Hari Bahagia', 'text' => 'InsyaAllah kami memulai lembaran baru sebagai keluarga sakinah, mawaddah, warahmah.'],
                    ],
                    'bank_accounts_json' => [
                        ['bank' => 'BANK BCA', 'number' => '8290451290', 'holder' => 'Rafi Pratama'],
                        ['bank' => 'MANDIRI', 'number' => '131009845210', 'holder' => 'Nadia Maharani'],
                    ],
                    'music_preset' => 'canon-in-d',
                    'allow_youtube_music' => false,
                    'moderate_wishes' => false,
                    'status' => 'active',
                    'published_at' => now(),
                    'active_until' => now()->addDays(365),
                    'views_count' => 12,
                ]
            );

            RsvpWish::create([
                'invitation_id' => $sampleInvitation->id,
                'theme_id' => $seededThemes[0]->id,
                'guest_name' => 'Rina Kusuma',
                'attendance' => 'hadir',
                'guest_count' => 2,
                'message' => 'Barakallah Nadia & Rafi! Semoga lancar hingga hari-H dan bahagia selalu.',
                'is_approved' => true,
            ]);
        }

        // 6. Seed Testimonials
        if (Testimonial::count() === 0) {
            $testimonials = [
                [
                    'couple_name' => 'Ardi & Nabila',
                    'city' => 'Jakarta Selatan',
                    'theme_used' => 'Ivory Linen Whisper',
                    'quote' => 'Tamu-tamu kami langsung memuji tampilannya yang super bersih dan berkelas. Fitur custom nama tamu dan RSVP sangat membantu menghitung katering!',
                    'rating' => 5,
                    'avatar_initials' => 'AN',
                ],
                [
                    'couple_name' => 'Fathan & Aisyah',
                    'city' => 'Bandung',
                    'theme_used' => 'Al-Qamar Arch Gold',
                    'quote' => 'Prosesnya cepat sekali, dalam hitungan menit undangan sudah jadi dan siap sebar lewat WhatsApp. Nuansa Islaminya sangat anggun dan tidak berlebihan.',
                    'rating' => 5,
                    'avatar_initials' => 'FA',
                ],
                [
                    'couple_name' => 'Prabowo & Sekar',
                    'city' => 'Yogyakarta',
                    'theme_used' => 'Joglo Kencana Jawa',
                    'quote' => 'Keluarga besar terkesan sekali dengan detail Gunungan dan adat Jawanya. Fitur amplop digitalnya rapi dan sangat memudahkan kerabat dari luar kota.',
                    'rating' => 5,
                    'avatar_initials' => 'PS',
                ],
                [
                    'couple_name' => 'Kevin & Aurelia',
                    'city' => 'Surabaya',
                    'theme_used' => 'Glasshouse Botanical 3D',
                    'quote' => 'Tema 3D Glasshouse benar-benar beda dari undangan digital biasa! Terlihat mahal dan interaktif saat dibuka di smartphone.',
                    'rating' => 5,
                    'avatar_initials' => 'KA',
                ],
            ];

            foreach ($testimonials as $t) {
                Testimonial::create($t);
            }
        }

        // 7. Seed FAQs
        if (Faq::count() === 0) {
            $faqs = [
                [
                    'question' => 'Bagaimana cara membuat undangan digital di InviteSpace?',
                    'answer' => 'Cukup pilih desain favorit Anda di halaman Katalog Desain, klik Live Preview untuk mencoba langsung, lalu klik Pesan Desain Ini dan lengkapi data acara. Tim atau sistem InviteSpace akan segera mengaktifkan tautan undangan Anda.',
                    'sort_order' => 1,
                ],
                [
                    'question' => 'Apakah nama tamu undangan bisa dikustomisasi secara otomatis?',
                    'answer' => 'Ya! Semua paket InviteSpace mendukung nama tamu tanpa batas (unlimited). Anda cukup menambahkan parameter nama tamu atau menggunakan generator link WhatsApp kami sehingga setiap tamu disapa secara personal di halaman sampul.',
                    'sort_order' => 2,
                ],
                [
                    'question' => 'Berapa lama masa aktif website undangan digital saya?',
                    'answer' => 'Masa aktif disesuaikan dengan paket pilihan Anda: 90 hari untuk paket Basic, 180 hari untuk paket Premium, dan 365 hari untuk paket Exclusive. Setelah masa aktif berakhir, data pribadi dihapus otomatis setelah masa tenggang 30 hari sesuai kebijakan privasi.',
                    'sort_order' => 3,
                ],
                [
                    'question' => 'Apakah saya bisa mengubah jadwal atau mengganti desain setelah memesan?',
                    'answer' => 'Tentu saja. Data acara, galeri foto, nomor rekening amplop digital, hingga daftar ucapan dapat diperbarui kapan saja sebelum maupun sesudah disebarkan.',
                    'sort_order' => 4,
                ],
                [
                    'question' => 'Apakah InviteSpace menerima pembuatan Desain Custom eksklusif?',
                    'answer' => 'Ya! Jika Anda menginginkan ilustrasi venue pribadi, monogram khusus, atau palet warna sesuai dekorasi pernikahan, Anda dapat mengajukan layanan Desain Custom melalui tombol Konsultasi Custom di website ini.',
                    'sort_order' => 5,
                ],
            ];

            foreach ($faqs as $faq) {
                Faq::create($faq);
            }
        }
    }

    private function resolveCover(?string $cover, string $fallback): string
    {
        if ($cover !== null) {
            foreach (['webp', 'png', 'jpg'] as $extension) {
                $path = dirname($cover).'/cover.'.$extension;
                if (is_file(public_path($path))) {
                    return $path;
                }
            }
        }

        return $fallback;
    }
}
