<?php

use App\Http\Controllers\Select2Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
Route::middleware('auth:sanctum')->prefix('select2')->name('api.select2.')->group(function () {
    Route::get('barang-kode', [Select2Controller::class, 'byKode'])->name('barang.kode');
    Route::get('barang-nama', [Select2Controller::class, 'byNama'])->name('barang.nama');
    Route::get('member', [Select2Controller::class, 'member'])->name('member');
    Route::get('pembayaran', [Select2Controller::class, 'pembayaran'])->name('pembayaran');
    Route::get('barang-barcode', [Select2Controller::class, 'byBarcode'])->name('barang.barcode');
});