<?php

namespace App\Http\Controllers;

use App\Models\KasKeluar;
use App\Models\KasMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BukuKasController extends Controller
{
    public function index()
    {
        $masuk = KasMasuk::select(
            'id',
            'tanggal',
            'keterangan',
            'jumlah_penerimaan as pemasukan',
            DB::raw('0 as pengeluaran'),
            DB::raw("'masuk' as tipe")
        )->get();

        $keluar = KasKeluar::select(
            'id',
            'tanggal',
            'keterangan',
            DB::raw('0 as pemasukan'),
            'jumlah_pengeluaran as pengeluaran',
            DB::raw("'keluar' as tipe")
        )->get();

        $data = $masuk->concat($keluar)->sortBy('tanggal')->values();

        $saldo = 0;
        foreach ($data as $item) {
            $saldo += $item->pemasukan;
            $saldo -= $item->pengeluaran;
            $item->saldo = $saldo;
        }

        return view('content.buku_kas.index', compact('data', 'saldo'));
    }
}
