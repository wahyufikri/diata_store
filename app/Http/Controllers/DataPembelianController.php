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
    if ($request->ajax()) {

        $data = Pembelian::with(['supplier', 'user'])
            ->latest();

        return DataTables::of($data)
            ->addIndexColumn()

            ->addColumn('supplier', function ($row) {
                return $row->supplier->nama_supplier ?? '-';
            })

            ->addColumn('user', function ($row) {
                return $row->user->name ?? '-';
            })

            ->addColumn('action', function ($row) {

                return '
                    <!-- DETAIL -->
                    <a href="' . route('pembelian.detail', $row->id_pembelian) . '"
                       class="btn btn-info btn-sm" title="Detail">
                        <i class="fas fa-eye"></i>
                    </a>

                    <!-- CICILAN -->
                    <a href="' . route('pembayaran.detail', $row->id_pembelian) . '"
                       class="btn btn-warning btn-sm" title="Cicilan">
                        <i class="fas fa-credit-card"></i>
                    </a>

                    <!-- HAPUS -->
                    <form action="' . route('pembelian.destroy', $row->id_pembelian) . '"
                          method="POST"
                          style="display:inline-block;"
                          onsubmit="return confirm(\'Yakin ingin menghapus data ini?\')">

                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '

                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                ';
            })

            ->rawColumns(['action'])
            ->make(true);
    }

    return view('content.data_transaksi_pembelian.index');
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

        // hapus pembelian
        // detail_pembelian akan terhapus otomatis (cascade)
        $pembelian->delete();

        return redirect()
            ->route('pembelian.index')
            ->with('success', 'Data pembelian berhasil dihapus');
    } catch (\Exception $e) {
        return redirect()
            ->route('pembelian.index')
            ->with('error', 'Data pembelian gagal dihapus');
    }
}


}
