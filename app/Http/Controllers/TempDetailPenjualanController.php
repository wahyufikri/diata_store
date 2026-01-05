<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Stok;
use App\Models\TempDetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TempDetailPenjualanController extends Controller
{
    private function cartKey(Request $request): string
    {
        $key = (string) ($request->input('cart_key') ?? $request->query('cart_key') ?? '');
        if (!$key) abort(422, 'cart_key wajib diisi.');
        if (!Str::isUuid($key)) abort(422, 'cart_key tidak valid (harus UUID).');
        return $key;
    }

    private function hitungSubtotal(int $qty, int $hargaJual, int $diskonPerItem): int
    {
        $net = max($hargaJual - $diskonPerItem, 0);
        return $qty * $net;
    }

    public function items(Request $request)
    {
        $userId = Auth::id();
        abort_unless($userId, 401, 'Unauthorized');

        $cartKey = $this->cartKey($request);

        $items = TempDetailPenjualan::with('barang')
            ->where('id_user', $userId)
            ->where('cart_key', $cartKey)
            ->orderBy('id_temp_detail', 'asc')
            ->get();

        $total = (int) $items->sum('subtotal');

        return response()->json([
            'cart_key' => $cartKey,
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function addItem(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|uuid',
            'id_barang' => 'required|integer|exists:barang,id_barang',
            'qty' => 'nullable|integer|min:1',
            'diskon_persen' => 'nullable|numeric|min:0|max:100',
            'diskon_rp' => 'nullable|integer|min:0',
            'harga_jual' => 'nullable|integer|min:0',
        ]);

        $userId = Auth::id();
        abort_unless($userId, 401, 'Unauthorized');

        $cartKey = $this->cartKey($request);
        $qtyTambah = (int) ($request->qty ?? 1);

        // Ambil barang (minimal field)
        $barang = Barang::select('id_barang', 'harga_jual')->findOrFail($request->id_barang);

        // Harga jual yang dipakai (eceran/grosir sudah diputuskan oleh frontend)
        $hargaJual = $request->filled('harga_jual') ? (int) $request->harga_jual : (int) $barang->harga_jual;

        // Diskon per item:
        // - prioritas diskon_rp
        // - kalau kosong pakai diskon_persen
        $diskonRp = (int) ($request->diskon_rp ?? 0);
        if ($diskonRp <= 0 && $request->filled('diskon_persen')) {
            $diskonRp = (int) round($hargaJual * ((float) $request->diskon_persen / 100));
        }
        $diskonRp = min(max($diskonRp, 0), $hargaJual);

        DB::transaction(function () use ($userId, $cartKey, $barang, $hargaJual, $diskonRp, $qtyTambah) {

            // lock stok row biar aman dari race
            $stokRow = Stok::where('id_barang', $barang->id_barang)->lockForUpdate()->first();
            $stokTersedia = (int) ($stokRow->jumlah_stok ?? 0);

            // ✅ PENTING:
            // merge hanya jika barang + harga + diskon sama
            // supaya eceran & grosir tidak gabung
            $row = TempDetailPenjualan::where('id_user', $userId)
                ->where('cart_key', $cartKey)
                ->where('id_barang', $barang->id_barang)
                ->where('harga_jual', $hargaJual)
                ->where('diskon', $diskonRp)
                ->lockForUpdate()
                ->first();

            $qtyDiCart = (int) ($row->qty ?? 0);
            $qtyAkhir = $qtyDiCart + $qtyTambah;

            if ($qtyAkhir > $stokTersedia) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'qty' => "Stok tidak cukup. Stok tersedia: {$stokTersedia}, di keranjang: {$qtyDiCart}.",
                ]);
            }

            if ($row) {
                $row->qty = $qtyAkhir;

                // harga/diskon sebenarnya sama (karena query), tapi tetap set biar konsisten
                $row->harga_jual = $hargaJual;
                $row->diskon = $diskonRp;

                $row->subtotal = $this->hitungSubtotal($row->qty, (int) $row->harga_jual, (int) $row->diskon);
                $row->save();
            } else {
                TempDetailPenjualan::create([
                    'id_user' => $userId,
                    'cart_key' => $cartKey,
                    'id_barang' => $barang->id_barang,
                    'qty' => $qtyTambah,
                    'harga_jual' => $hargaJual,
                    'diskon' => $diskonRp,
                    'subtotal' => $this->hitungSubtotal($qtyTambah, $hargaJual, $diskonRp),
                ]);
            }
        });

        return $this->items($request);
    }

    public function removeItem(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|uuid',
            'id_temp_detail' => 'required|integer|exists:temp_detail_penjualan,id_temp_detail',
        ]);

        $userId = Auth::id();
        abort_unless($userId, 401, 'Unauthorized');

        $cartKey = $this->cartKey($request);

        TempDetailPenjualan::where('id_user', $userId)
            ->where('cart_key', $cartKey)
            ->where('id_temp_detail', (int) $request->id_temp_detail)
            ->delete();

        return $this->items($request);
    }

    public function clear(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|uuid',
        ]);

        $userId = Auth::id();
        abort_unless($userId, 401, 'Unauthorized');

        $cartKey = $this->cartKey($request);

        TempDetailPenjualan::where('id_user', $userId)
            ->where('cart_key', $cartKey)
            ->delete();

        return response()->json([
            'message' => 'Keranjang dikosongkan',
            'cart_key' => $cartKey
        ]);
    }
}
