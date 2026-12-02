<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\AdminPostController;
use App\Http\Controllers\AdminRegistrationController;
use App\Http\Controllers\AdminSchoolSettingsController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/profil', [PublicPageController::class, 'profile'])->name('profile');
Route::get('/galeri', [PublicPageController::class, 'gallery'])->name('gallery');
Route::get('/berita', [PublicPageController::class, 'news'])->name('news.index');
Route::get('/berita/{post:slug}', [PublicPageController::class, 'showPost'])->name('news.show');
Route::get('/info-spmb', [PublicPageController::class, 'spmb'])->name('spmb');
Route::get('/pendaftaran', [RegistrationController::class, 'create'])->name('registrations.create');
Route::post('/pendaftaran', [RegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('registrations.store');
Route::post('/api/pendaftaran', [RegistrationController::class, 'storeApi'])
    ->middleware('throttle:10,1')
    ->name('registrations.api.store');

Route::prefix('admin')->name('admin.')->middleware('guest')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('home');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pendaftaran', [AdminRegistrationController::class, 'index'])
        ->name('registrations.index');
    Route::get('/berita', [AdminPostController::class, 'index'])->name('posts.index');
    Route::get('/berita/buat', [AdminPostController::class, 'create'])->name('posts.create');
    Route::post('/berita', [AdminPostController::class, 'store'])->name('posts.store');
    Route::get('/berita/{post}/edit', [AdminPostController::class, 'edit'])->name('posts.edit');
    Route::put('/berita/{post}', [AdminPostController::class, 'update'])->name('posts.update');
    Route::delete('/berita/{post}', [AdminPostController::class, 'destroy'])->name('posts.destroy');
    Route::get('/galeri', [AdminGalleryController::class, 'index'])->name('gallery.index');
    Route::post('/galeri', [AdminGalleryController::class, 'store'])->name('gallery.store');
    Route::delete('/galeri/{gallery}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');
    Route::get('/pengaturan-konten', [AdminSchoolSettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan-konten', [AdminSchoolSettingsController::class, 'update'])->name('settings.update');

    Route::prefix('api/pendaftaran')->name('registrations.api.')->controller(AdminRegistrationController::class)->group(function () {
        Route::get('/', 'data')->name('index');
        Route::get('/export', 'export')->name('export');
        Route::get('/{registration}', 'show')->name('show');
        Route::patch('/{registration}', 'update')->name('update');
    });

    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
});
