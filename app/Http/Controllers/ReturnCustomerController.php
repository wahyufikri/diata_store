<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReturnCustomerRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;
use App\Models\Stok;
use App\Models\ReturnCustomer;
use App\Models\DetailReturnCustomer;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;

class ReturnCustomerController extends Controller
{
    public function create()
    {
        if (!session()->has('return_items')) {
            session(['return_items' => []]);
        }

        return view('content.return_customer.form_return');
    }

    // Search No Nota Penjualan
    public function searchNota(Request $request)
    {
        $query = $request->get('q');

        // Ambil semua id_penjualan yang sudah ada di return_customer
        $returnedPenjualanIds = ReturnCustomer::pluck('id_penjualan')->toArray();

        $penjualans = Penjualan::with(['member'])
            ->where('no_nota', 'LIKE', "%{$query}%")
            ->whereNotIn('id_penjualan', $returnedPenjualanIds) // Exclude yang sudah di-return
            ->limit(10)
            ->get();

        $results = $penjualans->map(function($penjualan) {
            return [
                'id_penjualan' => $penjualan->id_penjualan,
                'no_nota' => $penjualan->no_nota,
                'tanggal' => $penjualan->tanggal,
                'id_member' => $penjualan->id_member,
                'member' => $penjualan->member ? $penjualan->member->nama_member : 'Non Member'
            ];
        });

        return response()->json($results);
    }

    // Set Penjualan yang dipilih ke session
    public function setPenjualan(Request $request)
    {
        // Ambil data lengkap penjualan
        $penjualan = Penjualan::with(['member'])->find($request->id_penjualan);

        if ($penjualan) {
            session([
                'id_penjualan_selected' => $penjualan->id_penjualan,
                'penjualan_data' => [
                    'no_nota' => $penjualan->no_nota,
                    'tanggal' => $penjualan->tanggal,
                    'id_member' => $penjualan->id_member,
                    'member' => $penjualan->member ? $penjualan->member->nama_member : 'Non Member'
                ]
            ]);
        }

        return response()->json(['status' => 'ok']);
    }

    // Search Barang dari Detail Penjualan
    public function searchBarangFromPenjualan(Request $request)
    {
        $query = $request->get('q');
        $idPenjualan = $request->get('id_penjualan');

        if (!$idPenjualan) {
            return response()->json([]);
        }

        // Ambil detail penjualan berdasarkan id_penjualan
        $detailPenjualans = DetailPenjualan::with(['barang'])
            ->where('id_penjualan', $idPenjualan)
            ->whereHas('barang', function($q) use ($query) {
                $q->where('nama_barang', 'LIKE', "%{$query}%")
                  ->orWhere('kode_barang', 'LIKE', "%{$query}%");
            })
            ->get();

        $results = $detailPenjualans->map(function($detail) {
            return [
                'id_barang' => $detail->barang->id_barang,
                'kode_barang' => $detail->barang->kode_barang,
                'nama_barang' => $detail->barang->nama_barang,
                'harga' => $detail->harga_jual,
                'qty_jual' => $detail->qty
            ];
        });

        return response()->json($results);
    }

    // Get Barang dari Penjualan by Kode
    public function getBarangFromPenjualan(Request $request)
    {
        $idPenjualan = $request->id_penjualan;
        $kodeBarang = $request->kode_barang;

        if (!$idPenjualan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pilih no nota terlebih dahulu'
            ]);
        }

        $barang = Barang::where('kode_barang', $kodeBarang)->first();

        if (!$barang) {
            return response()->json([
                'status' => 'error',
                'message' => 'Barang tidak ditemukan'
            ]);
        }

        // Cek apakah barang ada di detail penjualan
        $detailPenjualan = DetailPenjualan::where('id_penjualan', $idPenjualan)
            ->where('id_barang', $barang->id_barang)
            ->first();

        if (!$detailPenjualan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Barang tidak ada di penjualan ini'
            ]);
        }

        return response()->json([
            'status' => 'ok',
            'nama_barang' => $barang->nama_barang,
            'qty_jual' => $detailPenjualan->qty,
            'harga' => $detailPenjualan->harga_jual,
            'id_barang' => $barang->id_barang
        ]);
    }

    public function addItem(ReturnCustomerRequest $request)
    {
        $idPenjualan = session('id_penjualan_selected');

        if (!$idPenjualan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pilih no nota terlebih dahulu'
            ]);
        }

        $barang = Barang::where('kode_barang', $request->kode_barang)->first();

        if (!$barang) {
            return response()->json([
                'status' => 'error',
                'message' => 'Barang tidak ditemukan'
            ]);
        }

        // Cek di detail penjualan
        $detailPenjualan = DetailPenjualan::where('id_penjualan', $idPenjualan)
            ->where('id_barang', $barang->id_barang)
            ->first();

        if (!$detailPenjualan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Barang tidak ada di penjualan ini'
            ]);
        }

        // Validasi qty return tidak boleh lebih dari qty jual
        if ($request->quantity > $detailPenjualan->qty) {
            return response()->json([
                'status' => 'error',
                'message' => 'Qty return tidak boleh lebih dari qty penjualan'
            ]);
        }

        $items = session('return_items', []);
        $subtotal = $detailPenjualan->harga_jual * $request->quantity;

        $items[] = [
            'id_barang'   => $barang->id_barang,
            'kode_barang' => $barang->kode_barang,
            'nama_barang' => $barang->nama_barang,
            'harga'       => $detailPenjualan->harga_jual,
            'quantity'    => $request->quantity,
            'subtotal'    => $subtotal
        ];

        session(['return_items' => $items]);

        return response()->json(['status' => 'ok']);
    }

    public function removeItem($index)
    {
        $items = session('return_items', []);
        unset($items[$index]);
        session(['return_items' => array_values($items)]);

        return back();
    }

    public function clearItems()
    {
        session()->forget('return_items');
        session()->forget('id_penjualan_selected');
        session()->forget('penjualan_data'); // Tambahan: hapus data penjualan
        return back();
    }

    public function store(ReturnCustomerRequest $request)
    {
        $items = session('return_items', []);
        if (count($items) === 0) {
            return back()->with('error', 'Item masih kosong');
        }

        $idPenjualan = session('id_penjualan_selected'); // Ambil dari session
        if (!$idPenjualan) {
            return back()->with('error', 'No nota penjualan harus dipilih');
        }

        $total_return = collect($items)->sum('subtotal');

        DB::beginTransaction();
        try {
            $return = ReturnCustomer::create([
                'tanggal' => $request->tanggal,
                'id_user' => Auth::id(),
                'id_penjualan' => $idPenjualan,
                'total_return' => $total_return,
            ]);

            foreach ($items as $item) {
                DetailReturnCustomer::create([
                    'id_return_customer' => $return->id_return_customer,
                    'id_barang' => $item['id_barang'],
                    'quantity' => $item['quantity'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['subtotal'],
                ]);

                $stok = Stok::where('id_barang', $item['id_barang'])->first();
                if ($stok) {
                    $stok->increment('jumlah_stok', $item['quantity']);
                }
            }

            DB::commit();
            session()->forget('return_items');
            session()->forget('id_penjualan_selected');
            session()->forget('penjualan_data');

            return redirect()
                ->route('return.create')
                ->with('success', 'Return berhasil disimpan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
