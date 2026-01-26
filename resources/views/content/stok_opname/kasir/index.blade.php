@extends('layouts.app')

@section('title', 'Stok Opname')

@section('content')
<h1>Stok Opname</h1>

<div class="card">
    <div class="card-header">
        <div class="card-title">Cari Barang</div>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('stok_opname.kasir.index') }}" class="row g-2 align-items-end">
            <div class="col-md-10">
                <label class="form-label">Cari Barang</label>
                <select id="barangSelect" name="barang" class="form-select" style="width:100%">
                    @if(!empty($barangTerpilih))
                        <option value="{{ $barangTerpilih->id_barang }}" selected>
                            {{ $barangTerpilih->nama_barang }} ({{ $barangTerpilih->kode_barang }})
                        </option>
                    @endif
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-danger w-100">
                    <i class="fa fa-search"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        <div class="card-title">Daftar Barang</div>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered" id="table-stokopname-kasir">
                <thead>
                    <tr>
                        <th>Stok Opname</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Harga Modal (Rp.)</th>
                        <th>Harga Jual (Rp.)</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('custom-js')
<script>
    // auto-hide alert
    setTimeout(() => {
        const el = document.querySelector('.alert');
        if(el){
            el.classList.remove('show');
            el.classList.add('fade');
        }
    }, 3000);
</script>

<script>
$(document).ready(function() {

    // SELECT2 cari barang
    $('#barangSelect').select2({
        placeholder: 'Ketik nama/kode barang...',
        allowClear: true,
        ajax: {
            url: "{{ route('select2.barang') }}",
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { q: params.term };
            },
            processResults: function (data) {
                return { results: data };
            },
            cache: true
        }
    });

    // DATATABLE
    const table = $('#table-stokopname-kasir').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('stok_opname.kasir.datatable') }}",
            data: function(d){
                d.barang = $('#barangSelect').val(); // <-- ambil id_barang terpilih
            }
        },
        columns: [
            { data: 'stok_opname', name: 'stok_opname', orderable: false, searchable: false },
            { data: 'kode_barang', name: 'kode_barang', orderable: false, searchable: true },
            { data: 'nama_barang', name: 'nama_barang', orderable: false, searchable: true },
            { data: 'harga_beli', name: 'harga_beli', orderable: false, searchable: false },
            { data: 'harga_jual', name: 'harga_jual', orderable: false, searchable: false },
        ]
    });

    // Saat klik tombol Cari -> reload tabel (tanpa reload page)
    $('form').on('submit', function(e){
        e.preventDefault();
        table.ajax.reload();
    });

    // Optional: kalau pilih barang langsung reload juga
    $('#barangSelect').on('change', function(){
        table.ajax.reload();
    });
});
</script>
@endpush
