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
  <h3>Laporan Pembelian Tahunan</h3>
  <div>Tahun {{ $tahun }}</div>
</div>

<table>
  <thead>
    <tr>
      <th>No</th>
      <th>Bulan</th>
      <th class="text-end">Jumlah</th>
      <th class="text-end">Diskon</th>
      <th class="text-end">PPN</th>
      <th class="text-end">Total Pembelian</th>
    </tr>
  </thead>
  <tbody>
    @foreach($rekap as $i => $row)
    <tr>
      <td>{{ $i+1 }}</td>
      <td>{{ \Carbon\Carbon::create(null,$row->bulan,1)->translatedFormat('F') }}</td>
      <td class="text-end">{{ $row->jumlah }}</td>
      <td class="text-end">{{ number_format($row->diskon,0,',','.') }}</td>
      <td class="text-end">{{ number_format($row->ppn,0,',','.') }}</td>
      <td class="text-end">{{ number_format($row->total_pembelian,0,',','.') }}</td>
    </tr>
    @endforeach
  </tbody>
  <tfoot>
    <tr>
      <th colspan="2">TOTAL</th>
      <th class="text-end">{{ $summary->total_transaksi }}</th>
      <th class="text-end">{{ number_format($summary->total_diskon,0,',','.') }}</th>
      <th class="text-end">{{ number_format($summary->total_ppn,0,',','.') }}</th>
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
