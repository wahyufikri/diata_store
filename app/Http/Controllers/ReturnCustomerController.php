<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReturnCustomerRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;
use App\Models\Stok;
use App\Models\ReturnCustomer;
use App\Models\DetailReturnCustomer;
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

    public function searchBarang(Request $request)
    {
        $query = $request->get('q');

        $barangs = Barang::where('nama_barang', 'LIKE', "%{$query}%")
            ->orWhere('kode_barang', 'LIKE', "%{$query}%")
            ->limit(10)
            ->get();

        $results = $barangs->map(function($barang) {
            $stok = Stok::where('id_barang', $barang->id_barang)->first();

            return [
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang,
                'harga_jual' => $barang->harga_jual,
                'stok' => $stok?->jumlah_stok ?? 0
            ];
        });

        return response()->json($results);
    }

    public function getBarang(ReturnCustomerRequest $request)
    {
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
            'stok' => $stok?->jumlah_stok ?? 0,
            'harga' => $barang->harga_jual,
            'id_barang' => $barang->id_barang
        ]);
    }

    public function addItem(ReturnCustomerRequest $request)
    {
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

    public function store(ReturnCustomerRequest $request)
    {
        $items = session('return_items', []);
        if (count($items) === 0) {
            return back()->with('error', 'Item masih kosong');
        }

        $total_return = collect($items)->sum('subtotal');

        DB::beginTransaction();
        try {
            $return = ReturnCustomer::create([
                'no_nota' => $request->no_nota,
                'tanggal' => $request->tanggal,
                'id_user' => Auth::id(),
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

            return redirect()
                ->route('return.create')
                ->with('success', 'Return berhasil disimpan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
