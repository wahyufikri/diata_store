<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanPenjualanController extends Controller
{
    public function index(Request $request)
    {
        $mode = $request->mode ?? 'harian';

        $dari    = $request->dari ?? now()->startOfMonth()->toDateString();
        $sampai  = $request->sampai ?? now()->toDateString();
        $bulan   = $request->bulan ?? now()->month;
        $tahun   = $request->tahun ?? now()->year;
        $periode = $request->periode ?? now()->format('Y-m');

        $rekap = collect();
        $summary = null;

        switch ($mode) {

            /* =====================
             * HARIAN
             * ===================== */
            case 'harian':
                $rekap = DB::table('penjualan')
                    ->selectRaw('
                        DATE(tanggal) as tanggal,
                        COUNT(id_penjualan) as jumlah_transaksi,
                        SUM(total_pembayaran) as total_penjualan
                    ')
                    ->whereBetween('tanggal', [$dari, $sampai])
                    ->groupBy('tanggal')
                    ->orderBy('tanggal')
                    ->get();

                $summary = DB::table('penjualan')
                    ->whereBetween('tanggal', [$dari, $sampai])
                    ->selectRaw('
                        COUNT(id_penjualan) as total_transaksi,
                        SUM(total_pembayaran) as grand_total,
                        AVG(total_pembayaran) as avg_total
                    ')
                    ->first();
                break;

            /* =====================
             * BULANAN
             * ===================== */
            case 'bulanan':
                $rekap = DB::table('penjualan')
                    ->selectRaw('
                        MONTH(tanggal) as bulan,
                        YEAR(tanggal) as tahun,
                        COUNT(id_penjualan) as jumlah_transaksi,
                        SUM(total_pembayaran) as total_penjualan
                    ')
                    ->whereYear('tanggal', $tahun)
                    ->groupBy('bulan','tahun')
                    ->orderBy('bulan')
                    ->get();

                $summary = DB::table('penjualan')
                    ->whereYear('tanggal', $tahun)
                    ->selectRaw('
                        COUNT(id_penjualan) as total_transaksi,
                        SUM(total_pembayaran) as grand_total,
                        AVG(total_pembayaran) as avg_total
                    ')
                    ->first();
                break;

            /* =====================
             * TAHUNAN
             * ===================== */
            case 'tahunan':
                $rekap = DB::table('penjualan')
                    ->selectRaw('
                        YEAR(tanggal) as tahun,
                        COUNT(id_penjualan) as jumlah_transaksi,
                        SUM(total_pembayaran) as total_penjualan
                    ')
                    ->groupBy('tahun')
                    ->orderBy('tahun')
                    ->get();

                $summary = DB::table('penjualan')
                    ->selectRaw('
                        COUNT(id_penjualan) as total_transaksi,
                        SUM(total_pembayaran) as grand_total,
                        AVG(total_pembayaran) as avg_total
                    ')
                    ->first();
                break;

            /* =====================
             * PER BARANG
             * ===================== */
            case 'perbarang':
                $rekap = DB::table('detail_penjualan')
                    ->join('barang', 'barang.id_barang', '=', 'detail_penjualan.id_barang')
                    ->join('penjualan', 'penjualan.id_penjualan', '=', 'detail_penjualan.id_penjualan')
                    ->selectRaw('
                        barang.nama_barang,
                        SUM(detail_penjualan.qty) as qty,
                        SUM(detail_penjualan.subtotal) as total
                    ')
                    ->whereMonth('penjualan.tanggal', substr($periode, 5, 2))
                    ->whereYear('penjualan.tanggal', substr($periode, 0, 4))
                    ->groupBy('barang.id_barang')
                    ->orderByDesc('total')
                    ->get();
                break;

            /* =====================
             * PER KATEGORI
             * ===================== */
            case 'perkategori':
                $rekap = DB::table('detail_penjualan')
                    ->join('barang', 'barang.id_barang', '=', 'detail_penjualan.id_barang')
                    ->join('kategori', 'kategori.id_kategori', '=', 'barang.id_kategori')
                    ->join('penjualan', 'penjualan.id_penjualan', '=', 'detail_penjualan.id_penjualan')
                    ->selectRaw('
                        kategori.nama_kategori,
                        SUM(detail_penjualan.qty) as qty,
                        SUM(detail_penjualan.subtotal) as total
                    ')
                    ->whereMonth('penjualan.tanggal', substr($periode, 5, 2))
                    ->whereYear('penjualan.tanggal', substr($periode, 0, 4))
                    ->groupBy('kategori.id_kategori')
                    ->orderByDesc('total')
                    ->get();
                break;

            /* =====================
             * PER KARYAWAN
             * ===================== */
            case 'perkaryawan':
                $rekap = DB::table('penjualan')
                    ->join('users', 'users.id', '=', 'penjualan.id_user')
                    ->selectRaw('
                        users.name as nama_kasir,
                        COUNT(penjualan.id_penjualan) as jumlah_transaksi,
                        SUM(penjualan.total_pembayaran) as total
                    ')
                    ->groupBy('users.id')
                    ->orderByDesc('total')
                    ->get();
                break;

            /* =====================
             * PER MEMBER
             * ===================== */
            case 'permember':
                $rekap = DB::table('penjualan')
                    ->join('data_member', 'data_member.id_member', '=', 'penjualan.id_member')
                    ->selectRaw('
                        data_member.nama_member,
                        COUNT(penjualan.id_penjualan) as jumlah_transaksi,
                        SUM(penjualan.total_pembayaran) as total
                    ')
                    ->groupBy('data_member.id_member')
                    ->orderByDesc('total')
                    ->get();
                break;
        }

        return view('content.laporan_penjualan.index', compact(
            'mode','rekap','summary',
            'dari','sampai','bulan','tahun','periode'
        ));
    }
}
