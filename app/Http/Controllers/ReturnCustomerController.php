<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\ReturnCustomer;
use App\Models\DetailReturnCustomer;

class ReturnCustomerController extends Controller
{
    public function create()
    {
        // siapkan session untuk detail
        if (!session()->has('return_items')) {
            session(['return_items' => []]);
        }

        return view('content.return_customer.form_return');
    }

    // Tambah item ke session
    public function addItem(Request $request)
    {
        $request->validate([
            'id_barang' => 'required',
            'quantity'  => 'required|numeric|min:1'
        ]);

        $barang = Barang::find($request->id_barang);
        if (!$barang) {
            return back()->with('error', 'Barang tidak ditemukan');
        }

        $harga = $barang->harga_jual;
        $subtotal = $harga * $request->quantity;

        // ambil session
        $items = session('return_items', []);

        $items[] = [
            'id_barang' => $barang->id_barang,
            'kode_barang' => $barang->kode_barang,
            'nama_barang' => $barang->nama_barang,
            'harga' => $harga,
            'quantity' => $request->quantity,
            'subtotal' => $subtotal,
        ];

        session(['return_items' => $items]);

        return back()->with('success', 'Item berhasil ditambahkan');
    }

    // Hapus 1 item
    public function removeItem($index)
    {
        $items = session('return_items', []);
        unset($items[$index]);
        session(['return_items' => array_values($items)]);

        return back()->with('success', 'Item berhasil dihapus');
    }

    // Hapus semua
    public function clearItems()
    {
        session()->forget('return_items');

        return back()->with('success', 'Semua item dihapus');
    }

    // Simpan transaksi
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

        // Simpan header
        $return = ReturnCustomer::create([
            'no_nota' => $request->no_nota,
            'id_barang' => null, // karena multi-item
            'tanggal' => $request->tanggal,
        ]);

        // Simpan detail
        foreach ($items as $item) {
            DetailReturnCustomer::create([
                'id_return_customer' => $return->id_return_customer,
                'quantity' => $item['quantity'],
                'harga' => $item['harga'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        // Clear session detail
        session()->forget('return_items');

        return redirect()->route('return.create')->with('success', 'Transaksi return berhasil disimpan');
    }
}
