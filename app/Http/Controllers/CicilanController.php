<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\CicilanPembayaran;
use App\Models\KasKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CicilanController extends Controller
{
    /**
     * Detail pembayaran / cicilan
     */


    /**
     * Form input pembayaran
     */
    public function create($pembelian)
{
    $pembelian = Pembelian::with(['supplier', 'cicilan'])
        ->findOrFail($pembelian);

    return view(
        'content.data_transaksi_pembelian.input_pembayaran',
        compact('pembelian')
    );
}



    /**
     * Simpan pembayaran cicilan
     */
   public function store(Request $request, $id)
{
    $request->validate([
        'tanggal_bayar' => 'required|date',
        'jumlah_bayar'  => 'required|numeric|min:1',
        'keterangan'    => 'required|string'
    ]);

    DB::transaction(function () use ($request, $id) {

        $pembelian = Pembelian::with('cicilan', 'details')->findOrFail($id);

        $totalDibayar    = $pembelian->cicilan->sum('jumlah_bayar');
        $totalPembelian  = $pembelian->details->sum('sub_total');
        $sisaBayar       = $totalPembelian - $totalDibayar;

        if ($request->jumlah_bayar > $sisaBayar) {
            abort(400, 'Jumlah pembayaran melebihi sisa pembayaran');
        }

        // 1️⃣ SIMPAN CICILAN
        $cicilan = CicilanPembayaran::create([
            'id_pembelian'  => $pembelian->id_pembelian,
            'tanggal_bayar' => $request->tanggal_bayar,
            'jumlah_bayar'  => $request->jumlah_bayar,
            'keterangan'    => $request->keterangan,
        ]);

        // 2️⃣ SIMPAN KE KAS KELUAR
        KasKeluar::create([
            'id_cicilan'         => $cicilan->id_cicilan ?? $cicilan->id,
            'id_lainnya'         => null,
            'tanggal'            => $request->tanggal_bayar,
            'jumlah_pengeluaran' => $request->jumlah_bayar,
            'keterangan'         => $request->keterangan
        ]);

        // 🔴 LOG ACTIVITY
        logActivity(
            'CREATE',
            'Menambahkan pembayaran cicilan pembelian ' .
            ($pembelian->no_nota ?? '#' . $pembelian->id_pembelian) .
            ' sebesar Rp ' . number_format($request->jumlah_bayar, 0, ',', '.')
        );
    });

    return redirect()
        ->route('pembayaran.detail', $id)
        ->with('success', 'Pembayaran berhasil disimpan & Kas Keluar tercatat');
}


    /**
     * Hapus pembayaran cicilan
     */
    public function destroy($id)
{
    $cicilan = CicilanPembayaran::findOrFail($id);
    $pembelian = Pembelian::find($cicilan->id_pembelian);

    $noNota = $pembelian->no_nota ?? '#' . $cicilan->id_pembelian;

    $cicilan->delete();

    // 🔴 LOG ACTIVITY
    logActivity(
        'DELETE',
        'Menghapus pembayaran cicilan pembelian ' . $noNota
    );

    return redirect()
        ->route('cicilan.index', $cicilan->id_pembelian)
        ->with('success', 'Pembayaran berhasil dihapus');
}

}
