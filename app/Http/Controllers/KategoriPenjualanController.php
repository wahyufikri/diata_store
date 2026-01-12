<?php

namespace App\Http\Controllers;

use App\Models\KategoriPenjualan;
use Illuminate\Http\Request;

class KategoriPenjualanController extends Controller
{
    public function index()
    {
        $kategori = KategoriPenjualan::orderBy('id_ktg_penjualan', 'desc')->paginate(10);

        return view('content.kategori_penjualan.index', compact('kategori'));
    }

    public function create()
    {
        return view('content.kategori_penjualan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ktg_penjualan' => 'required|string|max:255|unique:kategori_penjualans,nama_ktg_penjualan',
            'minimum_stok'       => 'required|integer|min:0',
            'stok_wajib'         => 'required|integer|min:0',
            'keterangan'         => 'nullable|string',
        ]);

        $kategori = KategoriPenjualan::create($validated);

        // 🔴 LOG ACTIVITY
        logActivity(
            'CREATE',
            'Menambahkan kategori penjualan: ' .
            ($kategori->nama_ktg_penjualan ?? '-')
        );

        return redirect()
            ->route('kategori-penjualan.index')
            ->with('success', 'Kategori penjualan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = KategoriPenjualan::findOrFail($id);

        return view('content.kategori_penjualan.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriPenjualan::findOrFail($id);

        $validated = $request->validate([
            'nama_ktg_penjualan' => 'required|string|max:255|unique:kategori_penjualans,nama_ktg_penjualan,' . $id . ',id_ktg_penjualan',
            'minimum_stok'       => 'required|integer|min:0',
            'stok_wajib'         => 'required|integer|min:0',
            'keterangan'         => 'nullable|string',
        ]);

        $kategori->update($validated);

        // 🔴 LOG ACTIVITY
        logActivity(
            'UPDATE',
            'Memperbarui kategori penjualan: ' .
            ($kategori->nama_ktg_penjualan ?? '-')
        );

        return redirect()
            ->route('kategori-penjualan.index')
            ->with('success', 'Kategori penjualan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = KategoriPenjualan::findOrFail($id);

        $nama = $kategori->nama_ktg_penjualan;

        $kategori->delete();

        // 🔴 LOG ACTIVITY
        logActivity(
            'DELETE',
            'Menghapus kategori penjualan: ' . $nama
        );

        return redirect()
            ->route('kategori-penjualan.index')
            ->with('success', 'Kategori penjualan berhasil dihapus.');
    }
}
