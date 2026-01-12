<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $detail = DetailPenjualan::with('barang')->findOrFail($id);

            $idPenjualan = $detail->id_penjualan;

            $penjualan = Penjualan::findOrFail($idPenjualan);

            // 🔴 LOG ACTIVITY (sebelum delete)
            logActivity(
                'DELETE',
                'Menghapus item penjualan ' .
                ($detail->barang->nama_barang ?? '-') .
                ' (Qty: ' . $detail->qty . ') ' .
                'pada transaksi ' .
                ($penjualan->kode_penjualan ?? $penjualan->id_penjualan ?? $penjualan->id)
            );

            // Kembalikan stok
            $stok = Stok::where('id_barang', $detail->id_barang)->first();

            if ($stok) {
                $stok->increment('jumlah_stok', $detail->qty);
            } else {
                Stok::create([
                    'id_barang' => $detail->id_barang,
                    'jumlah_stok' => $detail->qty,
                ]);
            }

            // Update total penjualan
            $penjualan->total_kotor -= ($detail->subtotal + $detail->diskon);
            $penjualan->total_diskon -= $detail->diskon;
            $penjualan->sub_total_pembayaran -= $detail->subtotal;

            $penjualan->diskon_rupiah =
                ($penjualan->sub_total_pembayaran * $penjualan->diskon_persen) / 100;

            $penjualan->total_pembayaran =
                $penjualan->sub_total_pembayaran - $penjualan->diskon_rupiah;

            if ($penjualan->jumlah_bayar > 0) {
                $penjualan->kembalian =
                    $penjualan->jumlah_bayar - $penjualan->total_pembayaran;

                if ($penjualan->kembalian < 0) {
                    $penjualan->kembalian = 0;
                }
            }

            $penjualan->save();

            $detail->delete();

            $sisaDetail = DetailPenjualan::where('id_penjualan', $idPenjualan)->count();

            DB::commit();

            // 🔴 LOG ACTIVITY jika transaksi ikut terhapus
            if ($sisaDetail == 0) {
                logActivity(
                    'DELETE',
                    'Semua item terhapus, transaksi penjualan ' .
                    ($penjualan->kode_penjualan ?? $penjualan->id_penjualan ?? $penjualan->id) .
                    ' ikut dihapus'
                );

                $penjualan->delete();

                return redirect()
                    ->route('data-penjualan.index')
                    ->with('success', 'Item terakhir dihapus. Transaksi penjualan telah dihapus.');
            }

            return redirect()
                ->route('data-penjualan.show', $idPenjualan)
                ->with('success', 'Item berhasil dihapus dan stok dikembalikan. Total pembayaran telah diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus item: ' . $e->getMessage());
        }
    }
}
