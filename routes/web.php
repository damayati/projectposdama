<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CetakController;
use App\Http\Controllers\LaporanController; // Sudah ditambahkan

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- BAGIAN LOGIN (Bisa diakses tanpa login) ---
Route::get('/login', [LoginController::class, 'loginView'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);

// --- BAGIAN PROTECTED (Wajib Login / Middleware Auth) ---
Route::middleware('auth')->group(function () {
    
    // Halaman Dashboard
    Route::get('/', function () {
        return view('dashboard', ["title" => "Dashboard"]);
    });

    // Route untuk Logout
    Route::post('/logout', [LoginController::class, 'logout']);

    // Route Resource untuk fitur master data
    Route::resource('kategori', CategoryController::class)->except('show', 'destroy', 'create');
    Route::resource('pelanggan', CustomerController::class);
    Route::resource('produk', ProductController::class); 
    Route::resource('pengguna', UserController::class)->except('destroy', 'create', 'show', 'update', 'edit');

    // --- TAMBAHAN DARI MODUL ---

    // Route untuk Halaman Penjualan
    Route::get('penjualan', function () {
        return view('penjualan.index', ["title" => "Penjualan"]);
    })->name('penjualan');

    // Route untuk Halaman Order
    Route::get('order', function () {
        return view('penjualan.orders', ["title" => "Order"]);
    });

    // Route untuk Cetak Struk
    Route::get('cetakReceipt', [CetakController::class, 'receipt'])->name('cetakReceipt');

    // --- FITUR LAPORAN ---
    Route::get('laporan-produk', [LaporanController::class, 'produk'])->name('laporan.produk');
    Route::get('laporan-harian', [LaporanController::class, 'harian'])->name('laporan.harian');
    Route::get('laporan-bulanan', [LaporanController::class, 'bulanan'])->name('laporan.bulanan');
    Route::get('laporan-tahunan', [LaporanController::class, 'tahunan'])->name('laporan.tahunan');
});