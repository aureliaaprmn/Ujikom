<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\GaleryController;
use App\Http\Controllers\SchoolProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InformationController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\GaleryController as AdminGaleryController;
use App\Http\Controllers\Admin\FotoController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
Route::get('/galeries', [GaleryController::class, 'index'])->name('galeries.index');
Route::get('/galeries/{galery}', [GaleryController::class, 'show'])->name('galeries.show');
Route::post('/galeries/{galery}/like', [GaleryController::class, 'toggleLike'])->name('galeries.like');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Information Routes
Route::get('/fasilitas', [InformationController::class, 'fasilitas'])->name('information.fasilitas');
Route::get('/prestasi', [InformationController::class, 'prestasi'])->name('information.prestasi');
Route::get('/ekstrakurikuler', [InformationController::class, 'ekstrakurikuler'])->name('information.ekstrakurikuler');

// Admin Auth Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Login Routes
    Route::middleware('guest:web')->group(function () {
        Route::get('/login', [\App\Http\Controllers\Admin\AuthController::class, 'showLoginForm'])
            ->name('login');

        Route::post('/login', [\App\Http\Controllers\Admin\AuthController::class, 'login'])
            ->name('login.submit');
    });

    // Logout Route
    Route::post('/logout', [\App\Http\Controllers\Admin\AuthController::class, 'logout'])
        ->name('logout');

    // Protected Admin Routes
    Route::middleware(['auth:web', 'is_admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('posts', AdminPostController::class);
        Route::resource('galeries', AdminGaleryController::class);
        Route::resource('kategoris', KategoriController::class);

        Route::post('fotos', [FotoController::class, 'store'])->name('fotos.store');
        Route::delete('fotos/{foto}', [FotoController::class, 'destroy'])->name('fotos.destroy');

        Route::resource('users', UserController::class);
    });
});

// Breeze Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
