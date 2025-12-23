<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\BiayaLainnya;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PendapatanController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->tahun ?? date('Y');

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $data = [];

        foreach ($bulanList as $bulan => $namaBulan) {

            // ===============================
            // PENDAPATAN PENJUALAN
            // ===============================
            $pendapatanPenjualan = Penjualan::whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan)
                ->with(['detailPenjualan.barang'])
                ->get()
                ->sum(function ($penjualan) {

                    return $penjualan->detailPenjualan->sum(function ($detail) {

                        // Harga jual setelah diskon (NOMINAL)
                        $hargaJualBersih = $detail->harga_jual - ($detail->diskon ?? 0);

                        // Modal dari tabel barang
                        $hargaBeli = $detail->barang->harga_beli ?? 0;

                        // Pendapatan per item
                        return ($hargaJualBersih - $hargaBeli) * $detail->qty;
                    });
                });

            // ===============================
            // BIAYA LAINNYA
            // ===============================
            $biayaLainnya = BiayaLainnya::whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan)
                ->sum('jumlah');

            // ===============================
            // PENDAPATAN BERSIH
            // ===============================
            $pendapatanBersih = $pendapatanPenjualan - $biayaLainnya;

            $data[] = [
                'bulan' => $namaBulan,
                'pendapatan_penjualan' => $pendapatanPenjualan,
                'biaya_lainnya' => $biayaLainnya,
                'pendapatan_bersih' => $pendapatanBersih,
            ];
        }

        return view('content.laporan_pendapatan.index', compact('data', 'tahun'));
    }

    public function cetak(Request $request)
    {
        $tahun = $request->tahun ?? date('Y');

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $data = [];

        foreach ($bulanList as $bulan => $namaBulan) {

            $pendapatanPenjualan = Penjualan::whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan)
                ->with(['detailPenjualan.barang'])
                ->get()
                ->sum(function ($penjualan) {

                    return $penjualan->detailPenjualan->sum(function ($detail) {

                        $hargaJualBersih = $detail->harga_jual - ($detail->diskon ?? 0);
                        $hargaBeli = $detail->barang->harga_beli ?? 0;

                        return ($hargaJualBersih - $hargaBeli) * $detail->qty;
                    });
                });

            $biayaLainnya = BiayaLainnya::whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan)
                ->sum('jumlah');

            $data[] = [
                'bulan' => $namaBulan,
                'pendapatan_penjualan' => $pendapatanPenjualan,
                'biaya_lainnya' => $biayaLainnya,
                'pendapatan_bersih' => $pendapatanPenjualan - $biayaLainnya,
            ];
        }

        $settings = Setting::first();

        $pdf = Pdf::loadView('content.laporan_pendapatan.cetak', [
            'data' => $data,
            'tahun' => $tahun,
            'settings' => $settings,
        ])->setPaper('A4', 'portrait');

        return $pdf->stream("laporan-pendapatan-$tahun.pdf");
    }
}
