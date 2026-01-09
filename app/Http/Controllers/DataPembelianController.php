<?php

namespace App\Http\Controllers;

use App\Models\DetailPembelian;
use App\Models\Pembelian;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class DataPembelianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = Pembelian::with(['supplier', 'user'])
        ->orderBy('tanggal', 'desc');

    // FILTER TANGGAL (opsional, tapi disarankan)
    if ($request->filled('dari') && $request->filled('sampai')) {
        $query->whereBetween('tanggal', [
            $request->dari,
            $request->sampai
        ]);
    }

    $data = $query->get();

    return view('content.data_transaksi_pembelian.index', compact('data'));
}





    public function detail(Request $request, $id)
{
    if ($request->ajax()) {

        $data = DetailPembelian::with(['pembelian', 'barang'])
            ->where('id_pembelian', $id)
            ->select('detail_pembelian.*');

        return DataTables::of($data)
            ->addIndexColumn()

            ->addColumn('no_nota', function ($row) {
                return $row->pembelian->no_nota ?? '-';
            })

            ->addColumn('nama_barang', function ($row) {
                return $row->barang->nama_barang ?? '-';
            })

            ->addColumn('harga_beli', function ($row) {
                return 'Rp ' . number_format($row->harga_beli, 0, ',', '.');
            })

            ->addColumn('sub_total', function ($row) {
                return 'Rp ' . number_format($row->sub_total, 0, ',', '.');
            })

            ->addColumn('action', function ($row) {
                return '
                    <a href="#" class="btn btn-info btn-sm">
                        <i class="fas fa-eye"></i>
                    </a>

                    <form action="#" method="POST"
                          style="display:inline-block;"
                          onsubmit="return confirm(\'Yakin ingin menghapus data ini?\')">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                ';
            })

            ->rawColumns(['action'])
            ->make(true);
    }

    return view('content.data_transaksi_pembelian.detail', compact('id'));
}

public function detailPembayaran($id)
{
    $pembelian = Pembelian::with(['supplier', 'cicilan', 'details'])
        ->findOrFail($id);

    return view('content.data_transaksi_pembelian.cicilan', compact('pembelian'));
}


public function destroy($id)
{
    try {
        $pembelian = Pembelian::findOrFail($id);

        $noNota  = $pembelian->no_nota ?? '#' . $pembelian->id_pembelian;
        $tanggal = $pembelian->tanggal;

        // hapus pembelian
        $pembelian->delete();

        // 🔴 LOG ACTIVITY
        logActivity(
            'DELETE',
            'Menghapus transaksi pembelian ' . $noNota .
            ' tanggal ' . \Carbon\Carbon::parse($tanggal)->format('d-m-Y')
        );

        return redirect()
            ->route('pembelian.index')
            ->with('success', 'Data pembelian berhasil dihapus');
    } catch (\Exception $e) {

        // 🔴 LOG ERROR (OPSIONAL)
        logActivity(
            'ERROR',
            'Gagal menghapus transaksi pembelian ID ' . $id
        );

        return redirect()
            ->route('pembelian.index')
            ->with('error', 'Data pembelian gagal dihapus');
    }
}



}
