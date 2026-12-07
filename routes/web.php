<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\KatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AdminPesananController;
use App\Http\Controllers\AdminPengirimanController;
use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\AdminPaketBundlingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\AdminManagerController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TrackingController;


/*
|--------------------------------------------------------------------------
| Halaman Publik
| Katalog, Keranjang, Checkout, Lacak Pesanan
|--------------------------------------------------------------------------
*/

Route::get('/', [KatalogController::class, 'index'])
    ->name('katalog');

Route::get('/keranjang', [CartController::class, 'index'])
    ->name('keranjang');

Route::post('/keranjang/tambah/{id}', [CartController::class, 'tambah'])
    ->name('keranjang.tambah');

Route::post('/keranjang/update/{id}', [CartController::class, 'update'])
    ->name('keranjang.update');

Route::post('/keranjang/hapus/{id}', [CartController::class, 'hapus'])
    ->name('keranjang.hapus');

Route::get('/checkout', [PesananController::class, 'checkout'])
    ->name('checkout');

Route::post('/checkout/proses', [PesananController::class, 'prosesCheckout'])
    ->name('checkout.proses');

Route::get('/checkout/sukses/{id}', [PesananController::class, 'sukses'])
    ->name('checkout.sukses');

Route::get('/checkout/bayar-selesai/{id}', [PesananController::class, 'bayarSelesai'])
    ->name('checkout.bayar_selesai');

Route::get('/lacak-pesanan', [TrackingController::class, 'index'])
    ->name('lacak.pesanan');

Route::post('/lacak-pesanan/sync/{id}', [TrackingController::class, 'sync'])
    ->name('lacak.sync');