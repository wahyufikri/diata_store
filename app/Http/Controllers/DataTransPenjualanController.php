<?php

namespace App\Http\Controllers;

use App\Models\Barang;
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
        $penjualan = Penjualan::with([
            'detailPenjualan.barang',
            'user',
            'member',
            'ktgPembayaran'
        ])->findOrFail($id);

        $members = DataMember::orderBy('nama_lengkap')->get();
        $ktgPembayaran = KtgPembayaran::all();

        $barangIds = $penjualan->detailPenjualan->pluck('id_barang')->toArray();

        $barangs = Barang::where(function ($query) use ($barangIds) {
                $query->whereHas('stok', function ($q) {
                        $q->where('jumlah_stok', '>', 0);
                    })
                    ->orWhereIn('id_barang', $barangIds);
            })
            ->orderBy('nama_barang')
            ->get();

        return view('content.data-transaksi-penjualan.edit', compact(
            'penjualan',
            'members',
            'ktgPembayaran',
            'barangs'
        ));
    }

/**
 * Update the specified resource in storage.
 */
    public function update(Request $request, Penjualan $data_penjualan)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'id_member' => 'nullable|exists:member,id_member',
            'id_ktg_pembayaran' => 'required|exists:ktg_pembayaran,id_ktg_pembayaran',
            'diskon_persen' => 'nullable|numeric|min:0|max:100',
            'jumlah_bayar' => 'required|numeric|min:0',

            'details' => 'required|array|min:1',
            'details.*.id_dtl_penjualan' => 'nullable|exists:detail_penjualan,id_dtl_penjualan',
            'details.*.id_barang' => 'required|exists:barang,id_barang',
            'details.*.qty' => 'required|numeric|min:0.01',
            'details.*.harga_jual' => 'required|numeric|min:0',
            'details.*.diskon' => 'nullable|numeric|min:0',
            'details.*.subtotal' => 'required|numeric',

            'total_kotor' => 'required|numeric',
            'sub_total_pembayaran' => 'required|numeric',
            'diskon_rupiah' => 'nullable|numeric',
            'total_pembayaran' => 'required|numeric|min:0',
            'kembalian' => 'nullable|numeric',
        ]);

        try {
            DB::beginTransaction();

            $memberLama = $data_penjualan->id_member;
            $totalPembayaranLama = $data_penjualan->total_pembayaran;

            if ($memberLama) {
                $poinLama = floor($totalPembayaranLama / 10000);

                $member = DataMember::where('id_member', $memberLama)
                    ->lockForUpdate()
                    ->first();

                if ($member) {
                    $member->decrement('poin', $poinLama);

                    // logActivity(
                    //     'UPDATE_POIN',
                    //     "Mengurangi poin member {$member->nama_member} sebesar {$poinLama} (rollback transaksi)"
                    // );
                }
            }

            $detailLama = $data_penjualan->detailPenjualan;

            foreach ($detailLama as $detail) {
                $stok = Stok::where('id_barang', $detail->id_barang)
                    ->lockForUpdate()
                    ->first();

                if ($stok) {
                    $stok->increment('jumlah_stok', $detail->qty);
                }
            }

            $data_penjualan->update([
                'tanggal' => $request->tanggal,
                'id_member' => $request->id_member,
                'id_ktg_pembayaran' => $request->id_ktg_pembayaran,
                'diskon_persen' => $request->diskon_persen ?? 0,
                'diskon_rupiah' => $request->diskon_rupiah ?? 0,
                'total_kotor' => $request->total_kotor,
                'sub_total_pembayaran' => $request->sub_total_pembayaran,
                'total_pembayaran' => $request->total_pembayaran,
                'jumlah_bayar' => $request->jumlah_bayar,
                'kembalian' => $request->kembalian ?? 0,
            ]);

            $detailIdsToKeep = [];

            foreach ($request->details as $detailData) {

                $barang = Barang::findOrFail($detailData['id_barang']);
                $qtyBaru = (float) $detailData['qty'];

                // Ambil stok BARU
                $stok = Stok::where('id_barang', $barang->id_barang)
                    ->lockForUpdate()
                    ->first();

                if (!$stok) {
                    throw new \Exception("Stok barang '{$barang->nama_barang}' tidak ditemukan");
                }

                if ($stok->jumlah_stok < $qtyBaru) {
                    throw new \Exception(
                        "Stok barang '{$barang->nama_barang}' tidak mencukupi. Stok tersedia: {$stok->jumlah_stok}"
                    );
                }

                if (!empty($detailData['id_dtl_penjualan'])) {

                    $detail = DetailPenjualan::findOrFail($detailData['id_dtl_penjualan']);

                    $detail->update([
                        'id_barang' => $detailData['id_barang'],
                        'qty' => $qtyBaru,
                        'harga_jual' => $detailData['harga_jual'],
                        'diskon' => $detailData['diskon'] ?? 0,
                        'subtotal' => $detailData['subtotal'],
                    ]);

                    $detailIdsToKeep[] = $detail->id_dtl_penjualan;

                } else {

                    $detail = DetailPenjualan::create([
                        'id_penjualan' => $data_penjualan->id_penjualan,
                        'id_barang' => $detailData['id_barang'],
                        'qty' => $qtyBaru,
                        'harga_jual' => $detailData['harga_jual'],
                        'diskon' => $detailData['diskon'] ?? 0,
                        'subtotal' => $detailData['subtotal'],
                    ]);

                    $detailIdsToKeep[] = $detail->id_dtl_penjualan;
                }

                $stok->decrement('jumlah_stok', $qtyBaru);
            }

            $data_penjualan->detailPenjualan()
                ->whereNotIn('id_dtl_penjualan', $detailIdsToKeep)
                ->delete();

            $memberBaru = $request->id_member;
            $totalPembayaranBaru = $request->total_pembayaran;

            if ($memberBaru) {
                $poinBaru = floor($totalPembayaranBaru / 10000);

                $member = DataMember::where('id_member', $memberBaru)
                    ->lockForUpdate()
                    ->first();

                if ($member) {
                    $member->increment('poin', $poinBaru);

                    // logActivity(
                    //     'UPDATE_POIN',
                    //     "Menambah poin member {$member->nama_member} sebesar {$poinBaru}"
                    // );
                }
            }

            DB::commit();

            logActivity(
                'UPDATE',
                'Mengubah transaksi penjualan ' . ($data_penjualan->no_nota ?? $data_penjualan->id_penjualan)
            );

            return redirect()
                ->route('data-penjualan.show', $data_penjualan->id_penjualan)
                ->with('success', 'Transaksi penjualan berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();

            logActivity(
                'UPDATE_FAILED',
                'Gagal mengubah transaksi penjualan: ' . $e->getMessage()
            );

            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui transaksi: ' . $e->getMessage());
        }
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
            // kembalikan stok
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
