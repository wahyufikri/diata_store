<?php

use App\Http\Controllers\KategoriBarangController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});
Route::get('/form',function () {
    return view('input-form');
});

Route::resource('kategori-barang',KategoriBarangController::class);
