<?php

namespace App\Http\Controllers;

use App\Models\BiayaLainnya;
use App\Models\KasKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class BiayaLainnyaController extends Controller
{
    // Menampilkan halaman index
    public function index(Request $request)
    {
        $biayaLainnya = BiayaLainnya::select('id_lainnya', 'tanggal', 'keterangan', 'jumlah', 'created_at', 'updated_at');

        if ($request->ajax()) {
            return datatables()->of($biayaLainnya)
                ->addIndexColumn()
                ->addColumn('action', function ($data) {
                    $button = '<div class="d-flex gap-1">';


                    $button .= '<a href="' . route('biaya-lainnya.show', $data->id_lainnya) . '"
                                class="btn btn-info btn-icon btn-icon-sm" title="Detail">
                                <i class="fa fa-eye"></i>
                            </a>';


                    $button .= '<a href="' . route('biaya-lainnya.edit', $data->id_lainnya) . '"
                                class="btn btn-warning btn-icon btn-icon-sm" title="Edit">
                                <i class="fa fa-pen"></i>
                            </a>';


                    $button .= '<form action="' . route('biaya-lainnya.destroy', $data->id_lainnya) . '"
                method="POST" class="d-inline">
                ' . csrf_field() . '
                ' . method_field('DELETE') . '
                <button type="button"
                        class="btn btn-danger btn-icon btn-icon-sm"
                        title="Hapus"
                        onclick="confirmDelete(this)">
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




    public function create()
    {
        return view('content.biaya_lainnya.create');
    }


    public function store(Request $request)
{
    $request->validate([
        'tanggal'     => 'required|date',
        'keterangan'  => 'required|string|max:255',
        'jumlah'      => 'required|numeric',
    ]);

    DB::transaction(function () use ($request) {

        $biaya = BiayaLainnya::create([
            'tanggal'    => $request->tanggal,
            'keterangan' => $request->keterangan,
            'jumlah'     => $request->jumlah,
        ]);

        KasKeluar::create([
            'id_cicilan'          => null,
            'id_lainnya'          => $biaya->id_lainnya ?? $biaya->id,
            'tanggal'             => $request->tanggal,
            'jumlah_pengeluaran'  => $request->jumlah,
            'keterangan'          => $request->keterangan,
        ]);

        // 🔴 LOG ACTIVITY
        logActivity(
            'CREATE',
            'Menambahkan biaya lainnya (' . $request->keterangan . ') sebesar Rp ' . number_format($request->jumlah, 0, ',', '.')
        );
    });

    return redirect()->route('biaya-lainnya.index')
        ->with('success', 'Data Biaya Lainnya & Kas Keluar berhasil ditambahkan.');
}

    public function show(string $id)
    {
        $biaya_lainnya = BiayaLainnya::find($id);

        if (!$biaya_lainnya) {
            return redirect()->route('biaya-lainnya.index')->with('error', 'Data Biaya Lainnya tidak ditemukan');
        }

        return view('content.biaya_lainnya.show', compact('biaya_lainnya'));
    }



    public function edit(BiayaLainnya $biaya_lainnya)
    {
        return view('content.biaya_lainnya.edit', compact('biaya_lainnya'));
    }


    public function update(Request $request, BiayaLainnya $biaya_lainnya)
{
    $request->validate([
        'tanggal'     => 'required|date',
        'keterangan'  => 'required|string|max:255',
        'jumlah'      => 'required|numeric',
    ]);

    DB::transaction(function () use ($request, $biaya_lainnya) {

        $biaya_lainnya->update([
            'tanggal'    => $request->tanggal,
            'keterangan' => $request->keterangan,
            'jumlah'     => $request->jumlah,
        ]);

        KasKeluar::where('id_lainnya', $biaya_lainnya->id_lainnya ?? $biaya_lainnya->id)
            ->whereNull('id_cicilan')
            ->update([
                'tanggal'            => $request->tanggal,
                'jumlah_pengeluaran' => $request->jumlah,
                'keterangan'         => $request->keterangan,
            ]);

        // 🔴 LOG ACTIVITY
        logActivity(
            'UPDATE',
            'Mengubah biaya lainnya (' . $biaya_lainnya->keterangan . ')'
        );
    });

    return redirect()->route('biaya-lainnya.index')
        ->with('success', 'Data Biaya Lainnya & Kas Keluar berhasil diperbarui.');
}



    public function destroy(BiayaLainnya $biaya_lainnya)
{
    $keterangan = $biaya_lainnya->keterangan;

    $biaya_lainnya->delete();

    // 🔴 LOG ACTIVITY
    logActivity(
        'DELETE',
        'Menghapus biaya lainnya (' . $keterangan . ')'
    );

    return redirect()->route('biaya-lainnya.index')
        ->with('success', 'Data Biaya Lainnya berhasil dihapus.');
}

}
