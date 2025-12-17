@extends('layouts.app')

@section('title', 'Informasi Stok Rokok')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Stok Rokok</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        {{-- BUTTONS ADD --}}
                        <div class="mb-5">
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-primary" onclick="window.open('{{ route('info-rokok.print', ['periode' => request('periode')]) }}', '_blank')">
                                        <i class="fa fa-print"></i> Cetak Laporan
                                    </button>
                                    <a href="{{ route('info-rokok.excel', ['periode' => request('periode')]) }}" class="btn btn-success">
                                        <i class="fa fa-file-excel"></i> Export
                                    </a>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <form action="{{ route('info-rokok.index') }}" method="GET" class="form-inline">
                                        <div class="row align-items-end">
                                            <div class="col-md-3">
                                                <label for="periode" class="form-label">Pilih bulan</label>
                                                <input type="month"
                                                    class="form-control"
                                                    id="periode"
                                                    name="periode"
                                                    value="{{ $periode ?? '' }}">
                                            </div>
                                            <div class="col-md-3">
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fa fa-search"></i> Filter
                                                </button>
                                                <a href="{{ route('info-rokok.index') }}" class="btn btn-info">
                                                    <i class="fa fa-refresh"></i> Reset
                                                </a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        {{-- TABLE --}}
                        <table class="table table-bordered table-striped" id="tabel-rokok">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Stok Saat Ini</th>
                                    <th>Rata-rata Penjualan</th>
                                    <th>Stok Maksimal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dataRokok as $index => $rokok)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $rokok['kode_barang'] }}</td>
                                    <td>{{ $rokok['nama_barang'] }}</td>
                                    <td class="text-center">
                                        {{ $rokok['stok'] }}
                                    </td>
                                    <td class="text-center">
                                        {{ number_format($rokok['rata_rata_penjualan'], 2) }}
                                    </td>
                                    <td class="text-center">
                                        {{ $rokok['stok_maks'] }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <em>Tidak ada data rokok</em>
                                    </td>
                                </tr>
                                @endforelse
                                </tbody>
                        </table>
                    </div>
                </div>
                {{-- <div class="card-footer">
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i>
                        Kolom "Rata-rata Penjualan" dan "Stok Maksimal" serta "Filter bulan" akan diisi setelah sistem transaksi tersedia.
                    </small>
                </div> --}}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#tabel-rokok').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        },
        "order": [[2, 'asc']],
        "pageLength": 25
    });
});
</script>
@endpush
