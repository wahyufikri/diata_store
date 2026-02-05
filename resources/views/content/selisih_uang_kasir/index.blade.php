@extends('layouts.app')

@section('title', 'Selisih Uang Kasir')

@section('content')
<h1>Selisih Uang Kasir</h1>

{{-- FILTER --}}
<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">Filter Data</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label for="filter_kasir" class="form-label">Kasir</label>
                <select class="form-select" id="filter_kasir" name="filter_kasir">
                    <option value="">Semua Kasir</option>
                    @foreach($kasirList as $kasir)
                    <option value="{{ $kasir->id }}">{{ $kasir->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="tanggal_dari" class="form-label">Tanggal Dari</label>
                <input type="date" class="form-control" id="tanggal_dari" name="tanggal_dari">
            </div>

            <div class="col-md-3">
                <label for="tanggal_sampai" class="form-label">Tanggal Sampai</label>
                <input type="date" class="form-control" id="tanggal_sampai" name="tanggal_sampai">
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button type="button" class="btn btn-primary me-2" id="btn-filter">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <button type="button" class="btn btn-secondary" id="btn-reset">
                    <i class="fas fa-undo"></i> Reset
                </button>
            </div>
        </div>
    </div>
</div>

{{-- TABEL SELISIH UANG KASIR --}}
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Data Selisih Uang Kasir</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="table-selisih-uang">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Uang Laci</th>
                        <th>Uang Selisih</th>
                        <th>Kasir Setelah</th>
                        <th>Tanggal</th>
                        <th>Selisih Stok Opname</th>
                        <th>Selisih Total</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#table-selisih-uang').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('selisih_uang_kasir.index') }}",
            type: 'GET',
            data: function(d) {
                d.ajax = 1;
                d.id_kasir = $('#filter_kasir').val();
                d.tanggal_dari = $('#tanggal_dari').val();
                d.tanggal_sampai = $('#tanggal_sampai').val();
            },
            error: function(xhr, error, code) {
                console.log('DataTables Ajax error:', xhr);
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    alert('Error: ' + xhr.responseJSON.error);
                } else {
                    alert('Terjadi kesalahan saat memuat data.');
                }
            }
        },
        columns: [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            {
                data: 'tanggal',
                name: 'tanggal',
                orderable: true,
                searchable: true
            },
            {
                data: 'nama_kasir',
                name: 'user.name',
                orderable: true,
                searchable: true
            },
            {
                data: 'uang_laci',
                name: 'uang_laci',
                orderable: true,
                searchable: false,
                className: 'text-end'
            },
            {
                data: 'uang_selisih',
                name: 'selisih',
                orderable: true,
                searchable: false,
                className: 'text-end'
            },
            {
                data: 'kasir_setelah',
                name: 'kasir_setelah',
                orderable: false,
                searchable: false,
                className: 'text-center'
            },
            {
                data: 'tanggal_serah_terima',
                name: 'tanggal_serah_terima',
                orderable: false,
                searchable: false,
                className: 'text-center'
            },
            {
                data: 'selisih_stok_opname',
                name: 'selisih_stok_opname',
                orderable: false,
                searchable: false,
                className: 'text-end'
            },
            {
                data: 'selisih_total',
                name: 'selisih_total',
                orderable: true,
                searchable: false,
                className: 'text-end'
            },
            {
                data: 'keterangan',
                name: 'keterangan',
                orderable: false,
                searchable: false
            }
        ],
        order: [[1, 'desc']], // Sort by tanggal descending
        language: {
            processing: "Memproses...",
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            loadingRecords: "Memuat...",
            zeroRecords: "Tidak ada data yang ditemukan",
            emptyTable: "Belum ada data selisih",
            paginate: {
                first: "Pertama",
                previous: "Sebelumnya",
                next: "Selanjutnya",
                last: "Terakhir"
            }
        }
    });

    // Filter button
    $('#btn-filter').on('click', function() {
        table.ajax.reload();
    });

    // Reset button
    $('#btn-reset').on('click', function() {
        $('#filter_kasir').val('');
        $('#tanggal_dari').val('');
        $('#tanggal_sampai').val('');
        table.ajax.reload();
    });

    // Auto filter saat enter di field tanggal
    $('#tanggal_dari, #tanggal_sampai').on('change', function() {
        table.ajax.reload();
    });
});
</script>
@endpush
