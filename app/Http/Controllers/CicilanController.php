<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\CicilanPembayaran;
use Illuminate\Http\Request;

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

        $pembelian = Pembelian::with('cicilan', 'details')->findOrFail($id);

        $totalDibayar = $pembelian->cicilan->sum('jumlah_bayar');
        $sisaBayar    = $pembelian->details->sum('sub_total') - $totalDibayar;

        if ($request->jumlah_bayar > $sisaBayar) {
            return back()
                ->withInput()
                ->with('error', 'Jumlah pembayaran melebihi sisa pembayaran');
        }

        CicilanPembayaran::create([
            'id_pembelian'  => $pembelian->id_pembelian,
            'tanggal_bayar' => $request->tanggal_bayar,
            'jumlah_bayar'  => $request->jumlah_bayar,
            'keterangan'    => $request->keterangan,
        ]);

        return redirect()
            ->route('pembayaran.detail', $pembelian->id_pembelian)
            ->with('success', 'Pembayaran berhasil disimpan');
    }

    /**
     * Hapus pembayaran cicilan
     */
    public function destroy($id)
    {
        $cicilan = CicilanPembayaran::findOrFail($id);
        $idPembelian = $cicilan->id_pembelian;

        $cicilan->delete();

        return redirect()
            ->route('cicilan.index', $idPembelian)
            ->with('success', 'Pembayaran berhasil dihapus');
    }
}
