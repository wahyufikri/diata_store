<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\DetailStokOpname;
use App\Models\KasKeluar;
use App\Models\Penjualan;
use App\Models\ReturnCustomer;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class LaporanLabaRugiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $from = $request->input('from', Carbon::now()->startOfMonth()->toDateString());
        $to   = $request->input('to', Carbon::now()->endOfMonth()->toDateString());
        // Nama PT dari setting
        $namaPT = (string) optional(Setting::query()->first())->nama_toko;

        // Pendapatan kotor & potongan dari header penjualan
        $pendapatanKotor = Penjualan::whereBetween('tanggal', [$from, $to])->sum('total_kotor');
        $potonganHarga   = Penjualan::whereBetween('tanggal', [$from, $to])->sum('total_diskon');

        // Pengembalian Barang (return customer)
        $pengembalianBarang = (float) ReturnCustomer::whereDate('tanggal', '>=', $from)->whereDate('tanggal', '<=', $to)->sum('total_return');

        // HPP dari detail (join lewat id_penjualan)
        $hpp = DetailPenjualan::whereHas('penjualan', function ($q) use ($from, $to) {
                $q->whereBetween('tanggal', [$from, $to]);
            })
            ->selectRaw('COALESCE(SUM(qty * harga_beli),0) as total_hpp')
            ->value('total_hpp');

        $penjualanBersih = $pendapatanKotor - $potonganHarga - $pengembalianBarang;
        $labaKotor = $penjualanBersih - $hpp;

        $totalBiayaOperasional = (float) KasKeluar::query()
            ->whereBetween('tanggal', [$from, $to])
            ->sum('jumlah_pengeluaran');

        $rincianBiayaOperasional = KasKeluar::query()
            ->whereBetween('tanggal', [$from, $to])
            ->orderBy('tanggal')
            ->get(['tanggal','keterangan','jumlah_pengeluaran']);

        $subLastDetailIdsRange = DetailStokOpname::query()
            ->selectRaw('MAX(detail_stok_opnames.id_detail) as id_detail')
            ->join('stok_opnames', 'stok_opnames.id_stok_opname', '=', 'detail_stok_opnames.id_stok_opname')
            ->whereBetween('stok_opnames.tanggal', [$from, $to])
            ->groupBy(
                DB::raw('DATE(stok_opnames.tanggal)'),
                'stok_opnames.id_user',
                'detail_stok_opnames.id_barang'
            );

        $penyesuaianSO = (float) DetailStokOpname::query()
            ->whereIn('id_detail', $subLastDetailIdsRange)
            ->sum('nilai_selisih'); 

        $labaBersih = (float) $labaKotor - $totalBiayaOperasional + $penyesuaianSO;

        return view('content.laporan_laba_rugi.index', compact(
            'from','to','namaPT',
            'pendapatanKotor','potonganHarga','pengembalianBarang',
            'penjualanBersih','hpp','labaKotor',
            'totalBiayaOperasional','rincianBiayaOperasional',
            'penyesuaianSO','labaBersih'
        ));
    }


    public function cetak(Request $request)
    {
        $tanggalDari   = $request->input('from', Carbon::now('Asia/Jakarta')->startOfMonth()->toDateString());
        $tanggalSampai = $request->input('to', Carbon::now('Asia/Jakarta')->endOfMonth()->toDateString());

        $setting = Setting::query()->first(); // samain nama variabel kayak laporan pendapatan

        $pendapatanKotor = (float) Penjualan::whereBetween('tanggal', [$tanggalDari, $tanggalSampai])->sum('total_kotor');
        $potonganHarga   = (float) Penjualan::whereBetween('tanggal', [$tanggalDari, $tanggalSampai])->sum('total_diskon');

        $pengembalianBarang = (float) ReturnCustomer::whereDate('tanggal', '>=', $tanggalDari)
            ->whereDate('tanggal', '<=', $tanggalSampai)
            ->sum('total_return');

        $hpp = (float) DetailPenjualan::join('penjualan', 'penjualan.id_penjualan', '=', 'detail_penjualan.id_penjualan')
            ->whereBetween('penjualan.tanggal', [$tanggalDari, $tanggalSampai])
            ->selectRaw('COALESCE(SUM(detail_penjualan.qty * detail_penjualan.harga_beli),0) as total_hpp')
            ->value('total_hpp');

        $penjualanBersih = $pendapatanKotor - $potonganHarga - $pengembalianBarang;
        $labaKotor = $penjualanBersih - $hpp;

        $pdf = Pdf::loadView('content.laporan_laba_rugi.cetak', compact(
            'setting',
            'tanggalDari', 'tanggalSampai',
            'pendapatanKotor', 'potonganHarga', 'pengembalianBarang',
            'penjualanBersih', 'hpp', 'labaKotor'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-laba-rugi.pdf');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
