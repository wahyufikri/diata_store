<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Suplier;
use App\Models\Barang;
use App\Models\CicilanPembayaran;
use App\Models\DetailPembelian;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use App\Models\KasKeluar;



class PembelianController extends Controller
{



    public function show($id)
    {
        // wahyu
        return 'Halaman detail pembelian ID: ' . $id;
    }

    public function create(Request $request)
    {
        if ($request->get('mode') !== 'continue') {
        session()->forget('pembelian_id_supplier');
        session()->forget('cart_pembelian'); 
        }
        $suppliers = Suplier::all();
        $cart = session()->get('cart_pembelian', []);
        $noNota = 'PB-' . now()->format('Ymd-His');
        $tanggal = now()->toDateString();

        $subtotal = array_sum(array_map(function ($item) {
            return (float)($item['sub_total'] ?? 0);
        }, $cart));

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

        $qty   = (int) $data['qty'];
        $harga = (float) $data['harga_beli'];
        $diskon = (float) ($data['diskon'] ?? 0);

        $gross = $harga * $qty;
        $subTotal = $gross - ($gross * ($diskon / 100));

        $stokTotal = (int) Stok::where('id_barang', $barang->id_barang)->sum('jumlah_stok');

        $cart = session()->get('cart_pembelian', []);

        if (isset($cart[$barang->id_barang])) {
            $cart[$barang->id_barang]['qty'] += $qty;
            $cart[$barang->id_barang]['harga_beli'] = $harga;
            $cart[$barang->id_barang]['diskon'] = $diskon;
            $cart[$barang->id_barang]['stok'] = $stokTotal;

            $gross2 = $harga * $cart[$barang->id_barang]['qty'];
            $cart[$barang->id_barang]['sub_total'] = $gross2 - ($gross2 * ($diskon / 100));
        } else {
            $cart[$barang->id_barang] = [
                'id_barang'   => $barang->id_barang,
                'kode_barang' => $barang->kode_barang ?? '-',
                'nama_barang' => $barang->nama_barang ?? '-',
                'stok'        => $stokTotal,
                'qty'         => $qty,
                'harga_beli'  => $harga,
                'diskon'      => $diskon,
                'sub_total'   => $subTotal,
            ];
        }

        session()->put('cart_pembelian', $cart);

        return redirect()->route('pembelian.create', ['mode' => 'continue'])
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
        session()->forget('pembelian_id_supplier');

        return redirect()->back()->with('success', 'Keranjang dikosongkan.');
    }

    public function store(Request $request)
    {
        $idUser = Auth::id();
        if (!$idUser) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $request->validate([
            'id_supplier' => 'required|exists:supliers,id_supplier', // sesuaikan nama tabel supplier kamu
            'diskon_global' => 'nullable|numeric|min:0|max:100',
            'ppn_global' => 'nullable|numeric|min:0|max:100',
            'bayar_awal' => 'nullable|numeric|min:0',
            'keterangan_bayar' => 'nullable|string|max:255',
        ]);

        $cart = session()->get('cart_pembelian', []);
        if (count($cart) === 0) {
            return redirect()->back()->with('error', 'Keranjang pembelian masih kosong.');
        }

        $diskonGlobal = (float) ($request->diskon_global ?? 0);
        $ppnGlobal = (float) ($request->ppn_global ?? 0);
        $bayarAwal = (float) ($request->bayar_awal ?? 0);

        // HITUNG SUBTOTAL DARI CART (SERVER SIDE)
        $subtotal = array_sum(array_map(function ($item) {
            return (float) $item['sub_total'];
        }, $cart));

        // HITUNG TOTAL TAGIHAN (SERVER SIDE) - ini source of truth
        $diskonRp = $subtotal * ($diskonGlobal / 100);
        $dpp = $subtotal - $diskonRp;
        $ppnRp = $dpp * ($ppnGlobal / 100);
        $totalTagihan = $dpp + $ppnRp;

        // RULES: bayar tidak boleh melebihi total
        if ($bayarAwal > $totalTagihan) {
            return redirect()->back()->with('error', 'Pembayaran tidak boleh melebihi total tagihan.');
        }

        DB::transaction(function () use ($request, $cart, $idUser, $diskonGlobal, $ppnGlobal, $bayarAwal, $totalTagihan) {

            // 1) HEADER PEMBELIAN
            $pembelian = Pembelian::create([
                'id_user'     => $idUser,
                'no_nota'     => 'PB-' . now()->format('YmdHis'),
                'tanggal'     => now()->toDateString(),
                'id_supplier' => $request->id_supplier,
                'diskon'      => $diskonGlobal,
                'ppn'         => $ppnGlobal,
            ]);

            // 2) DETAIL + UPDATE STOK
            foreach ($cart as $item) {
                DetailPembelian::create([
                    'id_pembelian' => $pembelian->id_pembelian,
                    'id_barang'    => $item['id_barang'],
                    'qty'          => (int) $item['qty'],
                    'harga_beli'   => (float) $item['harga_beli'],
                    'diskon'       => (float) ($item['diskon'] ?? 0),
                    'sub_total'    => (float) $item['sub_total'],
                ]);

                // ✅ REVISI: update harga beli barang dari transaksi pembelian
                Barang::where('id_barang', $item['id_barang'])
                    ->update(['harga_beli' => (float) $item['harga_beli']]);

                // UPDATE STOK (tabel stok: jumlah_stok)
                $stokRow = Stok::firstOrCreate(
                    ['id_barang' => $item['id_barang']],
                    ['jumlah_stok' => 0]
                );

                $stokRow->increment('jumlah_stok', (int) $item['qty']);
            }


            // 3) SIMPAN CICILAN / DP JIKA ADA BAYAR
        if ($bayarAwal > 0) {

            // 3A) Simpan cicilan / DP
            CicilanPembayaran::create([
                'id_pembelian'  => $pembelian->id_pembelian,
                'tanggal_bayar' => now()->toDateString(),
                'jumlah_bayar'  => $bayarAwal,
                'keterangan'    => $request->keterangan_bayar ?: 'DP',
            ]);

            // 3B) CATAT KE BUKU KAS (KAS KELUAR)
            KasKeluar::create([
                'tanggal'            => now()->toDateString(),
                'jumlah_pengeluaran' => $bayarAwal,
                'keterangan'         => 'Pembelian ' . $pembelian->no_nota .
                                        ' - Supplier ID: ' . $request->id_supplier,
            ]);
        }
        logActivity(
                'CREATE',
                'Menyimpan transaksi pembelian ' . $pembelian->no_nota .
                ' | Total: ' . number_format($totalTagihan, 0, ',', '.')
            );

        });

        session()->forget('cart_pembelian');
        session()->forget('pembelian_id_supplier'); 


        return redirect()->route('pembelian.index')
            ->with('success', 'Transaksi pembelian berhasil disimpan.');
    }



