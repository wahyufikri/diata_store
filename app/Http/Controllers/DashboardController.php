<?php

namespace App\Http\Controllers;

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

        // ================== RANGE ==================
        $range = $request->get('range', 'month');

        // ================== SUMMARY RANGE ==================
        if ($range === 'today') {
            $start = Carbon::today();
            $end   = Carbon::today()->endOfDay();
        } elseif ($range === 'month') {
            $start = Carbon::now()->startOfMonth();
            $end   = Carbon::now()->endOfMonth();
        } elseif ($range === 'year') {
            $start = Carbon::now()->startOfYear();
            $end   = Carbon::now()->endOfYear();
        } else {
            $start = null;
            $end   = null;
        }

        // ================== SUMMARY ==================
        $totalPenjualanHariIni = Penjualan::when($start, function ($q) use ($start, $end) {
                $q->whereBetween('tanggal', [$start, $end]);
            })->sum('total_pembayaran');

        $totalTransaksiHariIni = Penjualan::when($start, function ($q) use ($start, $end) {
                $q->whereBetween('tanggal', [$start, $end]);
            })->count();

        $totalProfitHariIni = Penjualan::when($start, function ($q) use ($start, $end) {
                $q->whereBetween('tanggal', [$start, $end]);
            })->sum(DB::raw('total_kotor - total_diskon'));

        $totalMember = DataMember::count();

        // ================== TOP SELLING ==================
        $produkTerlaris = DetailPenjualan::select(
                'id_barang',
                DB::raw('SUM(qty) as total_terjual')
            )
            ->when($start, function ($q) use ($start, $end) {
                $q->whereHas('penjualan', fn ($x) =>
                    $x->whereBetween('tanggal', [$start, $end])
                );
            })
            ->with('barang:id_barang,nama_barang')
            ->groupBy('id_barang')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // ================== CHART DINAMIS ==================
        if ($range === 'today') {

            // per JAM
            $penjualan = Penjualan::select(
                    DB::raw('HOUR(tanggal) as label'),
                    DB::raw('SUM(total_pembayaran) as total')
                )
                ->whereDate('tanggal', today())
                ->groupBy('label')
                ->orderBy('label')
                ->get();

            $barang = DetailPenjualan::select(
                    DB::raw('HOUR(penjualan.tanggal) as label'),
                    DB::raw('SUM(detail_penjualan.qty) as total_qty')
                )
                ->join('penjualan','penjualan.id_penjualan','=','detail_penjualan.id_penjualan')
                ->whereDate('penjualan.tanggal', today())
                ->groupBy('label')
                ->orderBy('label')
                ->get();

        } elseif ($range === 'month') {

            // per TANGGAL
            $penjualan = Penjualan::select(
                    DB::raw('DATE(tanggal) as label'),
                    DB::raw('SUM(total_pembayaran) as total')
                )
                ->whereBetween('tanggal', [$start, $end])
                ->groupBy('label')
                ->orderBy('label')
                ->get();

            $barang = DetailPenjualan::select(
                    DB::raw('DATE(penjualan.tanggal) as label'),
                    DB::raw('SUM(detail_penjualan.qty) as total_qty')
                )
                ->join('penjualan','penjualan.id_penjualan','=','detail_penjualan.id_penjualan')
                ->whereBetween('penjualan.tanggal', [$start, $end])
                ->groupBy('label')
                ->orderBy('label')
                ->get();

        } elseif ($range === 'year') {

            // per BULAN
            $penjualan = Penjualan::select(
                    DB::raw('MONTH(tanggal) as label'),
                    DB::raw('SUM(total_pembayaran) as total')
                )
                ->whereYear('tanggal', now()->year)
                ->groupBy('label')
                ->orderBy('label')
                ->get();

            $barang = DetailPenjualan::select(
                    DB::raw('MONTH(penjualan.tanggal) as label'),
                    DB::raw('SUM(detail_penjualan.qty) as total_qty')
                )
                ->join('penjualan','penjualan.id_penjualan','=','detail_penjualan.id_penjualan')
                ->whereYear('penjualan.tanggal', now()->year)
                ->groupBy('label')
                ->orderBy('label')
                ->get();

        } else {

            // per TAHUN
            $penjualan = Penjualan::select(
                    DB::raw('YEAR(tanggal) as label'),
                    DB::raw('SUM(total_pembayaran) as total')
                )
                ->groupBy('label')
                ->orderBy('label')
                ->get();

            $barang = DetailPenjualan::select(
                    DB::raw('YEAR(penjualan.tanggal) as label'),
                    DB::raw('SUM(detail_penjualan.qty) as total_qty')
                )
                ->join('penjualan','penjualan.id_penjualan','=','detail_penjualan.id_penjualan')
                ->groupBy('label')
                ->orderBy('label')
                ->get();
        }

        // ================== SINKRON CHART ==================
        $labels = $penjualan->pluck('label');
        $revenueData = $penjualan->pluck('total');

        $qtyData = $labels->map(fn ($l) =>
            $barang->firstWhere('label', $l)->total_qty ?? 0
        );

        // ================== LOW STOCK ==================
        $stokMenipis = Stok::whereHas('barang.kategoriPenjualan', function ($q) {
                $q->whereColumn('stok.jumlah_stok', '<', 'kategori_penjualans.minimum_stok');
            })
            ->with('barang:id_barang,nama_barang')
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
