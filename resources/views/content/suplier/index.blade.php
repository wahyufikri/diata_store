@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')
    <h1>Supplier</h1>

    {{-- ALERT SUCCESS --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title">Data Supplier</div>

            <div class="card-tools">
                <a href="{{ route('supplier.create') }}"
                   class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Supplier
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="supplier-table" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Supplier</th>
                            <th>Nama Sales</th>
                            <th>No Telp Sales</th>
                            <th>Alamat</th>
                            <th>No Telp Supplier</th>
                            <th>No Izin PT</th>
                            <th>NPWP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($suplier as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->nama_supplier }}</td>
                                <td>{{ $row->nama_sales }}</td>
                                <td>{{ $row->notelp_sales }}</td>
                                <td>{{ $row->alamat }}</td>
                                <td>{{ $row->notelp_supplier }}</td>
                                <td>{{ $row->noizin_pt }}</td>
                                <td>{{ $row->npwp }}</td>
                                <td>
                                    <a href="{{ route('supplier.edit', $row->id_supplier) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="fa fa-pen"></i>
                                    </a>

                                    <form action="{{ route('supplier.destroy', $row->id_supplier) }}"
                                          method="POST"
                                          class="d-inline form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
@endsection
@push('scripts')


<script>
$(document).ready(function () {
    $('#supplier-table').DataTable({
        pageLength: 10,
        lengthChange: true,
        searching: true,
        ordering: true,
        info: true,
        autoWidth: false,
        responsive: true,

        columnDefs: [
            { orderable: false, targets: [8] } // kolom Aksi (index 8) tidak bisa di-sort
        ],

        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Data tidak tersedia",
            zeroRecords: "Data tidak ditemukan",
            paginate: {
                first: "Awal",
                last: "Akhir",
                next: "›",
                previous: "‹"
            }
        }
    });

    // // konfirmasi hapus
    // $('#supplier-table').on('submit', 'form', function () {
    //     return confirm('Yakin ingin menghapus supplier ini?');
    // });
});
</script>
@endpush
