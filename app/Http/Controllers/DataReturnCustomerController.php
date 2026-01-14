<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\ReturnCustomer;
use App\Models\Setting;
use App\Models\Stok;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class DataReturnCustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Penjualan::with([
                'user',
                'member',
                'ktgPembayaran',
                'returnCustomers.detailReturnCustomers.barang',
                'detailPenjualan.barang'
            ])
            ->whereHas('returnCustomers');

        /* ===============================
         | FILTER TANGGAL
         =============================== */
        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal', [
                $request->tanggal_dari,
                $request->tanggal_sampai
            ]);
        }

        $penjualanWithReturn = $query
            ->orderBy('id_penjualan', 'desc')
            ->get();

        /* ===============================
         | HITUNG DISKON RETURN (BENAR)
         | diskon = (harga normal - harga return) * qty
         =============================== */
        $penjualanWithReturn->map(function ($penjualan) {

        $totalDiskonReturn = 0;
        $totalHargaNormalReturn = 0;

        $return = $penjualan->returnCustomers->first();

        if ($return) {
            foreach ($return->detailReturnCustomers as $detailReturn) {

                $detailPenjualan = $penjualan->detailPenjualan
                    ->where('id_barang', $detailReturn->id_barang)
                    ->first();

                if ($detailPenjualan) {
                    $hargaNormal = $detailPenjualan->harga_jual; // sebelum diskon
                    $hargaReturn = $detailReturn->harga_jual;    // setelah diskon
                    $qtyReturn   = $detailReturn->quantity;

                    // TOTAL HARGA NORMAL
                    $totalHargaNormalReturn += $hargaNormal * $qtyReturn;

                    // DISKON
                    $diskonPerItem = $hargaNormal - $hargaReturn;
                    if ($diskonPerItem > 0) {
                        $totalDiskonReturn += $diskonPerItem * $qtyReturn;
                    }
                }
            }
        }

        // inject ke object
        $penjualan->total_harga_normal_return = $totalHargaNormalReturn;
        $penjualan->diskon_return = $totalDiskonReturn;

        return $penjualan;
    });


        /* ===============================
         | GRAND TOTAL
         =============================== */
        $grandTotalHarga = $penjualanWithReturn->sum('total_harga');
        $grandTotalBayar = $penjualanWithReturn->sum('total_bayar');
        $grandTotalHargaNormalReturn = $penjualanWithReturn->sum(
            'total_harga_normal_return'
        );

        $grandTotalReturn = $penjualanWithReturn->sum(function ($penjualan) {
            return $penjualan->returnCustomers->first()->total_return ?? 0;
        });

        $grandTotalDiskon = $penjualanWithReturn->sum('diskon_return');

        return view('content.data_return_customer.index', compact(
            'penjualanWithReturn',
            'grandTotalHarga',
            'grandTotalDiskon',
            'grandTotalBayar',
            'grandTotalReturn',
            'grandTotalHargaNormalReturn'
        ));
    }

    /**
     * Print PDF Return Customer
     */
    public function print(Request $request)
    {
        /* ===============================
        | QUERY DATA PENJUALAN + RETURN
        =============================== */
        $query = Penjualan::with([
            'user',
            'member',
            'ktgPembayaran',
            'returnCustomers.detailReturnCustomers.barang',
            'detailPenjualan.barang'
        ])->whereHas('returnCustomers');

        $tanggalDari = null;
        $tanggalSampai = null;

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $tanggalDari = $request->tanggal_dari;
            $tanggalSampai = $request->tanggal_sampai;

            $query->whereBetween('tanggal', [
                $tanggalDari,
                $tanggalSampai
            ]);
        }

        $penjualanWithReturn = $query
            ->orderBy('id_penjualan', 'desc')
            ->get();

        /* ===============================
        | HITUNG TOTAL NORMAL & DISKON
        =============================== */
        $penjualanWithReturn->map(function ($penjualan) {

            $totalHargaNormalReturn = 0;
            $totalDiskonReturn = 0;

            $return = $penjualan->returnCustomers->first();

            if ($return) {
                foreach ($return->detailReturnCustomers as $detailReturn) {

                    $detailPenjualan = $penjualan->detailPenjualan
                        ->where('id_barang', $detailReturn->id_barang)
                        ->first();

                    if ($detailPenjualan) {
                        $hargaNormal = $detailPenjualan->harga_jual;
                        $hargaReturn = $detailReturn->harga_jual;
                        $qty         = $detailReturn->quantity;

                        // TOTAL HARGA NORMAL
                        $totalHargaNormalReturn += $hargaNormal * $qty;

                        // DISKON
                        $diskonPerItem = $hargaNormal - $hargaReturn;
                        if ($diskonPerItem > 0) {
                            $totalDiskonReturn += $diskonPerItem * $qty;
                        }
                    }
                }
            }

            // inject ke object
            $penjualan->total_harga_normal_return = $totalHargaNormalReturn;
            $penjualan->diskon_return = $totalDiskonReturn;

            return $penjualan;
        });

        /* ===============================
        | GRAND TOTAL
        =============================== */
        $grandTotalHargaNormalReturn = $penjualanWithReturn
            ->sum('total_harga_normal_return');

        $grandTotalDiskon = $penjualanWithReturn
            ->sum('diskon_return');

        $grandTotalReturn = $penjualanWithReturn->sum(function ($penjualan) {
            return $penjualan->returnCustomers->first()->total_return ?? 0;
        });

        /* ===============================
        | AMBIL SETTING TOKO
        =============================== */
        $settings = Setting::first();

        /* ===============================
        | GENERATE PDF
        =============================== */
        $pdf = Pdf::loadView(
            'content.data_return_customer.pdf.print',
            compact(
                'penjualanWithReturn',
                'tanggalDari',
                'tanggalSampai',
                'grandTotalHargaNormalReturn',
                'grandTotalDiskon',
                'grandTotalReturn',
                'settings'
            )
        )->setPaper('a4', 'landscape');

        return $pdf->stream(
            'laporan-return-customer-' . date('Y-m-d') . '.pdf'
        );
    }

    /**
     * Detail Return Customer
     */
    public function show($id)
    {
        $returnCustomer = ReturnCustomer::with([
                'penjualan.user',
                'penjualan.member',
                'penjualan.ktgPembayaran',
                'penjualan.detailPenjualan.barang',
                'detailReturnCustomers.barang',
                'user'
            ])
            ->findOrFail($id);

        return view('content.data_return_customer.show', compact('returnCustomer'));
    }

    /**
     * Delete Return Customer
     */
    public function destroy($id)
{
    DB::beginTransaction();

    try {
        $returnCustomer = ReturnCustomer::with([
            'detailReturnCustomers',
            'penjualan'
        ])->findOrFail($id);

        $noNota = $returnCustomer->penjualan->no_nota
            ?? '#'.$returnCustomer->id_return_customer;

        // KEMBALIKAN STOK
        foreach ($returnCustomer->detailReturnCustomers as $detail) {
            Stok::where('id_barang', $detail->id_barang)
                ->decrement('jumlah_stok', $detail->quantity);
        }

        // HAPUS DETAIL
        $returnCustomer->detailReturnCustomers()->delete();

        // HAPUS HEADER
        $returnCustomer->delete();

        DB::commit();

        // 🔴 LOG ACTIVITY
        logActivity(
            'DELETE',
            'Menghapus return customer transaksi ' . $noNota
        );

        return redirect()
            ->route('data_return_customer.index')
            ->with('success', 'Return customer berhasil dihapus');

    } catch (\Exception $e) {
        DB::rollBack();

        // 🔴 LOG ERROR (OPSIONAL)
        logActivity(
            'ERROR',
            'Gagal menghapus return customer ID ' . $id
        );

        return back()->with('error', $e->getMessage());
    }
}

}
