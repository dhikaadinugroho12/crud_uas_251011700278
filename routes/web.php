<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LapanganController;
use App\Models\Lapangan;

// Halaman Home
Route::get('/', function () {
    $lapangans = Lapangan::latest()->get();

    return view('home', compact('lapangans'));
});

// Halaman About
Route::get('/about', function () {
    return view('about');
});

// Halaman Data Lapangan
Route::get('/data-lapangan', function () {
    $lapangans = Lapangan::latest()->get();

    return view('lapangan', compact('lapangans'));
});

// Halaman Contact
Route::get('/contact', function () {
    return view('contact');
});

// Login
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Halaman Admin
Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::get('/admin/lapangan/pdf', [LapanganController::class, 'exportPdf'])
        ->name('admin.lapangan.pdf');

    Route::resource('/admin/lapangan', LapanganController::class)
        ->except(['show'])
        ->names('admin.lapangan');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
