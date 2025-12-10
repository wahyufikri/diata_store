<?php

namespace App\Http\Controllers;

use App\Models\BiayaLainnya;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BiayaLainnyaController extends Controller
{
    // Menampilkan halaman index
    public function index(Request $request)
{
    $biayaLainnya = BiayaLainnya::select('id_lainnya', 'tanggal', 'keterangan', 'jumlah', 'created_at', 'updated_at')->get();

    if ($request->ajax()) {
        return datatables()->of($biayaLainnya)
            ->addIndexColumn()
            ->addColumn('action', function ($data) {
                $button = '<div class="d-flex gap-1">';

                // Tombol Show
                $button .= '<a href="' . route('biaya-lainnya.show', $data->id_lainnya) . '"
                                class="btn btn-info btn-icon btn-icon-sm" title="Detail">
                                <i class="fa fa-eye"></i>
                            </a>';

                // Tombol Edit
                $button .= '<a href="' . route('biaya-lainnya.edit', $data->id_lainnya) . '"
                                class="btn btn-warning btn-icon btn-icon-sm" title="Edit">
                                <i class="fa fa-pen"></i>
                            </a>';

                // Tombol Delete
                $button .= '<form action="' . route('biaya-lainnya.destroy', $data->id_lainnya) . '" method="POST" onsubmit="return confirm(\'Yakin ingin menghapus?\')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                <button type="submit" class="btn btn-danger btn-icon btn-icon-sm" title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>';

                $button .= '</div>';

                return $button;
            })
            ->editColumn('created_at', function ($data) {
                return $data->created_at ? date('d-m-Y H:i:s', strtotime($data->created_at)) : '';
            })
            ->editColumn('updated_at', function ($data) {
                return $data->updated_at ? date('d-m-Y H:i:s', strtotime($data->updated_at)) : '';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    return view('content.biaya_lainnya.index');
}



    // Menampilkan halaman create
    public function create()
    {
        return view('content.biaya_lainnya.create');
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'required|string|max:255',
            'jumlah' => 'required|numeric',
        ]);

        BiayaLainnya::create($request->all());

        return redirect()->route('biaya-lainnya.index')
            ->with('success', 'Data Biaya Lainnya berhasil ditambahkan.');
    }
    public function show(string $id)
{
    $biaya_lainnya = BiayaLainnya::find($id);

    if (!$biaya_lainnya) {
        return redirect()->route('biaya-lainnya.index')->with('error', 'Data Biaya Lainnya tidak ditemukan');
    }

    return view('content.biaya_lainnya.show', compact('biaya_l22ainnya'));
}


    // Menampilkan halaman edit
    public function edit(BiayaLainnya $biaya_lainnya)
    {
        return view('content.biaya_lainnya.edit', compact('biaya_lainnya'));
    }

    // Mengupdate data
    public function update(Request $request, BiayaLainnya $biaya_lainnya)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'required|string|max:255',
            'jumlah' => 'required|numeric',
        ]);

        $biaya_lainnya->update($request->all());

        return redirect()->route('biaya-lainnya.index')
            ->with('success', 'Data Biaya Lainnya berhasil diperbarui.');
    }

    // Menghapus data
    public function destroy(BiayaLainnya $biaya_lainnya)
    {
        $biaya_lainnya->delete();

        return redirect()->route('biaya-lainnya.index')
            ->with('success', 'Data Biaya Lainnya berhasil dihapus.');
    }
}
