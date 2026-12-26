<?php

return [
    'artwork_textures' => [
        'photo-ivory' => '/images/themes/minimalist-ivory.jpg',
        'islamic-madinah' => '/images/themes/islamic-arch.jpg',
        'vintage-parchment' => '/images/themes/terracotta-arch.jpg',
    ],

    'name' => 'InviteSpace',
    'tagline' => 'Satu Tautan untuk Hari Bahagia',
    'whatsapp_number' => env('INVITESPACE_WHATSAPP', '6281234567890'),
    'business_email' => env('INVITESPACE_EMAIL', 'halo@invitespace.id'),
    'city' => 'Kota Tegal, Jawa Tengah',
    'grace_period_days' => 30,
    'reserved_slugs' => [
        'admin',
        'dashboard',
        'design',
        'katalog',
        'demo',
        'order',
        'login',
        'logout',
        'register',
        'syarat-layanan',
        'kebijakan-privasi',
        'themes',
        'u',
        'up',
    ],
];
