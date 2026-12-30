<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Landing Page InviteSpace
Route::get('/', [LandingController::class, 'index'])->name('home');

// Katalog Desain Undangan Digital
Route::get('/design', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.alias');
Route::get('/design/{theme:slug}', [CatalogController::class, 'show'])->name('catalog.show');
Route::post('/themes/{theme:slug}/like', [CatalogController::class, 'toggleLike'])->name('themes.like');

// Live Interactive Demo per Tema
Route::get('/demo/{theme:slug}', [DemoController::class, 'show'])->name('demo.show');
Route::post('/demo/{theme:slug}/rsvp', [DemoController::class, 'storeRsvp'])
    ->middleware('throttle:10,1')
    ->name('demo.rsvp');

// Undangan Asli Klien (prefix /u/{slug} aman dari bentrok route sistem)
Route::get('/u/{invitation:slug}', [InvitationController::class, 'show'])->name('invitations.show');
Route::post('/u/{invitation:slug}/rsvp', [InvitationController::class, 'storeRsvp'])
    ->middleware('throttle:10,1')
    ->name('invitations.rsvp');
Route::get('/u/{invitation:slug}/qr', [InvitationController::class, 'qr'])->name('invitations.qr');

// Pemesanan Template & Konsultasi Desain Custom
Route::post('/order', [OrderController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('orders.store');

// Halaman Legal (UU ITE, UU Perlindungan Konsumen, UU PDP)
Route::get('/syarat-layanan', [PageController::class, 'terms'])->name('pages.terms');
Route::get('/kebijakan-privasi', [PageController::class, 'privacy'])->name('pages.privacy');

// Autentikasi Satu Pintu (Admin & Klien)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Dashboard Terpadu Berbasis Role (Dilindungi auth)
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    // Moderasi ucapan & ekspor CSV (Admin atau Klien pemilik undangan)
    Route::patch('/wishes/{wish}/toggle', [DashboardController::class, 'toggleWishApproval'])->name('wishes.toggle');
    Route::delete('/wishes/{wish}', [DashboardController::class, 'deleteWish'])->name('wishes.destroy');
    Route::get('/invitations/{invitation:slug}/export-csv', [InvitationController::class, 'exportCsv'])->name('invitations.export-csv');

    Route::patch('/invitations/{invitation:slug}', [DashboardController::class, 'updateInvitation'])->name('invitations.update');
    Route::post('/invitations/{invitation:slug}/gallery', [DashboardController::class, 'uploadGallery'])->name('invitations.gallery.store');

    // Aksi Khusus Admin
    Route::middleware('role:admin')->group(function (): void {
        Route::post('/themes', [DashboardController::class, 'storeTheme'])->name('themes.store');
        Route::patch('/themes/{theme:slug}/toggle', [DashboardController::class, 'toggleThemeStatus'])->name('themes.toggle');
        Route::patch('/orders/{order}/status', [DashboardController::class, 'updateOrderStatus'])->name('orders.status');
        Route::post('/invitations', [DashboardController::class, 'storeInvitation'])->name('invitations.store');
        Route::patch('/invitations/{invitation:slug}/package', [DashboardController::class, 'upgradeInvitation'])->name('invitations.upgrade');
        Route::delete('/galleries/{gallery}', [DashboardController::class, 'deleteGalleryPhoto'])->name('galleries.destroy');
    });
});
