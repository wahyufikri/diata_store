<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DataMember;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Stok;
use Carbon\Carbon;
use Illuminate\Http\Request;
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

        // ================== RANGE FILTER ==================
        $range = $request->get('range', 'week');

        if ($range === 'today') {
            $start = $today->copy()->startOfDay();
            $end   = $today->copy()->endOfDay();
        } elseif ($range === 'month') {
            $start = $today->copy()->startOfMonth();
            $end   = $today->copy()->endOfMonth();
        } else {
            $start = $today->copy()->startOfWeek();
            $end   = $today->copy()->endOfWeek();
        }

        // ================== SUMMARY ==================
        $totalPenjualanHariIni = Penjualan::whereBetween('tanggal', [$start, $end])
            ->sum('total_pembayaran');

        $totalTransaksiHariIni = Penjualan::whereBetween('tanggal', [$start, $end])
            ->count();

        $totalProfitHariIni = Penjualan::whereBetween('tanggal', [$start, $end])
            ->sum(DB::raw('total_kotor - total_diskon'));

        $totalMember = DataMember::count();

        // ================== TOP SELLING ==================
        $produkTerlaris = DetailPenjualan::select(
                'id_barang',
                DB::raw('SUM(qty) as total_terjual')
            )
            ->whereHas('penjualan', function ($q) use ($start, $end) {
                $q->whereBetween('tanggal', [$start, $end]);
            })
            ->with('barang:id_barang,nama_barang')
            ->groupBy('id_barang')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // ================== REVENUE HARIAN ==================
        $penjualanHarian = Penjualan::select(
                DB::raw('DATE(tanggal) as tanggal'),
                DB::raw('SUM(total_pembayaran) as total')
            )
            ->whereBetween('tanggal', [$start, $end])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // ================== BARANG TERJUAL HARIAN ==================
        $barangTerjualHarian = DetailPenjualan::select(
                DB::raw('DATE(penjualan.tanggal) as tanggal'),
                DB::raw('SUM(detail_penjualan.qty) as total_qty')
            )
            ->join('penjualan', 'penjualan.id_penjualan', '=', 'detail_penjualan.id_dtl_penjualan')
            ->whereBetween('penjualan.tanggal', [$start, $end])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // ================== SINKRON DATA CHART ==================
        $labels = $penjualanHarian->pluck('tanggal');

        $revenueData = $penjualanHarian->pluck('total');

        $qtyData = $labels->map(function ($tgl) use ($barangTerjualHarian) {
            return $barangTerjualHarian
                ->firstWhere('tanggal', $tgl)
                ->total_qty ?? 0;
        });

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
            ->orderBy('jumlah_stok')
            ->get();

        return view('dashboard', compact(
            'range',
            'totalPenjualanHariIni',
            'totalTransaksiHariIni',
            'totalProfitHariIni',
            'totalMember',
            'produkTerlaris',
            'stokMenipis',
            'labels',
            'revenueData',
            'qtyData'
        ));
    }
}

