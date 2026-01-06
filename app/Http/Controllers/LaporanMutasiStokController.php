<?php

namespace App\Http\Controllers;

use App\Models\LogStok;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanMutasiStokController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = LogStok::with('barang');

        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereDate('tanggal_mutasi', '>=', $request->dari)
                  ->whereDate('tanggal_mutasi', '<=', $request->sampai);
        }

        if ($request->filled('jenis_mutasi')) {
            $query->where('jenis_mutasi', $request->jenis_mutasi);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = ($request->filled('dari') && $request->filled('sampai'))
                ? $query->orderBy('tanggal_mutasi', 'desc')->get()
                : collect();

        return view('content.laporan-mutasi-stok.index', compact('data'));
    }

    public function cetakPdf(Request $request)
    {
        $query = LogStok::with('barang');

        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereDate('tanggal_mutasi', '>=', $request->dari)
                ->whereDate('tanggal_mutasi', '<=', $request->sampai);
        }

        if ($request->filled('jenis_mutasi')) {
            $query->where('jenis_mutasi', $request->jenis_mutasi);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('tanggal_mutasi', 'desc')->get();
        
        if ($request->filled('dari') && $request->filled('sampai')) {
            $dari   = \Carbon\Carbon::parse($request->dari)->format('d-m-Y');
            $sampai = \Carbon\Carbon::parse($request->sampai)->format('d-m-Y');

            $fileName = "laporan-mutasi-stok_{$dari}_sampai_{$sampai}.pdf";
        } else {
            $fileName = "laporan-mutasi-stok_semua-periode.pdf";
        }

        $pdf = PDF::loadView(
            'content.laporan-mutasi-stok.laporan-pdf',
            compact('data')
        );

        return $pdf->stream($fileName);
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
    public function destroy(string $id)
    {
        //
    }
}
