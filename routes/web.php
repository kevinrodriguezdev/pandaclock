<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TimeEntryController;
use Illuminate\Support\Facades\Route;

// ── Auth (Guest) ───────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class , 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class , 'login']);
});

// ── Authenticated Routes ───────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class , 'logout'])->name('logout');

    // Dashboard / Home
    Route::get('/', [DashboardController::class , 'index'])->name('home');

    // Time Entries
    Route::post('/check-in', [TimeEntryController::class , 'checkIn'])->name('check-in');
    Route::post('/check-out', [TimeEntryController::class , 'checkOut'])->name('check-out');
    Route::get('/daily-summary', [TimeEntryController::class , 'dailySummary'])->name('daily-summary');

    // Profile
    Route::get('/profile', [ProfileController::class , 'show'])->name('profile');
});