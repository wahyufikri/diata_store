<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


class DashboardController extends Controller
{
    public function index()
{
    $user = auth()->user();
    $detail = $user->detailUser;
    $today = now()->toDateString();

    if (
        $detail->role === 'kasir' &&
        $detail->last_modal_date !== $today
    ) {
        return view('content.pengelolaan_modal.kasir_create');
    }

    return view('dashboard');
}

}
