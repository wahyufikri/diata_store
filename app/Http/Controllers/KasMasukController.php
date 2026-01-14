<?php

namespace App\Http\Controllers;

use App\Http\Requests\KasMasukRequest;
use App\Models\KasMasuk;
use Illuminate\Http\Request;

class KasMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $masuk = KasMasuk::orderBy('tanggal', 'asc')->get();
        return view('content.buku_kas.index', compact('masuk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.buku_kas.masuk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(KasMasukRequest $request)
    {
        $kasMasuk = KasMasuk::create([
            'tanggal' => now(),
            'jumlah_penerimaan' => $request->jumlah_penerimaan,
            'keterangan' => $request->keterangan
        ]);

        // 🔴 LOG ACTIVITY
        logActivity(
            'CREATE',
            'Menambahkan kas masuk sebesar Rp ' .
            number_format($kasMasuk->jumlah_penerimaan, 0, ',', '.') .
            ' (' . $kasMasuk->keterangan . ')'
        );

        return redirect()
            ->route('buku-kas.index')
            ->with('success', 'Kas Masuk berhasil dibuat.');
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
        $masuk = KasMasuk::findOrFail($id);
        return view('content.buku_kas.masuk.update', compact('masuk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(KasMasukRequest $request, string $id)
    {
        $masuk = KasMasuk::findOrFail($id);

        $masuk->update([
            'tanggal' => now(),
            'jumlah_penerimaan' => $request->jumlah_penerimaan,
            'keterangan' => $request->keterangan
        ]);

        // 🔴 LOG ACTIVITY
        logActivity(
            'UPDATE',
            'Memperbarui kas masuk ID ' . $masuk->id .
            ' menjadi Rp ' .
            number_format($masuk->jumlah_penerimaan, 0, ',', '.') .
            ' (' . $masuk->keterangan . ')'
        );

        return redirect()
            ->route('buku-kas.index')
            ->with('success', 'Kas Masuk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $masuk = KasMasuk::findOrFail($id);

        $jumlah = $masuk->jumlah_penerimaan;
        $keterangan = $masuk->keterangan;

        $masuk->delete();

        // 🔴 LOG ACTIVITY
        logActivity(
            'DELETE',
            'Menghapus kas masuk sebesar Rp ' .
            number_format($jumlah, 0, ',', '.') .
            ' (' . $keterangan . ')'
        );

        return redirect()
            ->route('buku-kas.index')
            ->with('success', 'Kas Masuk berhasil dihapus.');
    }
}
