<?php

namespace App\Http\Controllers;

use App\Http\Requests\PenjualanRequest;
use App\Models\Barang;
use App\Models\DataMember;
use App\Models\DetailPenjualan;
use App\Models\DetailUser;
use App\Models\KasMasuk;
use App\Models\LogStok;
use App\Models\NotaCounter;
use App\Models\Penjualan;
use App\Models\Setting;
use App\Models\Stok;
use App\Models\TempDetailPenjualan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('content.penjualan.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString(); // YYYY-MM-DD
        // $noNota = $this->generateNoNota();

        return view('content.penjualan.create', compact('today'));
    }

    private function generateNoNota(): string
    {
        // 6 digit tanggal: ymd (2 digit year)
        $prefix = Carbon::now('Asia/Jakarta')->format('ymd'); // contoh: 251219

        // 5 digit angka unik (00001 - 99999)
        for ($i = 0; $i < 50; $i++) {
            $rand = str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
            $no = $prefix . $rand;

            // panjang tidak harus 50, tapi tetap aman
            if (strlen($no) <= 50 && !Penjualan::where('no_nota', $no)->exists()) {
                return $no;
            }
        }

        // fallback terakhir: tambah timestamp pendek
        return $prefix . Carbon::now('Asia/Jakarta')->format('His');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(PenjualanRequest $request)
    {
        $userId = Auth::id();
        abort_unless($userId, 401, 'Unauthorized');

        $cartKey = (string) $request->cart_key;

        return DB::transaction(function () use ($request, $userId, $cartKey) {
            // Lock temp items dulu (biar keranjang tidak berubah saat proses final)
            $tempItems = TempDetailPenjualan::where('id_user', $userId)->where('cart_key', $cartKey)->lockForUpdate()->get();

            if ($tempItems->isEmpty()) {
                abort(422, 'Keranjang masih kosong.');
            }

            // =========================
            // HARD CHECK STOK (FINAL) + LOCK STOK ROWS
            // =========================
            // Karena temp bisa punya beberapa baris untuk barang yang sama (beda harga/diskon),
            // stok harus dicek berdasarkan total qty per id_barang.
            $qtyPerBarang = $tempItems->groupBy('id_barang')->map(fn($rows) => (int) $rows->sum('qty')); // [id_barang => totalQty]

            $stokRows = Stok::whereIn('id_barang', $qtyPerBarang->keys())->lockForUpdate()->get()->keyBy('id_barang'); // [id_barang => row stok]

            $kurang = [];
            foreach ($qtyPerBarang as $idBarang => $qtyButuh) {
                $tersedia = (int) ($stokRows[$idBarang]->jumlah_stok ?? 0);
                if ($qtyButuh > $tersedia) {
                    $kurang[] = [
                        'id_barang' => (int) $idBarang,
                        'butuh' => (int) $qtyButuh,
                        'tersedia' => (int) $tersedia,
                    ];
                }
            }

            if (!empty($kurang)) {
                // kalau kamu mau nanti JS enak nangkap, ini sudah bentuk JSON string
                abort(
                    422,
                    json_encode([
                        'message' => 'Stok tidak mencukupi untuk beberapa item.',
                        'items' => $kurang,
                    ]),
                );
            }

            // =========================
            // HITUNG TOTAL (kode kamu)
            // =========================
            $totalKotor = $tempItems->sum(function ($t) {
                return (float) $t->qty * (float) $t->harga_jual;
            });

            $diskonItemTotal = $tempItems->sum(function ($t) {
                return (float) $t->qty * (float) $t->diskon;
            });

            $diskonHeader = (float) ($request->diskon_rupiah ?? 0);
            $diskonRupiah = (float) ($request->diskon_rupiah ?? 0);
            $diskonPersen = (float) ($request->diskon_persen ?? 0);

            if ($diskonHeader <= 0 && $diskonPersen > 0) {
                $subtotalAfterItemDiscount = max(0, $totalKotor - $diskonItemTotal);
                $diskonHeader = $subtotalAfterItemDiscount * ($diskonPersen / 100);
            }

            $totalDiskon = $diskonItemTotal + $diskonHeader;

            $totalDiskon = round($totalDiskon, 2);
            $totalKotor = round($totalKotor, 2);

            $barangIds = $tempItems->pluck('id_barang')->unique()->values();
            $hargaBeliMap = Barang::whereIn('id_barang', $barangIds)->pluck('harga_beli', 'id_barang'); // [id_barang => harga_beli]

            // =========================
            // CREATE PENJUALAN (kode kamu)
            // =========================
            $penjualan = Penjualan::create([
                'id_user' => $userId,
                'no_nota' => $request->no_nota,
                'tanggal' => $request->tanggal,
                'id_member' => $request->filled('id_member') ? (int) $request->id_member : null,
                'id_ktg_pembayaran' => (int) $request->id_ktg_pembayaran,
                'diskon_persen' => $request->filled('diskon_persen') ? (float) $request->diskon_persen : 0,
                'sub_total_pembayaran' => (float) $request->sub_total_pembayaran,
                'diskon_rupiah' => $request->filled('diskon_rupiah') ? (float) $request->diskon_rupiah : 0,
                'total_pembayaran' => (float) $request->total_pembayaran,
                'jumlah_bayar' => (float) $request->jumlah_bayar,
                'kembalian' => (float) $request->kembalian,
                'total_kotor' => $totalKotor,
                'total_diskon' => $totalDiskon,
            ]);

            // =========================
            // TAMBAH POIN MEMBER (BARU)
            // 1 poin per Rp 10.000 total_pembayaran
            // =========================
            if (!empty($penjualan->id_member)) {
                // pakai total_pembayaran dari penjualan (bukan request) biar konsisten dengan yang tersimpan
                $total = (float) $penjualan->total_pembayaran;

                $poinTambah = (int) floor($total / 10000);

                if ($poinTambah > 0) {
                    // lock row member biar aman kalau ada transaksi bersamaan
                    DataMember::where('id_member', (int) $penjualan->id_member)->lockForUpdate()->increment('poin', $poinTambah);
                }
            }

            KasMasuk::create([
                'id_penjualan' => $penjualan->id_penjualan,
                'tanggal' => $penjualan->tanggal,
                'jumlah_penerimaan' => (float) $penjualan->jumlah_bayar,
                'keterangan' => 'Kas masuk dari penjualan. No Nota: ' . $penjualan->no_nota,
            ]);

            // =========================
            // INSERT DETAIL (kode kamu)
            // =========================
            $now = now();
            $detailRows = $tempItems
                ->map(function ($t) use ($penjualan, $now, $hargaBeliMap) {
                    $hargaBeli = (float) ($hargaBeliMap[$t->id_barang] ?? 0);

                    return [
                        'id_penjualan' => $penjualan->id_penjualan,
                        'id_barang' => (int) $t->id_barang,
                        'qty' => (int) $t->qty,
                        'harga_jual' => (float) $t->harga_jual,
                        'diskon' => (float) $t->diskon,
                        'subtotal' => (float) $t->subtotal,
                        'harga_beli' => $hargaBeli,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                })
                ->all();

            DetailPenjualan::insert($detailRows);

            // =========================
            // KURANGI STOK + INSERT LOG STOK (BARU)
            // =========================
            // kurangi stok berdasarkan total qty per barang
            foreach ($qtyPerBarang as $idBarang => $qtyButuh) {
                Stok::where('id_barang', (int) $idBarang)->decrement('jumlah_stok', (int) $qtyButuh);
            }

            // log_stoks: jenis_mutasi = keluar, status = pending
            $logRows = [];
            $tanggalMutasi = now()->toDateString();

            foreach ($qtyPerBarang as $idBarang => $qtyButuh) {
                $logRows[] = [
                    'id_barang' => (int) $idBarang,
                    'jenis_mutasi' => 'keluar',
                    'jumlah_mutasi' => (int) $qtyButuh,
                    'tanggal_mutasi' => $tanggalMutasi,
                    'status' => 'pending',
                    'keterangan' => 'Penjualan No Nota: ' . $penjualan->no_nota . ' (id_penjualan: ' . $penjualan->id_penjualan . ')',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            LogStok::insert($logRows);

            // =========================
            // CLEAR TEMP (kode kamu)
            // =========================
            TempDetailPenjualan::where('id_user', $userId)->where('cart_key', $cartKey)->delete();

            logActivity('CREATE', 'Transaksi penjualan dibuat. ' . 'No Nota: ' . $penjualan->no_nota . ' | Total: Rp ' . number_format($penjualan->total_pembayaran, 0, ',', '.') . ' | Item: ' . count($detailRows));

            if ($request->boolean('print_nota')) {
                return redirect()->route('penjualan.print', $penjualan->id_penjualan);
            }

            return redirect()->route('penjualan.create')->with('success', 'Transaksi penjualan berhasil ditambahkan');
        });
    }

    public function print($id_penjualan)
    {
        $userId = Auth::id();
        abort_unless($userId, 401, 'Unauthorized');

        $penjualan = Penjualan::with(['user', 'member', 'ktgPembayaran', 'detailPenjualan.barang'])
            ->where('id_penjualan', (int) $id_penjualan)
            ->firstOrFail();

        abort_unless((int) $penjualan->id_user === (int) $userId, 403, 'Forbidden');

        $setting = Setting::orderByDesc('id_setting')->first();

        $logoUrl = null;
        if ($setting && !empty($setting->logo) && Storage::disk('public')->exists($setting->logo)) {
            $logoUrl = asset('storage/' . ltrim($setting->logo, '/'));
        }

        return view('content.penjualan.nota', compact('penjualan', 'setting', 'logoUrl'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_penjualan)
    {
        $userId = Auth::id();
        abort_unless($userId, 401, 'Unauthorized');

        return DB::transaction(function () use ($id_penjualan, $userId) {
            $penjualan = Penjualan::where('id_penjualan', (int) $id_penjualan)->firstOrFail();

            // optional security (kalau transaksi cuma boleh dihapus kasir pembuat)
            // abort_unless((int) $penjualan->id_user === (int) $userId, 403, 'Forbidden');

            // ✅ 1) hapus kas masuk dulu
            KasMasuk::where('id_penjualan', $penjualan->id_penjualan)->delete();

            // ✅ 2) hapus detail penjualan (kalau belum FK cascade juga)
            DetailPenjualan::where('id_penjualan', $penjualan->id_penjualan)->delete();

            // ✅ 3) hapus header penjualan
            $penjualan->delete();

            return redirect()->route('data-penjualan.index')->with('success', 'Transaksi & kas masuk berhasil dihapus.');
        });
    }

    /**
     * Endpoint dipanggil frontend saat tanggal/member berubah.
     * Return no_nota 21 digit format 6-5-5-5.
     */
    public function previewNota(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            // 'no_nota' => 'nullable|string',
        ]);

        // (opsional) jika kamu ingin memastikan hanya user login
        abort_unless(Auth::check(), 401, 'Unauthorized');

        $noNota = $this->triggerNomorNota($request);

        return response()->json([
            'no_nota' => $noNota,
        ]);
    }

    /**
     * Generate nomor nota dengan counter di DetailUser.no_penampungan_nota.
     * Aman multi-tab karena pakai transaction + lockForUpdate().
     *
     * Catatan: reset harian kamu handle sendiri nanti.
     */
    private function triggerNomorNota(Request $request)
    {
        return DB::transaction(function () use ($request) {
            $tanggal = Carbon::parse($request->input('tanggal'))->toDateString();
            $idUser = (int) Auth::id();

            // =========================
            // 1. Ambil / buat counter per (user, tanggal) + LOCK
            // =========================
            $counterRow = NotaCounter::where('user_id', $idUser)->where('tanggal', $tanggal)->lockForUpdate()->first();

            // Kalau belum ada counter untuk tanggal tsb
            if (!$counterRow) {
                // Cari nota terakhir yang SUDAH TERSIMPAN untuk tanggal itu
                $lastNota = Penjualan::where('id_user', $idUser)->whereDate('tanggal', $tanggal)->orderBy('no_nota', 'desc')->value('no_nota');

                $lastCounter = 0;
                if ($lastNota) {
                    // Ambil 5 digit terakhir
                    $lastCounter = (int) substr($lastNota, -5);
                }

                // Buat row counter awal
                $counterRow = NotaCounter::create([
                    'user_id' => $idUser,
                    'tanggal' => $tanggal,
                    'counter' => $lastCounter,
                ]);

                // lock ulang row yang baru dibuat
                $counterRow = NotaCounter::where('user_id', $idUser)->where('tanggal', $tanggal)->lockForUpdate()->firstOrFail();
            }

            // =========================
            // 2. Increment counter (AMAN karena sudah di-lock)
            // =========================
            $counterRow->counter = (int) $counterRow->counter + 1;
            $counterRow->save();

            // =========================
            // 3. Format nomor nota (6-2-5)
            // =========================
            $formatTanggal = Carbon::parse($tanggal)->format('ymd'); // 6
            $formatIdUser = str_pad((string) $idUser, 2, '0', STR_PAD_LEFT); // 2
            $notaKe = str_pad((string) $counterRow->counter, 5, '0', STR_PAD_LEFT); // 5

            return $formatTanggal . $formatIdUser . $notaKe;
        });
    }
}
