<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController;

Route::get('/', function () {
    return view('welcome');
});
// PRODUK
Route::get('/produk', [ProdukController::class, 'index']);

Route::get('/produk/create', [ProdukController::class, 'create']);

Route::post('/produk/create', [ProdukController::class, 'store']);

Route::get('/produk/{produk}/edit',
    [ProdukController::class, 'edit'])
    ->name('produk.edit');

Route::put('/produk/{produk}',
    [ProdukController::class, 'update'])
    ->name('produk.update');

Route::delete('/produk/{produk}',
    [ProdukController::class, 'destroy'])
    ->name('produk.destroy');
// PELANGGAN

Route::get('/pelanggan', [PelangganController::class, 'index']);

Route::get('/pelanggan/create', [PelangganController::class, 'create']);

Route::post('/pelanggan/create', [PelangganController::class, 'store']);

Route::get('/pelanggan/{pelanggan}/edit',
    [PelangganController::class, 'edit'])
    ->name('pelanggan.edit');

Route::put('/pelanggan/{pelanggan}',
    [PelangganController::class, 'update'])
    ->name('pelanggan.update');

Route::delete('/pelanggan/{pelanggan}',
    [PelangganController::class, 'destroy'])
    ->name('pelanggan.destroy');