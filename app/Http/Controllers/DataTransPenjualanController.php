<?php

namespace App\Http\Controllers;

use App\Models\KtgPembayaran;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class DataTransPenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Penjualan::with(['user', 'member', 'ktgPembayaran'])
        ->withSum('detailPenjualan as total_belanja', 'subtotal');


        if ($request->dari) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }
        if ($request->sampai) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }

        $data = $query->orderBy('tanggal', 'DESC')->get();

        return view('content.data-transaksi-penjualan.index', compact('data'));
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
        $penjualan = Penjualan::with([
            'user',
            'member',
            'ktgPembayaran',
            'detailPenjualan.barang'
        ])->findOrFail($id);

        return view('content.data-transaksi-penjualan.show', compact('penjualan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $penjualan = Penjualan::with(['user', 'member', 'ktgPembayaran'])
            ->findOrFail($id);

        $totalBelanja = $penjualan->detailPenjualan()->sum('subtotal');
        $metodePembayaran = KtgPembayaran::all();

        return view('content.data-transaksi-penjualan.edit', compact(
            'penjualan',
            'metodePembayaran',
            'totalBelanja'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penjualan $data_penjualan)
{
    $request->validate([
        'ktg_pembayaran_id' => 'required|exists:ktg_pembayaran,id_ktg_pembayaran'
    ]);

    $data_penjualan->update([
        'id_ktg_pembayaran' => $request->ktg_pembayaran_id
    ]);

    return redirect()
        ->route('data-penjualan.index')
        ->with('success', 'Metode pembayaran berhasil diubah');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
