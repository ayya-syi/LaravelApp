<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\CategoryController;

// Halaman Beranda Publik (Soal 4)
Route::get('/', [HomeController::class, 'index'])->name('welcome');

// Halaman Detail Event & Checkout
Route::get('/event-detail', [EventController::class, 'show'])->name('event-detail');
Route::get('/checkout', [EventController::class, 'checkout'])->name('checkout');

// Halaman Ticket
Route::get('/ticket', function () {
    return view('ticket');
})->name('ticket');

// Logout
Route::post('/logout', function () {
    return redirect('/');
})->name('logout');

// Panel Admin
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
    // Dashboard Admin
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Event
    Route::resource('events', AdminEventController::class)->except(['show']);
    
    // CRUD Kategori (Soal 1)
    Route::resource('categories', CategoryController::class)->except(['show']);
    
    // CRUD Partner (Soal 2)
    Route::resource('partners', PartnerController::class)->except(['show']);
    
    // Laporan Transaksi
    Route::get('/transactions', [AdminEventController::class, 'transactions'])->name('transactions.index');
});