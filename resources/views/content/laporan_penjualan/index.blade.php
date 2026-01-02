@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="container">
  <div class="page-inner">

    {{-- HEADER --}}
    <div class="page-header">
      <h3 class="fw-bold mb-3">Laporan Penjualan</h3>
    </div>

    {{-- TABS MODE --}}
    <div class="mb-3 d-flex gap-2 flex-wrap">
      @foreach([
        'harian' => 'Harian',
        'bulanan' => 'Bulanan',
        'tahunan' => 'Tahunan',
        'perbarang' => 'Per Barang',
        'perkategori' => 'Per Kategori',
        'perkaryawan' => 'Per Karyawan',
        'permember' => 'Per Member'
      ] as $key => $label)
        <a class="btn {{ $mode==$key ? 'btn-primary' : 'btn-light' }}"
           href="{{ route('laporan.penjualan.index', array_merge(request()->query(), ['mode'=>$key])) }}">
          {{ $label }}
        </a>
      @endforeach
    </div>

    {{-- FILTER --}}
    <div class="card mb-3">
  <div class="card-body">
    <form method="GET" action="{{ route('laporan.penjualan.index') }}" class="row g-3">
      <input type="hidden" name="mode" value="{{ $mode }}">

      {{-- MODE HARIAN --}}
      @if($mode == 'harian')
        <div class="col-md-3">
          <label class="form-label">Dari</label>
          <input type="date" name="dari" class="form-control" value="{{ $dari }}">
        </div>

        <div class="col-md-3">
          <label class="form-label">Sampai</label>
          <input type="date" name="sampai" class="form-control" value="{{ $sampai }}">
        </div>

      {{-- MODE BULANAN --}}
      @elseif($mode == 'bulanan')
        <div class="col-md-3">
          <label class="form-label">Bulan</label>
          <select name="bulan" class="form-select">
            @for($m = 1; $m <= 12; $m++)
              <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                {{ \Carbon\Carbon::create(null, $m, 1)->translatedFormat('F') }}
              </option>
            @endfor
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label">Tahun</label>
          <input type="number" name="tahun" class="form-control" value="{{ $tahun }}">
        </div>

      {{-- MODE LAIN (TAHUNAN, PER BARANG, PER KATEGORI, PER KARYAWAN, PER MEMBER) --}}
      @else
        <div class="col-md-3">
          <label class="form-label">Tahun</label>
          <input type="number" name="tahun" class="form-control" value="{{ $tahun }}">
        </div>
      @endif

      {{-- BUTTON --}}
      <div class="col-md-3 d-flex align-items-end gap-2">
        <button type="submit" class="btn btn-primary">
          Tampilkan
        </button>

        <a class="btn btn-danger"
           href=""
           target="_blank">
          Cetak PDF
        </a>
      </div>
    </form>
  </div>
