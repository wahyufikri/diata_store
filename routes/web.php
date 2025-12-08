<?php

use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return view('dashboard');
    });

    Route::get('/form', function () {
        return view('input-form');
    });

    Route::resource('kategori-barang', KategoriBarangController::class);

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// Route Login bebas auth
Route::get('/login', [LoginController::class,'login'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
