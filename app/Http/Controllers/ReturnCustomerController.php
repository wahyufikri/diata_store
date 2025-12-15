<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;
use App\Models\Stok;
use App\Models\ReturnCustomer;
use App\Models\DetailReturnCustomer;

class ReturnCustomerController extends Controller
{
    public function create()
    {
        if (!session()->has('return_items')) {
            session(['return_items' => []]);
        }

        return view('content.return_customer.form_return');
    }

    public function getBarang(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required'
        ]);

        $barang = Barang::where('kode_barang', $request->kode_barang)->first();

        if (!$barang) {
            return response()->json([
                'status' => 'error',
                'message' => 'Barang tidak ditemukan'
            ]);
        }

        $stok = Stok::where('id_barang', $barang->id_barang)->first();

        return response()->json([
            'status' => 'ok',
            'nama_barang' => $barang->nama_barang,
            'stok' => $stok ? $stok->jumlah_stok : 0,
            'harga' => $barang->harga_jual,
            'id_barang' => $barang->id_barang
        ]);
    }

    public function addItem(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required',
            'quantity'    => 'required|numeric|min:1'
        ]);

        $barang = Barang::where('kode_barang', $request->kode_barang)->first();

        if (!$barang) {
            return response()->json([
                'status' => 'error',
                'message' => 'Barang tidak ditemukan'
            ]);
        }

        $items = session('return_items', []);

        $subtotal = $barang->harga_jual * $request->quantity;

        $items[] = [
            'id_barang'   => $barang->id_barang,
            'kode_barang' => $barang->kode_barang,
            'nama_barang' => $barang->nama_barang,
            'harga'       => $barang->harga_jual,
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
        return back();
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_nota' => 'required',
            'tanggal' => 'required|date',
        ]);

        $items = session('return_items', []);
        if (count($items) == 0) {
            return back()->with('error', 'Item masih kosong');
        }

        $total_return = array_sum(array_column($items, 'subtotal'));

        DB::beginTransaction();
        try {
            $return = ReturnCustomer::create([
                'no_nota' => $request->no_nota,
                'tanggal' => $request->tanggal,
                'id_user' => Auth::id(),
                'total_return'   => $total_return,
            ]);

            foreach ($items as $item) {
                DetailReturnCustomer::create([
                    'id_return_customer' => $return->id_return_customer,
                    'id_barang'          => $item['id_barang'],
                    'quantity'           => $item['quantity'],
                    'harga'              => $item['harga'],
                    'subtotal'           => $item['subtotal'],
                ]);

                $stok = Stok::where('id_barang', $item['id_barang'])->first();
                if ($stok) {
                    $stok->jumlah_stok += $item['quantity'];
                    $stok->save();
                }
            }

            DB::commit();

            session()->forget('return_items');

            return redirect()
                ->route('return.create')
                ->with('success', 'Return berhasil disimpan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }


}
