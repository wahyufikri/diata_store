@extends('layouts.app')

@section('title', 'Laporan Pembelian')

@section('content')
<div class="container">
  <div class="page-inner">

    <div class="page-header">
      <h3 class="fw-bold mb-3">Laporan Pembelian</h3>
    </div>

    {{-- Tabs Mode --}}
    <div class="mb-3 d-flex gap-2">
      <a class="btn {{ $mode=='harian' ? 'btn-primary' : 'btn-light' }}"
         href="{{ route('laporan.pembelian.index', array_merge(request()->query(), ['mode'=>'harian'])) }}">
        Harian
      </a>
      <a class="btn {{ $mode=='bulanan' ? 'btn-primary' : 'btn-light' }}"
         href="{{ route('laporan.pembelian.index', array_merge(request()->query(), ['mode'=>'bulanan'])) }}">
        Bulanan
      </a>
      <a class="btn {{ $mode=='tahunan' ? 'btn-primary' : 'btn-light' }}"
         href="{{ route('laporan.pembelian.index', array_merge(request()->query(), ['mode'=>'tahunan'])) }}">
        Tahunan
      </a>


    </div>

    {{-- Filter --}}
    <div class="card mb-3">
      <div class="card-body">
        <form method="GET" action="{{ route('laporan.pembelian.index') }}" class="row g-3">
          <input type="hidden" name="mode" value="{{ $mode }}">

          @if($mode=='harian')
            <div class="col-md-3">
              <label class="form-label">Dari</label>
              <input type="date" name="dari" class="form-control" value="{{ $dari }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">Sampai</label>
              <input type="date" name="sampai" class="form-control" value="{{ $sampai }}">
            </div>

          @elseif($mode=='bulanan')
            <div class="col-md-3">
              <label class="form-label">Bulan</label>
              <select name="bulan" class="form-select">
                @for($m=1; $m<=12; $m++)
                  <option value="{{ $m }}" {{ $bulan==$m ? 'selected' : '' }}>
                    {{ Carbon\Carbon::create(null, $m, 1)->translatedFormat('F') }}
                  </option>
                @endfor
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Tahun</label>
              <input type="number" name="tahun" class="form-control" value="{{ $tahun }}">
            </div>

          @else
            <div class="col-md-3">
              <label class="form-label">Tahun</label>
              <input type="number" name="tahun" class="form-control" value="{{ $tahun }}">
            </div>
          @endif

          <div class="col-md-3 d-flex align-items-end gap-2">
            <button class="btn btn-primary" type="submit">Tampilkan</button>
            <a class="btn btn-danger"
              href="{{ route('laporan.pembelian.pdf', request()->query()) }}"
              target="_blank">
              Cetak PDF
            </a>

          </div>
        </form>
      </div>
    </div>

    {{-- Tabel --}}
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">

          @if($mode=='tahunan')
            <table id="tableLaporan" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th style="width:60px;">No</th>
                  <th>Bulan</th>
                  <th class="text-end">Jumlah</th>
                  <th class="text-end">Diskon</th>
                  <th class="text-end">PPN</th>
                  <th class="text-end">Total Pembelian</th>
                </tr>
              </thead>
              <tbody>
                @forelse($rekap as $i => $row)
                  <tr>
                    <td>{{ $i+1 }}</td>
                    <td>
                      <a href="{{ route('laporan.pembelian.detail', ['mode'=>'bulanan','bulan'=>$row->bulan,'tahun'=>$row->tahun]) }}">
                        {{ Carbon\Carbon::create(null, $row->bulan, 1)->translatedFormat('F') }}
                      </a>
                    </td>
                    <td class="text-end">{{ $row->jumlah }}</td>
                    <td class="text-end">Rp {{ number_format($row->diskon, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($row->ppn, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($row->total_pembelian, 0, ',', '.') }}</td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="text-center">Data tidak ada.</td></tr>
                @endforelse
              </tbody>
              <tfoot>
                <tr>
                  <th colspan="2" class="text-start">TOTAL</th>
                  <th class="text-end">{{ $summary->total_transaksi ?? 0 }}</th>
                  <th class="text-end">Rp {{ number_format($summary->total_diskon ?? 0, 0, ',', '.') }}</th>
                  <th class="text-end">Rp {{ number_format($summary->total_ppn ?? 0, 0, ',', '.') }}</th>
                  <th class="text-end">Rp {{ number_format($summary->grand_total ?? 0, 0, ',', '.') }}</th>
                </tr>
                <tr>
                  <th colspan="5" class="text-start">Rata-Rata</th>
                  <th class="text-end">Rp {{ number_format($summary->avg_total ?? 0, 0, ',', '.') }}</th>
                </tr>
              </tfoot>
            </table>

          @else
            <table id="tableLaporan" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th style="width:60px;">No</th>
                  <th>Tanggal</th>
                  <th class="text-end">Jumlah Pembelian</th>
                  <th class="text-end">Jumlah Barang</th>
                  <th class="text-end">Jumlah Barang Divalidasi</th>
                  <th class="text-end">Total Pembelian</th>
                </tr>
              </thead>
              <tbody>
                @forelse($rekap as $i => $row)
                  <tr>
                    <td>{{ $i+1 }}</td>
                    <td>
                      <a href="{{ route('laporan.pembelian.detail', ['mode'=>'harian','tanggal'=>$row->tanggal]) }}">
                        {{ $row->tanggal }}
                      </a>
                    </td>
                    <td class="text-end">{{ $row->jumlah_pembelian }}</td>
                    <td class="text-end">{{ $row->jumlah_barang }}</td>
                    <td class="text-end">{{ $row->jumlah_barang_divalidasi }}</td>
                    <td class="text-end">Rp {{ number_format($row->total_pembelian, 0, ',', '.') }}</td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="text-center">Data tidak ada.</td></tr>
                @endforelse
              </tbody>
              <tfoot>
                <tr>
                  <th colspan="2" class="text-start">TOTAL</th>
                  <th class="text-end">{{ $summary->total_transaksi ?? 0 }}</th>
                  <th class="text-end">{{ $summary->total_qty ?? 0 }}</th>
                  <th class="text-end">{{ $summary->total_valid_qty ?? 0 }}</th>
                  <th class="text-end">Rp {{ number_format($summary->grand_total ?? 0, 0, ',', '.') }}</th>
                </tr>
                <tr>
                  <th colspan="5" class="text-start">Rata-Rata</th>
                  <th class="text-end">Rp {{ number_format($summary->avg_total ?? 0, 0, ',', '.') }}</th>
                </tr>
              </tfoot>
            </table>
          @endif

        </div>
      </div>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
  function parseNumber(text) {
    const cleaned = (text ?? '')
      .toString()
      .replace(/[^0-9\-]/g, '');
    return cleaned ? parseInt(cleaned, 10) : 0;
  }

  function formatIDR(num) {
    return (num ?? 0).toLocaleString('id-ID');
  }

  $(document).ready(function () {
    const mode = "{{ $mode }}";

    const table = $('#tableLaporan').DataTable({
      pageLength: 10,
      ordering: true,
      searching: true,
      lengthChange: true,
      info: true,

      footerCallback: function (row, data, start, end, display) {
        const api = this.api();

        const colSum = (colIndex) => api
          .column(colIndex, { search: 'applied' })
          .data()
          .reduce((acc, val) => acc + parseNumber(val), 0);

        const visibleRows = api.rows({ search: 'applied' }).count();

        if (mode === 'tahunan') {
          const totalJumlah = colSum(2);
          const totalDiskon = colSum(3);
          const totalPPN    = colSum(4);
          const totalBeli   = colSum(5);
          const avgBeli     = visibleRows > 0 ? Math.round(totalBeli / visibleRows) : 0;

          $(api.column(2).footer()).html(totalJumlah);
          $(api.column(3).footer()).html('Rp ' + formatIDR(totalDiskon));
          $(api.column(4).footer()).html('Rp ' + formatIDR(totalPPN));
          $(api.column(5).footer()).html('Rp ' + formatIDR(totalBeli));

          const tfoot = $(api.table().footer());
          tfoot.find('tr:eq(1) th:last').html('Rp ' + formatIDR(avgBeli));

        } else {
          const totalPembelian = colSum(2);
          const totalBarang    = colSum(3);
          const totalValid     = colSum(4);
          const totalBeli      = colSum(5);
          const avgBeli        = visibleRows > 0 ? Math.round(totalBeli / visibleRows) : 0;

          // Update footer row TOTAL
          $(api.column(2).footer()).html(totalPembelian);
          $(api.column(3).footer()).html(totalBarang);
          $(api.column(4).footer()).html(totalValid);
          $(api.column(5).footer()).html('Rp ' + formatIDR(totalBeli));

          // Update footer row Rata-rata
          const tfoot = $(api.table().footer());
          tfoot.find('tr:eq(1) th:last').html('Rp ' + formatIDR(avgBeli));
        }
      }
    });
  });
</script>
@endpush

