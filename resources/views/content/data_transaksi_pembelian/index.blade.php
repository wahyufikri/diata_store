@extends('layouts.app')

@section('title', 'Data Transaksi Pembelian')

@section('content')

<h1>Data Transaksi Pembelian</h1>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <div class="card-title">
            <h4>Transaksi Pembelian</h4>
        </div>
        <div>
            <a href="{{ route('pembelian.create') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-plus"></i> Tambah Pembelian
            </a>
        </div>
    </div>

    <div class="card-body">

        {{-- FILTER TANGGAL --}}
        <form action="{{ route('pembelian.index') }}" method="GET" class="mb-4">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Dari</label>
                    <input type="date" name="dari" class="form-control"
                        value="{{ request('dari') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Sampai</label>
                    <input type="date" name="sampai" class="form-control"
                        value="{{ request('sampai') }}">
                </div>

                <div class="col-md-3 mt-3 mt-md-0">
                    <button class="btn btn-danger mt-4">
                        <i class="fa fa-search"></i> Cari
                    </button>
                    <a href="{{ route('pembelian.index') }}" class="btn btn-secondary mt-4">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table id="add-row" class="display table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No Nota</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Kasir</th>
                        <th>Sudah Bayar</th>
                        <th>Belum Bayar</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->no_nota }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>{{ $item->cicilan->where('keterangan', 'DP')->sum('jumlah_bayar'), 0, ',', '.' }}</td>
                            <td>{{ $item->details->sum('sub_total') - $item->cicilan->sum('jumlah_bayar'), 0, ',', '.' }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('pembelian.detail', $item->id_pembelian) }}"
                                        class="btn btn-info btn-sm">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                    <a href="{{ route('pembayaran.detail', $item->id_pembelian) }}"
                                        class="btn btn-warning btn-sm">
                                        <i class="fa fa-credit-card"></i>
                                    </a>

                                    <form action="{{ route('pembelian.destroy', $item->id_pembelian) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
@push('script')
<script>
$(document).ready(function () {
    $('#add-row').DataTable({
        pageLength: 10,
        order: [[2, 'desc']],
        columnDefs: [
            {
                targets: [3, 4, 7],
                orderable: false
            }
        ],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            paginate: {
                previous: "Sebelumnya",
                next: "Berikutnya"
            }
        }
    });
});
</script>
@endpush
