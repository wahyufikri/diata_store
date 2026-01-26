<?php

namespace App\Http\Controllers;

use App\Models\Stok;
use Illuminate\Http\Request;

class StokController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $dataStok = Stok::with(['barang'])->whereHas('barang')->select('id_barang','jumlah_stok');
            return datatables()->of($dataStok)
                ->addIndexColumn()
                ->addColumn('nama_barang', function ($data) {
                    return $data->barang->nama_barang ?? '-';
                })
                ->addColumn('action', function ($data) {
                    $button = '<div class="d-flex gap-1">';

                    $button .= '<a href="' . route('barang.show', $data->id_barang) . '"
                                    class="btn btn-info btn-icon btn-icon-sm">
                                    <i class="fa fa-eye"></i>
                                </a>';

                    $button .= '</div>';

                    return $button;
                })
                ->make(true);

        }
        return view('content.stok.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
