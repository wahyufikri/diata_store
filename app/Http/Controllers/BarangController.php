<?php

namespace App\Http\Controllers;

use App\Http\Requests\BarangRequest;
use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\KategoriPenjualan;
use App\Models\Satuan;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $dataBarang = Barang::with(['kategoriBarang'])
            ->select('id_barang', 'kode_barang', 'nama_barang', 'id_kategori_barang', 'harga_jual', 'harga_grosir')
            ->get();
        // dd($dataBarang);
        if ($request->ajax()) {
            return datatables()
                ->of($dataBarang)
                ->addIndexColumn()
                ->addColumn('kategori_barang', function ($data) {
                    return $data->kategoriBarang->nama_kategori_barang ?? '-';
                })

                ->addColumn('action', function ($data) {
                    $button = '<div class="d-flex gap-1">';

                    $button .=
                        '<a href="' .
                        route('barang.show', $data->id_barang) .
                        '"
                                    class="btn btn-info btn-icon btn-icon-sm">
                                    <i class="fa fa-eye"></i>
                                </a>';

                    $button .=
                        '<a href="' .
                        route('barang.edit', $data->id_barang) .
                        '"
                                    class="btn btn-warning btn-icon btn-icon-sm">
                                    <i class="fa fa-pen"></i>
                                </a>';

                    $button .=
                        '<form action="' .
                        route('barang.destroy', $data->id_barang) .
                        '" method="POST">
                                    ' .
                        csrf_field() .
                        '
                                    ' .
                        method_field('DELETE') .
                        '
                                    <button type="submit"
                                        class="btn btn-danger btn-icon btn-icon-sm">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>';

                    $button .= '</div>';

                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('content.barang.index');
    }

    public function kategoriBarangSelect2(Request $request)
    {
        $search = $request->get('q');

        $query = KategoriBarang::query();

        if ($search) {
            $query->where('nama_kategori_barang', 'like', '%' . $search . '%');
        }

        $data = $query
            ->orderBy('nama_kategori_barang')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id_kategori_barang,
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

        $data = $query
            ->orderBy('nama_satuan')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id_satuan,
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

        $data = $query
            ->orderBy('nama_ktg_penjualan')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id_ktg_penjualan,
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
        // Barang::create($request->validated());
        DB::beginTransaction();
        try {
            $barang = Barang::create($request->validated());

            $stok = Stok::create([
                'id_barang' => $barang->id_barang,
                'jumlah_stok' => $request->input('stok'),
            ]);

            DB::commit();

            return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            dd('Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $dataBarang = Barang::with(['kategoriBarang', 'satuan', 'kategoriPenjualan'])->findOrFail($id);
        if (!$dataBarang) {
            return redirect()->route('barang.index')->with('error', 'Data barang tidak ditemukan.');
        }
        return view('content.barang.read', compact('dataBarang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $dataBarang = Barang::with(['kategoriBarang', 'satuan', 'kategoriPenjualan'])->findOrFail($id);
        return view('content.barang.edit', compact('dataBarang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BarangRequest $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $barang->update($request->validated());

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);
        if ($barang) {
            $barang->delete();
            return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus.');
        } else {
            return redirect()->route('barang.index')->with('error', 'Data barang tidak ditemukan.');
        }
    }
}
