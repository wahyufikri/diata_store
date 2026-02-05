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

        // 🔴 LOG ACTIVITY


        return view('content.buku_kas.index', compact('keluar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // 🔴 LOG ACTIVITY


        return view('content.buku_kas.keluar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(KasKeluarRequest $request)
    {
        $kasKeluar = KasKeluar::create([
            'tanggal' => now(),
            'jumlah_pengeluaran' => $request->jumlah_pengeluaran,
            'keterangan' => $request->keterangan
        ]);

        // 🔴 LOG ACTIVITY
        logActivity(
            'CREATE',
            'Menambahkan kas keluar sebesar Rp ' .
            number_format($kasKeluar->jumlah_pengeluaran, 0, ',', '.') .
            ' (' . $kasKeluar->keterangan . ')'
        );

        return redirect()
            ->route('buku-kas.index')
            ->with('success', 'Kas Keluar berhasil dibuat.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $keluar = KasKeluar::findOrFail($id);

        // 🔴 LOG ACTIVITY
        

        return view('content.buku_kas.keluar.update', compact('keluar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(KasKeluarRequest $request, string $id)
    {
        $keluar = KasKeluar::findOrFail($id);

        $keluar->update([
            'tanggal' => now(),
            'jumlah_pengeluaran' => $request->jumlah_pengeluaran,
            'keterangan' => $request->keterangan
        ]);

        // 🔴 LOG ACTIVITY
        logActivity(
            'UPDATE',
            'Memperbarui kas keluar ID ' . $keluar->id .
            ' menjadi Rp ' .
            number_format($keluar->jumlah_pengeluaran, 0, ',', '.') .
            ' (' . $keluar->keterangan . ')'
        );

        return redirect()
            ->route('buku-kas.index')
            ->with('success', 'Kas Keluar berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $keluar = KasKeluar::findOrFail($id);

        $jumlah = $keluar->jumlah_pengeluaran;
        $keterangan = $keluar->keterangan;

        $keluar->delete();

        // 🔴 LOG ACTIVITY
        logActivity(
            'DELETE',
            'Menghapus kas keluar sebesar Rp ' .
            number_format($jumlah, 0, ',', '.') .
            ' (' . $keterangan . ')'
        );

        return redirect()
            ->route('buku-kas.index')
            ->with('success', 'Kas Keluar berhasil dihapus.');
    }
}
