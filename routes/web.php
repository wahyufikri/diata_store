<?php

use App\Http\Controllers\PengembanganUsahaController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TamuSalesController;
use App\Models\TamuSales;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::resource('tamu_sales', TamuSalesController::class);

Route::get('/tamu-sales-form', [TamuSalesController::class, 'showForm'])
    ->name('tamu_sales.form'); 

Route::post('/tamu-sales-form', [TamuSalesController::class, 'submitForm'])
    ->name('tamu_sales.form.submit');

Route::resource('pengembangan_usaha', PengembanganUsahaController::class);

Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
Route::post('/setting', [SettingController::class, 'store'])->name('setting.store');