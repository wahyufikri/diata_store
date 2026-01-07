<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Return Supplier</title>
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

        .header h2 { font-size: 18px; margin-bottom: 5px; }
        .header h3 { font-size: 14px; margin-bottom: 3px; }
        .header p  { font-size: 12px; color: #666; }

        .info { margin-bottom: 15px; }
        .info table { font-size: 11px; }
        .info td { padding: 3px 0; }
        .info td:first-child { width: 140px; font-weight: bold; }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.data th,
        table.data td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }

        table.data th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
            text-align: center;
        }

        table.data tr:nth-child(even) { background-color: #f9f9f9; }

        .text-center { text-align: center; }
        .text-end { text-align: right; }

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
        <h2>LAPORAN DATA RETURN SUPPLIER</h2>
        <h3>{{ $setting->nama_toko ?? '-' }}</h3>
        <p>{{ $setting->alamat ?? '-' }}</p>

        @if(!empty($setting->telp_toko))
            <p>Telp: {{ $setting->telp_toko }}</p>
        @endif
    </div>

    {{-- INFO FILTER --}}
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

            <tr>
                <td>Total Transaksi</td>
                <td>: {{ $returnSuppliers->count() }} transaksi</td>
            </tr>
        </table>
    </div>

    {{-- TABLE DATA --}}
    <table class="data">
        <thead>
            <tr>
                <th width="30">No</th>
                <th>No Nota</th>
                <th>Tanggal Return</th>
                <th>Supplier</th>
                <th>Kasir</th>
                <th>Total Return</th>
                <th>Diskon</th>
                <th>PPn</th>
                <th>Total Bayar</th>
            </tr>
        </thead>

        <tbody>
            @forelse($returnSuppliers as $index => $rs)
                @php
                    $totalReturn  = (float) ($rs->total ?? 0);

                    $diskonPersen = (float) ($rs->pembelian->diskon ?? 0);
                    $ppnPersen    = (float) ($rs->pembelian->ppn ?? 0);

                    $jumlahDiskon = ($diskonPersen / 100) * $totalReturn;
                    $afterDiskon  = $totalReturn - $jumlahDiskon;

                    $jumlahPpn    = ($ppnPersen / 100) * $afterDiskon;
                    $totalBayar   = $afterDiskon + $jumlahPpn;
                @endphp

                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $rs->no_data ?? '-' }}</td>
                    <td class="text-center">
                        {{ $rs->tanggal ? \Carbon\Carbon::parse($rs->tanggal)->format('d/m/Y') : '-' }}
                    </td>
                    <td>{{ $rs->supplier->nama_supplier ?? '-' }}</td>
                    <td>{{ $rs->user->name ?? '-' }}</td>

                    <td class="text-end">Rp {{ number_format($totalReturn, 0, ',', '.') }}</td>

                    <td class="text-center">
                        {{ number_format($diskonPersen, 0) }}%
                        <br>
                        <small>(Rp {{ number_format($jumlahDiskon, 0, ',', '.') }})</small>
                    </td>

                    <td class="text-center">
                        {{ number_format($ppnPersen, 0) }}%
                        <br>
                        <small>(Rp {{ number_format($jumlahPpn, 0, ',', '.') }})</small>
                    </td>

                    <td class="text-end">Rp {{ number_format($totalBayar, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data return supplier</td>
                </tr>
            @endforelse
        </tbody>

        @if($returnSuppliers->count() > 0)
        <tfoot>
            <tr style="background-color: #e8f5e9; font-weight: bold;">
                <td colspan="5" class="text-end">GRAND TOTAL</td>
                <td class="text-end">Rp {{ number_format($grandTotalHarga, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($grandTotalDiskon, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($grandTotalPpn, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($grandTotalBayar, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }} | Laporan Return Supplier</p>
    </div>

</body>
</html>
