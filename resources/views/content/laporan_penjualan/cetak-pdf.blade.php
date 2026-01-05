<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #aaa;
            padding: 7px;
        }

        th {
            background: #e8f5e9;
        }

        .text-right {
            text-align: right
        }

        .text-center {
            text-align: center
        }

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
        }
    </style>
</head>

<body>

    <div class="title">LAPORAN PENJUALAN</div>
    <div class="text-center">{{ config('app.name') }}</div>
    <hr>

    <table style="border:0">
        <tr style="border:0">
            <td style="border:0">
                Mode : <b>{{ strtoupper($mode) }}</b> <br>

                @if ($mode == 'harian')
                    Periode : {{ $dari }} s/d {{ $sampai }}
                @elseif($mode == 'bulanan')
                    Periode : Bulan {{ $bulan }} Tahun {{ $tahun }}
                @else
                    Tahun : {{ $tahun }}
                @endif
            </td>

            <td class="text-right" style="border:0">
                Dicetak : {{ now()->format('d/m/Y H:i') }}
            </td>
        </tr>
    </table>

    {{-- ========================= HARIAN ========================= --}}
    @if ($mode == 'harian')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>No Nota</th>
                    <th>Kasir</th>
                    <th class="text-right">Modal</th>
                    <th class="text-right">Total Harga</th>
                    <th class="text-right">Pendapatan</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($rekap as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row->tanggal }}</td>
                        <td>{{ $row->no_nota }}</td>
                        <td>{{ $row->kasir }}</td>
                        <td class="text-right">{{ number_format($row->total_kotor) }}</td>
                        <td class="text-right">{{ number_format($row->total_pembayaran) }}</td>
                        <td class="text-right">{{ number_format($row->pendapatan) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
<tr>
    <th colspan="4" class="text-right">TOTAL</th>
    <th class="text-right">{{ number_format($summary->total_modal ?? $rekap->sum('total_kotor')) }}</th>
    <th class="text-right">{{ number_format($summary->total_harga ?? $rekap->sum('total_pembayaran')) }}</th>
    <th class="text-right">{{ number_format($summary->total_pendapatan ?? $rekap->sum('pendapatan')) }}</th>
</tr>
</tfoot>

        </table>

        {{-- ========================= BULANAN ========================= --}}
    @elseif($mode == 'bulanan')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th class="text-right">Transaksi</th>
                    <th class="text-right">Modal</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">Pendapatan</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($rekap as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row->tanggal }}</td>
                        <td class="text-right">{{ $row->jumlah_transaksi }}</td>
                        <td class="text-right">{{ number_format($row->total_modal) }}</td>
                        <td class="text-right">{{ number_format($row->total_harga) }}</td>
                        <td class="text-right">{{ number_format($row->pendapatan) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
<tr>
    <th colspan="2" class="text-right">TOTAL</th>
    <th class="text-right">{{ number_format($summary->total_transaksi ?? $rekap->sum('jumlah_transaksi')) }}</th>
    <th class="text-right">{{ number_format($summary->total_modal ?? $rekap->sum('total_modal')) }}</th>
    <th class="text-right">{{ number_format($summary->total_harga ?? $rekap->sum('total_harga')) }}</th>
    <th class="text-right">{{ number_format($summary->total_pendapatan ?? $rekap->sum('pendapatan')) }}</th>
</tr>
</tfoot>

        </table>

        {{-- ========================= TAHUNAN ========================= --}}
    @elseif($mode == 'tahunan')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Bulan</th>
                    <th class="text-right">Jumlah</th>
                    <th class="text-right">Total Omset</th>
                    <th class="text-right">Pendapatan</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($rekap as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ \Carbon\Carbon::create()->month($row->bulan)->translatedFormat('F') }}</td>
                        <td class="text-right">{{ $row->jumlah }}</td>
                        <td class="text-right">{{ number_format($row->total_omset) }}</td>
                        <td class="text-right">{{ number_format($row->pendapatan) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
<tr>
    <th colspan="2" class="text-right">TOTAL</th>
    <th class="text-right">{{ number_format($rekap->sum('jumlah')) }}</th>
    <th class="text-right">{{ number_format($rekap->sum('total_omset')) }}</th>
    <th class="text-right">{{ number_format($rekap->sum('pendapatan')) }}</th>
</tr>
</tfoot>

        </table>

        {{-- ========================= PER BARANG ========================= --}}
    @elseif($mode == 'perbarang')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th class="text-right">Jumlah Terjual</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">Pendapatan</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($rekap as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row->nama_barang }}</td>
                        <td class="text-right">{{ $row->jumlah_terjual }}</td>
                        <td class="text-right">{{ number_format($row->total) }}</td>
                        <td class="text-right">{{ number_format($row->pendapatan) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
<tr>
    <th colspan="2" class="text-right">TOTAL</th>
    <th class="text-right">{{ number_format($rekap->sum('jumlah_terjual')) }}</th>
    <th class="text-right">{{ number_format($rekap->sum('total')) }}</th>
    <th class="text-right">{{ number_format($rekap->sum('pendapatan')) }}</th>
</tr>
</tfoot>

        </table>

        {{-- ========================= PER KATEGORI ========================= --}}
    @elseif($mode == 'perkategori')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th class="text-right">Jumlah Terjual</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">Pendapatan</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($rekap as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row->nama_kategori }}</td>
                        <td class="text-right">{{ $row->jumlah_terjual }}</td>
                        <td class="text-right">{{ number_format($row->total) }}</td>
                        <td class="text-right">{{ number_format($row->pendapatan) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
<tr>
    <th colspan="2" class="text-right">TOTAL</th>
    <th class="text-right">{{ number_format($rekap->sum('jumlah_terjual')) }}</th>
    <th class="text-right">{{ number_format($rekap->sum('total')) }}</th>
    <th class="text-right">{{ number_format($rekap->sum('pendapatan')) }}</th>
</tr>
</tfoot>

        </table>
{{-- ========================= MODE PER KARYAWAN ========================= --}}
@elseif($mode == 'perkaryawan')

<table>
<thead>
<tr>
    <th>No</th>
    <th>Nama Kasir</th>
    <th class="text-right">Jumlah Struk</th>
    <th class="text-right">Total Penjualan</th>
    <th class="text-right">Pendapatan</th>
</tr>
</thead>

<tbody>
@foreach($rekap as $i => $row)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $row->nama_kasir }}</td>
    <td class="text-right">{{ $row->struk ?? $row->jumlah_transaksi ?? 0 }}</td>
    <td class="text-right">{{ number_format($row->total ?? 0) }}</td>
    <td class="text-right">{{ number_format($row->pendapatan ?? 0) }}</td>
</tr>
@endforeach
</tbody>
<tfoot>
<tr>
    <th colspan="2" class="text-right">TOTAL</th>
    <th class="text-right">{{ number_format($rekap->sum('struk')) }}</th>
    <th class="text-right">{{ number_format($rekap->sum('total')) }}</th>
    <th class="text-right">{{ number_format($rekap->sum('pendapatan')) }}</th>
</tr>
</tfoot>

</table>

        {{-- ========================= PER MEMBER ========================= --}}
    @elseif($mode == 'permember')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Member</th>
                    <th class="text-right">Transaksi</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">Pendapatan</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($rekap as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row->nama_member ?? '-' }}</td>
                        <td class="text-right">{{ $row->jumlah_transaksi }}</td>
                        <td class="text-right">{{ number_format($row->total_transaksi) }}</td>
                        <td class="text-right">{{ number_format($row->pendapatan) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
<tr>
    <th colspan="2" class="text-right">TOTAL</th>
    <th class="text-right">{{ number_format($rekap->sum('jumlah_transaksi')) }}</th>
    <th class="text-right">{{ number_format($rekap->sum('total_transaksi')) }}</th>
    <th class="text-right">{{ number_format($rekap->sum('pendapatan')) }}</th>
</tr>
</tfoot>

        </table>
    @endif

</body>

</html>
