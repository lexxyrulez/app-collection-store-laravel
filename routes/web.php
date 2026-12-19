<?php

use App\Http\Controllers\Admin\AppController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PreferenceController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Public store (no login)
Route::middleware('store.locale')->group(function () {
    Route::get('/', [StoreController::class, 'index'])->name('store.index');
    Route::get('/apps/{app}', [StoreController::class, 'show'])->name('apps.show');
    Route::match(['get', 'post'], '/apps/{app}/install', [StoreController::class, 'install'])->name('apps.install')->middleware('throttle:30,1');
    Route::post('/apps/{app}/reviews', [StoreController::class, 'review'])->name('apps.review')->middleware('throttle:10,1');
    Route::put('/preferences', [PreferenceController::class, 'update'])->name('preferences.update');
});

// Super admin (there is no public sign-up; create the admin with: php artisan store:admin)
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('guest');
// TEMPORARY: first-admin sign-up. Works only while no admin exists. Remove after the first admin is created.
Route::get('/admin/register', [AuthController::class, 'showRegister'])->name('admin.register')->middleware('guest');
Route::post('/admin/register', [AuthController::class, 'register'])->middleware(['guest', 'throttle:5,1']);
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.apps.index'));
    Route::resource('apps', AppController::class)->except('show');
    Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('reviews/{review}/toggle', [ReviewController::class, 'toggle'])->name('reviews.toggle');
    Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});
