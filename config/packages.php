<?php

$basic = [
    'name' => 'Basic',
    'price' => 49000,
    'months' => 6,
    'guests' => 100,
    'photos' => 3,
    'technical_cap' => false,
    'categories' => ['minimalis', 'floral'],
    'music' => false,
    'gift' => false,
    'personal' => false,
    'decorations' => false,
    'cartoon' => false,
    'priority' => false,
    'watermark' => true,
    'popular' => false,
];

$premium = [
    ...$basic,
    'name' => 'Premium',
    'price' => 99000,
    'months' => 12,
    'guests' => 500,
    'photos' => 10,
    'categories' => [...$basic['categories'], 'elegan-luxury', 'adat-tradisional', 'islami', 'vintage', 'dark-moody'],
    'music' => true,
    'gift' => true,
    'personal' => true,
    'decorations' => true,
    'watermark' => false,
    'popular' => true,
];

return [
    'standard_templates' => ['peony-watercolor-blush', 'midnight-velvet-orchid', 'champagne-pearl-gala'],
    'guests_per_response' => 10,
    'image_mb' => 5,
    'included' => ['Sampul dan profil mempelai', 'Jadwal akad dan resepsi', 'Hitung mundur', 'Lokasi dan Google Maps', 'RSVP, ucapan dan doa'],
    'features' => [
        'music' => 'Musik latar pilihan',
        'gift' => 'Amplop digital (rekening atau gambar QRIS)',
        'personal' => 'Tautan personal per tamu',
        'decorations' => 'Dekorasi cincin dan bunga',
        'cartoon' => 'Animasi kartun 3D',
        'watermark' => 'Watermark InviteSpace',
        'priority' => 'Layanan prioritas pengisian data oleh admin',
    ],
    'tiers' => [
        'basic' => $basic,
        'premium' => $premium,
        'exclusive' => [
            ...$premium,
            'name' => 'Exclusive',
            'price' => 149000,
            'months' => 24,
            'guests' => null,
            'photos' => 30,
            'technical_cap' => true,
            'categories' => [...$premium['categories'], 'animasi-3d'],
            'cartoon' => true,
            'priority' => true,
            'popular' => false,
        ],
    ],
];
