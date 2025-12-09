<?php

use App\Http\Controllers\PermintaanKonsumenController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});


Route::resource('permintaan_konsumens', PermintaanKonsumenController::class);
