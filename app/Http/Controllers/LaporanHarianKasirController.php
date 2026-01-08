<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class LaporanHarianKasirController extends Controller
{
    public function index()
    {
        return view('content.laporan_harian_kasir.index');
    }

    public function store()
    {
        $query = Penjualan::with([

        ]);
    }
}
