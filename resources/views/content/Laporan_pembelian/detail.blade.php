@extends('layouts.app')

@section('title', 'Detail Laporan Pembelian')

@section('content')
<div class="container">
  <div class="page-inner">

    <div class="page-header d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold mb-1">{{ $judul }}</h3>
        <a href="{{ url()->previous() }}">← Kembali</a>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table id="tableDetail" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th style="width:60px;">No</th>
                <th style="width:70px;">Cek</th>
                <th>Nota</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kasir</th>
                <th class="text-end">Harga Beli</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Diskon</th>
                <th class="text-end">Sub Total</th>
              </tr>
            </thead>

            <tbody>
              @php
                $sumQty = 0;
                $sumSub = 0;
              @endphp

              @forelse($data as $i => $row)
                @php
                  $sumQty += (int)$row->qty;
                  $sumSub += (float)$row->sub_total;
                @endphp
                <tr>
                  <td>{{ $i+1 }}</td>
                  <td class="text-center">
                    <input type="checkbox"
                      class="form-check-input cek-validasi"
                      data-id="{{ $row->id_dtl_pembelian }}"
                      {{ (int)$row->is_valid === 1 ? 'checked' : '' }}>
                  </td>
                  <td>{{ $row->no_nota }}</td>
                  <td class="text-primary">{{ $row->kode_barang }}</td>
                  <td>{{ $row->nama_barang }}</td>
                  <td>{{ $row->kasir ?? '-' }}</td>
                  <td class="text-end">{{ number_format($row->harga_beli, 0, ',', '.') }}</td>
                  <td class="text-end">{{ $row->qty }}</td>
                  <td class="text-end">{{ number_format($row->diskon ?? 0, 0, ',', '.') }}</td>
                  <td class="text-end">{{ number_format($row->sub_total, 0, ',', '.') }}</td>
                </tr>
              @empty
                <tr><td colspan="10" class="text-center">Data tidak ada.</td></tr>
              @endforelse
            </tbody>

            <tfoot>
              <tr>
                <th colspan="7" class="text-end">Total</th>
                <th class="text-end">{{ $sumQty }}</th>
                <th class="text-end">0</th>
                <th class="text-end">{{ number_format($sumSub, 0, ',', '.') }}</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
  $(document).ready(function () {
    $('#tableDetail').DataTable({
      pageLength: 10,
      ordering: true,
      searching: true,
      lengthChange: true,
      info: true,
    });

    $(document).on('change', '.cek-validasi', function () {
      const id = $(this).data('id');
      const is_valid = $(this).is(':checked') ? 1 : 0;

      $.ajax({
        url: "{{ route('laporan.pembelian.validasi') }}",
        type: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          id_dtl_pembelian: id,
          is_valid: is_valid
        },
        success: function () {
          // optional: toast sukses
        },
        error: function () {
          alert('Gagal menyimpan validasi.');
        }
      });
    });
  });
</script>
@endpush
