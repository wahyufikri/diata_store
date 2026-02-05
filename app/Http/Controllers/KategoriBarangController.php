<?php

namespace App\Http\Controllers;

use App\Http\Requests\KategoriBarangRequest;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;

class KategoriBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $kategoriBarang=KategoriBarang::select('id_kategori_barang', 'kode_kategori_barang', 'nama_kategori_barang')->get();
        if ($request->ajax()) {
            return datatables()->of($kategoriBarang)
                ->addIndexColumn()
                ->addColumn('action', function ($data) {
                    $button  = '<div class="d-flex gap-1">';

                    $button .= '<a href="' . route('kategori-barang.show', $data->id_kategori_barang) . '"
                                    class="btn btn-info btn-icon btn-icon-sm">
                                    <i class="fa fa-eye"></i>
                                </a>';

                    $button .= '<a href="' . route('kategori-barang.edit', $data->id_kategori_barang) . '"
                                    class="btn btn-warning btn-icon btn-icon-sm">
                                    <i class="fa fa-pen"></i>
                                </a>';

                    $button .= '<form action="' . route('kategori-barang.destroy', $data->id_kategori_barang) . '" method="POST">
                                    ' . csrf_field() . '
                                    ' . method_field('DELETE') . '
                                    <button type="button"
                                        class="btn btn-danger btn-icon btn-icon-sm"
                                        onclick="confirmDelete(this)">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>';

                    $button .= '</div>';

                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('content.kategori_barang.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.kategori_barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(KategoriBarangRequest $request)
    {
        $kategoriBarang = KategoriBarang::create($request->validated());

        // 🔴 LOG ACTIVITY
        logActivity(
            'CREATE',
            'Menambahkan kategori barang ' .
            ($kategoriBarang->kode_kategori_barang ?? '') .
            ' - ' . ($kategoriBarang->nama_kategori_barang ?? '')
        );

        return redirect()
            ->route('kategori-barang.index')
            ->with('success', 'Kategori barang berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kategoriBarang=KategoriBarang::findOrFail($id);
        if (!$kategoriBarang) {
            return redirect()->route('kategori-barang.index')->with('error', 'Kategori barang tidak ditemukan');
        }
        return view('content.kategori_barang.read',compact('kategoriBarang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kategoriBarang = KategoriBarang::findOrFail($id);

        // 🔴 LOG ACTIVITY
        logActivity(
            'EDIT',
            'Membuka form edit kategori barang ' .
            ($kategoriBarang->kode_kategori_barang ?? '') .
            ' - ' . ($kategoriBarang->nama_kategori_barang ?? '')
        );

        return view('content.kategori_barang.edit', compact('kategoriBarang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(KategoriBarangRequest $request, string $id)
    {
        $kategoriBarang = KategoriBarang::findOrFail($id);

        $kategoriBarang->update($request->validated());

        // 🔴 LOG ACTIVITY
        logActivity(
            'UPDATE',
            'Memperbarui kategori barang ' .
            ($kategoriBarang->kode_kategori_barang ?? '') .
            ' - ' . ($kategoriBarang->nama_kategori_barang ?? '')
        );

        return redirect()
            ->route('kategori-barang.index')
            ->with('success', 'Kategori barang berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategoriBarang = KategoriBarang::findOrFail($id);

        $kode = $kategoriBarang->kode_kategori_barang;
        $nama = $kategoriBarang->nama_kategori_barang;

        $kategoriBarang->delete();

        // 🔴 LOG ACTIVITY
        logActivity(
            'DELETE',
            'Menghapus kategori barang ' . $kode . ' - ' . $nama
        );

        return redirect()
            ->route('kategori-barang.index')
            ->with('success', 'Kategori barang berhasil dihapus');
    }
}
