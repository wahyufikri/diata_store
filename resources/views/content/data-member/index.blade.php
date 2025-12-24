@extends('layouts.app')

@section('title', 'Data Member')

@section('content')
    <h1>Member</h1>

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
            <div class="card-title">Data Member</div>

            <div class="card-tools">
                <a href="{{ route('data-member.create') }}"
                   class="btn btn-primary btn-sm me-2">
                    <i class="fas fa-plus"></i> Tambah Member
                </a>

                <a href="{{ route('data-member.export') }}"
                   class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="member-table" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Member</th>
                            <th>Nama Lengkap</th>
                            <th>No Telp</th>
                            <th>Jenis Kelamin</th>
                            <th>Poin</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($member as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->kode_member }}</td>
                                <td>{{ $row->nama_lengkap }}</td>
                                <td>{{ $row->no_telp }}</td>
                                <td>{{ $row->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                <td>{{ $row->poin ?? 0 }}</td>
                                <td>{{ $row->tanggal_daftar }}</td>
                                <td>
                                    <a href="{{ route('data-member.edit', $row->id_member) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="fa fa-pencil-alt"></i>
                                    </a>

                                    <form action="{{ route('data-member.destroy', $row->id_member) }}"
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
    $('#member-table').DataTable({
        pageLength: 10,
        lengthChange: true,
        searching: true,
        ordering: true,
        info: true,
        autoWidth: false,
        responsive: true,

        columnDefs: [
            { orderable: false, targets: [7] } // kolom Aksi tidak bisa di-sort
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

    // // Konfirmasi hapus
    // $('.form-delete-member').on('submit', function () {
    //     return confirm('Yakin ingin menghapus data member ini?');
    // });
});
</script>
@endpush

