@extends('layouts.app')

@section('title', 'Data Kritik & Saran')

@section('content')

<h1>Data Kritik & Saran</h1>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="card-title fw-bold">
            Kritik & Saran
        </div>

        <div class="card-tools">
            <a href="{{ route('kritik-saran.create') }}"
            class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Kritik & Saran
            </a>
        </div>

    </div>

    <div class="card-body">

        <form action="{{ route('kritik-saran.index') }}" method="GET" class="mb-4">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label class="form-label">User</label>
                    <select name="created_by" class="form-control select-user">
                        <option value="">-- Semua User --</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}"
                                {{ request('created_by') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="dari" id="dari"
                        class="form-control"
                        value="{{ request('dari') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="sampai" id="sampai"
                        class="form-control"
                        value="{{ request('sampai') }}">
                </div>

                <div class="col-md-3">
                    <button class="btn btn-danger mt-4">
                        <i class="fa fa-search"></i> Filter
                    </button>
                    <a href="{{ route('kritik-saran.index') }}" class="btn btn-secondary mt-4">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table id="add-row" class="display table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kritik</th>
                        <th>Saran</th>
                        <th>User</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($kritikSarans as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->kritik ?? '-' }}</td>
                            <td>{{ $item->saran ?? '-' }}</td>
                            <td>{{ optional($item->user)->name ?? '-' }}</td>
                            <td>{{ $item->created_at->format('d-m-Y') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                <a href="{{ route('kritik-saran.edit', $item) }}"
                                class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>


                                    <form action="{{ route('kritik-saran.destroy', $item) }}"
                                        method="POST"
                                        class="form-delete">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button" class="btn btn-danger btn-sm btn-delete">
                                            <i class="fas fa-trash"></i>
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

    $('.select-user').select2({
        placeholder: '-- Semua User --',
        allowClear: true,
        width: '100%'
    });

    if ($('#dari').val()) {
        $('#sampai').attr('min', $('#dari').val());
    }

    if ($('#sampai').val()) {
        $('#dari').attr('max', $('#sampai').val());
    }

    $('#dari').on('change', function () {
        let dari = $(this).val();
        $('#sampai').attr('min', dari);

        if ($('#sampai').val() && $('#sampai').val() < dari) {
            $('#sampai').val(dari);
        }
    });

    $('#sampai').on('change', function () {
        let sampai = $(this).val();
        $('#dari').attr('max', sampai);

        if ($('#dari').val() && $('#dari').val() > sampai) {
            $('#dari').val(sampai);
        }
    });

     $('.btn-delete').on('click', function () {
        let form = $(this).closest('form');

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data kritik & saran akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

    // DATATABLE
    $('#add-row').DataTable({
        pageLength: 10,
        order: [[4, 'desc']],
        columnDefs: [
            {
                targets: [1, 2, 5],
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
