@extends('layouts.app')

@section('title', 'Data Pembelian')

@section('content')
    <h1>Pembelian</h1>

    {{-- ALERT SUCCESS --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title">Data Pembelian</div>
            {{-- <div class="card-tools">
                <a href="{{ route('pembelian.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Pembelian
                </a>
            </div> --}}
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="table-pembelian">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Nota</th>
                            <th>Tanggal</th>
                            <th>Supplier</th>
                            <th>Kasir</th>
                            <th>Diskon (%)</th>
                            <th>PPN (%)</th>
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
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
            }
        }, 3000);
    </script>

    <script>
        $('#table-pembelian').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('pembelian.index') }}',

            searching: true,
            ordering: false,
            lengthChange: true,
            paging: true,

            columns: [
                { data: 'DT_RowIndex', searchable: false, orderable: false },
                { data: 'no_nota', searchable: true, orderable: false },
                { data: 'tanggal', searchable: false, orderable: false },
                { data: 'supplier', searchable: false, orderable: false },
                { data: 'user', searchable: false, orderable: false },
                { data: 'diskon', searchable: false, orderable: false },
                { data: 'ppn', searchable: false, orderable: false },
                { data: 'action', searchable: false, orderable: false },
            ]
        });
    </script>
@endpush
