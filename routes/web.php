<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\Admin\AdminCandidateController;
use App\Http\Controllers\Admin\ForumCategoryController;
use App\Http\Controllers\Admin\ForumThreadController;

// =========================
// Public Routes (Accessible to everyone)
// =========================
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/candidates', [CandidateController::class, 'index'])->name('candidates.index');
Route::get('/candidates/{candidate}', [CandidateController::class, 'show'])->name('candidates.show');
Route::get('/compare', [CandidateController::class, 'compare'])->name('candidates.compare');

// =========================
// Welcome Page
// =========================
Route::view('/welcome', 'welcome')->name('welcome');

// =========================
// Forum Routes
// =========================
Route::prefix('forum')->name('forum.')->group(function () {
    Route::get('/', [ForumController::class, 'index'])->name('index');
    Route::get('/category/{category:slug}', [ForumController::class, 'category'])->name('category');
    Route::get('/thread/{thread:slug}', [ForumController::class, 'show'])->name('thread');

    Route::middleware('auth')->group(function () {
        Route::get('/category/{category:slug}/create', [ForumController::class, 'create'])->name('create');
        Route::post('/category/{category:slug}/store', [ForumController::class, 'store'])->name('store');
        Route::post('/thread/{thread:slug}/reply', [ForumController::class, 'reply'])->name('reply');
    });
});

// =========================
// Authenticated User Dashboard
// Redirects based on role
// =========================
Route::middleware('auth')->get('/dashboard', function () {
    if (auth()->user()->is_admin) {
        return redirect()->route('admin.dashboard');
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
        // Dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');
        
        // Candidates Management
        Route::resource('candidates', AdminCandidateController::class);
        
        // Forum Categories Management
        Route::resource('forum-categories', ForumCategoryController::class);
        
        // Forum Threads Management
        Route::get('/forum-threads', [ForumThreadController::class, 'index'])->name('forum-threads');
        Route::post('/forum-threads/{thread}/toggle-pin', [ForumThreadController::class, 'togglePin'])->name('forum-threads.toggle-pin');
        Route::post('/forum-threads/{thread}/toggle-lock', [ForumThreadController::class, 'toggleLock'])->name('forum-threads.toggle-lock');
        Route::delete('/forum-threads/{thread}', [ForumThreadController::class, 'destroy'])->name('forum-threads.destroy');
    });

// =========================
// Authentication Routes (From Breeze / Jetstream / Fortify)
// =========================
require __DIR__ . '/auth.php';
