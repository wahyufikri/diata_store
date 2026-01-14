<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\ReturnSupplier;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class DataReturnSupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tanggalDari   = $request->query('tanggal_dari');
        $tanggalSampai = $request->query('tanggal_sampai');

        $query = ReturnSupplier::with(['supplier', 'user', 'pembelian'])
            ->orderByDesc('tanggal');

        // filter berdasarkan tanggal return (atau kamu bisa pakai tanggal beli dari pembelian)
        if ($tanggalDari && $tanggalSampai) {
            $query->whereBetween('tanggal', [$tanggalDari, $tanggalSampai]);
        } elseif ($tanggalDari) {
            $query->whereDate('tanggal', '>=', $tanggalDari);
        }

        $returnSuppliers = $query->get();

        $grandTotalReturn = 0;
        $grandTotalDiskon = 0;
        $grandTotalPpn = 0;
        $grandTotalBayar  = 0;

        foreach ($returnSuppliers as $rs) {
            $totalReturn = (float) ($rs->total ?? 0);

            $diskonPersen = (float) ($rs->pembelian->diskon ?? 0);
            $ppnPersen    = (float) ($rs->pembelian->ppn ?? 0);

            $jumlahDiskon = ($diskonPersen / 100) * $totalReturn;

            $afterDiskon = $totalReturn - $jumlahDiskon;
            $jumlahPpn   = ($ppnPersen / 100) * $afterDiskon;
            $totalBayar  = $afterDiskon + $jumlahPpn;

            $grandTotalReturn += $totalReturn;
            $grandTotalDiskon += $jumlahDiskon;
            $grandTotalPpn += $jumlahPpn;
            $grandTotalBayar  += $totalBayar;
        }

        return view('content.data_return_supplier.index', compact(
            'returnSuppliers',
            'grandTotalReturn',
            'grandTotalDiskon',
            'grandTotalPpn',
            'grandTotalBayar'
        ));
    }

    public function print(Request $request)
    {
        $setting = Setting::first();
        $query = ReturnSupplier::with([
                'user',
                'supplier',
                'pembelian',          // ambil diskon & ppn dari sini
                'details.barang'      // kalau mau tampil detail barang di pdf
            ]);

        // FILTER TANGGAL
        $tanggalDari = null;
        $tanggalSampai = null;

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $tanggalDari = $request->tanggal_dari;
            $tanggalSampai = $request->tanggal_sampai;

            // filter berdasarkan tanggal return (header return)
            $query->whereBetween('tanggal', [$tanggalDari, $tanggalSampai]);
        }

        $returnSuppliers = $query
            ->orderBy('id_return_supplier', 'desc')
            ->get();

        // ===== Hitung total untuk PDF =====
        $grandTotalHarga = $returnSuppliers->sum(function ($rs) {
            return (float) ($rs->total ?? 0);
        });

        $grandTotalDiskon = $returnSuppliers->sum(function ($rs) {
            $total = (float) ($rs->total ?? 0);
            $diskonPersen = (float) ($rs->pembelian->diskon ?? 0);
            return ($diskonPersen / 100) * $total;
        });

        $grandTotalPpn = $returnSuppliers->sum(function ($rs) {
            $total = (float) ($rs->total ?? 0);
            $diskonPersen = (float) ($rs->pembelian->diskon ?? 0);
            $ppnPersen = (float) ($rs->pembelian->ppn ?? 0);

            $afterDiskon = $total - (($diskonPersen / 100) * $total);
            return ($ppnPersen / 100) * $afterDiskon;
        });

        $grandTotalBayar = $returnSuppliers->sum(function ($rs) {
            $total = (float) ($rs->total ?? 0);
            $diskonPersen = (float) ($rs->pembelian->diskon ?? 0);
            $ppnPersen = (float) ($rs->pembelian->ppn ?? 0);

            $afterDiskon = $total - (($diskonPersen / 100) * $total);
            $afterPpn = $afterDiskon + (($ppnPersen / 100) * $afterDiskon);

            return $afterPpn;
        });

        $pdf = Pdf::loadView('content.data_return_supplier.pdf.print', compact(
            'setting',
            'returnSuppliers',
            'tanggalDari',
            'tanggalSampai',
            'grandTotalHarga',
            'grandTotalDiskon',
            'grandTotalPpn',
            'grandTotalBayar'
        ));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-return-supplier-' . date('Y-m-d') . '.pdf');
    }

    public function destroy($id_return_supplier)
{
    $return = ReturnSupplier::with('supplier')
        ->where('id_return_supplier', $id_return_supplier)
        ->firstOrFail();

    $kode = $return->no_data;
    $supplier = $return->supplier->nama_supplier ?? '-';

    $return->delete();

    // 🔴 LOG ACTIVITY
    logActivity(
        'DELETE',
        'Menghapus data return supplier ' . $kode . ' - ' . $supplier
    );

    return redirect()
        ->route('data_return_supplier.index')
        ->with('success', 'Data return supplier berhasil dihapus');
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
    public function show($id)
{
    $data = ReturnSupplier::with([
            'supplier',
            'user',
            'details.barang',
            'pembelian',
            'pembelian.user',
            'pembelian.supplier',
            'pembelian.details.barang'
        ])
        ->findOrFail($id);

    return view('content.data_return_supplier.show', compact('data'));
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
}
