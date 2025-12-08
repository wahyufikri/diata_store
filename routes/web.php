<?php

use App\Http\Controllers\PengembanganUsahaController;
use App\Http\Controllers\TamuSalesController;
use App\Models\TamuSales;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::resource('tamu_sales', TamuSalesController::class);
Route::resource('pengembangan_usaha', PengembanganUsahaController::class);
