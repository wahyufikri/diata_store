<?php

use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\KategoriPenjualanController;
use App\Http\Controllers\SatuanController;
use App\Models\KategoriPenjualan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});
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
