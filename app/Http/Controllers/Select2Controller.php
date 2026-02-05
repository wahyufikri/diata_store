<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DataMember;
use App\Models\KategoriBarang;
use App\Models\KategoriPenjualan;
use App\Models\KtgPembayaran;
use App\Models\Satuan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Select2Controller extends Controller
{
    //select2 untuk halaman penjualan kasir
    public function byKode(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $exact = (bool) $request->get('exact', false);

        $rows = Barang::query()
            ->leftJoin('stok', 'stok.id_barang', '=', 'barang.id_barang')
            ->select('barang.id_barang', 'barang.kode_barang', 'barang.nama_barang', 'barang.harga_jual', 'barang.harga_grosir', DB::raw('COALESCE(stok.jumlah_stok, 0) as jumlah_stok'))
            ->when($q !== '' && $exact, fn($qr) => $qr->where('barang.kode_barang', $q))
            ->when($q !== '' && !$exact, fn($qr) => $qr->where('barang.kode_barang', 'like', "%{$q}%"))
            ->orderBy('barang.kode_barang')
            ->limit($exact ? 1 : 20)
            ->get();

        return response()->json([
            'results' => $rows->map(
                fn($b) => [
                    'id' => $b->id_barang,
                    'text' => $b->kode_barang,
                    'kode_barang' => $b->kode_barang,
                    'nama_barang' => $b->nama_barang,
                    'harga_jual' => (int) $b->harga_jual,
                    'harga_grosir' => (int) $b->harga_grosir,
                    'stok' => (int) $b->jumlah_stok,
                ],
            ),
        ]);
    }

    public function byBarcode(Request $request)
    {
        $kode = trim((string) $request->get('kode', ''));
        if ($kode === '') {
            return response()->json(['data' => null]);
        }

        $b = Barang::query()
            ->leftJoin('stok', 'stok.id_barang', '=', 'barang.id_barang')
            ->select('barang.id_barang', 'barang.kode_barang', 'barang.nama_barang', 'barang.harga_jual', 'barang.harga_grosir', DB::raw('COALESCE(stok.jumlah_stok, 0) as jumlah_stok'))
            ->where('barang.kode_barang', $kode) // ✅ exact match
            ->first();

        if (!$b) {
            return response()->json(['data' => null]);
        }

        return response()->json([
            'data' => [
                'id' => $b->id_barang,
                'kode_barang' => $b->kode_barang,
                'nama_barang' => $b->nama_barang,
                'harga_jual' => (int) $b->harga_jual,
                'harga_grosir' => (int) $b->harga_grosir,
                'stok' => (int) $b->jumlah_stok,
            ],
        ]);
    }

    public function byNama(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $rows = Barang::query()
            ->leftJoin('stok', 'stok.id_barang', '=', 'barang.id_barang')
            ->select('barang.id_barang', 'barang.kode_barang', 'barang.nama_barang', 'barang.harga_jual', 'barang.harga_grosir', DB::raw('COALESCE(stok.jumlah_stok, 0) as jumlah_stok'))
            ->when($q !== '', fn($qr) => $qr->where('barang.nama_barang', 'like', "%{$q}%"))
            ->orderBy('barang.nama_barang')
            ->limit(20)
            ->get();

        return response()->json([
            'results' => $rows->map(
                fn($b) => [
                    'id' => $b->id_barang,
                    'text' => $b->nama_barang,
                    'kode_barang' => $b->kode_barang,
                    'nama_barang' => $b->nama_barang,
                    'harga_jual' => (int) $b->harga_jual,
                    'harga_grosir' => (int) $b->harga_grosir,
                    'stok' => (int) $b->jumlah_stok,
                ],
            ),
        ]);
    }
    public function member(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $page = max(1, (int) $request->get('page', 1));
        $perPage = 10;

        $query = DataMember::query();

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('no_telp', 'like', "%{$q}%")
                    ->orWhere('kode_member', 'like', "%{$q}%");
            });
        }

        $total = (clone $query)->count();

        $rows = $query
            ->orderBy('nama_lengkap')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get(['id_member', 'nama_lengkap', 'no_telp', 'poin']);

        $results = $rows->map(function ($m) {
            $text = "{$m->nama_lengkap} - {$m->no_telp} - {$m->poin}";
            return [
                'id' => $m->id_member,
                'text' => $text,
                'nama_lengkap' => $m->nama_lengkap,
                'no_telp' => $m->no_telp,
                'poin' => (int) $m->poin,
            ];
        });

        return response()->json([
            'results' => $results,
            'pagination' => ['more' => $page * $perPage < $total],
        ]);
    }

    public function pembayaran(Request $request)
    {
        // 🔹 kalau ada id → lookup by ID (khusus default)
        if ($request->filled('id')) {
            $p = KtgPembayaran::select('id_ktg_pembayaran', 'nama_pembayaran', 'keterangan')->where('id_ktg_pembayaran', $request->id)->first();

            if (!$p) {
                return response()->json(['results' => []]);
            }

            $text = $p->nama_pembayaran;
            if (!empty($p->keterangan)) {
                $text .= " - {$p->keterangan}";
            }

            return response()->json([
                'results' => [
                    [
                        'id' => $p->id_ktg_pembayaran,
                        'text' => $text,
                    ],
                ],
            ]);
        }

        // 🔹 behaviour lama (search)
        $q = trim((string) $request->get('q', ''));
        $page = max(1, (int) $request->get('page', 1));
        $perPage = 10;

        $query = KtgPembayaran::query();

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('nama_pembayaran', 'like', "%{$q}%")->orWhere('keterangan', 'like', "%{$q}%");
            });
        }

        $total = (clone $query)->count();

        $rows = $query
            ->orderBy('nama_pembayaran')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get(['id_ktg_pembayaran', 'nama_pembayaran', 'keterangan']);

        $results = $rows->map(function ($p) {
            $text = $p->nama_pembayaran;
            if (!empty($p->keterangan)) {
                $text .= " - {$p->keterangan}";
            }
            return [
                'id' => $p->id_ktg_pembayaran,
                'text' => $text,
            ];
        });

        return response()->json([
            'results' => $results,
            'pagination' => ['more' => $page * $perPage < $total],
        ]);
    }

    //end select2 untuk halaman penjualan kasir

    //select2 untuk halaman tambah barang (pilih kategori barang, satuan, dan kategori penjualan)
    public function kategoriBarangSelect2(Request $request)
    {
        $search = $request->get('q');

        $query = KategoriBarang::query();

        if ($search) {
            $query->where('nama_kategori_barang', 'like', '%' . $search . '%');
        }

        $data = $query
            ->orderBy('nama_kategori_barang')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id_kategori_barang,
                    'text' => $item->nama_kategori_barang,
                ];
            });

        return response()->json($data);
    }

    public function satuanSelect2(Request $request)
    {
        $search = $request->get('q');

        $query = Satuan::query();

        if ($search) {
            $query->where('nama_satuan', 'like', '%' . $search . '%');
        }

        $data = $query
            ->orderBy('nama_satuan')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id_satuan,
                    'text' => $item->nama_satuan,
                ];
            });

        return response()->json($data);
    }

    public function kategoriPenjualanSelect2(Request $request)
    {
        $search = $request->get('q');

        $query = KategoriPenjualan::query();

        if ($search) {
            $query->where('nama_ktg_penjualan', 'like', '%' . $search . '%');
        }

        $data = $query
            ->orderBy('nama_ktg_penjualan')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id_ktg_penjualan,
                    'text' => $item->nama_ktg_penjualan,
                ];
            });

        return response()->json($data);
    }

    public function barang(Request $request)
    {
        $q = $request->get('q');

        $data = \App\Models\Barang::query()
            ->when($q, function ($query) use ($q) {
                $query->where('nama_barang', 'like', "%{$q}%")->orWhere('kode_barang', 'like', "%{$q}%");
            })
            ->orderBy('nama_barang')
            ->limit(20)
            ->get()
            ->map(function ($b) {
                return [
                    'id' => $b->id_barang,
                    'text' => $b->nama_barang . ' (' . $b->kode_barang . ')',
                ];
            });

        return response()->json($data);
    }
    //end select2 untuk halaman tambah barang

    public function kasir(Request $request)
    {
        $term = $request->get('q');
        $page = (int) $request->get('page', 1);
        $perPage = 10;

        $query = User::query()
            ->whereHas('detailUser', function ($q) {
                $q->where('role', 'kasir');
            })
            ->with('detailUser')
            ->orderBy('name');

        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")->orWhereHas('detailUser', function ($dq) use ($term) {
                    $dq->where('nama_lengkap', 'like', "%{$term}%");
                });
            });
        }

        $paginator = $query->paginate($perPage, ['*'], 'page', $page);

        $results = $paginator
            ->getCollection()
            ->map(function ($u) {
                return [
                    'id' => $u->id,
                    'text' => $u->detailUser->nama_lengkap ?? $u->name,
                ];
            })
            ->values();

        return response()->json([
            'results' => $results,
            'pagination' => [
                'more' => $paginator->hasMorePages(),
            ],
        ]);
    }
}
