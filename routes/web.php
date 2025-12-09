<?php

use App\Http\Controllers\DetailUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::resource('detail_users', DetailUserController::class);

// Route::view('/detail_users', 'view.user_details.index')->name('detail_users.index');

Route::view('/templates', 'template')->name('detail_users.template');
