<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans; font-size: 11px; }
    table { width:100%; border-collapse: collapse; }
    th, td { border:1px solid #000; padding:5px; }
    th { background:#eee; }
    .text-end { text-align:right; }
    .title { text-align:center; margin-bottom:10px; }
  </style>
</head>
<body>

<div class="title">
  <h3>Laporan Pembelian {{ ucfirst($mode) }}</h3>
  <div>
    @if($mode=='harian')
      Periode {{ $dari }} s/d {{ $sampai }}
    @else
      Bulan {{ str_pad($bulan,2,'0',STR_PAD_LEFT) }}-{{ $tahun }}
    @endif
  </div>
</div>

<table>
  <thead>
    <tr>
      <th>No</th>
      <th>Tanggal</th>
      <th class="text-end">Jumlah Pembelian</th>
      <th class="text-end">Jumlah Barang</th>
      <th class="text-end">Jumlah Barang Divalidasi</th>
      <th class="text-end">Total Pembelian</th>
    </tr>
  </thead>
  <tbody>
    @foreach($rekap as $i => $row)
    <tr>
      <td>{{ $i+1 }}</td>
      <td>{{ $row->tanggal }}</td>
      <td class="text-end">{{ $row->jumlah_pembelian }}</td>
      <td class="text-end">{{ $row->jumlah_barang }}</td>
      <td class="text-end">{{ $row->jumlah_barang_divalidasi }}</td>
      <td class="text-end">{{ number_format($row->total_pembelian,0,',','.') }}</td>
    </tr>
    @endforeach
  </tbody>
  <tfoot>
    <tr>
      <th colspan="2">TOTAL</th>
      <th class="text-end">{{ $summary->total_transaksi }}</th>
      <th class="text-end">{{ $summary->total_qty }}</th>
      <th class="text-end">{{ $summary->total_valid_qty }}</th>
      <th class="text-end">{{ number_format($summary->grand_total,0,',','.') }}</th>
    </tr>
    <tr>
      <th colspan="5">Rata-rata</th>
      <th class="text-end">{{ number_format($summary->avg_total,0,',','.') }}</th>
    </tr>
  </tfoot>
</table>

</body>
</html>
