@extends('layouts.app')

@section('title', 'Pengelolaan Modal')

@section('content')
<div class="container-fluid">
    <h1>Pengelolaan Modal</h1>

    {{-- Alert Success (Hidden, will be shown via SweetAlert) --}}
    @if(session('success'))
        <div class="d-none" id="success-message">{{ session('success') }}</div>
    @endif

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title">Data Modal</div>
            <div class="card-tools d-flex gap-2">

                {{-- FILTER KASIR/USER --}}
                {{-- <select name="id_user" id="id_user" class="form-control"
                    data-placeholder="Filter by Kasir">
                </select> --}}

                {{-- TOMBOL EXPORT --}}
                {{-- <button id="btn-export-excel" class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button> --}}

                {{-- TOMBOL TAMBAH --}}
                <a href="{{ route('pengelolaan_modal.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Data
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="table-pengelolaan-modal">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Modal</th>
                            <th>Kasir</th>
                            <th>Jumlah Modal</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
    <script>
        var SweetAlert2Demo = (function () {
            var initDemos = function () {

                // SHOW SUCCESS ALERT IF EXISTS
                var successMessage = $('#success-message').text();
                if (successMessage) {
                    swal({
                        title: "Berhasil!",
                        text: successMessage,
                        icon: "success",
                        buttons: {
                            confirm: {
                                className: "btn btn-success",
                            },
                        },
                    });
                }

                // DELETE CONFIRMATION (delegated event for DataTables)
                $(document).on('click', '.btn-delete', function (e) {
                    e.preventDefault();
                    var form = $(this).closest('form');

                    swal({
                        title: "Apakah Anda yakin?",
                        text: "Data modal akan dihapus permanen!",
                        icon: "warning",
                        buttons: {
                            cancel: {
                                visible: true,
                                text: "Batal",
                                className: "btn btn-secondary",
                            },
                            confirm: {
                                text: "Ya, Hapus!",
                                className: "btn btn-danger",
                            },
                        },
                        dangerMode: true,
                    }).then((willDelete) => {
                        if (willDelete) {
                            form.submit();
                        }
                    });
                });
            };

            return {
                init: function () {
                    initDemos();
                },
            };
        })();

        jQuery(document).ready(function () {
            SweetAlert2Demo.init();

            // DataTable
            const table = $('#table-pengelolaan-modal').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('pengelolaan_modal.index') }}",
                    data: function(d) {
                        d.id_user = $('#id_user').val(); // KIRIM FILTER
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'kode_modal',
                        name: 'kode_modal',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'kasir',
                        name: 'user.name',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'jumlah_modal',
                        name: 'jumlah_modal',
                        orderable: true,
                        searchable: false
                    },
                    {
                        data: 'tanggal',
                        name: 'tanggal',
                        orderable: true,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
                order: [[1, 'desc']] // Sort by kode_modal descending
            });

            // Saat tabel selesai redraw → cek apakah ada data
            table.on('draw', function() {
                const info = table.page.info();
                const hasData = info.recordsDisplay > 0;

                $('#btn-export-excel').prop('disabled', !hasData);
            });

            // Select2 untuk filter kasir
            $('#id_user').select2({
                theme: 'bootstrap-5',
                placeholder: $('#id_user').data('placeholder'),
                allowClear: true,
                width: '200px',
                ajax: {
                    url: '{{ route('pengelolaan_modal.get-user-list') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        // Tambahkan opsi "Tanpa Kasir (NULL)"
                        data.unshift({
                            id: 'NULL',
                            text: 'Tanpa Kasir'
                        });

                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });

            // Kalau filter kasir berubah → reload tabel
            $('#id_user').on('change', function() {
                table.ajax.reload();
            });

            // Tombol export excel
            $('#btn-export-excel').on('click', function() {
                const info = table.page.info();
                const hasData = info.recordsDisplay > 0;

                if (!hasData) {
                    swal({
                        title: "Tidak Ada Data",
                        text: "Data modal untuk kasir ini tidak ditemukan. Export dibatalkan.",
                        icon: "warning",
                        buttons: {
                            confirm: {
                                className: "btn btn-warning",
                            },
                        },
                    });
                    return; // JANGAN export
                }

                let userId = $('#id_user').val() ?? '';

                window.location.href = url; // hanya jalan kalau ada data
            });
        });
        </script>
@endpush

{{-- // let url = "{{ route('pengelolaan_modal.export-excel') }}" + "?id_user=" + userId; --}}
