@extends('layouts.app')

@section('title', 'Detail Kategori Barang')
@section('kategori_barang', 'active')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">Detail kategori barang</div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 col-lg-6">
                    <div class="form-group">
                        <label for="kode_kategori_barang">Kode Kategori Barang</label>
                        <input type="text" class="form-control" id="kode_kategori_barang" name="kode_kategori_barang"
                            value="{{ $kategoriBarang->kode_kategori_barang }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="nama_kategori_barang">Nama Kategori Barang</label>
                        <input type="text" class="form-control" id="nama_kategori_barang" name="nama_kategori_barang"
                            value="{{ $kategoriBarang->nama_kategori_barang }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea class="form-control" id="keterangan" rows="5" name="keterangan" readonly>{{ $kategoriBarang->keterangan }}</textarea>
                    </div>
                    <div class="card-action">
                        <a href="{{ route('kategori-barang.edit', $kategoriBarang->id_kategori_barang) }}"
                            class="btn btn-success">Edit</a>
                        <a href="{{ route('kategori-barang.index') }}" class="btn btn-danger">kembali</a>
                    </div>
                </div>
            </div>
        </div>
    @endsection
