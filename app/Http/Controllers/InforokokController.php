<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPenjualan;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class InfoRokokController extends Controller
{
    public function index()
    {
        $periode = request('periode'); // YYYY-MM
        $dataRokok = $this->getDataRokok($periode);

        return view('content.rokok.index', compact('dataRokok', 'periode'));
    }

    public function print()
    {
        $periode = request('periode');
        $dataRokok = $this->getDataRokok($periode);

        return view('content.rokok.print', compact('dataRokok', 'periode'));
    }

    public function exportExcel()
    {
        $periode = request('periode');
        $dataRokok = $this->getDataRokok($periode);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // HEADER
        $sheet->setCellValue('A1', 'Kode Barang');
        $sheet->setCellValue('B1', 'Nama Barang');
        $sheet->setCellValue('C1', 'Stok');
        $sheet->setCellValue('D1', 'Rata-rata Penjualan');
        $sheet->setCellValue('E1', 'Stok Maksimal');

        $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => ['bold' => true],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ]
            ],
        ]);

        // DATA
        $row = 2;
        foreach ($dataRokok as $item) {
            $sheet->setCellValueExplicit('A' . $row, $item['kode_barang'], DataType::TYPE_STRING);
            $sheet->setCellValue("B{$row}", $item['nama_barang']);
            $sheet->setCellValue("C{$row}", $item['stok']);
            $sheet->setCellValue("D{$row}", $item['rata_rata_penjualan']);
            $sheet->setCellValue("E{$row}", $item['stok_maks']);
            $row++;
        }

        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'laporan_rokok_' . ($periode ?? date('Y-m')) . '.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);

        (new Xlsx($spreadsheet))->save($tempFile);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    /**
     * ===============================
     * CORE LOGIC DATA ROKOK
     * ===============================
     */
    private function getDataRokok($periode = null)
    {
        // ===============================
        // FILTER TANGGAL
        // ===============================
        if ($periode) {
            $tanggalMulai = date('Y-m-01', strtotime($periode));
            $tanggalAkhir = date('Y-m-t', strtotime($periode));
        } else {
            $tanggalMulai = date('Y-m-d', strtotime('-30 days'));
            $tanggalAkhir = date('Y-m-d');
        }

        // ===============================
        // AMBIL BARANG ROKOK
        // ===============================
        $barangRokok = Barang::with(['stok', 'kategoriBarang'])
            ->whereHas('kategoriBarang', function ($query) {
                $query->whereRaw('LOWER(nama_kategori_barang) = ?', ['rokok']);
            })
            ->orderBy('nama_barang')
            ->get();

        // ===============================
        // RATA-RATA PENJUALAN
        // ===============================
        $rataRataPenjualan = DetailPenjualan::select(
                'id_barang',
                DB::raw('AVG(qty) as rata_rata')
            )
            ->whereHas('penjualan', function ($query) use ($tanggalMulai, $tanggalAkhir) {
                $query->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir]);
            })
            ->groupBy('id_barang')
            ->pluck('rata_rata', 'id_barang');

        // ===============================
        // FINAL DATA
        // ===============================
        return $barangRokok->map(function ($item) use ($rataRataPenjualan) {
            $stok = optional($item->stok)->jumlah_stok ?? 0;
            $rataRata = round($rataRataPenjualan[$item->id_barang] ?? 0, 2);
            $stokMaks = $rataRata > 0 ? ceil($rataRata * 30) : 0;

            return [
                'id' => $item->id_barang,
                'kode_barang' => $item->kode_barang,
                'nama_barang' => $item->nama_barang,
                'stok' => $stok,
                'rata_rata_penjualan' => $rataRata,
                'stok_maks' => $stokMaks,
            ];
        });
    }
}
