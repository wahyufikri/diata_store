<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPembelianController extends Controller
{
    public function index(Request $request)
    {
        $mode = $request->get('mode', 'harian'); // harian|bulanan|tahunan

        // default filter
        $dari   = $request->get('dari', Carbon::now()->startOfMonth()->toDateString());
        $sampai = $request->get('sampai', Carbon::now()->endOfMonth()->toDateString());
        $bulan  = (int) $request->get('bulan', (int) Carbon::now()->format('m'));
        $tahun  = (int) $request->get('tahun', (int) Carbon::now()->format('Y'));

        // Tentukan range berdasarkan mode
        if ($mode === 'bulanan') {
            $start = Carbon::create($tahun, $bulan, 1)->startOfMonth()->toDateString();
            $end   = Carbon::create($tahun, $bulan, 1)->endOfMonth()->toDateString();
        } elseif ($mode === 'tahunan') {
            $start = Carbon::create($tahun, 1, 1)->startOfYear()->toDateString();
            $end   = Carbon::create($tahun, 1, 1)->endOfYear()->toDateString();
        } else {
            $start = $dari;
            $end   = $sampai;
        }

        /**
         * Subquery PER TRANSAKSI:
         * - total_detail = SUM(dp.sub_total) (sudah net diskon item)
         * - total_qty
         * - valid_qty (qty yang sudah diceklis)
         * - diskon_rp & ppn_rp untuk laporan tahunan
         * - grand_total final
         */
        $perTransaksi = DB::table('pembelian as p')
            ->join('detail_pembelian as dp', 'dp.id_pembelian', '=', 'p.id_pembelian')
            ->whereBetween('p.tanggal', [$start, $end])
            ->groupBy('p.id_pembelian', 'p.tanggal', 'p.diskon', 'p.ppn')
            ->selectRaw('
                p.id_pembelian,
                p.tanggal,
                SUM(dp.sub_total) as total_detail,
                SUM(dp.qty) as total_qty,
                SUM(CASE WHEN dp.is_valid = 1 THEN dp.qty ELSE 0 END) as valid_qty,

                (SUM(dp.sub_total) * (p.diskon/100)) as diskon_rp,
                ((SUM(dp.sub_total) - (SUM(dp.sub_total) * (p.diskon/100))) * (p.ppn/100)) as ppn_rp,

                ((SUM(dp.sub_total) - (SUM(dp.sub_total) * (p.diskon/100))) * (1 + (p.ppn/100))) as grand_total
            ');

        $base = DB::query()->fromSub($perTransaksi, 't');

        // REKAP sesuai mode
        if ($mode === 'tahunan') {
            // rekap per BULAN dalam 1 tahun (gambar 2)
            $rekap = (clone $base)
                ->selectRaw('
                    YEAR(t.tanggal) as tahun,
                    MONTH(t.tanggal) as bulan,
                    COUNT(*) as jumlah,
                    SUM(t.diskon_rp) as diskon,
                    SUM(t.ppn_rp) as ppn,
                    SUM(t.grand_total) as total_pembelian
                ')
                ->groupByRaw('YEAR(t.tanggal), MONTH(t.tanggal)')
                ->orderByRaw('MONTH(t.tanggal)')
                ->get();

            $summary = (clone $base)->selectRaw('
                COUNT(*) as total_transaksi,
                SUM(t.diskon_rp) as total_diskon,
                SUM(t.ppn_rp) as total_ppn,
                SUM(t.grand_total) as grand_total,
                AVG(t.grand_total) as avg_total
            ')->first();
        } else {
            // harian dan bulanan sama-sama rekap per TANGGAL (gambar 1 untuk bulanan)
            $rekap = (clone $base)
                ->selectRaw('
                    DATE(t.tanggal) as tanggal,
                    COUNT(*) as jumlah_pembelian,
                    SUM(t.total_qty) as jumlah_barang,
                    SUM(t.valid_qty) as jumlah_barang_divalidasi,
                    SUM(t.grand_total) as total_pembelian
                ')
                ->groupByRaw('DATE(t.tanggal)')
                ->orderByRaw('DATE(t.tanggal)')
                ->get();

            $summary = (clone $base)->selectRaw('
                COUNT(*) as total_transaksi,
                SUM(t.total_qty) as total_qty,
                SUM(t.valid_qty) as total_valid_qty,
                SUM(t.grand_total) as grand_total,
                AVG(t.grand_total) as avg_total
            ')->first();
        }

        // kirim semua filter biar UI gampang
        return view('content.laporan_pembelian.index', [
            'mode' => $mode,
            'rekap' => $rekap,
            'summary' => $summary,

            'dari' => $dari,
            'sampai' => $sampai,

            'bulan' => $bulan,
            'tahun' => $tahun,

            'start' => $start,
            'end' => $end,
        ]);
    }

    /**
     * DETAIL (gambar 3): list BARIS detail_pembelian (line items)
     * Filter: bisa by tanggal (harian), by bulan+tahun, atau by tahun.
     */
    public function detail(Request $request)
    {
        $mode = $request->get('mode', 'harian');

        $tanggal = $request->get('tanggal');
        $bulan   = (int) $request->get('bulan');
        $tahun   = (int) $request->get('tahun');

        $q = DB::table('detail_pembelian as dp')
            ->join('pembelian as p', 'p.id_pembelian', '=', 'dp.id_pembelian')
            ->join('barang as b', 'b.id_barang', '=', 'dp.id_barang')
            ->leftJoin('users as u', 'u.id', '=', 'p.id_user')
            ->selectRaw('
                dp.id_dtl_pembelian,
                dp.is_valid,
                p.no_nota,
                p.tanggal,
                b.kode_barang,
                b.nama_barang,
                u.name as kasir,
                dp.harga_beli,
                dp.qty,
                dp.diskon,
                dp.sub_total
            ')
            ->orderBy('p.tanggal')
            ->orderBy('p.no_nota');

        if ($mode === 'bulanan') {
            $q->whereYear('p.tanggal', $tahun)->whereMonth('p.tanggal', $bulan);
            $judul = "Detail Pembelian Bulan " . str_pad($bulan, 2, '0', STR_PAD_LEFT) . "-{$tahun}";
        } elseif ($mode === 'tahunan') {
            $q->whereYear('p.tanggal', $tahun);
            $judul = "Detail Pembelian Tahun {$tahun}";
        } else {
            // harian
            $q->whereDate('p.tanggal', $tanggal);
            $judul = "Detail Pembelian Tanggal {$tanggal}";
        }

        $data = $q->get();

        return view('content.laporan_pembelian.detail', compact('data', 'judul', 'mode', 'tanggal', 'bulan', 'tahun'));
    }

    /**
     * AJAX update checkbox validasi
     */
    public function updateValidasi(Request $request)
    {
        $request->validate([
            'id_dtl_pembelian' => 'required|integer',
            'is_valid' => 'required|in:0,1',
        ]);

        DB::table('detail_pembelian')
            ->where('id_dtl_pembelian', $request->id_dtl_pembelian)
            ->update(['is_valid' => (int)$request->is_valid]);

        return response()->json(['success' => true]);
    }

    public function pdf(Request $request)
    {
        $mode = $request->get('mode', 'harian');

        // Pakai method index sebagai referensi
        $requestIndex = new Request($request->all());
        $response = $this->index($requestIndex);

        $data = $response->getData();

        if ($mode === 'tahunan') {
            $pdf = Pdf::loadView(
                'content.laporan_pembelian.pdf_tahunan',
                (array) $data
            );
        } else {
            $pdf = Pdf::loadView(
                'content.laporan_pembelian.pdf_harian_bulanan',
                (array) $data
            );
        }

        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-pembelian.pdf');
    }
 
    // public function pdf(Request $request)
    // {
    //     // gunakan filter yang sama seperti index
    //     $mode   = $request->get('mode', 'harian');
    //     $dari   = $request->get('dari');
    //     $sampai = $request->get('sampai');

    //     // panggil index logic ringkas (ulang query biar sederhana)
    //     $perTransaksi = DB::table('pembelian as p')
    //         ->join('detail_pembelian as dp', 'dp.id_pembelian', '=', 'p.id_pembelian')
    //         ->whereBetween('p.tanggal', [$dari, $sampai])
    //         ->groupBy('p.id_pembelian', 'p.tanggal', 'p.diskon', 'p.ppn')
    //         ->selectRaw('
    //             p.id_pembelian,
    //             p.tanggal,
    //             SUM(dp.qty) as total_qty,
    //             (SUM(dp.sub_total) * (1 - (p.diskon/100)) * (1 + (p.ppn/100))) as grand_total
    //         ');


    //     $rekapQuery = DB::query()->fromSub($perTransaksi, 't');

    //     if ($mode === 'bulanan') {
    //         $rekap = $rekapQuery
    //             ->selectRaw('YEAR(t.tanggal) as tahun, MONTH(t.tanggal) as bulan, COUNT(*) as jumlah_transaksi, SUM(t.grand_total) as total_pembelian')
    //             ->groupByRaw('YEAR(t.tanggal), MONTH(t.tanggal)')
    //             ->orderByRaw('YEAR(t.tanggal), MONTH(t.tanggal)')
    //             ->get();
    //     } elseif ($mode === 'tahunan') {
    //         $rekap = $rekapQuery
    //             ->selectRaw('YEAR(t.tanggal) as tahun, COUNT(*) as jumlah_transaksi, SUM(t.grand_total) as total_pembelian')
    //             ->groupByRaw('YEAR(t.tanggal)')
    //             ->orderByRaw('YEAR(t.tanggal)')
    //             ->get();
    //     } else {
    //         $rekap = $rekapQuery
    //             ->selectRaw('DATE(t.tanggal) as tanggal, COUNT(*) as jumlah_transaksi, SUM(t.grand_total) as total_pembelian')
    //             ->groupByRaw('DATE(t.tanggal)')
    //             ->orderByRaw('DATE(t.tanggal)')
    //             ->get();
    //     }

    //     $judul = "Laporan Pembelian (" . strtoupper($mode) . ") {$dari} s/d {$sampai}";

    //     $pdf = Pdf::loadView('content.laporan_pembelian.pdf', compact('rekap', 'mode', 'dari', 'sampai', 'judul'))
    //         ->setPaper('A4', 'portrait');

    //     return $pdf->stream('laporan-pembelian.pdf');
    // }
}
