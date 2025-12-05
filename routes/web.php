<?php

use App\Http\Controllers\KategoriPenjualanController;
use App\Models\KategoriPenjualan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('kategori-penjualan', KategoriPenjualanController::class);
