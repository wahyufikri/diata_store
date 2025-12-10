<?php

namespace App\Exports;

use App\Models\DataMember;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class DataMemberExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithEvents
{
    private $rowNumber = 0;

    public function collection()
    {
        return DataMember::orderBy('id_member', 'asc')->get();
    }


    public function headings(): array
    {
        return [
            ['LAPORAN DATA MEMBER'],
            [],
            [
                'No',
                'Kode Member',
                'Nama Lengkap',
                'No Telepon',
                'Jenis Kelamin',
                'Poin',
                'Tanggal Daftar',
            ],
        ];
    }

    public function map($member): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $member->kode_member,
            $member->nama_lengkap,
            $member->no_telp,
            $member->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            $member->poin ?? 0,
            $member->tanggal_daftar,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $lastColumn = 'G';

                $sheet->mergeCells("A1:{$lastColumn}1");

                $sheet->getStyle("A1")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                $headerRange = "A3:{$lastColumn}3";
                $sheet->getStyle($headerRange)->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'D9E1F2'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                ]);

                $highestRow = $sheet->getHighestRow();
                $dataRange = "A3:{$lastColumn}{$highestRow}";

                $sheet->getStyle($dataRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                ]);
            },
        ];
    }
}
