<?php

namespace App\Http\Controllers;

use App\Models\PengembanganUsaha;
use Illuminate\Http\Request;

class PengembanganUsahaController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $query = PengembanganUsaha::query();

        if (!$request->filled('dari') && !$request->filled('sampai')) {
            $query->whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year);
        }

        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('tanggal', [$request->dari, $request->sampai]);
        } elseif ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        } elseif ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }

        $data = $query->orderBy('tanggal', 'asc')->get();

        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to   = $request->input('to', now()->endOfMonth()->toDateString());

        if ($to < $from) $to = $from;

        return view('content.pengembangan_usaha.index', compact('data', 'from', 'to'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $data = PengembanganUsaha::all();
        return view('content.pengembangan_usaha.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'tanggal'    => 'required|date',
        'keterangan' => 'required|string',
        'jumlah'     => 'required|numeric|min:0'
    ], [
        'tanggal.required'    => 'Tanggal tidak boleh kosong.',
        'tanggal.date'        => 'Format tanggal tidak valid.',
        'keterangan.required' => 'Keterangan wajib diisi.',
        'jumlah.required'     => 'Jumlah wajib diisi.',
        'jumlah.numeric'      => 'Jumlah harus berupa angka.',
        'jumlah.min'          => 'Jumlah tidak boleh negatif.',
    ]);

    $usaha = PengembanganUsaha::create([
        'tanggal'    => $validated['tanggal'],
        'keterangan' => $validated['keterangan'],
        'jumlah'     => $validated['jumlah'],
    ]);

    // 🔴 LOG ACTIVITY
    logActivity(
        'CREATE',
        'Menambahkan pengembangan usaha (' . $usaha->keterangan . ') sebesar Rp '
        . number_format($usaha->jumlah, 0, ',', '.')
    );

    return redirect()
        ->route('pengembangan_usaha.index')
        ->with('success', 'Data pengembangan usaha berhasil ditambahkan.');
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

    public function edit(string $id_ctt)
    {
        $data = PengembanganUsaha::findOrFail($id_ctt);

        return view('content.pengembangan_usaha.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_ctt)
{
    $validatedData = $request->validate([
        'tanggal'    => 'required|date',
        'keterangan' => 'required|string',
        'jumlah'     => 'required|numeric|min:0',
    ]);

    $item = PengembanganUsaha::findOrFail($id_ctt);

    $oldJumlah = $item->jumlah;

    $item->update($validatedData);

    // 🔴 LOG ACTIVITY
    logActivity(
        'UPDATE',
        'Mengubah pengembangan usaha (' . $item->keterangan . ') dari Rp '
        . number_format($oldJumlah, 0, ',', '.')
        . ' menjadi Rp '
        . number_format($item->jumlah, 0, ',', '.')
    );

    return redirect()
        ->route('pengembangan_usaha.index')
        ->with('success', 'Data pengembangan usaha berhasil diupdate.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_ctt)
{
    $item = PengembanganUsaha::findOrFail($id_ctt);

    $keterangan = $item->keterangan;
    $jumlah     = $item->jumlah;

    $item->delete();

    // 🔴 LOG ACTIVITY
    logActivity(
        'DELETE',
        'Menghapus pengembangan usaha (' . $keterangan . ') sebesar Rp '
        . number_format($jumlah, 0, ',', '.')
    );

    return redirect()
        ->route('pengembangan_usaha.index')
        ->with('success', 'Data pengembangan usaha berhasil dihapus.');
}

}
