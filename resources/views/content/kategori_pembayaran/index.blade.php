@extends('layouts.app')

@section('title', 'Data Kategori Pembayaran')

@section('content')
    <h1>Kategori Pembayaran</h1>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title">Data kategori pembayaran</div>
            <div class="card-tools">
                <a href="{{ route('ktg-pembayaran.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Kategori Pembayaran
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="table-ktg-pembayaran">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Data di-load via DataTable --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('custom-js')
    {{-- Auto close alert --}}
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
            }
        }, 3000);
    </script>

    {{-- DataTable --}}
    <script>
        $('#table-ktg-pembayaran').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('ktg-pembayaran.index') }}',

            searching: true,
            ordering: false,
            lengthChange: true,
            paging: true,

            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'nama_pembayaran',
                    searchable: true,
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
