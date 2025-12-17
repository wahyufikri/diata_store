@extends('layouts.app')

@section('title', 'Detail Transaksi Penjualan')

@section('content')

<h4 class="mb-3">Detail Transaksi Penjualan</h4>

{{-- HEADER TRANSAKSI --}}
<div class="card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th width="150">No Nota</th>
                        <td>: {{ $penjualan->no_nota }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>: {{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Kasir</th>
                        <td>: {{ $penjualan->user->name ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th width="150">Member</th>
                        <td>: {{ $penjualan->member->nama_lengkap ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Metode Bayar</th>
                        <td>: {{ $penjualan->ktgPembayaran->nama_pembayaran ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Diskon (%)</th>
                        <td>: {{ $penjualan->diskon_persen ?? 0 }} %</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- DETAIL BARANG --}}
<div class="card mb-3">
    <div class="card-body">

        <h5 class="mb-3">Detail Barang</h5>

        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead class="table-light">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Diskon</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penjualan->detailPenjualan as $detail)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                            <td class="text-center">{{ rtrim(rtrim($detail->qty, '0'), '.') }}</td>
                            <td class="text-end">Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($detail->diskon ?? 0, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

{{-- RINGKASAN PEMBAYARAN --}}
<div class="card mb-3">
    <div class="card-body">
        <div class="row justify-content-end">
            <div class="col-md-5">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th>Sub Total</th>
                        <td class="text-end">
                            Rp {{ number_format($penjualan->sub_total_pembayaran, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <th>Diskon (Rp)</th>
                        <td class="text-end">
                            Rp {{ number_format($penjualan->diskon_rupiah ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr class="fw-bold">
                        <th>Total Bayar</th>
                        <td class="text-end">
                            Rp {{ number_format($penjualan->total_pembayaran, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <th>Jumlah Bayar</th>
                        <td class="text-end">
                            Rp {{ number_format($penjualan->jumlah_bayar, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <th>Kembalian</th>
                        <td class="text-end">
                            Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="mt-3 d-flex justify-content-between">
            <a href="{{ route('data-penjualan.index') }}" class="btn btn-secondary btn-sm">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>

            <a href="#" class="btn btn-primary btn-sm">
                <i class="fa fa-print"></i> Cetak Struk
            </a>
        </div>
    </div>
</div>

@endsection
