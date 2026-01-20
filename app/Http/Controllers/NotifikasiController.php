<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class NotifikasiController extends Controller
{
    public function countLowStock()
    {
        $count = DB::table('barang as b')
            ->join('stok as s', 's.id_barang', '=', 'b.id_barang')
            ->join('kategori_penjualans as kp', 'kp.id_ktg_penjualan', '=', 'b.id_kategori_penjualan')
            ->whereNull('b.deleted_at')
            ->whereColumn('s.jumlah_stok', '<', 'kp.minimum_stok')
            ->count();

        return response()->json(['count' => $count]);
    }

    public function listLowStock()
    {
        $items = DB::table('barang as b')
            ->join('stok as s', 's.id_barang', '=', 'b.id_barang')
            ->join('kategori_penjualans as kp', 'kp.id_ktg_penjualan', '=', 'b.id_kategori_penjualan')
            ->whereNull('b.deleted_at')
            ->whereColumn('s.jumlah_stok', '<', 'kp.minimum_stok')
            ->select([
                'b.id_barang',
                'b.kode_barang',
                'b.nama_barang',
                's.jumlah_stok as stok_sekarang',
                'kp.minimum_stok',
                'kp.nama_ktg_penjualan',
            ])
            ->orderBy('s.jumlah_stok', 'asc')
            ->limit(20)
            ->get();

        return response()->json($items);
    }
}
