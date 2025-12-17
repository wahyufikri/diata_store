@extends('layouts.app')

@section('title', 'Data Satuan Barang')

@section('content')
    <h1>Satuan Barang</h1>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title">Data satuan barang</div>
            <div class="card-tools">
                <a href="{{ route('satuan.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Satuan Barang
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="table-satuan-barang">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Satuan Barang</th>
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
        $('#table-satuan-barang').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('satuan.index') }}',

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
                    data: 'nama_satuan',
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
