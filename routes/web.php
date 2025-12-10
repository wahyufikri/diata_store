<?php

use App\Http\Controllers\PengelolaanModalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::resource('pengelolaan_modal', PengelolaanModalController::class);

Route::get('/kasir/modal/create', [PengelolaanModalController::class, 'kasirCreate'])->name('pengelolaan_modal.kasir_create');
Route::post('/kasir/modal/store', [PengelolaanModalController::class, 'kasirStore'])->name('pengelolaan_modal.kasir_store');
