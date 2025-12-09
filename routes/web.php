<?php

use App\Http\Controllers\PengembanganUsahaController;
use App\Http\Controllers\TamuSalesController;
use App\Models\TamuSales;
use App\Http\Controllers\KategoriPenjualanController;
use App\Http\Controllers\SuplierController;
use App\Models\KategoriPenjualan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});
Route::resource('tamu_sales', TamuSalesController::class);
Route::resource('pengembangan_usaha', PengembanganUsahaController::class);
=======
Route::resource('kategori-penjualan', KategoriPenjualanController::class);

Route::resource('supplier', SuplierController::class);
