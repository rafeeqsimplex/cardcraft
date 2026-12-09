<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home']);
Route::get('/_setup/{token}', [\App\Http\Controllers\SetupController::class, 'run']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::post('/track', [PublicController::class, 'track'])->middleware('throttle:120,1');
Route::get('/vcard/{slug}', [PublicController::class, 'vcard']);

Route::middleware(['auth', 'active'])->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'overview']);
    Route::get('/edit-card', [DashboardController::class, 'editCard']);
    Route::post('/edit-card', [DashboardController::class, 'saveCard']);
    Route::get('/gallery', [DashboardController::class, 'gallery']);
    Route::post('/gallery', [DashboardController::class, 'galleryAction']);
    Route::get('/videos', [DashboardController::class, 'videos']);
    Route::post('/videos', [DashboardController::class, 'videosAction']);
    Route::get('/services', [DashboardController::class, 'services']);
    Route::post('/services', [DashboardController::class, 'servicesAction']);
    Route::get('/enquiries', [DashboardController::class, 'enquiries']);
    Route::post('/enquiries', [DashboardController::class, 'enquiriesAction']);
    Route::get('/settings', [DashboardController::class, 'settings']);
    Route::post('/settings', [DashboardController::class, 'settingsAction']);
});

Route::middleware(['auth', 'active', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'overview']);
    Route::get('/users', [AdminController::class, 'users']);
    Route::post('/users', [AdminController::class, 'usersAction']);
    Route::get('/cards', [AdminController::class, 'cards']);
    Route::post('/cards', [AdminController::class, 'cardsAction']);
    Route::get('/logins', [AdminController::class, 'logins']);
});

// Public card pages (must stay last: catches /{slug})
Route::get('/{slug}', [PublicController::class, 'show'])->where('slug', '[A-Za-z0-9_-]+');
Route::post('/{slug}', [PublicController::class, 'enquiry'])->where('slug', '[A-Za-z0-9_-]+')->middleware('throttle:20,1');
