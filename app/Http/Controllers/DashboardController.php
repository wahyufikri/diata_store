<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Stok;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $detail = $user->detailUser;
        $today = Carbon::today();
        $role = $user->detailUser->role ?? 'user';


        if ($detail->role === 'kasir' && $detail->last_modal_date !== $today->toDateString()) {
            return view('content.pengelolaan_modal.kasir_create');
        }
        $dashboardTitle = match ($role) {
    'admin' => 'Dashboard Admin',
    'kasir' => 'Dashboard Kasir',
    default => 'Dashboard',
};
        $totalPenjualanHariIni = Penjualan::whereDate('tanggal', $today)
            ->sum('total_pembayaran');

        $totalTransaksiHariIni = Penjualan::whereDate('tanggal', $today)
            ->count();

        $totalProdukTerjual = Penjualan::whereDate('tanggal', $today)
            ->with('detailPenjualan')
            ->get()
            ->sum(function ($penjualan) {
                return $penjualan->detailPenjualan->sum('qty');
            });

        $totalProfitHariIni = Penjualan::whereDate('tanggal', $today)
            ->sum(DB::raw('total_kotor - total_diskon'));



        $produkTerlaris = DetailPenjualan::whereHas('barang')
    ->select('id_barang', DB::raw('SUM(qty) as total_terjual'))
    ->whereHas('penjualan', function ($q) {
        $q->whereMonth('tanggal', now()->month)
          ->whereYear('tanggal', now()->year);
    })
    ->with('barang:id_barang,nama_barang')
    ->groupBy('id_barang')
    ->orderByDesc('total_terjual')
    ->limit(5)
    ->get();




        $penjualanHarian = Penjualan::select(
            DB::raw('DATE(tanggal) as tanggal'),
            DB::raw('SUM(total_pembayaran) as total')
        )
            ->whereBetween('tanggal', [now()->subDays(6), now()])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();



        $transaksiHarian = Penjualan::select(
            DB::raw('DATE(tanggal) as tanggal'),
            DB::raw('COUNT(*) as jumlah')
        )
            ->whereBetween('tanggal', [now()->subDays(6), now()])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();



        $profitBulanan = Penjualan::select(
            DB::raw('MONTH(tanggal) as bulan'),
            DB::raw('SUM(total_kotor - total_diskon) as profit')
        )
            ->whereYear('tanggal', now()->year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();




        $stokMenipis = Stok::whereHas('barang.kategoriPenjualan', function ($q) {
        $q->whereColumn(
            'stok.jumlah_stok',
            '<',
            'kategori_penjualans.minimum_stok'
        );
    })
    ->with([
        'barang:id_barang,nama_barang,id_kategori_penjualan',
        'barang.kategoriPenjualan:id_ktg_penjualan,minimum_stok'
    ])
    ->orderBy('jumlah_stok', 'asc')
    ->get();




        return view('dashboard', compact(
            'dashboardTitle',
            'totalPenjualanHariIni',
            'totalTransaksiHariIni',
            'totalProdukTerjual',
            'totalProfitHariIni',
            'produkTerlaris',
            'penjualanHarian',
            'transaksiHarian',
            'profitBulanan',
            'stokMenipis'
        ));
    }
    
}
