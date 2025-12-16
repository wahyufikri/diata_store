<?php

namespace App\Imports;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Satuan;
use App\Models\KategoriPenjualan;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Exception;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterImport;

class BarangImport implements ToModel, WithHeadingRow, SkipsEmptyRows, WithEvents
{
    /** @var array<int, string> */
    protected array $errors = [];

    /** @var array<string, bool> */
    protected array $seenCodes = []; // untuk deteksi duplikat dalam 1 file

    public function model(array $row)
    {
        $kode = $this->clean($row['kode_barang'] ?? null);
        if (!$kode) return null;

        // === Validasi: kode duplikat di file ===
        $kodeKey = Str::lower($kode);
        if (isset($this->seenCodes[$kodeKey])) {
            $this->errors[] = "Kode {$kode} duplikat di file Excel";
            return null;
        }
        $this->seenCodes[$kodeKey] = true;

        // === Validasi: kode sudah ada di DB ===
        if (Barang::where('kode_barang', $kode)->exists()) {
            $this->errors[] = "Kode {$kode} sudah ada di database";
            return null;
        }

        $hargaBeli = $this->parseRupiah($row['harga_beli'] ?? null);
        $hargaJual = $this->parseRupiah($row['harga_jual'] ?? null);

        // === Validasi utama: harga_jual > harga_beli ===
        if ($hargaBeli !== null && $hargaJual !== null && $hargaJual <= $hargaBeli) {
            $this->errors[] = "Kode {$kode}: Harga jual harus lebih besar dari harga beli";
            return null;
        }

        // (Opsional tapi aman) kalau field wajib kosong, bisa ditambah error:
        // if (!$this->clean($row['nama_barang'] ?? null)) { $this->errors[] = "Kode {$kode}: Nama barang wajib"; return null; }

        return new Barang([
            'kode_barang' => $kode,
            'nama_barang' => $this->clean($row['nama_barang'] ?? null),

            'id_kategori_barang' => $this->findKategoriBarang($row['kategori_barang'] ?? null),
            'id_satuan' => $this->findSatuan($row['satuan'] ?? null),
            'id_kategori_penjualan' => $this->findKategoriPenjualan($row['kategori_penjualan'] ?? null),

            'harga_beli' => $hargaBeli,
            'harga_jual' => $hargaJual,
            'harga_grosir' => $this->parseRupiah($row['harga_grosir'] ?? null),

            'persentase_keuntungan' => $this->parseNumber($row['persentase_keuntungan'] ?? null),
            'diskon' => $this->parseNumber($row['diskon'] ?? null),

            'tanggal_masuk' => $this->parseTanggal($row['tanggal_masuk'] ?? null),

            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Setelah seluruh file diproses, kalau ada error -> throw exception
     * (controller Anda sudah pakai DB::transaction, jadi otomatis rollback)
     */
    public function registerEvents(): array
    {
        return [
            AfterImport::class => function () {
                if (!empty($this->errors)) {
                    throw new Exception(
                        "Import dibatalkan karena error berikut:\n- " .
                        implode("\n- ", $this->errors)
                    );
                }
            },
        ];
    }

    /* ================= HELPERS ================= */

    protected function clean($v)
    {
        $v = trim((string) $v);
        return ($v === '' || $v === '-') ? null : $v;
    }

    protected function parseRupiah($v)
    {
        if ($v === null) return null;
        $v = trim((string) $v);
        if ($v === '' || $v === '-') return null;

        $v = str_ireplace(['rp', ' '], '', $v);
        $v = str_replace('.', '', $v);
        $v = preg_replace('/[^0-9]/', '', $v);

        return ($v === '' ? null : (int) $v);
    }

    protected function parseNumber($v)
    {
        if ($v === null) return null;
        $v = trim((string) $v);
        if ($v === '' || $v === '-') return null;

        $v = str_replace(',', '.', $v);
        return is_numeric($v) ? (float) $v : null;
    }

    protected function parseTanggal($v)
    {
        if ($v === null) return null;
        $v = trim((string) $v);
        if ($v === '' || $v === '-') return null;

        try {
            return Carbon::createFromFormat('d-m-Y', $v)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function findKategoriBarang($name)
    {
        $name = $this->clean($name);
        if (!$name) return null;

        return KategoriBarang::whereRaw(
            'LOWER(nama_kategori_barang) = ?',
            [Str::lower($name)]
        )->value('id_kategori_barang');
    }

    protected function findSatuan($name)
    {
        $name = $this->clean($name);
        if (!$name) return null;

        return Satuan::whereRaw(
            'LOWER(nama_satuan) = ?',
            [Str::lower($name)]
        )->value('id_satuan');
    }

    protected function findKategoriPenjualan($name)
    {
        $name = $this->clean($name);
        if (!$name) return null;

        return KategoriPenjualan::whereRaw(
            'LOWER(nama_ktg_penjualan) = ?',
            [Str::lower($name)]
        )->value('id_ktg_penjualan');
    }
}
