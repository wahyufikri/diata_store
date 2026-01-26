<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailStokOpname;
use App\Models\LogStok;
use App\Models\Stok;
use App\Models\StokOpname;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class StokOpnameKasirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $barangTerpilih = null;

        if ($request->filled('barang')) {
            $barangTerpilih = Barang::select('id_barang', 'nama_barang', 'kode_barang')
                ->where('id_barang', $request->barang)
                ->first();
        }

        return view('content.stok_opname.kasir.index', compact('barangTerpilih'));
    }

    public function datatable(Request $request)
    {
        $barangId = $request->get('barang'); 

        $q = Barang::query()
            ->with('stok')
            ->when($barangId, function ($qr) use ($barangId) {
                $qr->where('id_barang', $barangId);
            })
            ->orderBy('nama_barang');

        return datatables()->of($q)
            ->addIndexColumn()
            ->addColumn('stok_opname', function ($b) {
                $stokSistem = (int) optional($b->stok)->jumlah_stok;

                return '<a href="' . route('stok_opname.kasir.create', $b->id_barang) . '" class="text-primary">'
                    . $stokSistem .
                '</a>';
            })
            ->addColumn('kode_barang', fn($b) => $b->kode_barang)
            ->addColumn('nama_barang', fn($b) => $b->nama_barang)
            ->addColumn('harga_beli', fn($b) => number_format($b->harga_beli, 0, ',', '.'))
            ->addColumn('harga_jual', fn($b) => number_format($b->harga_jual, 0, ',', '.'))
            ->rawColumns(['stok_opname'])
            ->make(true);
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create($id_barang)
    {
        $barang = Barang::where('id_barang', $id_barang)->firstOrFail();
        return view('content.stok_opname.kasir.create', compact('barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id_barang)
    {
        $request->validate([
            'stok_input' => ['required', 'integer', 'min:0'],
        ]);

        $barang = Barang::where('id_barang', $id_barang)->firstOrFail();
        $stokInput = (int) $request->stok_input;

        DB::transaction(function () use ($barang, $stokInput) {

            $today = now()->toDateString();

            // stok sistem saat ini
            $stok = Stok::firstOrCreate(
                ['id_barang' => $barang->id_barang],
                ['jumlah_stok' => 0]
            );

            $stokSistem = (int) $stok->jumlah_stok;
            $selisihQty = $stokInput - $stokSistem;

            $hargaModal   = (float) ($barang->harga_beli ?? 0);
            $nilaiSelisih = $selisihQty * $hargaModal;

            $header = StokOpname::create([
                'id_user'             => Auth::id(),
                'tanggal'             => $today,
                'status'              => 'disetujui',
                'approved_by'         => Auth::id(),
                'approved_at'         => now(),
                'total_nilai_selisih' => 0,
            ]);

            DetailStokOpname::create([
                'id_stok_opname' => $header->id_stok_opname,
                'id_barang'      => $barang->id_barang,
                'stok_sistem'    => $stokSistem,
                'stok_input'     => $stokInput,
                'selisih_qty'    => $selisihQty,
                'harga_modal'    => $hargaModal,
                'nilai_selisih'  => $nilaiSelisih,
                'jam'            => now()->format('H:i:s'),
            ]);

            $stok->update(['jumlah_stok' => $stokInput]);

            if ($selisihQty !== 0) {
                LogStok::create([
                    'id_barang'      => $barang->id_barang,
                    'jenis_mutasi'   => $selisihQty > 0 ? 'masuk' : 'keluar',
                    'jumlah_mutasi'  => abs($selisihQty),
                    'tanggal_mutasi' => $today,
                    'status'         => 'disetujui',
                    'keterangan'     => 'Stok Opname #' . $header->id_stok_opname,
                ]);
            }

            $header->total_nilai_selisih = (float) DetailStokOpname::where('id_stok_opname', $header->id_stok_opname)
                ->sum('nilai_selisih');
            $header->save();
        });

        return redirect()
            ->route('stok_opname.kasir.index')
            ->with('success', 'Stok opname berhasil disimpan & stok langsung diperbarui.');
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
