<?php

namespace App\Http\Controllers;

use App\Models\CicilanPenjualan;
use App\Models\KasMasuk;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CicilanPenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index($id)
{
    $penjualan = Penjualan::with('member')->findOrFail($id);

    $cicilans = CicilanPenjualan::where('id_penjualan', $id)
        ->orderBy('tanggal_bayar', 'desc')
        ->get();

    $totalCicilan = $cicilans->sum('jumlah_bayar');

    $sisaHutang = $penjualan->total_pembayaran - $penjualan->jumlah_bayar;
    $sisaHutang = max(0, $sisaHutang);

    return view('content.data-transaksi-penjualan.index-cicilan', compact(
        'penjualan',
        'cicilans',
        'totalCicilan',
        'sisaHutang'
    ));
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
    public function store(Request $request, $id)
    {
        $request->validate([
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar'  => 'required|string',
            'keterangan'    => 'nullable|string|max:255',
        ], [
            'tanggal_bayar.required' => 'Tanggal bayar harus diisi',
            'tanggal_bayar.date'     => 'Format tanggal tidak valid',
            'jumlah_bayar.required'  => 'Jumlah bayar harus diisi',
        ]);

        DB::beginTransaction();

        try {
            $penjualan = Penjualan::findOrFail($id);

            $jumlahBayar = (float) str_replace(['.', ','], ['', '.'], $request->jumlah_bayar);

            if ($jumlahBayar <= 0) {
                return back()
                    ->with('error', 'Jumlah bayar harus lebih dari 0!')
                    ->withInput();
            }

            $sisaHutang = $penjualan->total_pembayaran - $penjualan->jumlah_bayar;

            if ($jumlahBayar > $sisaHutang) {
                return back()
                    ->with('error', 'Jumlah bayar melebihi sisa hutang! Sisa: Rp ' . number_format($sisaHutang, 0, ',', '.'))
                    ->withInput();
            }

            CicilanPenjualan::create([
                'id_penjualan' => $id,
                'tanggal_bayar'=> $request->tanggal_bayar,
                'jumlah_bayar' => $jumlahBayar,
                'keterangan'   => $request->keterangan,
            ]);

            $penjualan->update([
                'jumlah_bayar' => $penjualan->jumlah_bayar + $jumlahBayar,
            ]);

            KasMasuk::create([
                'id_penjualan'       => $id,
                'tanggal'            => $request->tanggal_bayar,
                'jumlah_penerimaan'  => $jumlahBayar,
                'keterangan'         => 'Cicilan penjualan no nota ' . $penjualan->no_nota,
            ]);

            DB::commit();

            return redirect()
                ->route('penjualan.cicilan.index', $id)
                ->with('success', 'Cicilan berhasil ditambahkan: Rp ' . number_format($jumlahBayar, 0, ',', '.'));

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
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
