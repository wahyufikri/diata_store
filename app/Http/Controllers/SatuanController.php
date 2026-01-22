<?php

namespace App\Http\Controllers;

use App\Http\Requests\SatuanRequest;
use App\Models\Satuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $satuan= Satuan::select('id_satuan', 'nama_satuan')->get();
        if ($request->ajax()) {
            return datatables()->of($satuan)
                ->addIndexColumn()
                ->addColumn('action', function ($data) {
                    $button  = '<div class="d-flex gap-1">';

                    $button .= '<a href="' . route('satuan.show', $data->id_satuan) . '"
                                    class="btn btn-info btn-icon btn-icon-sm">
                                    <i class="fa fa-eye"></i>
                                </a>';

                    $button .= '<a href="' . route('satuan.edit', $data->id_satuan) . '"
                                    class="btn btn-warning btn-icon btn-icon-sm">
                                    <i class="fa fa-pen"></i>
                                </a>';

                    $button .= '<form action="' . route('satuan.destroy', $data->id_satuan) . '" method="POST">
                                    ' . csrf_field() . '
                                    ' . method_field('DELETE') . '
                                    <button type="submit"
                                        class="btn btn-danger btn-icon btn-icon-sm">
                                    <button type="button"
                                        class="btn btn-danger btn-icon btn-icon-sm" onclick="confirmDelete(this)">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>';

                    $button .= '</div>';

                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
            }
        return view('content.satuan.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create ()
    {
        return view('content.satuan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SatuanRequest $request)
{
    $data = Satuan::create($request->validated());

    // 🔴 LOG ACTIVITY
    logActivity(
        'CREATE',
        'Menambahkan satuan barang: ' . $data->nama_satuan
    );

    return redirect()->route('satuan.index')
        ->with('success', 'Satuan barang berhasil ditambahkan.');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $satuan = Satuan::findOrFail($id);
        if (!$satuan) {
            return redirect()->route('satuan.index')->with('error', 'Satuan barang tidak ditemukan.');
        }
        return view('content.satuan.read', compact('satuan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $satuan = Satuan::findOrFail($id);
        if (!$satuan) {
            return redirect()->route('satuan.index')->with('error', 'Satuan barang tidak ditemukan.');
        }
        return view('content.satuan.edit', compact('satuan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SatuanRequest $request, string $id)
{
    $satuan = Satuan::findOrFail($id);
    $oldNama = $satuan->nama_satuan;

    $satuan->update($request->validated());

    // 🔴 LOG ACTIVITY
    logActivity(
        'UPDATE',
        'Mengubah satuan barang dari "' . $oldNama . '" menjadi "' . $satuan->nama_satuan . '"'
    );

    return redirect()->route('satuan.index')
        ->with('success', 'Satuan barang berhasil diperbarui.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $satuan = Satuan::findOrFail($id);
    $nama = $satuan->nama_satuan;

    $satuan->delete();

    // 🔴 LOG ACTIVITY
    logActivity(
        'DELETE',
        'Menghapus satuan barang: ' . $nama
    );

    return redirect()->route('satuan.index')
        ->with('success', 'Satuan barang berhasil dihapus.');
}

}
