<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\KategoriPenjualanController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\StokController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');
Route::get('/form',function () {
    return view('input-form');
});
Route::get('/table', function () {
    return view('table');
});

Route::get('/button', function () {
    return view('button');
});

Route::resource('kategori-barang',KategoriBarangController::class);

Route::resource('kategori-penjualan', KategoriPenjualanController::class);

Route::resource('satuan', SatuanController::class);

// Barang Routes
Route::get('barang/kategori-barang', [BarangController::class, 'kategoriBarangSelect2'])
    ->name('barang.kategori-barang');

Route::get('barang/kategori-penjualan', [BarangController::class, 'kategoriPenjualanSelect2'])
    ->name('barang.kategori-penjualan');

Route::get('barang/satuan', [BarangController::class, 'satuanSelect2'])
    ->name('barang.satuan');
Route::get('barang/export-excel', [BarangController::class, 'exportExcel'])
    ->name('barang.export-excel');
Route::resource('barang',BarangController::class);
// End of Barang Routes

// Stok routes
Route::resource('stok',StokController::class)->except(['create','store','show','edit','update','destroy']);
// End of Stok routes