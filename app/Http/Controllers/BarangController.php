<?php

namespace App\Http\Controllers;

use App\Exports\BarangExport;
use App\Http\Requests\BarangRequest;
use App\Imports\BarangImport;
use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\KategoriPenjualan;
use App\Models\Satuan;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Barang::with(['kategoriBarang'])->select('id_barang', 'kode_barang', 'nama_barang', 'id_kategori_barang', 'harga_beli', 'harga_jual', 'harga_grosir');

            // FILTER KATEGORI
            if ($request->filled('id_kategori_barang')) {
                if ($request->id_kategori_barang === 'NULL') {
                    // Data barang yang kategori-nya NULL
                    $query->whereNull('id_kategori_barang');
                } else {
                    // Data barang berdasarkan kategori tertentu
                    $query->where('id_kategori_barang', $request->id_kategori_barang);
                }
            }

            return datatables()
                ->of($query)
                ->addIndexColumn()
                ->editColumn('harga_beli', function ($data) {
                    return 'Rp ' . number_format($data->harga_beli, 0, ',', '.');
                })
                ->editColumn('harga_jual', function ($data) {
                    return 'Rp ' . number_format($data->harga_jual, 0, ',', '.');
                })
                ->addColumn('hpp', function ($data) {
                    return 'Rp ' . number_format(
                        $data->harga_jual - $data->harga_beli,
                        0,
                        ',',
                        '.'
                    );
                })
                ->editColumn('harga_grosir', function ($data) {
                    return 'Rp ' . number_format($data->harga_grosir, 0, ',', '.');
                })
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

                    if (hasRole(['admin']))
                        $button .=
                            '<a href="' .
                            route('barang.edit', $data->id_barang) .
                            '"
                                class="btn btn-warning btn-icon btn-icon-sm">
                                <i class="fa fa-pen"></i>
                            </a>';

                    if (hasRole(['admin']))
                        $button .=
                            '<form action="' .
                            route('barang.destroy', $data->id_barang) .
                            '"
                                method="POST" onsubmit="return confirm(\'Yakin ingin menghapus?\')">
                                ' .
                            csrf_field() .
                            method_field('DELETE') .
                            '
                                <button type="button" class="btn btn-danger btn-icon btn-icon-sm" onclick="confirmDelete(this)">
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
    DB::beginTransaction();
    try {
        $barang = Barang::create($request->validated());

        Stok::create([
            'id_barang' => $barang->id_barang,
            'jumlah_stok' => $request->input('stok'),
        ]);

        DB::commit();

        // ✅ LOG CREATE
        logActivity(
            'CREATE',
            'Menambahkan barang: ' . $barang->nama_barang
        );

        return redirect()
            ->route('barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');

    } catch (\Throwable $e) {
        DB::rollBack();
        return back()->with('error', 'Terjadi kesalahan saat menyimpan data');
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

    $namaLama = $barang->nama_barang;

    $barang->update($request->validated());

    // ✅ LOG UPDATE
    logActivity(
        'UPDATE',
        'Update barang: ' . $namaLama
    );

    return redirect()
        ->route('barang.index')
        ->with('success', 'Data barang berhasil diperbarui.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $barang = Barang::findOrFail($id);

    $namaBarang = $barang->nama_barang;

    DB::beginTransaction();
    try {
        Stok::where('id_barang', $id)->delete();
        $barang->delete();

        DB::commit();

        // ✅ LOG DELETE
        logActivity(
            'DELETE',
            'Menghapus barang: ' . $namaBarang
        );

        return redirect()
            ->route('barang.index')
            ->with('success', 'Data barang berhasil dihapus.');

    } catch (\Throwable $e) {
        DB::rollBack();
        return redirect()
            ->route('barang.index')
            ->with('error', 'Gagal menghapus data barang');
    }
}


    public function exportExcel(Request $request)
    {
        $kategoriId = $request->get('id_kategori_barang'); // null = export semua data

        // Hitung jumlah data sesuai filter
        $jumlahData = Barang::when($kategoriId !== null, function ($q) use ($kategoriId) {
            if ($kategoriId === 'NULL') {
                $q->whereNull('id_kategori_barang');
            } else {
                $q->where('id_kategori_barang', $kategoriId);
            }
        })->count();

        // Jika tidak ada data → kembalikan error
        if ($jumlahData === 0) {
            return redirect()->route('barang.index')->with('error', 'Tidak ada data barang untuk kategori yang dipilih. Export dibatalkan.');
        }

        // Jika ada data → lanjut download
        $fileName = 'data_barang_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new BarangExport($kategoriId), $fileName);
    }

    public function import(Request $request)
    {
        // Pastikan request benar-benar masuk ke sini
        // (hapus setelah debugging)
        // dd('MASUK IMPORT', $request->all());

        $request->validate(
            [
                'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
            ],
            [
                'file.required' => 'File import wajib diisi.',
                'file.file' => 'File import wajib berupa file yang valid.',
                'file.mimes' => 'Format file import wajib .xlsx, .xls, atau .csv.',
            ]
        );

        // Lakukan import dengan transaksi

        try {
            DB::transaction(function () use ($request) {
                Excel::import(new BarangImport(), $request->file('file'));
            });

            return back()->with('success', 'Import berhasil.');
        } catch (\Throwable $e) {
            // Paksa tulis log (stacktrace)
            Log::error('IMPORT BARANG GAGAL', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Import dibatalkan: ' . $e->getMessage());
        }
    }
}
