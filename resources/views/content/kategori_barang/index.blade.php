@extends('layouts.app')

@section('title', 'Data Kategori Barang')
@section('kategori_barang', 'active')

@section('content')
    <h1>Kategori Barang</h1>

    {{-- ALERT SUCCESS --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if (session('error'))
        <div class="alert alert-error alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title">Data kategori barang</div>
            <div class="card-tools">
                <a href="{{ route('kategori-barang.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Kategori Barang
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="table-kategori-barang">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Kategori Barang</th>
                            <th>Nama Kategori Barang</th>
                            <th>Tanggal Dibuat</th>
                            <th>Tanggal Diperbarui</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                </table>
            </div>
        </div>
    </div>
@endsection
@push('custom-js')
    <script>
        setTimeout(() => {
            document.querySelector('.alert').classList.remove('show');
            document.querySelector('.alert').classList.add('fade');
        }, 3000); // 3 seconds
    </script>
    <script>
        $('#table-kategori-barang').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('kategori-barang.index') }}',

            searching: true, // matikan search
            ordering: false, // matikan sorting
            lengthChange: true, // matikan dropdown "show 10/25/50"
            paging: true, // ini tetap bisa ON/OFF sesuai kebutuhan

            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'kode_kategori_barang',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'nama_kategori_barang',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'created_at',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'updated_at',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'action',
                    searchable: false,
                    orderable: false
                },
            ]
        });
    </script>
@endpush
