<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReturnCustomerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;
use App\Models\Stok;
use App\Models\ReturnCustomer;
use App\Models\DetailReturnCustomer;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;

class ReturnCustomerController extends Controller
{
    /* =========================
     * FORM CREATE
     * ========================= */
    public function create()
    {
        if (!session()->has('return_items')) {
            session(['return_items' => []]);
        }

        return view('content.return_customer.form_return');
    }

    /* =========================
     * SEARCH NOTA PENJUALAN
     * ========================= */
    public function searchNota(Request $request)
    {
        $query = $request->q;

        $returnedPenjualanIds = ReturnCustomer::pluck('id_penjualan')->toArray();

        $penjualans = Penjualan::with('member')
            ->where('no_nota', 'LIKE', "%{$query}%")
            ->whereNotIn('id_penjualan', $returnedPenjualanIds)
            ->limit(10)
            ->get();

        return response()->json(
            $penjualans->map(function ($p) {
                return [
                    'id_penjualan' => $p->id_penjualan,
                    'no_nota'      => $p->no_nota,
                    'tanggal'      => $p->tanggal,
                    'member'       => $p->member?->nama_member ?? 'Non Member'
                ];
            })
        );
    }

    /* =========================
     * SET PENJUALAN KE SESSION
     * ========================= */
    public function setPenjualan(Request $request)
    {
        $penjualan = Penjualan::with('member')->find($request->id_penjualan);

        if ($penjualan) {
            session([
                'id_penjualan_selected' => $penjualan->id_penjualan,
                'penjualan_data' => [
                    'no_nota' => $penjualan->no_nota,
                    'tanggal' => $penjualan->tanggal,
                    'member'  => $penjualan->member?->nama_member ?? 'Non Member'
                ]
            ]);
        }

        return response()->json(['status' => 'ok']);
    }

    /* =========================
     * SEARCH BARANG DARI PENJUALAN
     * ========================= */
    public function searchBarangFromPenjualan(Request $request)
    {
        $query = $request->q;
        $idPenjualan = $request->id_penjualan;

        if (!$idPenjualan) {
            return response()->json([]);
        }

        $details = DetailPenjualan::with('barang')
            ->where('id_penjualan', $idPenjualan)
            ->whereHas('barang', function ($q) use ($query) {
                $q->where('nama_barang', 'LIKE', "%{$query}%")
                  ->orWhere('kode_barang', 'LIKE', "%{$query}%");
            })
            ->get();

        return response()->json(
            $details->map(function ($d) {
                $hargaSetelahDiskon = $d->subtotal / $d->qty;

                return [
                    'id_barang'    => $d->barang->id_barang,
                    'kode_barang'  => $d->barang->kode_barang,
                    'nama_barang'  => $d->barang->nama_barang,
                    'harga_satuan' => $d->harga_jual,
                    'harga_jual'   => $hargaSetelahDiskon,
                    'qty_jual'     => $d->qty
                ];
            })
        );
    }

    /* =========================
     * ADD ITEM RETURN (SESSION)
     * ========================= */
    public function addItem(ReturnCustomerRequest $request)
    {
        $idPenjualan = session('id_penjualan_selected');

        if (!$idPenjualan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pilih no nota terlebih dahulu'
            ]);
        }

        $barang = Barang::where('kode_barang', $request->kode_barang)->firstOrFail();

        $detail = DetailPenjualan::where('id_penjualan', $idPenjualan)
            ->where('id_barang', $barang->id_barang)
            ->firstOrFail();

        if ($request->quantity > $detail->qty) {
            return response()->json([
                'status' => 'error',
                'message' => 'Qty return melebihi qty penjualan'
            ]);
        }

        $hargaSetelahDiskon = $detail->subtotal / $detail->qty;
        $subtotalReturn = $hargaSetelahDiskon * $request->quantity;

        $items = session('return_items', []);
        $items[] = [
            'id_barang'    => $barang->id_barang,
            'kode_barang'  => $barang->kode_barang,
            'nama_barang'  => $barang->nama_barang,
            'harga_satuan' => $detail->harga_jual,
            'harga_jual'   => $hargaSetelahDiskon,
            'quantity'     => $request->quantity,
            'subtotal'     => $subtotalReturn
        ];

        session(['return_items' => $items]);

        return response()->json(['status' => 'ok']);
    }

    /* =========================
     * REMOVE ITEM
     * ========================= */
    public function removeItem($index)
    {
        $items = session('return_items', []);
        unset($items[$index]);
        session(['return_items' => array_values($items)]);

        return back();
    }

    /* =========================
     * CLEAR SESSION
     * ========================= */
    public function clearItems()
    {
        session()->forget([
            'return_items',
            'id_penjualan_selected',
            'penjualan_data'
        ]);

        return back();
    }

    /* =========================
     * STORE RETURN CUSTOMER
     * ========================= */
    public function store(ReturnCustomerRequest $request)
    {
        $items = session('return_items', []);

        if (count($items) === 0) {
            return back()->with('error', 'Item return masih kosong');
        }

        DB::beginTransaction();
        try {

            $return = ReturnCustomer::create([
                'tanggal'      => $request->tanggal,
                'id_user'      => Auth::id(),
                'id_penjualan' => session('id_penjualan_selected'),
                'total_return' => collect($items)->sum('subtotal')
            ]);

            foreach ($items as $item) {

                DetailReturnCustomer::create([
                    'id_return_customer' => $return->id_return_customer,
                    'id_barang'          => $item['id_barang'],
                    'quantity'           => $item['quantity'],
                    'harga_satuan'       => $item['harga_satuan'],
                    'harga_jual'         => $item['harga_jual'],
                    'subtotal'           => $item['subtotal']
                ]);

                // ✅ STOK BERTAMBAH (AMAN)
                $stok = Stok::firstOrCreate(
                    ['id_barang' => $item['id_barang']],
                    ['jumlah_stok' => 0]
                );

                $stok->increment('jumlah_stok', $item['quantity']);
            }
            // 🔴 LOG ACTIVITY - CREATE RETURN CUSTOMER
logActivity(
    'CREATE',
    'Return customer berhasil. No Nota: '
    . (session('penjualan_data.no_nota') ?? '-')
    . ', Total Return: Rp '
    . number_format($return->total_return, 0, ',', '.')
);


            DB::commit();

            session()->forget([
                'return_items',
                'id_penjualan_selected',
                'penjualan_data'
            ]);

            return redirect('/data_return_customer')
                ->with('success', 'Return customer berhasil disimpan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
