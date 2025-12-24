<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Laba Rugi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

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

        .header h3 { font-size: 14px; margin-bottom: 3px; }
        .header p  { font-size: 12px; color: #666; }

        .info { margin-bottom: 15px; }
        .info table { font-size: 11px; }
        .info td { padding: 3px 0; }
        .info td:first-child { width: 120px; font-weight: bold; }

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

        table.data tr:nth-child(even) { background-color: #f9f9f9; }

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

    {{-- HEADER --}}
    <div class="header">
        <h2>LAPORAN LABA RUGI</h2>
        <h3>{{ optional($settings)->nama_toko ?? '-' }}</h3>
        <p>{{ optional($settings)->alamat ?? '-' }}</p>
    </div>

    {{-- INFO --}}
    <div class="info">
        <table>
            <tr>
                <td>Tanggal Cetak</td>
                <td>: {{ date('d/m/Y H:i:s') }}</td>
            </tr>
            <tr>
                <td>Periode</td>
                <td>:
                    {{ \Carbon\Carbon::parse($tanggalDari)->format('d/m/Y') }}
                    s/d
                    {{ \Carbon\Carbon::parse($tanggalSampai)->format('d/m/Y') }}
                </td>
            </tr>
        </table>
    </div>

    {{-- TABLE DATA --}}
    <table class="data">
        <thead>
            <tr>
                <th width="40">No</th>
                <th>Keterangan</th>
                <th>Pengeluaran</th>
                <th>Pemasukan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalPengeluaran = 0;
                $totalPemasukan = 0;

                $rows = [
                    ['Pendapatan Kotor', 0, $pendapatanKotor ?? 0],
                    ['Potongan Harga Penjualan', $potonganHarga ?? 0, 0],
                    ['Pengembalian Barang (Return Customer)', $pengembalianBarang ?? 0, 0],
                    ['Penjualan Bersih', 0, $penjualanBersih ?? 0],
                    ['HPP', $hpp ?? 0, 0],
                    ['Laba Kotor (Penjualan Bersih - HPP)', 0, $labaKotor ?? 0],
                ];
            @endphp

            @foreach($rows as $i => $r)
                @php
                    $totalPengeluaran += (float) $r[1];
                    $totalPemasukan   += (float) $r[2];
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{!! in_array($i, [3,5]) ? '<b>'.$r[0].'</b>' : $r[0] !!}</td>
                    <td class="text-end">Rp {{ number_format($r[1], 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($r[2], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td colspan="2" class="text-end">TOTAL</td>
                <td class="text-end">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        Dicetak pada {{ date('d/m/Y H:i:s') }} | Laporan Laba Rugi
    </div>

</body>
</html>
