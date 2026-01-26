@extends('layouts.app')

@section('title', 'Stok Opname')

@section('content')
<h1>Stok Opname</h1>

<div class="card">
    <div class="card-header">
        <div class="card-title">Stok Opname ( <b>Bulan ini</b> )</div>
    </div>

    <div class="card-body">
        <form id="filterForm" method="GET" action="{{ route('stok_opname.admin.index') }}" class="row align-items-end mb-4">
            <div class="col-md-3">
                <label class="form-label">Dari</label>
                <input id="fromDate" type="date" name="from" value="{{ $from }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Sampai</label>
                <input id="toDate" type="date" name="to" value="{{ $to }}" class="form-control">
            </div>
            <div class="col-md-3">
                <button class="btn btn-danger mt-4">
                    <i class="fa fa-search"></i> Cari
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered" id="table-stokopname-admin">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>User</th>
                        <th>Selisih</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-center">Total</th>
                        <th class="text-start">
                            <span id="totalSelisihFoot" class="fw-bold">Rp 0</span>
                        </th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

@push('custom-js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const from = document.getElementById('fromDate');
    const to = document.getElementById('toDate');

    function syncMinTo() {
        if (!from.value) return;
        to.min = from.value;
        if (to.value && to.value < from.value) to.value = from.value;
    }
    from.addEventListener('change', syncMinTo);
    to.addEventListener('change', function () {
        if (from.value && to.value && to.value < from.value) to.value = from.value;
    });
    syncMinTo();
});
</script>

<script>
function formatRupiah(n) {
    const num = Number(n) || 0;
    const abs = Math.abs(num);
    const formatted = abs.toLocaleString('id-ID');
    return (num < 0 ? '-Rp ' : 'Rp ') + formatted;
}

function applyColor(el, n) {
    el.classList.remove('text-danger', 'text-success');
    if ((Number(n) || 0) < 0) el.classList.add('text-danger');
    else el.classList.add('text-success');
}

$(document).ready(function() {
    const table = $('#table-stokopname-admin').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('stok_opname.admin.datatable') }}",
            data: function(d){
                d.from = $('input[name="from"]').val();
                d.to   = $('input[name="to"]').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'tanggal', name: 'tanggal' },
            { data: 'user', name: 'user', orderable:false },
            { data: 'selisih', name: 'selisih', orderable:false, searchable:false },
            { data: 'aksi', name: 'aksi', orderable:false, searchable:false }
        ],
    });

    table.on('xhr.dt', function (e, settings, json) {
        const rawTotal = json?.total_selisih_raw ?? 0; // angka asli
        const el = document.getElementById('totalSelisihFoot');

        el.textContent = formatRupiah(rawTotal);
        applyColor(el, rawTotal);
    });

    $('form').on('submit', function(e){
        e.preventDefault();
        table.ajax.reload();
    });
});
</script>
@endpush
