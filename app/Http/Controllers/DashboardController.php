<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DataMember;
use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Stok;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user   = auth()->user();
        $detail = $user->detailUser;
        $today  = Carbon::today();
        $role   = $detail->role ?? 'user';

        // ================== CEK MODAL KASIR ==================
        if ($role === 'kasir' && $detail->last_modal_date !== $today->toDateString()) {
            return view('content.pengelolaan_modal.kasir_create');
        }

        // ================== DASHBOARD TITLE ==================
        $dashboardTitle = match ($role) {
            'admin' => 'Dashboard Admin',
            'kasir' => 'Dashboard Kasir',
            default => 'Dashboard',
        };

        // ================== RANGE FILTER ==================
        $range = $request->get('range', 'week'); // today | week | month

        if ($range === 'today') {
            $start = $today->copy()->startOfDay();
            $end   = $today->copy()->endOfDay();
        } elseif ($range === 'month') {
            $start = $today->copy()->startOfMonth();
            $end   = $today->copy()->endOfMonth();
        } else { // week (default)
            $start = $today->copy()->startOfWeek();
            $end   = $today->copy()->endOfWeek();
        }

        // ================== SUMMARY CARDS ==================

        $totalPenjualanHariIni = Penjualan::whereBetween('tanggal', [$start, $end])
            ->sum('total_pembayaran');

        $totalTransaksiHariIni = Penjualan::whereBetween('tanggal', [$start, $end])
            ->count();

        $totalProdukTerjual = Penjualan::whereBetween('tanggal', [$start, $end])
            ->with('detailPenjualan')
            ->get()
            ->sum(function ($penjualan) {
                return $penjualan->detailPenjualan->sum('qty');
            });

        $totalProfitHariIni = Penjualan::whereBetween('tanggal', [$start, $end])
            ->sum(DB::raw('total_kotor - total_diskon'));

        $avgTransaksiHariIni = $totalTransaksiHariIni > 0
            ? $totalPenjualanHariIni / $totalTransaksiHariIni
            : 0;

        $totalMember = DataMember::count();

        // ================== TOP SELLING (FILTERED) ==================
        $produkTerlaris = DetailPenjualan::whereHas('barang')
            ->select('id_barang', DB::raw('SUM(qty) as total_terjual'))
            ->whereHas('penjualan', function ($q) use ($start, $end) {
                $q->whereBetween('tanggal', [$start, $end]);
            })
            ->with('barang:id_barang,nama_barang')
            ->groupBy('id_barang')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // ================== REVENUE CHART ==================
        $penjualanHarian = Penjualan::select(
                DB::raw('DATE(tanggal) as tanggal'),
                DB::raw('SUM(total_pembayaran) as total')
            )
            ->whereBetween('tanggal', [$start, $end])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // ================== TRANSAKSI HARIAN ==================
        $transaksiHarian = Penjualan::select(
                DB::raw('DATE(tanggal) as tanggal'),
                DB::raw('COUNT(*) as jumlah')
            )
            ->whereBetween('tanggal', [$start, $end])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // ================== PROFIT BULANAN (TETAP TAHUN INI) ==================
        $profitBulanan = Penjualan::select(
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('SUM(total_kotor - total_diskon) as profit')
            )
            ->whereYear('tanggal', now()->year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // ================== TRANSAKSI TERAKHIR ==================
        $transaksiTerakhir = Penjualan::orderBy('tanggal', 'desc')
            ->limit(5)
            ->get();

        // ================== LOW STOCK ==================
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

        // ================== RETURN VIEW ==================
        return view('dashboard', compact(
            'dashboardTitle',
            'range',
            'totalPenjualanHariIni',
            'totalTransaksiHariIni',
            'totalProdukTerjual',
            'totalProfitHariIni',
            'produkTerlaris',
            'penjualanHarian',
            'transaksiHarian',
            'profitBulanan',
            'stokMenipis',
            'transaksiTerakhir',
            'totalMember',
            'avgTransaksiHariIni'
        ));
    }
    
}
