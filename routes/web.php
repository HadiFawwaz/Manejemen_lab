<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


Route::get('/', [WelcomeController::class, 'index'])->name('welcome');


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::resource('barang', BarangController::class);

Route::resource('transaksi', TransaksiController::class)->only(['index', 'create', 'store']);

// Custom routes untuk Accept / Decline
Route::patch('transaksi/{transaksi}/accept', [TransaksiController::class, 'accept'])->name('transaksi.accept');
Route::patch('transaksi/{transaksi}/decline', [TransaksiController::class, 'decline'])->name('transaksi.decline');




// Profile (bawaan Laravel Breeze/Fortify)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route auth bawaan Laravel Breeze/Fortify
require __DIR__ . '/auth.php';
