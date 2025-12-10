<?php

use App\Http\Controllers\BiayaLainnyaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::resource('biaya-lainnya', BiayaLainnyaController::class);
