<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItineraryController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ModerationController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/destinasi', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinasi/baru', [DestinationController::class, 'create'])->middleware('auth')->name('destinations.create');
Route::get('/destinasi/kategori/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/review', [ReviewController::class, 'all'])->name('reviews.all');
Route::get('/search', SearchController::class)->name('search');

Route::get('/destinasi/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/destinasi/{slug}/review', [ReviewController::class, 'index'])->name('reviews.index');

// ===== CRUD ARTIKEL / PANDUAN (member & admin) =====
// FIX 404: rute "/panduan/tulis" dan "/panduan/{slug}/edit" HARUS terdaftar
// SEBELUM "/panduan/{slug}" — kalau tidak, kata "tulis"/"edit" dianggap slug
// artikel oleh rute {slug} lalu firstOrFail() gagal → 404 (bug sebelumnya).
// Pola yang sama dengan "/destinasi/baru" yang memang sudah di atas.
Route::get('/panduan/tulis', [ArticleController::class, 'create'])->middleware('auth')->name('articles.create');
Route::get('/panduan', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/panduan/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/panduan/{slug}/edit', [ArticleController::class, 'edit'])->middleware('auth')->name('articles.edit');
Route::get('/komunitas', [CommunityController::class, 'index'])->name('community.index');
Route::get('/komunitas/{thread}', [CommunityController::class, 'show'])->whereNumber('thread')->name('community.show');
Route::get('/peta', [MapController::class, 'index'])->name('map.index');
Route::get('/u/{username}', [ProfileController::class, 'show'])->name('profiles.show');
Route::post('/review/{review}/helpful', [ReviewController::class, 'toggleHelpful'])->name('reviews.helpful');
Route::post('/panduan/{article}/like', [ArticleController::class, 'toggleLike'])->name('articles.like');

// Chat (Publik: Guest & Member)
Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat/{conversation}/kirim', [ChatController::class, 'send'])->name('chat.send');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');

    Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

// Butuh login
Route::middleware('auth')->group(function () {
    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding');
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');

    Route::get('/destinasi/{slug}/tulis-review', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/destinasi/{slug}/tulis-review', [ReviewController::class, 'store'])->name('reviews.store');

    // CRUD artikel: POST/PUT/DELETE tetap di grup auth (aman dari tamu).
    // GET-nya sudah didaftarkan di atas sebelum /panduan/{slug} (urutan rute penting).
    Route::post('/panduan/tulis', [ArticleController::class, 'store'])->name('articles.store');
    Route::put('/panduan/{slug}/edit', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/panduan/{slug}/hapus', [ArticleController::class, 'destroy'])->name('articles.destroy');

    Route::post('/komunitas', [CommunityController::class, 'store'])->name('community.store');
    Route::post('/komunitas/{thread}/balas', [CommunityController::class, 'reply'])->whereNumber('thread')->name('community.reply');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{destination}/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::get('/rencana-trip', [ItineraryController::class, 'index'])->name('itineraries.index');
    Route::post('/rencana-trip', [ItineraryController::class, 'store'])->name('itineraries.store');
    Route::get('/rencana-trip/{itinerary}', [ItineraryController::class, 'show'])->name('itineraries.show');
    Route::delete('/rencana-trip/{itinerary}', [ItineraryController::class, 'destroy'])->name('itineraries.destroy');
    Route::post('/rencana-trip/{itinerary}/items', [ItineraryController::class, 'storeItem'])->name('itineraries.items.store');
    Route::delete('/rencana-trip/{itinerary}/items/{item}', [ItineraryController::class, 'destroyItem'])->name('itineraries.items.destroy');
    Route::put('/rencana-trip/{itinerary}', [ItineraryController::class, 'update'])->name('itineraries.update');

    Route::post('/destinasi/baru', [DestinationController::class, 'store'])->name('destinations.store');
    Route::post('/u/{username}/update', [ProfileController::class, 'update'])->name('profiles.update');
    Route::post('/lapor', [ReportController::class, 'store'])->name('reports.store');

    Route::get('/moderasi', [ModerationController::class, 'index'])->name('moderation.index');
    Route::post('/moderasi/laporan/{report}/tindak', [ModerationController::class, 'action'])->name('moderation.action');
    Route::post('/moderasi/hapus', [ModerationController::class, 'destroy'])->name('moderation.destroy');
});
