<?php

namespace App\Http\Controllers;

use App\Http\Requests\BarangRequest;
use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\KategoriPenjualan;
use App\Models\Satuan;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('content.barang.index');
    }

    public function kategoriBarangSelect2(Request $request)
    {
        $search = $request->get('q');

        $query = KategoriBarang::query();

        if ($search) {
            $query->where('nama_kategori_barang', 'like', '%' . $search . '%');
        }

        $data = $query->orderBy('nama_kategori_barang')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                return [
                    'id'   => $item->id_kategori_barang,
                    'text' => $item->nama_kategori_barang,
                ];
            });

        return response()->json($data);
    }

    public function satuanSelect2(Request $request)
    {
        $search = $request->get('q');

        $query = Satuan::query();

        if ($search) {
            $query->where('nama_satuan', 'like', '%' . $search . '%');
        }

        $data = $query->orderBy('nama_satuan')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                return [
                    'id'   => $item->id_satuan,
                    'text' => $item->nama_satuan,
                ];
            });

        return response()->json($data);
    }

    public function kategoriPenjualanSelect2(Request $request)
    {
        $search = $request->get('q');

        $query = KategoriPenjualan::query();

        if ($search) {
            $query->where('nama_ktg_penjualan', 'like', '%' . $search . '%');
        }

        $data = $query->orderBy('nama_ktg_penjualan')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                return [
                    'id'   => $item->id_ktg_penjualan,
                    'text' => $item->nama_ktg_penjualan,
                ];
            });

        return response()->json($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BarangRequest $request)
    {
        Barang::create($request->validated());
        return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan.');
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
