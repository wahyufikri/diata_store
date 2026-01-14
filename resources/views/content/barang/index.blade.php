@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
    <h1>Barang</h1>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header">
            <div class="container-fluid px-0">

                {{-- ROW 1 : JUDUL --}}
                <div class="row">
                    <div class="col-12">
                        <h5 class="card-title mb-2">Data Barang</h5>
                    </div>
                </div>

                {{-- ROW 2 : TOOLBAR --}}
                @if (hasRole(['admin','kasir']))
                <div class="row g-2 align-items-center">

                    {{-- KIRI: IMPORT --}}
                    <div class="col-12 col-lg-5">
                        <form action="{{ route('barang.import') }}" method="post" enctype="multipart/form-data"
                            class="d-flex gap-2">
                            @csrf
                            <div class="input-group input-group-sm">
                                <input type="file" name="file" class="form-control">
                                <button class="btn btn-primary" type="submit">Import Data Barang</button>
                            </div>
                        </form>
                    </div>

                    {{-- KANAN: FILTER + EXPORT + TAMBAH --}}
                    <div class="col-12 col-lg-7">
                        <div class="d-flex justify-content-lg-end align-items-center flex-wrap gap-1">
                            {{-- FILTER (bikin lebarnya enak) --}}
                            <div style="min-width:220px">
                                <select name="id_kategori_barang" id="id_kategori_barang" class="form-control"
                                    data-placeholder="Filter kategori barang">
                                </select>
                            </div>

                            {{-- TOMBOL EXPORT (nempel ke filter) --}}
                            <button id="btn-export-excel" class="btn btn-success btn-sm">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </button>

                            {{-- TOMBOL TAMBAH (nempel juga) --}}
                            <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Tambah Barang
                            </a>
                        </div>
                    </div>

                </div>
                @endif

            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="table-barang">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori Barang</th>
                            <th>Modal</th>
                            <th>Harga Jual</th>
                            <th>Harga grosir</th>
                            <th>HPP</th>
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
        function confirmDelete(button) {
            const form = button.closest('form');

            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "yakin menghapus data ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#dc3545',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
    <script>
        $(document).ready(function() {
            // DataTable
            const table = $('#table-barang').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('barang.index') }}",
                    data: function(d) {
                        d.id_kategori_barang = $('#id_kategori_barang').val(); // KIRIM FILTER
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'kode_barang',
                        name: 'kode_barang',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'nama_barang',
                        name: 'nama_barang',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'kategori_barang',
                        name: 'kategori_barang',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'harga_beli',
                        name: 'harga_beli',
                        orderable: true,
                        searchable: false
                    },
                    {
                        data: 'harga_jual',
                        name: 'harga_jual',
                        orderable: true,
                        searchable: false
                    },
                    {
                        data: 'harga_grosir',
                        name: 'harga_grosir',
                        orderable: true,
                        searchable: false
                    },
                    {
                        data: 'hpp',
                        name: 'hpp',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });

            // Saat tabel selesai redraw → cek apakah ada data
            table.on('draw', function() {
                const info = table.page.info(); // untuk serverSide, ini pegang recordsDisplay
                const hasData = info.recordsDisplay > 0;

                $('#btn-export-excel').prop('disabled', !hasData);
            });

            // Select2 kategori barang
            $('#id_kategori_barang').select2({
                theme: 'bootstrap-5',
                placeholder: $('#id_kategori_barang').data('placeholder'),
                allowClear: true,
                width: '200px',
                ajax: {
                    url: '{{ route('barang.kategori-barang') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {

                        // Tambahkan opsi "Tanpa Kategori (NULL)"
                        data.unshift({
                            id: 'NULL',
                            text: 'Tanpa Kategori'
                        });

                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });


            // kalau kategori berubah → reload tabel
            $('#id_kategori_barang').on('change', function() {
                table.ajax.reload();
            });

            // tombol export excel
            $('#btn-export-excel').on('click', function() {
                const info = table.page.info();
                const hasData = info.recordsDisplay > 0;

                if (!hasData) {
                    alert('Data barang untuk kategori ini tidak ditemukan. Export dibatalkan.');
                    return; // JANGAN export
                }

                let kategori = $('#id_kategori_barang').val() ?? '';
                let url = "{{ route('barang.export-excel') }}" + "?id_kategori_barang=" + kategori;

                window.location.href = url; // hanya jalan kalau ada data
            });
        });
    </script>
@endpush
