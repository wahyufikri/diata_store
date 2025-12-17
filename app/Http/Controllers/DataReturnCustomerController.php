<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailReturnCustomer;
use App\Models\Penjualan;
use App\Models\ReturnCustomer;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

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
                'returnCustomers',
                'detailPenjualan.barang'
            ])
            ->whereHas('returnCustomers');

        // FILTER TANGGAL
        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal', [
                $request->tanggal_dari,
                $request->tanggal_sampai
            ]);
        }

        $penjualanWithReturn = $query
            ->orderBy('id_penjualan', 'desc')
            ->get();

        // Hitung total
        $grandTotalHarga = $penjualanWithReturn->sum('total_harga');
        $grandTotalDiskon = $penjualanWithReturn->sum(function($penjualan) {
            return ($penjualan->diskon / 100) * $penjualan->total_harga;
        });
        $grandTotalBayar = $penjualanWithReturn->sum('total_bayar');

        // Hitung total return dari semua transaksi
        $grandTotalReturn = $penjualanWithReturn->sum(function($penjualan) {
            return $penjualan->returnCustomers->first()->total_return ?? 0;
        });

        return view('content.data_return_customer.index', compact(
            'penjualanWithReturn',
            'grandTotalHarga',
            'grandTotalDiskon',
            'grandTotalBayar',
            'grandTotalReturn'
        ));
    }

    /**
     * Print PDF Return Customer
     */
    public function print(Request $request)
    {
        $query = Penjualan::with([
                'user',
                'member',
                'ktgPembayaran',
                'returnCustomers',
                'detailPenjualan.barang'
            ])
            ->whereHas('returnCustomers');

        // FILTER TANGGAL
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

        // Hitung total untuk PDF
        $grandTotalHarga = $penjualanWithReturn->sum('total_harga');
        $grandTotalDiskon = $penjualanWithReturn->sum(function($penjualan) {
            return ($penjualan->diskon / 100) * $penjualan->total_harga;
        });
        $grandTotalBayar = $penjualanWithReturn->sum('total_bayar');
        $grandTotalReturn = $penjualanWithReturn->sum(function($penjualan) {
            return $penjualan->returnCustomers->first()->total_return ?? 0;
        });

        $pdf = Pdf::loadView('content.data_return_customer.pdf.print', compact(
            'penjualanWithReturn',
            'tanggalDari',
            'tanggalSampai',
            'grandTotalHarga',
            'grandTotalDiskon',
            'grandTotalBayar',
            'grandTotalReturn'
        ));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-return-customer-' . date('Y-m-d') . '.pdf');
    }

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

    // ... methods lainnya tetap sama
}
