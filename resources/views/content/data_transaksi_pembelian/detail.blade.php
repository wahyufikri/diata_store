@extends('layouts.app')

@section('title', 'Detail Pembelian')

@section('content')
    <h1>Detail Pembelian</h1>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title">Data Detail Pembelian</div>
            <a href="{{ route('pembelian.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="table-detail-pembelian">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Nota</th>
                            <th>Nama Barang</th>
                            <th>Qty</th>
                            <th>Harga Beli</th>
                            <th>Diskon (%)</th>
                            <th>Sub Total</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('custom-js')
<script>
    $('#table-detail-pembelian').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('pembelian.detail', $id) }}',

        searching: false,
        ordering: false,
        lengthChange: true,
        paging: true,

        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'no_nota', orderable: false },
            { data: 'nama_barang', orderable: false },
            { data: 'qty', orderable: false },
            { data: 'harga_beli', orderable: false },
            { data: 'diskon', orderable: false },
            { data: 'sub_total', orderable: false },
        ]
    });
</script>
@endpush
