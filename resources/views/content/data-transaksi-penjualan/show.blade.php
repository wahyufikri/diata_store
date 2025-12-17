@extends('layouts.app')

@section('title', 'Detail Transaksi Penjualan')

@section('content')

<h1>Detail Transaksi Penjualan</h1>

<div class="card mb-3">
    <div class="card-body">

        <div class="row mb-2">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th>No Nota</th>
                        <td>: {{ $penjualan->no_nota }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>: {{ $penjualan->tanggal }}</td>
                    </tr>
                    <tr>
                        <th>Kasir</th>
                        <td>: {{ $penjualan->user->name ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th>Member</th>
                        <td>: {{ $penjualan->member->nama_lengkap ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Metode Bayar</th>
                        <td>: {{ $penjualan->ktgPembayaran->nama_pembayaran ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Diskon</th>
                        <td>: Rp {{ number_format($penjualan->diskon ?? 0, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- DETAIL BARANG --}}
<div class="card">
    <div class="card-body">

        <h5>Detail Barang</h5>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Diskon</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach ($penjualan->detailPenjualan as $detail)
                        @php $total += $detail->subtotal; @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                            <td>{{ $detail->qty }}</td>
                            <td>Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($detail->diskon ?? 0, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end">Total</th>
                        <th>Rp {{ number_format($total, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-3">
            <a href="{{ route('data-penjualan.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>

            <a href="#" class="btn btn-secondary">
                <i class="fa fa-print"></i> Cetak Struk
            </a>
        </div>

    </div>
</div>

@endsection
