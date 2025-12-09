@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')

    <h1>Tamu Sales</h1>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Data Tamu Sales Bulan Ini</div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Perusahaan</th>
                            <th>No HP</th>
                            <th>Tanggal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $item['nama_sales'] }}</td>
                                <td>{{ $item['perusahaan'] }}</td>
                                <td>{{ $item['no_hp'] }}</td>
                                <td>{{ $item['tanggal'] }}</td>
                                <td>
                                    <form action="{{ route('tamu_sales.destroy', $item['id_tamu_sales']) }}"
                                          method="POST"
                                          class="form-delete"
                                          style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-icon btn-icon-sm btn-delete">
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
    $(document).on('click', '.btn-delete', function (e) {
        e.preventDefault();

        let form = $(this).closest('form');

        swal({
            // title: "",
            text: "Apakah kamu yakin menghapus data ini?",
            buttons: {
                confirm: {
                    text: "Yes, delete it!",
                    visible: true,
                    className: "btn btn-success",
                    closeModal: true,
                },
                cancel: {
                    text: "Cancel",
                    visible: true,
                    className: "btn btn-danger",
                    closeModal: true,
                },
            },
        }).then(function (willDelete) {
            if (willDelete) {
                form.submit(); // kalau klik "Yes, delete it!"
            }
            // kalau Cancel, swal otomatis tertutup
        });
    });
</script>
@endpush
