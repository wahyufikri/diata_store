@extends('layouts.app')

@section('title', 'Detail Kategori Pembayaran')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">Detail kategori pembayaran</div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 col-lg-6">

                    {{-- Nama Pembayaran --}}
                    <div class="form-group">
                        <label for="nama_pembayaran">Nama Pembayaran</label>
                        <input type="text" class="form-control" id="nama_pembayaran" name="nama_pembayaran"
                            value="{{ $ktgPembayaran->nama_pembayaran }}" readonly>
                    </div>

                    {{-- Keterangan --}}
                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea class="form-control" id="keterangan" rows="5" name="keterangan" readonly>{{ $ktgPembayaran->keterangan }}</textarea>
                    </div>

                    {{-- Action --}}
                    <div class="card-action">
                        <a href="{{ route('ktg-pembayaran.edit', $ktgPembayaran->id_ktg_pembayaran) }}"
                            class="btn btn-success">
                            Edit
                        </a>
                        <a href="{{ route('ktg-pembayaran.index') }}" class="btn btn-danger">
                            Kembali
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
