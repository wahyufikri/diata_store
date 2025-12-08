@extends('layouts.app')

@section('title', 'Edit Kategori Barang')
@section('kategori_barang', 'active')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">Edit kategori barang</div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 col-lg-6">
                    <form action="{{ route('kategori-barang.update', $kategoriBarang->id_kategori_barang) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="nama_kategori_barang">Nama Kategori Barang</label>
                            <input type="text" class="form-control @error('nama_kategori_barang') is-invalid @enderror"
                                maxlength="20" id="nama_kategori_barang" name="nama_kategori_barang"
                                placeholder="Masukkan Nama Kategori Barang"
                                value="{{ old('nama_kategori_barang', $kategoriBarang->nama_kategori_barang ?? '') }}"
                                required>
                            <div class="form-text text-warning">*Nama kategori barang maksimal 20 karakter</div>
                            @error('nama_kategori_barang')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="comment">Keterangan</label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" rows="5"
                                name="keterangan" placeholder="Masukkan Keterangan" required>{{ old('keterangan', $kategoriBarang->keterangan ?? '') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="card-action">
                            <button type="submit" class="btn btn-success">Submit</button>
                            <a href="{{ route('kategori-barang.index') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endsection
