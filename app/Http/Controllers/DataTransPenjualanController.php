<?php

namespace App\Http\Controllers;

use App\Models\DataMember;
use App\Models\DetailPenjualan;
use App\Models\KtgPembayaran;
use App\Models\Penjualan;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataTransPenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Penjualan::with(['user', 'member', 'ktgPembayaran'])->withSum('detailPenjualan as total_belanja', 'subtotal');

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
        $penjualan = Penjualan::with(['user', 'member', 'ktgPembayaran', 'detailPenjualan.barang'])->findOrFail($id);

        return view('content.data-transaksi-penjualan.show', compact('penjualan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penjualan = Penjualan::with(['user', 'member', 'ktgPembayaran'])->findOrFail($id);

        $totalBelanja = $penjualan->detailPenjualan()->sum('subtotal');
        $metodePembayaran = KtgPembayaran::all();

        return view('content.data-transaksi-penjualan.edit', compact('penjualan', 'metodePembayaran', 'totalBelanja'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penjualan $data_penjualan)
    {
        $request->validate([
            'ktg_pembayaran_id' => 'required|exists:ktg_pembayaran,id_ktg_pembayaran',
        ]);

        $data_penjualan->update([
            'id_ktg_pembayaran' => $request->ktg_pembayaran_id,
        ]);

        // 🔴 LOG ACTIVITY
        logActivity('UPDATE', 'Mengubah metode pembayaran transaksi penjualan ' . ($data_penjualan->kode_penjualan ?? ($data_penjualan->id_penjualan ?? $data_penjualan->id)));

        return redirect()->route('data-penjualan.index')->with('success', 'Metode pembayaran berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            // lock penjualan biar aman
            $penjualan = Penjualan::where('id_penjualan', $id)->lockForUpdate()->firstOrFail();

            $detailPenjualan = DetailPenjualan::where('id_penjualan', $id)->get();

            // =========================
            // KURANGI POIN MEMBER (BARU)
            // =========================
            if (!empty($penjualan->id_member)) {
                $poinKurang = (int) floor(((float) $penjualan->total_pembayaran) / 10000);

                if ($poinKurang > 0) {
                    // lock row member supaya aman dari race
                    $member = DataMember::where('id_member', (int) $penjualan->id_member)->lockForUpdate()->first();

                    if ($member) {
                        // jangan sampai minus
                        $member->poin = max(0, (int) $member->poin - $poinKurang);
                        $member->save();
                    }
                }
            }

            // =========================
            // kembalikan stok (kode kamu)
            // =========================
            foreach ($detailPenjualan as $detail) {
                $stok = Stok::where('id_barang', $detail->id_barang)->lockForUpdate()->first();

                if ($stok) {
                    $stok->increment('jumlah_stok', $detail->qty);
                } else {
                    Stok::create([
                        'id_barang' => $detail->id_barang,
                        'jumlah_stok' => $detail->qty,
                    ]);
                }
            }

            if ($penjualan->kasMasuk) {
                $penjualan->kasMasuk()->delete();
            }

            DetailPenjualan::where('id_penjualan', $id)->delete();
            $penjualan->delete();

            // 🔴 LOG ACTIVITY
            logActivity('DELETE', 'Menghapus transaksi penjualan dengan id penjualan ' . $id . ' dan mengembalikan stok barang serta mengurangi poin member (jika ada)');

            DB::commit();

            return redirect()->route('data-penjualan.index')->with('success', 'Data penjualan berhasil dihapus, stok dikembalikan, dan poin member disesuaikan');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus data penjualan: ' . $e->getMessage());
        }
    }
}
