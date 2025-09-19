<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TeamMemberController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SocialMediaController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Frontend\HomeFrontendController;
use App\Http\Controllers\Frontend\AboutUsFrontendController;
use App\Http\Controllers\Frontend\ContactusFrontendController;
use App\Http\Controllers\Frontend\GalleryFrontendController;
use App\Http\Controllers\Frontend\MediaSocialFrontendController;
use App\Http\Controllers\Frontend\PartnersFrontendController;
use App\Http\Controllers\Frontend\SejarahFrontendController;
use App\Http\Controllers\Frontend\ServicesFrontendController;
use App\Http\Controllers\Frontend\TenagaKerjaFrontendController;
use App\Http\Controllers\Frontend\TestimonialsFrontendController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Authentication Routes (Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Require login + email verified)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard — HANYA untuk admin
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('admin') // <-- INI KUNCI!
        ->name('dashboard');

    // Profile — untuk SEMUA user (admin & user biasa)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin CRUD — HANYA untuk admin
    Route::middleware('admin')->group(function () {
        Route::resource('hero', HeroController::class);
        Route::resource('about', AboutController::class);
        Route::resource('services', ServiceController::class);
        Route::resource('team-members', TeamMemberController::class);
        Route::resource('gallery', GalleryController::class);
        Route::resource('testimonials', TestimonialController::class);
        Route::resource('history', HistoryController::class);
        Route::resource('partners', PartnerController::class);
        Route::resource('contact', ContactController::class);
        Route::resource('social-media', SocialMediaController::class);
        Route::resource('projects', ProjectController::class);
    });

    Route::get('/', [HomeFrontendController::class, 'index']);
    Route::get('/aboutus', [AboutUsFrontendController::class, 'index']);
    Route::get('/services', [ServicesFrontendController::class, 'index']);
    Route::get('/tenagakerja', [TenagaKerjaFrontendController::class, 'index']);
    Route::get('/gallery', [GalleryFrontendController::class, 'index']);
    Route::get('testimonials', [TestimonialsFrontendController::class, 'index']);
    Route::get('/sejarah', [SejarahFrontendController::class, 'index']);
    Route::get('/partners', [PartnersFrontendController::class, 'index']);
    Route::get('/contactus', [ContactusFrontendController::class, 'index']);
    Route::get('/mediasocial', [MediaSocialFrontendController::class, 'index']);
});
