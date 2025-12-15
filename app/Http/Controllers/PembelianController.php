<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Suplier;
use App\Models\Barang;
use App\Models\DetailPembelian;
use App\Models\Stok; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PembelianController extends Controller
{
    public function create()
    {
        $suppliers = Suplier::all();
        $cart = session()->get('cart_pembelian', []);
        $noNota = 'PB-' . now()->format('Ymd-His');
        $tanggal = now()->toDateString();

        // subtotal transaksi (sum sub_total item)
        $subtotal = array_sum(array_map(function ($item) {
            return (float)($item['sub_total'] ?? 0);
        }, $cart));

        // diskon & ppn global (GET)
        $diskonGlobal = (float) request('diskon_global', 0);
        $ppnGlobal    = (float) request('ppn_global', 0);

        $diskonGlobalRp = $subtotal * ($diskonGlobal / 100);
        $dpp = $subtotal - $diskonGlobalRp;
        $ppnRp = $dpp * ($ppnGlobal / 100);
        $totalTagihan = $dpp + $ppnRp;

        return view('content.pembelian.create', compact(
            'suppliers',
            'cart',
            'noNota',
            'tanggal',
            'subtotal',
            'diskonGlobal',
            'ppnGlobal',
            'totalTagihan'
        ));
    }

    public function cartAdd(Request $request)
    {
        $data = $request->validate([
            'id_barang'  => 'required|exists:barang,id_barang',
            'qty'        => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:0',
            'diskon'     => 'nullable|numeric|min:0|max:100',
        ]);

        $barang = Barang::where('id_barang', $data['id_barang'])->firstOrFail();

        $qty = (int)$data['qty'];
        $harga = (float)$data['harga_beli'];
        $diskon = (float)($data['diskon'] ?? 0);

        // subtotal item
        $gross = $harga * $qty;
        $subTotal = $gross - ($gross * ($diskon / 100));

        // ambil stok dari tabel stok (hasMany) -> SUM
        // NOTE: ganti 'stok_barang' & 'stok' kalau nama tabel/kolom berbeda
        $stokTotal = Stok::where('id_barang', $barang->id_barang)->sum('jumlah_stok');

        $cart = session()->get('cart_pembelian', []);

        if (isset($cart[$barang->id_barang])) {
            $cart[$barang->id_barang]['qty'] += $qty;
            $cart[$barang->id_barang]['harga_beli'] = $harga;
            $cart[$barang->id_barang]['diskon'] = $diskon;

            $gross2 = $cart[$barang->id_barang]['harga_beli'] * $cart[$barang->id_barang]['qty'];
            $cart[$barang->id_barang]['sub_total'] = $gross2 - ($gross2 * ($cart[$barang->id_barang]['diskon'] / 100));
        } else {
            $cart[$barang->id_barang] = [
                'id_barang'   => $barang->id_barang,
                'kode_barang' => $barang->kode_barang ?? '-',
                'nama_barang' => $barang->nama_barang ?? '-',
                'stok'        => (int)$stokTotal, // readonly display
                'qty'         => $qty,
                'harga_beli'  => $harga,
                'diskon'      => $diskon,
                'sub_total'   => $subTotal,
            ];
        }

        session()->put('cart_pembelian', $cart);

        return redirect()->route('pembelian.create')
            ->with('success', 'Item ditambahkan.');
    }

    public function cartRemove(Request $request)
    {
        $request->validate([
            'id_barang' => 'required'
        ]);

        $cart = session()->get('cart_pembelian', []);
        unset($cart[$request->id_barang]);
        session()->put('cart_pembelian', $cart);

        return redirect()->back()->with('success', 'Item dihapus.');
    }

    public function cartClear()
    {
        session()->forget('cart_pembelian');
        return redirect()->back()->with('success', 'Keranjang dikosongkan.');
    }

    public function store(Request $request)
    {
        // pastikan login
        $idUser = Auth::id();
        if (!$idUser) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // NOTE: validasi tabel supplier harus sesuai DB kamu.
        // Kalau tabelnya bukan "supliers", ganti sesuai yang benar.
        $request->validate([
            'id_supplier'   => 'required|exists:supliers,id_supplier',
            'diskon_global' => 'nullable|numeric|min:0|max:100',
            'ppn_global'    => 'nullable|numeric|min:0|max:100',
        ]);

        $cart = session()->get('cart_pembelian', []);
        if (count($cart) === 0) {
            return redirect()->back()->with('error', 'Keranjang pembelian masih kosong.');
        }

        $diskonGlobal = (float) ($request->diskon_global ?? 0);
        $ppnGlobal    = (float) ($request->ppn_global ?? 0);

        DB::transaction(function () use ($request, $cart, $diskonGlobal, $ppnGlobal, $idUser) {

            $pembelian = Pembelian::create([
                'id_user'     => $idUser,
                'no_nota'     => 'PB-' . now()->format('YmdHis'),
                'tanggal'     => now()->toDateString(),
                'id_supplier' => $request->id_supplier,
                'diskon'      => $diskonGlobal,
                'ppn'         => $ppnGlobal,
            ]);

            foreach ($cart as $item) {
                DetailPembelian::create([
                    'id_pembelian' => $pembelian->id_pembelian,
                    'id_barang'    => $item['id_barang'],
                    'qty'          => $item['qty'],
                    'harga_beli'   => $item['harga_beli'],
                    'diskon'       => $item['diskon'],
                    'sub_total'    => $item['sub_total'],
                ]);

                // update stok ke tabel stok (bukan ke barang)
                // NOTE: asumsi kolom stok = 'stok'
                $stokRow = Stok::firstOrCreate(
                    ['id_barang' => $item['id_barang']],
                    ['stok' => 0]
                );

                $stokRow->increment('jumlah_stok', (int)$item['qty']);
            }
        });

        session()->forget('cart_pembelian');

        return redirect()->route('pembelian.create')
            ->with('success', 'Transaksi pembelian berhasil disimpan.');
    }
}
