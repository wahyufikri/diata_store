<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Buku Kas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            margin-top: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 18px;
            font-weight: normal;
            color: #666;
        }

        .periode {
            text-align: center;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table thead {
            background-color: #f0f0f0;
        }

        table th,
        table td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        table th {
            font-weight: bold;
            text-align: center;
        }

        table td.number {
            text-align: right;
        }

        table td.center {
            text-align: center;
        }

        table tfoot {
            background-color: #e0e0e0;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
        }

        .signature {
            text-align: center;
            width: 200px;
        }

        .signature-line {
            margin-top: 80px;
            border-top: 1px solid #333;
            padding-top: 5px;
        }

        .no-print {
            margin-bottom: 20px;
            text-align: left;
        }

        .no-print button {
            padding: 10px 20px;
            font-size: 14px;
            cursor: pointer;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            margin: 0 5px;
        }

        .no-print button:hover {
            background-color: #0056b3;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Tombol Print -->
    <div class="no-print">
        <button onclick="window.print()">
            <i class="fa fa-print"></i> Print
        </button>
        <button onclick="window.close()" style="background-color: #6c757d;">
            <i class="fa fa-times"></i> Tutup
        </button>
    </div>

    <!-- Header -->
    <div class="header">
        <h1>LAPORAN KEUANGAN (BUKU KAS)</h1>
    </div>

    <!-- Periode -->
    <div class="periode">
        @if($tanggalDari && $tanggalSampai)
            Periode: {{ \Carbon\Carbon::parse($tanggalDari)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($tanggalSampai)->format('d/m/Y') }}
        @elseif($tanggalDari)
            Periode: Dari {{ \Carbon\Carbon::parse($tanggalDari)->format('d/m/Y') }}
        @elseif($tanggalSampai)
            Periode: Sampai {{ \Carbon\Carbon::parse($tanggalSampai)->format('d/m/Y') }}
        @else
            Periode: Semua Data
        @endif
    </div>

    <!-- Tabel Data -->
    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 12%">Tanggal</th>
                <th style="width: 35%">Keterangan</th>
                <th style="width: 15%">Pemasukan</th>
                <th style="width: 15%">Pengeluaran</th>
                <th style="width: 18%">Saldo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td class="center">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td class="number">
                        @if($item->pemasukan > 0)
                            Rp {{ number_format($item->pemasukan, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="number">
                        @if($item->pengeluaran > 0)
                            Rp {{ number_format($item->pengeluaran, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="number">Rp {{ number_format($item->saldo, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6"></th>
            </tr>
            {{-- <tr>
                <th colspan="3" class="center">TOTAL</th>
                <th class="number">Rp {{ number_format($data->sum('pemasukan'), 0, ',', '.') }}</th>
                <th class="number">Rp {{ number_format($data->sum('pengeluaran'), 0, ',', '.') }}</th>
                <th class="number">Rp {{ number_format($saldo, 0, ',', '.') }}</th>
            </tr> --}}
            <tr>
                <th colspan="3">Total Pemasukan</th>
                <th class="number" colspan="3">Rp {{ number_format($data->sum('pemasukan'), 0, ',', '.') }}</th>
            </tr>
            <tr>
                <th colspan="3">Total Pengeluaran</th>
                <th class="number" colspan="3">Rp {{ number_format($data->sum('pengeluaran'), 0, ',', '.') }}</th>
            </tr>
            <tr>
                <th colspan="3">Sisa Saldo</th>
                <th class="number" colspan="3">Rp {{ number_format($saldo, 0, ',', '.') }}</th>
            </tr>
            <tr>
                <th colspan="3">Terbilang</th>
                <th colspan="3">{{ $terbilang  }}</th>
            </tr>
        </tfoot>
    </table>

    <!-- Footer / TTD -->
    <div class="footer">
        <div class="signature">
            <p>Padang, {{ date('d F Y') }}</p>
            <div class="signature-line">
                <p>( _________________ )</p>
                <p>Kasir</p>
            </div>
        </div>
    </div>
</body>
</html>
