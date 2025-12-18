@extends('layouts.app')

@section('title', 'Data Penjualan Barang')

@section('content')
    <h1>Penjualan Barang</h1>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title">Data penjualan barang</div>
            <div class="card-tools">
                <a href="#" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Buat Transaksi Penjualan
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="table-transaksi-penjualan">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor nota</th>
                            <th>Tanggal</th>
                            <th>Nama member</th>
                            <th>Metode Pembayaran</th>
                            <th>Diskon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                </table>
            </div>
        </div>
    </div>
@endsection
@push('custom-js')
@endpush
