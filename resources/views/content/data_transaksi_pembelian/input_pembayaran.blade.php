@extends('layouts.app')

@section('title', 'Input Pembayaran')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">
            Input Pembayaran ( No Nota {{ $pembelian->no_nota }} )
        </h4>

       <a href="{{ route('pembelian.cicilan.create', $pembelian->id_pembelian) }}"
   class="btn btn-primary">
    <i class="fas fa-plus"></i> Input Pembayaran
</a>

    </div>

    {{-- Info Pembelian --}}
    <div class="card mb-4">
        <div class="card-body">
            <table class="table table-borderless mb-0">
                <tr>
                    <td width="200"><strong>Supplier</strong></td>
                    <td> : {{ $pembelian->supplier->nama_supplier ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Total Pembelian</strong></td>
                    <td>
                        :
                        Rp {{ number_format($pembelian->total_pembelian, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Total Dibayar</strong></td>
                    <td>
                        :
                        Rp {{ number_format($pembelian->cicilan->sum('jumlah_bayar'), 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Sisa Pembayaran</strong></td>
                    <td class="text-danger fw-bold">
                        :
                        Rp {{
                            number_format(
                                $pembelian->details->sum('sub_total')
                                - $pembelian->cicilan->sum('jumlah_bayar'),
                                0, ',', '.'
                            )
                        }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- Form Input Pembayaran --}}
    <div class="card">
        <div class="card-body">

            <form action="{{ route('pembelian.cicilan.store', $pembelian->id_pembelian) }}"
                  method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Pembayaran</label>
                        <input type="date"
                               name="tanggal_bayar"
                               class="form-control"
                               value="{{ date('Y-m-d') }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Pembayaran</label>
                        <input type="number"
                               name="jumlah_bayar"
                               class="form-control"
                               placeholder="Masukkan jumlah pembayaran"
                               required>
                    </div>

                    <div class="col-md-12 mb-3">
    <label class="form-label">Keterangan</label>
    <input type="text"
           name="keterangan"
           class="form-control"
           placeholder="Contoh: DP / Cicilan / Pelunasan"
           required>
</div>


                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Pembayaran
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
