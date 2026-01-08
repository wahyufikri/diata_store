<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPenjualanController extends Controller
{
    // ===================== FUNGSI PENGAMBIL DATA =====================
    private function getData(Request $request)
    {
        $mode = $request->mode ?? 'harian';

        $dari    = $request->dari ?? now()->startOfMonth()->toDateString();
        $sampai  = $request->sampai ?? now()->toDateString();
        $bulan   = $request->bulan ?? now()->month;
        $tahun   = $request->tahun ?? now()->year;

        $keyword = $request->keyword;

        $rekap = collect();
        $summary = null;

        switch ($mode) {

            // ===================== HARIAN =====================
            case 'harian':

                $rekap = DB::table('penjualan')
                    ->join('users', 'users.id', '=', 'penjualan.id_user')
                    ->selectRaw('
                        penjualan.tanggal as tanggal,
                        penjualan.no_nota as no_nota,
                        users.name as kasir,
                        penjualan.total_kotor,
                        penjualan.total_pembayaran,
                        (penjualan.total_pembayaran - penjualan.total_kotor) as pendapatan
                    ')
                    ->whereDate('penjualan.tanggal', '>=', $dari)
                    ->whereDate('penjualan.tanggal', '<=', $sampai);

                if ($keyword) {
                    $rekap->where(function ($q) use ($keyword) {
                        $q->where('penjualan.no_nota', 'like', "%$keyword%")
                            ->orWhere('users.name', 'like', "%$keyword%");
                    });
                }

                $rekap = $rekap->orderBy('penjualan.tanggal', 'DESC')->get();

                $summary = DB::table('penjualan')
                    ->selectRaw('
                        SUM(total_kotor) as total_modal,
                        SUM(total_pembayaran) as total_harga,
                        SUM(total_pembayaran - total_kotor) as total_pendapatan
                    ')
                    ->whereDate('penjualan.tanggal', '>=', $dari)
                    ->whereDate('penjualan.tanggal', '<=', $sampai)
                    ->first();
                break;

            // ===================== BULANAN =====================
            case 'bulanan':

                $rekap = DB::table('penjualan')
                    ->selectRaw('
                        tanggal,
                        COUNT(id_penjualan) as jumlah_transaksi,
                        SUM(total_kotor) as total_modal,
                        SUM(total_pembayaran) as total_harga,
                        SUM(total_pembayaran - total_kotor) as pendapatan
                    ')
                    ->whereMonth('tanggal', $bulan)
                    ->whereYear('tanggal', $tahun)
                    ->groupBy('tanggal')
                    ->orderBy('tanggal');

                if ($keyword) {
                    $rekap->where('tanggal', 'like', "%$keyword%");
                }

                $rekap = $rekap->get();

                $summary = DB::table('penjualan')
                    ->whereMonth('tanggal', $bulan)
                    ->whereYear('tanggal', $tahun)
                    ->selectRaw('
                        COUNT(id_penjualan) as total_transaksi,
                        SUM(total_kotor) as total_modal,
                        SUM(total_pembayaran) as total_harga,
                        SUM(total_pembayaran - total_kotor) as total_pendapatan
                    ')
                    ->first();
                break;

            // ===================== TAHUNAN =====================
            case 'tahunan':

                $rekap = DB::table('penjualan')
                    ->selectRaw('
                        MONTH(tanggal) as bulan,
                        COUNT(id_penjualan) as jumlah,
                        AVG(total_pembayaran) as rata_rata,
                        SUM(total_pembayaran) as total_omset,
                        AVG(total_pembayaran) as rata_rata_omset,
                        SUM(total_pembayaran - total_kotor) as pendapatan
                    ')
                    ->whereYear('tanggal', $tahun)
                    ->groupBy(DB::raw('MONTH(tanggal)'))
                    ->orderBy('bulan')
                    ->get();

                $summary = DB::table('penjualan')
                    ->whereYear('tanggal', $tahun)
                    ->selectRaw('
                        COUNT(id_penjualan) as total_transaksi,
                        SUM(total_pembayaran) as total_omset,
                        SUM(total_pembayaran - total_kotor) as total_pendapatan
                    ')
                    ->first();
                break;

            // ===================== PER BARANG =====================
            case 'perbarang':

                $rekap = DB::table('detail_penjualan')
                    ->join('barang', 'barang.id_barang', '=', 'detail_penjualan.id_barang')
                    ->selectRaw('
                        barang.nama_barang,
                        SUM(detail_penjualan.qty) as jumlah_terjual,
                        AVG(detail_penjualan.qty) as rata_rata,
                        SUM(detail_penjualan.harga_beli * detail_penjualan.qty) as modal,
                        SUM(detail_penjualan.subtotal) as total,
                        SUM(detail_penjualan.subtotal - (detail_penjualan.harga_beli * detail_penjualan.qty)) as pendapatan
                    ')
                    ->groupBy('barang.nama_barang')
                    ->orderByDesc('jumlah_terjual');

                if ($keyword) {
                    $rekap->where('barang.nama_barang', 'like', "%$keyword%");
                }

                $rekap = $rekap->get();
                break;

            // ===================== PER KATEGORI =====================
            case 'perkategori':

                $rekap = DB::table('detail_penjualan')
                    ->join('barang', 'barang.id_barang', '=', 'detail_penjualan.id_barang')
                    ->join('kategori_barang', 'kategori_barang.id_kategori_barang', '=', 'barang.id_kategori_barang')
                    ->selectRaw('
                        kategori_barang.nama_kategori_barang as nama_kategori,
                        SUM(detail_penjualan.qty) as jumlah_terjual,
                        SUM(detail_penjualan.harga_beli * detail_penjualan.qty) as modal,
                        SUM(detail_penjualan.subtotal) as total,
                        SUM(detail_penjualan.subtotal - (detail_penjualan.harga_beli * detail_penjualan.qty)) as pendapatan
                    ')
                    ->groupBy('kategori_barang.nama_kategori_barang')
                    ->orderByDesc('jumlah_terjual');

                if ($keyword) {
                    $rekap->where('kategori_barang.nama_kategori_barang', 'like', "%$keyword%");
                }

                $rekap = $rekap->get();
                break;

            // ===================== PER KARYAWAN =====================
            case 'perkaryawan':

                $rekap = DB::table('penjualan')
                    ->join('users', 'users.id', '=', 'penjualan.id_user')
                    ->join('detail_users', 'detail_users.user_id', '=', 'users.id')
                    ->selectRaw('
            detail_users.nama_lengkap as nama_kasir,
            COUNT(penjualan.id_penjualan) as struk,
            SUM(penjualan.total_pembayaran) as total,
            AVG(penjualan.total_pembayaran) as rata_rata
        ')
                    ->groupBy('detail_users.nama_lengkap')
                    ->orderByDesc('total');

                if ($keyword) {
                    $rekap->where('detail_users.nama_lengkap', 'like', "%$keyword%");
                }

                $rekap = $rekap->get();
                break;


            // ===================== PER MEMBER =====================
            case 'permember':

                $rekap = DB::table('penjualan')
                    ->leftJoin('member', 'member.id_member', '=', 'penjualan.id_member')
                    ->selectRaw('
                        member.nama_lengkap as nama_member,
                        COUNT(penjualan.id_penjualan) as jumlah_transaksi,
                        SUM(penjualan.total_pembayaran) as total_transaksi,
                        SUM(penjualan.total_pembayaran - penjualan.total_kotor) as pendapatan
                    ')
                    ->groupBy('member.nama_lengkap')
                    ->orderByDesc('total_transaksi');

                if ($keyword) {
                    $rekap->where('member.nama_lengkap', 'like', "%$keyword%");
                }

                $rekap = $rekap->get();
                break;
        }

        return [
            'mode' => $mode,
            'rekap' => $rekap,
            'summary' => $summary,
            'dari' => $dari,
            'sampai' => $sampai,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'keyword' => $keyword,
        ];
    }

    // ===================== HALAMAN WEB =====================
    public function index(Request $request)
    {
        $data = $this->getData($request);

        return view('content.laporan_penjualan.index', $data);
    }

    // ===================== CETAK PDF =====================
    public function cetakPdf(Request $request)
    {
        $data = $this->getData($request);

        $pdf = Pdf::loadView('content.laporan_penjualan.cetak-pdf', $data)
            ->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-penjualan.pdf');
    }
}
