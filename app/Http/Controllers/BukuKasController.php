<?php

namespace App\Http\Controllers;

use App\Http\Requests\BukuKasRequest;
use App\Models\KasKeluar;
use App\Models\KasMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BukuKasController extends Controller
{
    public function index(BukuKasRequest $request)
    {
        $tanggalDari = $request->input('tanggal_dari');
        $tanggalSampai = $request->input('tanggal_sampai');

        $masuk = KasMasuk::select(
            'id',
            'tanggal',
            'keterangan',
            'jumlah_penerimaan as pemasukan',
            DB::raw('0 as pengeluaran'),
            DB::raw("'masuk' as tipe")
        );

        $keluar = KasKeluar::select(
            'id',
            'tanggal',
            'keterangan',
            DB::raw('0 as pemasukan'),
            'jumlah_pengeluaran as pengeluaran',
            DB::raw("'keluar' as tipe")
        );

        // Filter tanggal
        if ($tanggalDari && $tanggalSampai) {
            $masuk->whereBetween('tanggal', [$tanggalDari, $tanggalSampai]);
            $keluar->whereBetween('tanggal', [$tanggalDari, $tanggalSampai]);
        } elseif ($tanggalDari) {
            $masuk->whereDate('tanggal', '>=', $tanggalDari);
            $keluar->whereDate('tanggal', '>=', $tanggalDari);
        } elseif ($tanggalSampai) {
            $masuk->whereDate('tanggal', '<=', $tanggalSampai);
            $keluar->whereDate('tanggal', '<=', $tanggalSampai);
        }

        $data = $masuk->get()->concat($keluar->get())->sortBy('tanggal')->values();

        $saldo = 0;
        foreach ($data as $item) {
            $saldo += $item->pemasukan;
            $saldo -= $item->pengeluaran;
            $item->saldo = $saldo;
        }

        return view('content.buku_kas.index', compact('data', 'saldo', 'tanggalDari', 'tanggalSampai'));
    }

    public function cetak(BukuKasRequest $request)
    {
        $tanggalDari = $request->input('tanggal_dari');
        $tanggalSampai = $request->input('tanggal_sampai');

        $masuk = KasMasuk::select(
            'id',
            'tanggal',
            'keterangan',
            'jumlah_penerimaan as pemasukan',
            DB::raw('0 as pengeluaran'),
            DB::raw("'masuk' as tipe")
        );

        $keluar = KasKeluar::select(
            'id',
            'tanggal',
            'keterangan',
            DB::raw('0 as pemasukan'),
            'jumlah_pengeluaran as pengeluaran',
            DB::raw("'keluar' as tipe")
        );

        // Filter tanggal
        if ($tanggalDari && $tanggalSampai) {
            $masuk->whereBetween('tanggal', [$tanggalDari, $tanggalSampai]);
            $keluar->whereBetween('tanggal', [$tanggalDari, $tanggalSampai]);
        } elseif ($tanggalDari) {
            $masuk->whereDate('tanggal', '>=', $tanggalDari);
            $keluar->whereDate('tanggal', '>=', $tanggalDari);
        } elseif ($tanggalSampai) {
            $masuk->whereDate('tanggal', '<=', $tanggalSampai);
            $keluar->whereDate('tanggal', '<=', $tanggalSampai);
        }

        $data = $masuk->get()->concat($keluar->get())->sortBy('tanggal')->values();

        $saldo = 0;
        foreach ($data as $item) {
            $saldo += $item->pemasukan;
            $saldo -= $item->pengeluaran;
            $item->saldo = $saldo;
        }

        $terbilang = $this->terbilang($saldo);

        return view('content.buku_kas.cetak', compact('data', 'saldo', 'tanggalDari', 'tanggalSampai', 'terbilang'));
    }

    private function terbilang($angka)
    {
        $formatter = new \NumberFormatter('id', \NumberFormatter::SPELLOUT);
        return ucwords($formatter->format($angka)) . " Rupiah";
    }
}
