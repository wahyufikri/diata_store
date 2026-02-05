@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold">
                Detail Pembayaran ( No Nota {{ $pembelian->no_nota }} )
            </h4>

            <button class="btn btn-primary"
        data-bs-toggle="modal"
        data-bs-target="#modalCicilan">
    <i class="fas fa-plus"></i> Input Pembayaran
</button>



        </div>

        {{-- Info Pembelian --}}
        <div class="card mb-4">
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td width="200"><strong>Pelanggan / Supplier</strong></td>
                        <td> : {{ $pembelian->supplier->nama_supplier ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>DP</strong></td>
                        <td>
                            :
                            Rp
                            {{ number_format($pembelian->cicilan->where('keterangan', 'DP')->sum('jumlah_bayar'), 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Sisa Angsuran</strong></td>
                        <td>
                            :
                            Rp
                            {{ number_format($pembelian->details->sum('sub_total') - $pembelian->cicilan->sum('jumlah_bayar'), 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Tabel Cicilan --}}
        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th width="50">No</th>
                                <th>Tanggal</th>
                                <th>Jumlah Cicilan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pembelian->cicilan as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_bayar)->translatedFormat('d F Y') }}</td>
                                    <td>
                                        Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                    </td>
                                    <td>{{ $item->keterangan }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        Belum ada pembayaran
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        {{-- Total --}}
                        <tfoot>
                            <tr>
                                <th colspan="2" class="text-end">Total</th>
                                <th>
                                    Rp {{ number_format($pembelian->cicilan->sum('jumlah_bayar'), 0, ',', '.') }}
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <a href="{{ route('pembelian.index') }}" class="btn btn-secondary mt-3">
                    Kembali
                </a>

            </div>
        </div>

    </div>

    {{-- Modal Input Cicilan --}}
    @include('content.data_transaksi_pembelian.input_pembayaran')
@endsection
