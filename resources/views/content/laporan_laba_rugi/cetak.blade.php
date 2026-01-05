<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Laba Rugi</title>
    <style>
        @page { size: A4 portrait; margin: 20mm; }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h2 {
            font-size: 18px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .header h3 {
            font-size: 14px;
            margin-bottom: 3px;
        }

        .header p {
            font-size: 12px;
            color: #666;
        }

        .info {
            margin-bottom: 15px;
        }

        .info table {
            font-size: 11px;
        }

        .info td {
            padding: 3px 0;
        }

        .info td:first-child {
            width: 120px;
            font-weight: bold;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.data th,
        table.data td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        table.data th {
            background-color: #4CAF50;
            color: #fff;
            text-align: center;
            font-weight: bold;
        }

        table.data tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .text-center { text-align: center; }
        .text-end { text-align: right; }

        tfoot tr {
            background-color: #e8f5e9;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            font-size: 10px;
            text-align: center;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>

@php
    $rp = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');
@endphp

    {{-- HEADER --}}
    <div class="header">
        <h2>LAPORAN LABA RUGI</h2>
        <h3>{{ optional($setting)->nama_toko ?? '-' }}</h3>
        <p>{{ optional($setting)->alamat ?? '-' }}</p>

        @if(!empty(optional($setting)->telp_toko))
            <p>Telp: {{ optional($setting)->telp_toko }}</p>
        @endif
    </div>

    {{-- INFO --}}
    <div class="info">
        <table>
            <tr>
                <td>Tanggal Cetak</td>
                <td>: {{ date('d/m/Y H:i:s') }}</td>
            </tr>

            @if(!empty($tanggalDari) && !empty($tanggalSampai))
                <tr>
                    <td>Periode</td>
                    <td>:
                        {{ \Carbon\Carbon::parse($tanggalDari)->format('d/m/Y') }}
                        s/d
                        {{ \Carbon\Carbon::parse($tanggalSampai)->format('d/m/Y') }}
                    </td>
                </tr>
            @else
                <tr>
                    <td>Periode</td>
                    <td>: Semua Data</td>
                </tr>
            @endif
        </table>
    </div>

    {{-- TABLE DATA --}}
    <table class="data">
        <thead>
            <tr>
                <th width="40">No</th>
                <th>Keterangan</th>
                <th width="170">Pengeluaran</th>
                <th width="170">Pemasukan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">1</td>
                <td>Pendapatan Kotor</td>
                <td class="text-end">-</td>
                <td class="text-end">{{ $rp($pendapatanKotor ?? 0) }}</td>
            </tr>

            <tr>
                <td class="text-center">2</td>
                <td>Potongan Harga Penjualan</td>
                <td class="text-end">{{ $rp($potonganHarga ?? 0) }}</td>
                <td class="text-end">-</td>
            </tr>

            <tr>
                <td class="text-center">3</td>
                <td>Pengembalian Barang (Return Customer)</td>
                <td class="text-end">{{ $rp($pengembalianBarang ?? 0) }}</td>
                <td class="text-end">-</td>
            </tr>

            <tr style="font-weight: bold;">
                <td class="text-center">4</td>
                <td>Penjualan Bersih</td>
                <td class="text-end">-</td>
                <td class="text-end">{{ $rp($penjualanBersih ?? 0) }}</td>
            </tr>

            <tr>
                <td class="text-center">5</td>
                <td>HPP</td>
                <td class="text-end">{{ $rp($hpp ?? 0) }}</td>
                <td class="text-end">-</td>
            </tr>

            <tr style="font-weight: bold;">
                <td class="text-center">6</td>
                <td>Laba Kotor (Penjualan Bersih - HPP)</td>
                <td class="text-end">-</td>
                <td class="text-end">{{ $rp($labaKotor ?? 0) }}</td>
            </tr>
        </tbody>

        <tfoot>
            <tr>
                <td colspan="2" class="text-end">TOTAL</td>
                <td class="text-end">
                    {{ $rp(($potonganHarga ?? 0) + ($pengembalianBarang ?? 0) + ($hpp ?? 0)) }}
                </td>
                <td class="text-end">
                    {{ $rp(($pendapatanKotor ?? 0) + ($penjualanBersih ?? 0) + ($labaKotor ?? 0)) }}
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        Dicetak pada {{ date('d/m/Y H:i:s') }} | Laporan Laba Rugi
    </div>

</body>
</html>
