<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPembelian;
use App\Models\DetailReturnSupplier;
use App\Models\Pembelian;
use App\Models\ReturnSupplier;
use App\Models\Suplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReturnSupplierController extends Controller
{
    private string $cartKey  = 'rs_cart_items';
    private string $draftKey = 'rs_draft_header';

    private function initSession(): void
    {
        if (!session()->has($this->cartKey)) {
            session([$this->cartKey => []]);
        }

        if (!session()->has($this->draftKey)) {
            session([$this->draftKey => [
                'id_pembelian'   => null,
                'no_data'        => null, // no_nota pembelian
                'tanggal'        => date('Y-m-d'),
                'id_supplier'    => null,
                'nama_supplier'  => null,
            ]]);
        }
    }

    private function saveDraft(array $data): void
    {
        $this->initSession();
        session([$this->draftKey => array_merge(session($this->draftKey), $data)]);
    }

    public function index()
    {
        $data = ReturnSupplier::with('supplier')
            ->orderBy('tanggal', 'desc')
            ->paginate(20);

        return view('content.return_supplier.index', compact('data'));
    }

    public function create()
    {
        $this->initSession();

        $draft = session($this->draftKey);
        $cart  = session($this->cartKey, []);
        $subtotal = array_sum(array_map(fn($x) => (float)$x['subtotal'], $cart));

        $suppliers = Suplier::orderBy('nama_supplier')->get();

        return view('content.return_supplier.create', compact('draft', 'cart', 'subtotal', 'suppliers'));
    }

    public function show($id)
    {
        $data = ReturnSupplier::with(['supplier', 'details.barang'])
            ->findOrFail($id);

        return view('content.data_return_supplier.index', compact('data'));
    }

    public function searchSupplier(Request $request)
    {
        $q = trim((string)$request->query('q', ''));

        return response()->json(
            Suplier::query()
                ->when($q !== '', fn($qq) => $qq->where('nama_supplier', 'like', "%{$q}%"))
                ->orderBy('nama_supplier')
                ->limit(10)
                ->get(['id_supplier', 'nama_supplier'])
        );
    }

    public function searchPembelian(Request $request)
    {
        $q = trim((string)$request->query('q', ''));
        $idSupplier = (int) $request->query('id_supplier', 0);

        $query = Pembelian::query()
            // buang nota yang sudah ada di return_suppliers (karena 1 nota 1 return)
            ->whereNotIn('no_nota', ReturnSupplier::query()->select('no_data'));

        if ($idSupplier > 0) {
            $query->where('id_supplier', $idSupplier);
        }

        if ($q !== '') {
            $query->where('no_nota', 'like', "%{$q}%");
        }

        $rows = $query
            ->orderBy('tanggal', 'desc')
            ->limit(10)
            ->get(['id_pembelian', 'no_nota', 'id_supplier', 'tanggal']);
        return response()->json($rows);
    }


    public function listBarangByPembelian(Request $request)
    {
        $idPembelian = (int) $request->query('id_pembelian');
        if ($idPembelian <= 0) return response()->json([]);

        $items = DetailPembelian::query()
            ->join('barang', 'barang.id_barang', '=', 'detail_pembelian.id_barang')
            ->where('detail_pembelian.id_pembelian', $idPembelian)
            ->orderBy('barang.nama_barang')
            ->get([
                'barang.id_barang',
                'barang.kode_barang',
                'barang.nama_barang',
                'detail_pembelian.qty as qty_beli',
                'detail_pembelian.harga_beli',
            ]);

        return response()->json($items);
    }


    // ambil supplier dari pembelian + set draft (sekalian reset cart kalau ganti nota)
    public function pembelianInfo(Request $request)
    {
        $id = (int) $request->query('id_pembelian');

        $p = Pembelian::with('supplier')
            ->where('id_pembelian', $id)
            ->firstOrFail();

        $this->initSession();
        $draft = session($this->draftKey);

        if (!empty($draft['id_pembelian']) && (int)$draft['id_pembelian'] !== (int)$p->id_pembelian) {
            session([$this->cartKey => []]);
        }

        $this->saveDraft([
            'id_pembelian'  => $p->id_pembelian,
            'no_data'       => $p->no_nota,
            'id_supplier'   => $p->id_supplier,
            'nama_supplier' => $p->supplier->nama_supplier ?? '',
        ]);

        return response()->json([
            'id_pembelian'  => $p->id_pembelian,
            'no_nota'       => $p->no_nota,
            'id_supplier'   => $p->id_supplier,
            'nama_supplier' => $p->supplier->nama_supplier ?? '',
        ]);
    }


    // cari barang tapi dibatasi dari detail_pembelian (nota yg dipilih)
    public function searchBarangByPembelian(Request $request)
    {
        $q = trim((string)$request->query('q',''));
        $idPembelian = (int)$request->query('id_pembelian');

        if ($idPembelian <= 0 || $q === '') return response()->json([]);

        $items = DetailPembelian::query()
            ->join('barang', 'barang.id_barang', '=', 'detail_pembelian.id_barang')
            ->where('detail_pembelian.id_pembelian', $idPembelian)
            ->where(function($w) use ($q){
                $w->where('barang.kode_barang','like',"%{$q}%")
                  ->orWhere('barang.nama_barang','like',"%{$q}%");
            })
            ->limit(10)
            ->get([
                'barang.id_barang',
                'barang.kode_barang',
                'barang.nama_barang',
                'detail_pembelian.qty as qty_beli',
                'detail_pembelian.harga_beli',
            ]);

        return response()->json($items);
    }

    public function cartAdd(Request $request)
    {
        $this->initSession();

        $request->validate([
            'id_pembelian' => 'required|integer|min:1',
            'no_data'      => 'required',
            'id_supplier'  => 'required|integer|min:1',
            'tanggal'      => 'required|date',

            'id_barang' => 'required|exists:barang,id_barang',
            'qty'       => 'required|integer|min:1',
        ]);

        // pastikan barang memang ada di detail_pembelian untuk nota tsb
        $dp = DetailPembelian::where('id_pembelian', $request->id_pembelian)
            ->where('id_barang', $request->id_barang)
            ->first();

        if (!$dp) return back()->with('error', 'Barang tidak ada di nota pembelian ini');

        // qty retur tidak boleh melebihi qty beli (aturan minimal)
        $qtyReq = (int)$request->qty;

        // kalau barang sudah ada di cart, total qty cart + req tidak boleh > qty_beli
        $cart = session($this->cartKey, []);
        $already = 0;
        foreach ($cart as $row) {
            if ((int)$row['id_barang'] === (int)$request->id_barang) {
                $already += (int)$row['qty'];
            }
        }
        if (($already + $qtyReq) > (int)$dp->qty) {
            return back()->with('error', 'Qty retur melebihi qty pembelian');
        }

        $this->saveDraft([
            'id_pembelian' => $request->id_pembelian,
            'no_data'      => $request->no_data,
            'tanggal'      => $request->tanggal,
            'id_supplier'  => $request->id_supplier,
        ]);

        $barang = Barang::findOrFail($request->id_barang);

        $harga = (float)($dp->harga_beli ?? 0);
        $subtotal = $harga * $qtyReq;

        // merge item jika sama
        $merged = false;
        foreach ($cart as $i => $row) {
            if ((int)$row['id_barang'] === (int)$barang->id_barang) {
                $cart[$i]['qty'] += $qtyReq;
                $cart[$i]['subtotal'] = $cart[$i]['qty'] * $cart[$i]['harga'];
                $merged = true;
                break;
            }
        }
        if (!$merged) {
            $cart[] = [
                'id_barang'   => $barang->id_barang,
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang,
                'qty'         => $qtyReq,
                'harga'       => $harga,
                'subtotal'    => $subtotal,
            ];
        }

        session([$this->cartKey => $cart]);
        return back()->with('success', 'Item berhasil ditambahkan');
    }

    public function getPembelianByNota(Request $request)
    {
        $noNota = trim((string) $request->query('no_nota', ''));

        if ($noNota === '') {
            return response()->json(['found' => false]);
        }

        $p = Pembelian::with('supplier')->where('no_nota', $noNota)->first();

        if (!$p) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found' => true,
            'id_pembelian' => $p->id_pembelian,
            'no_nota' => $p->no_nota,
            'id_supplier' => $p->id_supplier,
            'nama_supplier' => $p->supplier->nama_supplier ?? '',
        ]);
    }


    public function cartRemove(Request $request)
    {
        $this->initSession();

        $request->validate([
            'index' => 'required|integer|min:0',
        ]);

        $cart = session($this->cartKey, []);
        $idx = (int)$request->index;

        if (isset($cart[$idx])) {
            unset($cart[$idx]);
            session([$this->cartKey => array_values($cart)]);
        }

        return back()->with('success', 'Item berhasil dihapus');
    }

    public function cartClear()
    {
        $this->initSession();
        session([$this->cartKey => []]);
        return back()->with('success', 'Semua item dihapus');
    }

    public function cancel()
    {
        session()->forget($this->cartKey);
        session()->forget($this->draftKey);
        return redirect()->route('return_supplier.create')->with('success', 'Transaksi dibatalkan');
    }

    public function store(Request $request)
{
    $this->initSession();

    $request->validate([
        'id_pembelian' => 'required|integer|min:1',
        'no_data'      => 'required|unique:return_suppliers,no_data',
        'tanggal'      => 'required|date',
        'id_supplier'  => 'required|exists:supliers,id_supplier',
    ]);

    $cart = session($this->cartKey, []);
    if (count($cart) === 0) {
        return back()->with('error', 'Item masih kosong');
    }

    // safety check
    $p = Pembelian::where('id_pembelian', $request->id_pembelian)->firstOrFail();
    if (
        $p->no_nota !== $request->no_data ||
        (int) $p->id_supplier !== (int) $request->id_supplier
    ) {
        return back()->with('error', 'Data pembelian tidak valid (nota/supplier tidak cocok)');
    }

    DB::transaction(function () use ($request, $cart) {

        $total = array_sum(array_map(fn ($x) => (float) $x['subtotal'], $cart));

        $header = ReturnSupplier::create([
            'no_data'     => $request->no_data,
            'id_supplier' => $request->id_supplier,
            'tanggal'     => $request->tanggal,
            'total'       => $total,
            'id_user'     => Auth::id(),
        ]);

        foreach ($cart as $row) {
            DetailReturnSupplier::create([
                'id_return_supplier' => $header->id_return_supplier,
                'id_barang'          => $row['id_barang'],
                'qty'                => $row['qty'],
                'harga'              => $row['harga'],
                'subtotal'           => $row['subtotal'],
            ]);
        }

        // 🟢 LOG ACTIVITY (AMAN DARI ROLLBACK)
        DB::afterCommit(function () use ($header) {
            logActivity(
                'CREATE',
                'Return Supplier dibuat | Nota Pembelian: ' . $header->no_data .
                ' | Supplier ID: ' . $header->id_supplier .
                ' | Total: Rp ' . number_format($header->total, 0, ',', '.')
            );
        });

        session()->forget($this->cartKey);
        session()->forget($this->draftKey);
    });

    return redirect()
        ->route('return_supplier.index')
        ->with('success', 'Transaksi berhasil disimpan');
}

}
