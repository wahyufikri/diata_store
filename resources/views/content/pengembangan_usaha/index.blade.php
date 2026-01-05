@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')

    <h1>Catatan Pengembangan Usaha</h1>

    <div class="card">
        <div class="card-header">
            <div class="card-title">
                Catatan Pengembangan Usaha <b>Bulan Ini</b>
            </div>
            <a href="{{ route('pengembangan_usaha.create') }}" class="btn btn-primary">
                + Tambah Data
            </a>
        </div>

        <div class="card-body">

            {{-- FILTER TANGGAL --}}
            <form action="{{ route('pengembangan_usaha.index') }}" method="GET" class="mb-4">
                <div class="row align-items-end">
                    <div class="col-md-3">
                    <label class="form-label">Dari</label>
                    <input id="fromDate" type="date" name="from" value="{{ $from }}" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Sampai</label>
                    <input id="toDate" type="date" name="to" value="{{ $to }}" class="form-control">
                </div>

                    <div class="col-md-3 mt-3 mt-md-0">
                        <button type="submit" class="btn btn-danger mt-4">
                            <i class="fa fa-search"></i> Cari
                        </button>

                        <a href="{{ route('pengembangan_usaha.index') }}" class="btn btn-secondary mt-4">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            {{-- TABLE pakai DataTables ala Kaiadmin --}}
            <div class="table-responsive">
                <table id="add-row" class="display table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Jumlah</th>
                            <th style="width: 10%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item['tanggal'] }}</td>
                                <td>{{ $item['keterangan'] }}</td>
                                <td>Rp.{{ $item['jumlah'] }}</td>
                                <td>
                                    <a href="{{ route('pengembangan_usaha.edit', $item->id_ctt) }}"
                                       class="btn btn-warning btn-icon btn-icon-sm">
                                        <i class="fa fa-pen"></i>
                                    </a>

                                    <form action="{{ route('pengembangan_usaha.destroy', $item->id_ctt) }}"
                                          method="POST"
                                          style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                class="btn btn-danger btn-icon btn-icon-sm btn-delete">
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

@push('script')
<script>

    document.addEventListener('DOMContentLoaded', function () {
        const from = document.getElementById('fromDate');
        const to = document.getElementById('toDate');

        function syncMinTo() {
            if (!from.value) return;

            // to tidak boleh < from
            to.min = from.value;

            // kalau value to sudah terlanjur lebih kecil, paksa samain
            if (to.value && to.value < from.value) {
                to.value = from.value;
            }
        }

        from.addEventListener('change', syncMinTo);
        to.addEventListener('change', function () {
            if (from.value && to.value && to.value < from.value) {
                to.value = from.value;
            }
        });

        // set saat pertama kali load
        syncMinTo();
    });


    $(document).ready(function () {
        // INIT DATATABLES (mirip contoh Kaiadmin)
        $('#add-row').DataTable({
            pageLength: 10,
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

        // KONFIRMASI HAPUS PAKAI SWEETALERT
        $(document).on('click', '.btn-delete', function (e) {
            e.preventDefault();

            let form = $(this).closest('form');

            swal({
                title: "",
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
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
