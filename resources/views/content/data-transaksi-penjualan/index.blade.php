@extends('layouts.app')

@section('title', 'Data Transaksi Penjualan')

@section('content')

<h1>Data Transaksi Penjualan</h1>

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <h4>Transaksi Penjualan <b>Bulan Ini</b></h4>
        </div>
        <div>
            <a href="{{ route('penjualan.create')}}">
                <button class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i>
                    Tambah Penjualan
                </button>
            </a>

        </div>
    </div>

    <div class="card-body">

        {{-- FILTER TANGGAL --}}
        <form action="{{ route('data-penjualan.index') }}" method="GET" class="mb-4">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Dari</label>
                    <input type="date" id="dari" name="dari" class="form-control"
                        value="{{ request('dari') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Sampai</label>
                    <input type="date" id="sampai" name="sampai" class="form-control"
                        value="{{ request('sampai') }}">
                </div>

                <div class="col-md-3 mt-3 mt-md-0">
                    <button class="btn btn-danger mt-4">
                        <i class="fa fa-search"></i> Cari
                    </button>
                    <a href="{{ route('data-penjualan.index') }}" class="btn btn-secondary mt-4">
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
                        <th>Kasir</th>
                        <th>Member</th>
                        <th>Metode</th>
                        <th>Total Belanja</th>
                        <th style="width: 12%">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->no_nota }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>{{ $item->member->nama_lengkap ?? '-' }}</td>
                            <td>{{ $item->ktgPembayaran->nama_pembayaran ?? '-' }}</td>
                            <td>Rp {{ number_format($item->total_belanja, 0, ',', '.') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('data-penjualan.show', $item->id_penjualan) }}"
                                        class="btn btn-info btn-sm"
                                        title="Detail Transaksi">
                                        <i class="fa fa-eye"></i>
                                    </a>


                                   <a href="#" class="btn btn-secondary btn-sm" title="Cetak Struk">
                                        <i class="fa fa-print"></i>
                                    </a>


                                    <a href="{{ route('data-penjualan.edit', $item) }}" class="btn btn-warning btn-sm">
                                        <i class="fa fa-pencil-alt"></i>
                                    </a>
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
                targets: [3, 4, 5, 7],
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

    $(document).ready(function () {

        if ($('#dari').val()) {
            $('#sampai').attr('min', $('#dari').val());
        }
        if ($('#sampai').val()) {
            $('#dari').attr('max', $('#sampai').val());
        }

        $('#dari').on('change', function() {
            let dari = $(this).val();
            $('#sampai').attr('min', dari);

            if ($('#sampai').val() && $('#sampai').val() < dari) {
                $('#sampai').val(dari);
            }
        });

        $('#sampai').on('change', function() {
            let sampai = $(this).val();
            $('#dari').attr('max', sampai);

            if ($('#dari').val() && $('#dari').val() > sampai) {
                $('#dari').val(sampai);
            }
        });

    });
});
</script>

@endpush
