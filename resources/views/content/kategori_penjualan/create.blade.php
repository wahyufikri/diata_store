@extends('layouts.app')
@section('kategori_penjualan', 'active')

@section('content')
    <div class="container">
        <h1>Tambah Kategori Penjualan</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kategori-penjualan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nama Kategori</label>
                <input type="text" name="nama_ktg_penjualan" class="form-control" value="{{ old('nama_ktg_penjualan') }}">
            </div>

            <div class="mb-3">
                <label>Minimum Stok</label>
                <input type="number" name="minimum_stok" class="form-control" value="{{ old('minimum_stok') }}">
            </div>

            <div class="mb-3">
                <label>Stok Wajib</label>
                <input type="number" name="stok_wajib" class="form-control" value="{{ old('stok_wajib') }}">
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control">{{ old('keterangan') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kategori-penjualan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
