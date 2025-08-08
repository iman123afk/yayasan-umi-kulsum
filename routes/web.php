<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KontakController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\HomepageSettingController;



// Frontend Routes
Route::controller(UserController::class)->group(function () {
    Route::get('/', 'beranda')->name('beranda');
    Route::get('/kontak', 'kontak')->name('kontak');
    Route::get('/berita', 'berita')->name('berita');
    Route::get('/berita/{slug}', 'detailBerita')->name('berita.show');
    Route::get('/galeri', 'galeri')->name('galeri');
    Route::get('/profile', 'profile')->name('profile');
    Route::get('/donasi', 'donasi')->name('donasi');
    Route::get('/struktur', 'struktur')->name('struktur');
    Route::get('/program', 'program')->name('program');
});

// Authentication Routes
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User Management Resource Route
    Route::resource('usermanagement', UserManagementController::class);

    // Galeri Admin Routes
    Route::controller(AdminGaleriController::class)->group(function () {
        Route::get('/galeri', 'index')->name('galeri.index');
        Route::get('/galeri/create', 'create')->name('galeri.create');
        Route::post('/galeri', 'store')->name('galeri.store');
        Route::get('/galeri/{id}/edit', 'edit')->name('galeri.edit');
        Route::put('/galeri/{id}', 'update')->name('galeri.update');
        Route::delete('/galeri/{id}', 'destroy')->name('galeri.destroy');
    });

    // Admin Berita Routes
    Route::controller(BeritaController::class)->group(function () {
        Route::get('/berita', 'index')->name('berita.index');
        Route::get('/berita/create', 'create')->name('berita.create');
        Route::post('/berita', 'store')->name('berita.store');
        Route::get('/berita/{slug}', 'show')->name('berita.show');
        Route::get('/berita/{slug}/edit', 'edit')->name('berita.edit');
        Route::put('/berita/{slug}', 'update')->name('berita.update');
        Route::delete('/berita/{slug}', 'destroy')->name('berita.destroy');
    });

    //Admin Kontak
    Route::get('/kontak', [\App\Http\Controllers\Admin\KontakController::class, 'index'])->name('kontak.index');
    Route::get('/kontak/edit', [\App\Http\Controllers\Admin\KontakController::class, 'edit'])->name('kontak.edit');
    Route::post('/kontak/update', [\App\Http\Controllers\Admin\KontakController::class, 'update'])->name('kontak.update');

    //Admin Profile
    Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');

    // Homepage Settings Routes
    Route::get('/homepage-settings', [App\Http\Controllers\Admin\HomepageSettingController::class, 'index'])->name('homepage.index');
    Route::get('/homepage-settings/edit', [App\Http\Controllers\Admin\HomepageSettingController::class, 'edit'])->name('homepage.edit');
    Route::put('/homepage-settings', [App\Http\Controllers\Admin\HomepageSettingController::class, 'update'])->name('homepage.update');


    // TinyMCE Image Upload Route
    Route::post('/upload/tinymce', [UploadController::class, 'uploadImage'])->name('tinymce.upload');
});

// Route debug galeri
Route::get('/debug/galeri', function () {
    return \App\Models\Galeri::all(['id','title','image_path'])->map(function($item) {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'image_path' => $item->image_path,
            'image_url' => $item->image_url,
        ];
    });
});

