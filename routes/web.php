<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'));

// Google OAuth
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('accounts', AccountController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::get('/transactions/create/choice', [TransactionController::class, 'createSelection'])->name('transactions.create.choice');
    Route::get('/transactions/create/savings', [TransactionController::class, 'createSavings'])->name('transactions.create.savings');
    Route::post('/transactions/export-google-sheets', [TransactionController::class, 'exportToGoogleSheets'])->name('transactions.export.google-sheets');
    Route::resource('transactions', TransactionController::class)->except(['show']);
    
    Route::resource('wishlists', App\Http\Controllers\WishlistController::class)->except(['edit', 'update']);
    Route::post('/wishlists/{wishlist}/toggle-step', [App\Http\Controllers\WishlistController::class, 'toggleStep'])->name('wishlists.toggle-step');

    Route::patch('/accounts/{account}/toggle-lock', [AccountController::class, 'toggleLock'])->name('accounts.toggle-lock');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
