<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendapatan</title>
    <style>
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

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: right;
        }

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

    {{-- HEADER --}}
    <div class="header">
        <h2>LAPORAN PENDAPATAN</h2>
        <h3>{{ optional($settings)->nama_toko ?? '-' }}</h3>
        <p>{{ optional($settings)->alamat ?? '-' }}</p>
    </div>

    {{-- INFO --}}
    <div class="info">
        <table>
            <tr>
                <td>Tahun</td>
                <td>: {{ $tahun }}</td>
            </tr>
            <tr>
                <td>Tanggal Cetak</td>
                <td>: {{ date('d/m/Y H:i:s') }}</td>
            </tr>
        </table>
    </div>

    {{-- TABLE DATA --}}
    <table class="data">
        <thead>
            <tr>
                <th width="40">No</th>
                <th>Bulan</th>
                <th>Pendapatan Penjualan</th>
                <th>Biaya Lainnya</th>
                <th>Pendapatan Bersih</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalPenjualan = 0;
                $totalBiaya = 0;
                $totalBersih = 0;
            @endphp

            @foreach($data as $i => $row)
                @php
                    $totalPenjualan += $row['pendapatan_penjualan'];
                    $totalBiaya += $row['biaya_lainnya'];
                    $totalBersih += $row['pendapatan_bersih'];
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $row['bulan'] }}</td>
                    <td class="text-end">
                        Rp {{ number_format($row['pendapatan_penjualan'], 0, ',', '.') }}
                    </td>
                    <td class="text-end">
                        Rp {{ number_format($row['biaya_lainnya'], 0, ',', '.') }}
                    </td>
                    <td class="text-end">
                        Rp {{ number_format($row['pendapatan_bersih'], 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td colspan="2" class="text-end">TOTAL</td>
                <td class="text-end">
                    Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                </td>
                <td class="text-end">
                    Rp {{ number_format($totalBiaya, 0, ',', '.') }}
                </td>
                <td class="text-end">
                    Rp {{ number_format($totalBersih, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        Dicetak pada {{ date('d/m/Y H:i:s') }} | Laporan Pendapatan
    </div>

</body>
</html>