</div>


    {{-- TABEL --}}
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">

          {{-- ================= HARIAN ================= --}}
          @if($mode=='harian')
          <table id="tableLaporan" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th class="text-end">Jumlah Transaksi</th>
                <th class="text-end">Total Penjualan</th>
              </tr>
            </thead>
            <tbody>
              @forelse($rekap as $i=>$row)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $row->tanggal }}</td>
                <td class="text-end">{{ $row->jumlah_transaksi }}</td>
                <td class="text-end">Rp {{ number_format($row->total_penjualan,0,',','.') }}</td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center">Data tidak ada</td></tr>
              @endforelse
            </tbody>
            <tfoot>
              <tr>
                <th colspan="2">TOTAL</th>
                <th class="text-end">{{ $summary->total_transaksi ?? 0 }}</th>
                <th class="text-end">Rp {{ number_format($summary->grand_total ?? 0,0,',','.') }}</th>
              </tr>
              <tr>
                <th colspan="3">Rata-rata</th>
                <th class="text-end">Rp {{ number_format($summary->avg_total ?? 0,0,',','.') }}</th>
              </tr>
            </tfoot>
          </table>

          {{-- ================= BULANAN ================= --}}
          @elseif($mode=='bulanan')
          <table id="tableLaporan" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Bulan</th>
                <th class="text-end">Jumlah Transaksi</th>
                <th class="text-end">Total Penjualan</th>
              </tr>
            </thead>
            <tbody>
              @forelse($rekap as $i=>$row)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ \Carbon\Carbon::create($row->tahun,$row->bulan,1)->translatedFormat('F Y') }}</td>
                <td class="text-end">{{ $row->jumlah_transaksi }}</td>
                <td class="text-end">Rp {{ number_format($row->total_penjualan,0,',','.') }}</td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center">Data tidak ada</td></tr>
              @endforelse
            </tbody>
          </table>

          {{-- ================= TAHUNAN ================= --}}
          @elseif($mode=='tahunan')
          <table id="tableLaporan" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Tahun</th>
                <th class="text-end">Jumlah Transaksi</th>
                <th class="text-end">Total Penjualan</th>
              </tr>
            </thead>
            <tbody>
              @forelse($rekap as $i=>$row)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $row->tahun }}</td>
                <td class="text-end">{{ $row->jumlah_transaksi }}</td>
                <td class="text-end">Rp {{ number_format($row->total_penjualan,0,',','.') }}</td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center">Data tidak ada</td></tr>
              @endforelse
            </tbody>
          </table>

          {{-- ================= PER BARANG ================= --}}
          @elseif($mode=='perbarang')
          <table id="tableLaporan" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Barang</th>
                <th class="text-end">Qty Terjual</th>
                <th class="text-end">Total</th>
              </tr>
            </thead>
            <tbody>
              @forelse($rekap as $i=>$row)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $row->nama_barang }}</td>
                <td class="text-end">{{ $row->qty }}</td>
                <td class="text-end">Rp {{ number_format($row->total,0,',','.') }}</td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center">Data tidak ada</td></tr>
              @endforelse
            </tbody>
          </table>

          {{-- ================= PER KATEGORI ================= --}}
          @elseif($mode=='perkategori')
          <table id="tableLaporan" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Kategori</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Total</th>
              </tr>
            </thead>
            <tbody>
              @forelse($rekap as $i=>$row)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $row->nama_kategori }}</td>
                <td class="text-end">{{ $row->qty }}</td>
                <td class="text-end">Rp {{ number_format($row->total,0,',','.') }}</td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center">Data tidak ada</td></tr>
              @endforelse
            </tbody>
          </table>

          {{-- ================= PER KARYAWAN ================= --}}
          @elseif($mode=='perkaryawan')
          <table id="tableLaporan" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Kasir</th>
                <th class="text-end">Jumlah Transaksi</th>
                <th class="text-end">Total</th>
              </tr>
            </thead>
            <tbody>
              @forelse($rekap as $i=>$row)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $row->nama_kasir }}</td>
                <td class="text-end">{{ $row->jumlah_transaksi }}</td>
                <td class="text-end">Rp {{ number_format($row->total,0,',','.') }}</td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center">Data tidak ada</td></tr>
              @endforelse
            </tbody>
          </table>

          {{-- ================= PER MEMBER ================= --}}
          @elseif($mode=='permember')
          <table id="tableLaporan" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Member</th>
                <th class="text-end">Jumlah Transaksi</th>
                <th class="text-end">Total</th>
              </tr>
            </thead>
            <tbody>
              @forelse($rekap as $i=>$row)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $row->nama_member }}</td>
                <td class="text-end">{{ $row->jumlah_transaksi }}</td>
                <td class="text-end">Rp {{ number_format($row->total,0,',','.') }}</td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center">Data tidak ada</td></tr>
              @endforelse
            </tbody>
          </table>
          @endif

        </div>
      </div>
    </div>

  </div>
</div>
@endsection
