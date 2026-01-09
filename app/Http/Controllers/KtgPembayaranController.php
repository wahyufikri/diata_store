<?php

namespace App\Http\Controllers;

use App\Http\Requests\KtgPembayaranRequest;
use App\Models\KtgPembayaran;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class KtgPembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(KtgPembayaran::select('id_ktg_pembayaran', 'nama_pembayaran'))
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    return '
                    <a href="' .
                        route('ktg-pembayaran.show', $row->id_ktg_pembayaran) .
                        '" class="btn btn-info btn-icon btn-icon-sm"><i class="fa fa-eye"></i></a>
                    <a href="' .
                        route('ktg-pembayaran.edit', $row->id_ktg_pembayaran) .
                        '" class="btn btn-warning btn-icon btn-icon-sm"><i class="fa fa-pen"></i></a>
                    <form action="' .
                        route('ktg-pembayaran.destroy', $row->id_ktg_pembayaran) .
                        '" method="POST" style="display:inline">
                        ' .
                        csrf_field() .
                        method_field('DELETE') .
                        '
                        <button class="btn btn-danger btn-icon btn-icon-sm"><i class="fa fa-trash"></i></button>
                    </form>
                ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('content.kategori_pembayaran.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.kategori_pembayaran.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(KtgPembayaranRequest $request)
    {
        $ktgPembayaran = KtgPembayaran::create($request->validated());

        // 🔴 LOG ACTIVITY
        logActivity(
            'CREATE',
            'Menambahkan kategori pembayaran: ' . $ktgPembayaran->nama_pembayaran
        );

        return redirect()
            ->route('ktg-pembayaran.index')
            ->with('success', 'Kategori pembayaran berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ktgPembayaran = KtgPembayaran::findOrFail($id);
        if (! $ktgPembayaran) {
            return redirect()->route('ktg-pembayaran.index')->with('error', 'Kategori pembayaran tidak ditemukan.');
        }

        return view('content.kategori_pembayaran.read', compact('ktgPembayaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $ktgPembayaran = KtgPembayaran::findOrFail($id);
        if (! $ktgPembayaran) {
            return redirect()->route('ktg-pembayaran.index')->with('error', 'Kategori pembayaran tidak ditemukan.');
        }

        return view('content.kategori_pembayaran.edit', compact('ktgPembayaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(KtgPembayaranRequest $request, string $id)
    {
        $ktgPembayaran = KtgPembayaran::findOrFail($id);

        $ktgPembayaran->update($request->validated());

        // 🔴 LOG ACTIVITY
        logActivity(
            'UPDATE',
            'Memperbarui kategori pembayaran ID: ' . $ktgPembayaran->id_ktg_pembayaran
        );

        return redirect()
            ->route('ktg-pembayaran.index')
            ->with('success', 'Kategori pembayaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ktgPembayaran = KtgPembayaran::findOrFail($id);

        $nama = $ktgPembayaran->nama_pembayaran;

        $ktgPembayaran->delete();

        // 🔴 LOG ACTIVITY
        logActivity(
            'DELETE',
            'Menghapus kategori pembayaran: ' . $nama
        );

        return redirect()
            ->route('ktg-pembayaran.index')
            ->with('success', 'Kategori pembayaran berhasil dihapus.');
    }
}
