<?php

use App\Http\Controllers\ConsultationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConsultationController::class, 'index'])->name('home');
Route::get('/konsultasi', [ConsultationController::class, 'create'])->name('consultations.create');
Route::post('/konsultasi', [ConsultationController::class, 'store'])->middleware('throttle:20,1')->name('consultations.store');
Route::get('/hasil/{id}', [ConsultationController::class, 'show'])->name('consultations.show');
Route::get('/katalog', [ConsultationController::class, 'catalog'])->name('catalog');
Route::get('/riwayat', [ConsultationController::class, 'history'])->name('consultations.history');
Route::delete('/riwayat', [ConsultationController::class, 'clearHistory'])->name('consultations.clear-history');
