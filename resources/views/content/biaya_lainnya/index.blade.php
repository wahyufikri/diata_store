@extends('layouts.app')

@section('title', 'Data Biaya Lainnya')
@section('biaya_lainnya', 'active')

@section('content')
    <h1>Biaya Lainnya</h1>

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
            <div class="card-title">Data Biaya Lainnya</div>
            <div class="card-tools">
                <a href="{{ route('biaya-lainnya.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Biaya Lainnya
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="table-biaya-lainnya">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Jumlah</th>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmDelete(button) {
            const form = button.closest('form');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745', // hijau
                cancelButtonColor: '#dc3545', // merah
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                reverseButtons: false
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>

    <script>
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
            }
        }, 3000); // 3 seconds
    </script>

    <script>
        $('#table-biaya-lainnya').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('biaya-lainnya.index') }}',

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
                    data: 'tanggal',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'keterangan',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'jumlah',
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
