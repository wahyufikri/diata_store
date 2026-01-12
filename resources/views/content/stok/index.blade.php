@extends('layouts.app')

@section('title', 'Data Stok Barang')

@section('content')
    <h1>Stok Barang</h1>
    {{-- TABLE --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title">Data stok barang</div>
            <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
        <i class="fa fa-plus"></i> Input Barang Masuk
    </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="stok-barang">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Jumlah Stok</th>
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
        $(document).ready(function() {
            $('#stok-barang').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('stok.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nama_barang',
                        name: 'nama_barang',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'jumlah_stok',
                        name: 'jumlah_stok',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });
        });
    </script>
@endpush
