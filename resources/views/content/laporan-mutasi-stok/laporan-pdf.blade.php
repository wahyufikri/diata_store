<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Mutasi Stok</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
        }

        .header h2 {
            font-size: 18px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .header p {
            font-size: 11px;
            color: #666;
        }

        .info-periode {
            background-color: #f8f9fa;
            padding: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
        }

        .info-periode p {
            margin: 3px 0;
            font-size: 11px;
        }

        .info-periode strong {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table thead {
            background-color: #343a40;
            color: white;
        }

        table thead th {
            padding: 8px;
            text-align: left;
            font-size: 11px;
            font-weight: bold;
            border: 1px solid #dee2e6;
        }

        table tbody td {
            padding: 6px 8px;
            font-size: 10px;
            border: 1px solid #dee2e6;
            vertical-align: top;
        }

        table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        table tbody tr:hover {
            background-color: #e9ecef;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            color: white;
        }

        .badge-success {
            background-color: #28a745;
        }

        .badge-danger {
            background-color: #dc3545;
        }

        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }

        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
        }

        .summary h4 {
            font-size: 13px;
            margin-bottom: 10px;
            color: #333;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid #dee2e6;
        }

        .summary-row:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 12px;
        }

        .summary-label {
            font-size: 11px;
        }

        .summary-value {
            font-size: 11px;
            font-weight: bold;
        }

        .text-success {
            color: #28a745;
        }

        .text-danger {
            color: #dc3545;
        }

        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #dee2e6;
            text-align: right;
            font-size: 10px;
            color: #666;
        }

        .no-data {
            text-align: center;
            padding: 30px;
            color: #666;
            font-style: italic;
        }

        /* Print specific */
        @media print {
            body {
                padding: 10px;
            }
            .header {
                page-break-after: avoid;
            }
            table {
                page-break-inside: auto;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
    </style>
</head>
<body>
    {{-- HEADER --}}
    <div class="header">
        <h2>Laporan Mutasi Stok</h2>
    </div>

    {{-- INFO PERIODE --}}
    <div class="info-periode">
        <p>
            <strong>Periode:</strong>
            {{ request('dari') ? \Carbon\Carbon::parse(request('dari'))->format('d/m/Y') : '-' }}
            s/d
            {{ request('sampai') ? \Carbon\Carbon::parse(request('sampai'))->format('d/m/Y') : '-' }}
        </p>
        @if(request('jenis_mutasi'))
        <p><strong>Jenis Mutasi:</strong> {{ ucfirst(request('jenis_mutasi')) }}</p>
        @endif
        @if(request('status'))
        <p><strong>Status:</strong> {{ ucfirst(request('status')) }}</p>
        @endif
        <p><strong>Dicetak:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
    </div>

    {{-- TABLE DATA --}}
    @if($data->count() > 0)
    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="12%">Tanggal</th>
                <th width="25%">Nama Barang</th>
                <th width="12%" class="text-center">Jenis</th>
                <th width="10%" class="text-right">Jumlah</th>
                <th width="12%" class="text-center">Status</th>
                <th width="24%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_mutasi)->format('d/m/Y') }}</td>
                <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                <td class="text-center">
                    @if($item->jenis_mutasi == 'masuk')
                        <span class="badge badge-success">MASUK</span>
                    @else
                        <span class="badge badge-danger">KELUAR</span>
                    @endif
                </td>
                <td class="text-right">{{ number_format($item->jumlah_mutasi, 0, ',', '.') }}</td>
                <td class="text-center">
                    @if($item->status == 'pending')
                        <span class="badge badge-warning">PENDING</span>
                    @elseif($item->status == 'disetujui')
                        <span class="badge badge-success">DISETUJUI</span>
                    @else
                        <span class="badge badge-danger">DITOLAK</span>
                    @endif
                </td>
                <td>{{ $item->keterangan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- SUMMARY --}}
    <div class="summary">
        <h4>Ringkasan Mutasi Stok</h4>
        @php
            $totalMasuk = $data->where('jenis_mutasi', 'masuk')->sum('jumlah_mutasi');
            $totalKeluar = $data->where('jenis_mutasi', 'keluar')->sum('jumlah_mutasi');
            $selisih = $totalMasuk - $totalKeluar;

            $totalPending = $data->where('status', 'pending')->count();
            $totalDisetujui = $data->where('status', 'disetujui')->count();
            $totalDitolak = $data->where('status', 'ditolak')->count();
        @endphp

        <div class="summary-row">
            <span class="summary-label">Total Mutasi Masuk:</span>
            <span class="summary-value text-success">{{ number_format($totalMasuk, 0, ',', '.') }} unit</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Total Mutasi Keluar:</span>
            <span class="summary-value text-danger">{{ number_format($totalKeluar, 0, ',', '.') }} unit</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Selisih:</span>
            <span class="summary-value {{ $selisih >= 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($selisih, 0, ',', '.') }} unit
            </span>
        </div>

        <hr style="margin: 10px 0; border: 0; border-top: 1px solid #dee2e6;">

        <div class="summary-row">
            <span class="summary-label">Status Pending:</span>
            <span class="summary-value">{{ $totalPending }} transaksi</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Status Disetujui:</span>
            <span class="summary-value">{{ $totalDisetujui }} transaksi</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Status Ditolak:</span>
            <span class="summary-value">{{ $totalDitolak }} transaksi</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Total Transaksi:</span>
            <span class="summary-value">{{ $data->count() }} transaksi</span>
        </div>
    </div>

    @else
    <div class="no-data">
        <p>Tidak ada data mutasi stok pada periode yang dipilih.</p>
    </div>
    @endif

    {{-- FOOTER --}}
    <div class="footer">
        <p>Dicetak oleh: {{ auth()->user()->name ?? 'System' }}</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
