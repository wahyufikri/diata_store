<?php

namespace App\Exports;

use App\Models\Barang;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class BarangExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    protected ?string $kategoriId;

    public function __construct(?string $kategoriId = null)
    {
        $this->kategoriId = $kategoriId;
    }

    public function query()
    {
        return Barang::query()
            ->when($this->kategoriId !== null, function ($q) {
                if ($this->kategoriId === 'NULL') {
                    $q->whereNull('id_kategori_barang');
                } else {
                    $q->where('id_kategori_barang', $this->kategoriId);
                }
            })
            ->select('kode_barang', 'nama_barang', 'id_kategori_barang', 'id_satuan', 'harga_beli', 'harga_jual', 'id_kategori_penjualan', 'persentase_keuntungan', 'harga_grosir', 'diskon', 'tanggal_masuk');
    }

    public function headings(): array
    {
        return ['Kode Barang', 'Nama Barang', 'Kategori Barang', 'Satuan', 'Harga Beli', 'Harga Jual', 'Kategori Penjualan', 'Persentase Keuntungan (%)', 'Harga Grosir', 'Diskon (%)', 'Tanggal Masuk'];
    }

    public function map($barang): array
    {
        return [$barang->kode_barang, $barang->nama_barang, $barang->kategoriBarang->nama_kategori_barang ?? '-', $barang->satuan->nama_satuan ?? '-', $this->formatRupiah($barang->harga_beli), $this->formatRupiah($barang->harga_jual), $barang->kategoriPenjualan->nama_ktg_penjualan ?? '-', $barang->persentase_keuntungan, $this->formatRupiah($barang->harga_grosir), $barang->diskon, $this->formatTanggal($barang->tanggal_masuk)];
    }

    protected function formatRupiah($value): ?string
    {
        if ($value === null) {
            return null;
        }

        return 'Rp ' . number_format($value, 0, ',', '.');
    }

    protected function formatTanggal($value): ?string
    {
        if (!$value) {
            return null;
        }

        // format: tgl-bulan(01..12)-tahun, contoh: 10-01-2025
        return Carbon::parse($value)->format('d-m-Y');
    }
}
