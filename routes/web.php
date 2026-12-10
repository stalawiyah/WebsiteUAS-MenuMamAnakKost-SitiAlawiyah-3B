<?php

use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PembayaranController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/checkout', [CheckoutController::class, 'proses'])
    ->name('checkout.proses');
    Route::get('/pembayaran/{id}', [PembayaranController::class, 'show'])
    ->name('pembayaran.show');
    Route::post('/pembayaran/{id}/unggah-bukti', [PembayaranController::class, 'unggahBukti'])
    ->name('pembayaran.unggahBukti');
});
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('produk', ProdukController::class);
    Route::get('/transaksi', [TransaksiController::class, 'index'])
    ->name('transaksi.index');
    Route::post('/transaksi/{id}/konfirmasi', [TransaksiController::class, 'konfirmasi'])
    ->name('transaksi.konfirmasi');
});
Route::get('/keranjang', [KeranjangController::class, 'index'])
    ->name('keranjang.index');

Route::post('/keranjang/tambah/{id}', [KeranjangController::class, 'tambah'])
    ->name('keranjang.tambah');
    Route::delete('/keranjang/hapus/{id}', [KeranjangController::class, 'hapus'])
    ->name('keranjang.hapus');
    Route::put('/keranjang/update/{id}', [KeranjangController::class, 'update'])
    ->name('keranjang.update');
    Route::get('/katalog', [KatalogController::class, 'index'])
    ->name('katalog.index');
require __DIR__.'/auth.php';
