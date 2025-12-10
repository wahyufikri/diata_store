@extends('layouts.app')

@section('title', 'Detail Biaya Lainnya')
@section('biaya_lainnya', 'active')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">Detail Biaya Lainnya</div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 col-lg-6">
                    <div class="form-group mb-3">
                        <label for="tanggal">Tanggal</label>
                        <input type="text" class="form-control" id="tanggal" name="tanggal"
                               value="{{ $biaya_lainnya->tanggal }}" readonly>
                    </div>

                    <div class="form-group mb-3">
                        <label for="keterangan">Keterangan</label>
                        <textarea class="form-control" id="keterangan" rows="5" name="keterangan" readonly>{{ $biaya_lainnya->keterangan }}</textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="jumlah">Jumlah</label>
                        <input type="text" class="form-control" id="jumlah" name="jumlah"
                               value="{{ number_format($biaya_lainnya->jumlah, 2) }}" readonly>
                    </div>

                    <div class="card-action">
                        <a href="{{ route('biaya-lainnya.edit', $biaya_lainnya->id_lainnya) }}" class="btn btn-success">Edit</a>
                        <a href="{{ route('biaya-lainnya.index') }}" class="btn btn-danger">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
