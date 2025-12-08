@extends('layouts.app')

@section('title', 'Detail Satuan Barang')
@section('satuan', 'active')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">Detail satuan barang</div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 col-lg-6">
                    <div class="form-group">
                        <label for="nama_satuan">Nama Kategori Barang</label>
                        <input type="text" class="form-control" id="nama_satuan" name="nama_satuan"
                            value="{{ $satuan->nama_satuan }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea class="form-control" id="keterangan" rows="5" name="keterangan" readonly>{{ $satuan->keterangan }}</textarea>
                    </div>
                    <div class="card-action">
                        <a href="{{ route('satuan.edit', $satuan->id_satuan) }}" class="btn btn-success">Edit</a>
                        <a href="{{ route('satuan.index') }}" class="btn btn-danger">kembali</a>
                    </div>
                </div>
            </div>
        </div>
    @endsection
