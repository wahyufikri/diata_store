@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
    <h1>Barang</h1>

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
            <div class="card-title">Data barang</div>
            <div class="card-tools d-flex gap-2">

                {{-- FILTER KATEGORI --}}
                <select name="id_kategori_barang" id="id_kategori_barang" class="form-control"
                    data-placeholder="Filter by kategori barang">
                </select>

                {{-- TOMBOL EXPORT --}}
                <button id="btn-export-excel" class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>

                {{-- TOMBOL TAMBAH --}}
                <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Barang
                </a>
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
                            <th>Harga Jual</th>
                            <th>Harga grosir</th>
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
