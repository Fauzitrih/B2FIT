<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminExerciseController;
use App\Http\Controllers\AdminKnowledgeController;
use App\Http\Controllers\AdminRatingController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConsultationController::class, 'index'])->name('home');
Route::get('/konsultasi', [ConsultationController::class, 'create'])->name('consultations.create');
Route::post('/konsultasi', [ConsultationController::class, 'store'])->middleware('throttle:20,1')->name('consultations.store');
Route::get('/hasil/{id}', [ConsultationController::class, 'show'])->name('consultations.show');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/riwayat', [ConsultationController::class, 'history'])->name('consultations.history');
Route::get('/metode', [ConsultationController::class, 'method'])->name('consultations.method');
Route::delete('/riwayat', [ConsultationController::class, 'clearHistory'])->name('consultations.clear-history');

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AccountController::class, 'loginForm'])->name('login');
    Route::post('/masuk', [AccountController::class, 'login'])->middleware('throttle:10,1,login');
    Route::get('/daftar', [AccountController::class, 'registerForm'])->name('register');
    Route::post('/daftar', [AccountController::class, 'register'])->middleware('throttle:5,1,register');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/keluar', [AccountController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::put('/katalog/{exercise}/rating', [CatalogController::class, 'rate'])
        ->middleware(['can:rate-exercises', 'throttle:60,1,ratings'])
        ->name('catalog.ratings.update');

    Route::prefix('admin')->name('admin.')->middleware('can:view-admin')->group(function (): void {
        Route::get('/', [DashboardController::class, 'admin'])->name('dashboard');
        Route::get('/basis-pengetahuan', [AdminKnowledgeController::class, 'index'])->name('knowledge.index');
        Route::get('/latihan/tambah', [AdminExerciseController::class, 'create'])->name('exercises.create');
        Route::post('/latihan', [AdminExerciseController::class, 'store'])->name('exercises.store');
        Route::get('/latihan/{exercise}/edit', [AdminExerciseController::class, 'edit'])->name('exercises.edit');
        Route::put('/latihan/{exercise}', [AdminExerciseController::class, 'update'])->name('exercises.update');
        Route::get('/latihan/{exercise}/rating', [AdminRatingController::class, 'index'])->name('ratings.index');
        Route::put('/latihan/{exercise}/rating/{rating}', [AdminRatingController::class, 'update'])
            ->whereNumber('rating')
            ->name('ratings.update');
        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/pengguna/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/pengguna/{user}', [AdminUserController::class, 'update'])->name('users.update');
    });
});
