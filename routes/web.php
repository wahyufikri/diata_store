<?php

use App\Http\Controllers\DataMemberController;
use App\Http\Controllers\KategoriPenjualanController;
use App\Http\Controllers\SuplierController;
use App\Models\KategoriPenjualan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::resource('kategori-penjualan', KategoriPenjualanController::class);

Route::resource('supplier', SuplierController::class);


Route::get('data-member/export', [DataMemberController::class, 'export'])
    ->name('data-member.export');


Route::resource('data-member', DataMemberController::class)->except(['show']);

 