    public function ajaxBarangLookup(Request $request)
    {
        $request->validate([
            'field' => 'required|in:kode_barang,nama_barang',
            'value' => 'required|string',
        ]);

        $field = $request->field;
        $value = trim($request->value);

        if (mb_strlen($value) < 2) {
            return response()->json(['ok' => false, 'message' => 'Input terlalu pendek']);
        }

        $query = Barang::query();

        if ($field === 'kode_barang') {
            $query->where('kode_barang', $value)
                ->orWhere('kode_barang', 'like', $value . '%');
        } else {
            $query->where('nama_barang', 'like', $value . '%');
        }

        $barang = $query->orderBy('id_barang')->first();

        if (!$barang) {
            return response()->json(['ok' => false, 'message' => 'Barang tidak ditemukan']);
        }

        $stokTotal = (int) \App\Models\Stok::where('id_barang', $barang->id_barang)->sum('jumlah_stok');

        return response()->json([
            'ok' => true,
            'data' => [
                'id_barang'   => $barang->id_barang,
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang,
                'harga_beli'  => (float) $barang->harga_beli,
                'stok'        => $stokTotal,
            ]
        ]);
    }

    public function ajaxBarangSearch(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        if (mb_strlen($q) < 2) {
            return response()->json(['ok' => true, 'data' => []]);
        }

        $items = Barang::query()
            ->where('nama_barang', 'like', $q . '%')
            ->orWhere('nama_barang', 'like', '%' . $q . '%')
            ->orderBy('nama_barang')
            ->limit(10)
            ->get(['id_barang', 'kode_barang', 'nama_barang', 'harga_beli']);

        $ids = $items->pluck('id_barang')->all();

        $stokMap = \App\Models\Stok::query()
            ->whereIn('id_barang', $ids)
            ->selectRaw('id_barang, SUM(jumlah_stok) as stok_total')
            ->groupBy('id_barang')
            ->pluck('stok_total', 'id_barang');

        $data = $items->map(function ($b) use ($stokMap) {
            return [
                'id_barang' => $b->id_barang,
                'kode_barang' => $b->kode_barang,
                'nama_barang' => $b->nama_barang,
                'harga_beli' => (float) $b->harga_beli,
                'stok' => (int) ($stokMap[$b->id_barang] ?? 0),
            ];
        })->values();

        return response()->json(['ok' => true, 'data' => $data]);
    }


    public function setSupplierSession(Request $request)
    {
        $request->validate([
            'id_supplier' => 'nullable|exists:supliers,id_supplier',
        ]);

        if ($request->filled('id_supplier')) {
            session(['pembelian_id_supplier' => $request->id_supplier]);
        } else {
            session()->forget('pembelian_id_supplier');
        }

        return response()->json(['ok' => true]);
    }




}
