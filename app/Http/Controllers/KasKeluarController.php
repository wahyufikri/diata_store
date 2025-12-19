<?php

namespace App\Http\Controllers;

use App\Http\Requests\KasKeluarRequest;
use App\Models\KasKeluar;
use Illuminate\Http\Request;

class KasKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $keluar = KasKeluar::orderBy('tanggal', 'asc')->get();
        return view('content.buku_kas.index', compact('keluar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.buku_kas.keluar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(KasKeluarRequest $request)
    {
        KasKeluar::create([
            'tanggal' => $request->tanggal,
            'jumlah_pengeluaran' => $request->jumlah_pengeluaran,
            'keterangan' => $request->keterangan

        ]);
        return redirect()->route('buku-kas.index')->with('success', 'Kas Keluar berhasil dibuat.');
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
        $keluar = KasKeluar::findOrFail($id);
        return view('content.buku_kas.keluar.update', compact('keluar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(KasKeluarRequest $request, string $id)
    {
        $keluar = KasKeluar::findOrFail($id);
        $keluar->update([
            'tanggal' => $request->tanggal,
            'jumlah_pengeluaran' => $request->jumlah_pengeluaran,
            'keterangan' => $request->keterangan

        ]);
        return redirect()->route('buku-kas.index')->with('success', 'Kas Keluar berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $keluar = KasKeluar::findOrFail($id);
        $keluar->delete();
        return redirect()->route('buku-kas.index')->with('success', 'Kas Keluar berhasil dihapus.');
    }
}
