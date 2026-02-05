<?php

namespace App\Http\Controllers;

use App\Models\TamuSales;
use Illuminate\Http\Request;

class TamuSalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = TamuSales::all();
        return view('content.tamu_sales.index', ['data'=>$data]);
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
    public function destroy(string $id_tamu_sales)
{
    $item = TamuSales::findOrFail($id_tamu_sales);

    $nama = $item->nama_sales;
    $perusahaan = $item->perusahaan;
    $tanggal = $item->tanggal;

    $item->delete();

    // 🔴 LOG DELETE
    logActivity(
        'DELETE',
        'Menghapus tamu sales: ' . $nama .
        ' (' . $perusahaan . ') - ' . $tanggal
    );

    return redirect()
        ->route('tamu_sales.index')
        ->with('success', 'Data tamu sales berhasil dihapus.');
}


    public function showForm()
    {
        return view('content.tamu_sales.tamu_sales_form');
    }

    public function submitForm(Request $request)
    {
        $validated = $request->validate([
            'nama_sales' => 'required|string|max:255',
            'perusahaan' => 'required|string|max:255',
            'produk' => 'required|string|max:255',
            'no_hp'      => 'required|numeric|min:12',
            'tanggal'    => 'required|date',
        ],[
            'nama_sales.required' => 'Nama sales harus diisi',
            'perusahaan.required' => 'Perusahaan harus diisi',
            'produk.required' => 'Produk harus diisi',
            'no_hp.required'      => 'No HP harus diisi',
            'no_hp.numeric'      => 'No HP harus angka',
            'tanggal.required'    => 'Tanggal harus diisi',
            'tanggal.date'    => 'Format tanggal tidak valid',
        ]);

        TamuSales::create([
            'nama_sales' => $request->nama_sales,
            'perusahaan' => $request->perusahaan,
            'produk' => $request->produk,
            'no_hp'      => $request->no_hp,
            'tanggal'    => $request->tanggal,
        ]);

        return redirect()->back()->with('success', 'Terima kasih, data kunjungan Anda sudah tercatat.');
    }
}
