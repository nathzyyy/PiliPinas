<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\Admin\AdminCandidateController;

// =========================
// Public Routes (Accessible to everyone)
// =========================
Route::get('/', [CandidateController::class, 'index'])->name('home');
Route::get('/candidates', [CandidateController::class, 'index'])->name('candidates.index');
Route::get('/candidates/{candidate}', [CandidateController::class, 'show'])->name('candidates.show');
Route::get('/compare', [CandidateController::class, 'compare'])->name('candidates.compare');

// =========================
// Authenticated User Dashboard
// Redirects based on role
// =========================
Route::middleware('auth')->get('/dashboard', function () {
    if (auth()->user()->is_admin) {
        return redirect()->route('admin.candidates.index');
    }

    return redirect()->route('candidates.index');
})->name('dashboard');

// =========================
// Admin Routes (Only for Admin Users)
// =========================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('candidates', AdminCandidateController::class);
    });

// =========================
// Authentication Routes (From Breeze / Jetstream / Fortify)
// =========================
require __DIR__ . '/auth.php';
