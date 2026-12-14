<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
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
Route::get('/data-lapangan', function (Request $request) {

    $query = Lapangan::query();

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('nama_lapangan', 'like', "%$search%")
                ->orWhere('jenis', 'like', "%$search%")
                ->orWhere('lokasi', 'like', "%$search%");
        });
    }

    $lapangans = $query->latest()->paginate(6)->withQueryString();

    return view('lapangan', compact('lapangans'));
});

// Halaman Detail Lapangan
Route::get('/data-lapangan/{lapangan}', function (Lapangan $lapangan) {
    return view('detail-lapangan', compact('lapangan'));
})->name('lapangan.detail');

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
    ->names('admin.lapangan');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
