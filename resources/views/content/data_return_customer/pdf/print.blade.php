<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Return Customer</title>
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
            text-align: left;
        }

        table.data th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
            text-align: center;
        }

        table.data tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table.data tr:hover {
            background-color: #f1f1f1;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: right;
        }

        .footer {
            margin-top: 30px;
            font-size: 10px;
            text-align: center;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .summary {
            margin-top: 20px;
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>
<body>
    {{-- HEADER --}}
    <div class="header">
        <h2>LAPORAN DATA RETURN CUSTOMER</h2>
        <h3>NAZEA MART 22</h3>
        <p>Jl.Marapalam Indah No.08, Kota Padang</p>
    </div>

    {{-- INFO FILTER --}}
    <div class="info">
        <table>
            <tr>
                <td>Tanggal Cetak</td>
                <td>: {{ date('d/m/Y H:i:s') }}</td>
            </tr>
            @if($tanggalDari && $tanggalSampai)
            <tr>
                <td>Periode</td>
                <td>: {{ \Carbon\Carbon::parse($tanggalDari)->format('d/m/Y') }}
                    s/d {{ \Carbon\Carbon::parse($tanggalSampai)->format('d/m/Y') }}</td>
            </tr>
            @else
            <tr>
                <td>Periode</td>
                <td>: Semua Data</td>
            </tr>
            @endif
            <tr>
                <td>Total Transaksi</td>
                <td>: {{ $penjualanWithReturn->count() }} transaksi</td>
            </tr>
        </table>
    </div>

    {{-- TABLE DATA --}}
    <table class="data">
        <thead>
            <tr>
                <th width="30">No</th>
                <th>No Nota</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Total Harga</th>
                <th>Diskon</th>
                <th>Total Return</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penjualanWithReturn as $index => $penjualan)
                @php
                    $jumlahDiskon = ($penjualan->diskon / 100) * $penjualan->total_harga;
                    $totalReturn = $penjualan->returnCustomers->first()->total_return ?? 0;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $penjualan->no_nota }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $penjualan->user->name ?? '-' }}</td>
                    {{-- <td class="text-end">Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td> --}}
                    <td class="text-end">Rp {{ number_format($grandTotalHarga, 0, ',', '.') }}</td>
                    <td class="text-center">
                        {{ number_format($penjualan->diskon, 0) }}%
                        (Rp {{ number_format($jumlahDiskon, 0, ',', '.') }})
                    </td>
                    <td class="text-end">Rp {{ number_format($totalReturn, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data return customer</td>
                </tr>
            @endforelse
        </tbody>
        @if($penjualanWithReturn->count() > 0)
        <tfoot>
            <tr style="background-color: #e8f5e9; font-weight: bold;">
                <td colspan="4" class="text-end">TOTAL RETURN</td>
                {{-- <td class="text-end">Rp {{ number_format($grandTotalHarga, 0, ',', '.') }}</td> --}}
                <td class="text-end">Rp {{ number_format($grandTotalReturn, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($grandTotalDiskon, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($grandTotalReturn, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }} | Laporan Return Customer</p>
    </div>
</body>
</html>
