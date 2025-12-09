<?php

use App\Http\Controllers\PengelolaanModalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::resource('pengelolaan_modal', PengelolaanModalController::class);
