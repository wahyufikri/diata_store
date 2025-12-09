@extends('layouts.app')

@section('title', 'Tambah Kategori Penjualan')

@section('content')

<div class="container">
    <div class="page-inner">
        
        {{-- Page Header --}}
        <div class="page-header">
            <h3 class="fw-bold mb-3">Tambah Kategori Penjualan</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item">
                    <a href="{{ route('kategori-penjualan.index') }}">Kategori Penjualan</a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Tambah Data</a></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Form Kategori Penjualan</div>
                    </div>

                    <div class="card-body">

                        {{-- ERROR --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Terjadi kesalahan!</strong>
                                <ul class="mt-2 mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('kategori-penjualan.store') }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="nama_ktg_penjualan">Nama Kategori</label>
                                <input type="text"
                                       name="nama_ktg_penjualan"
                                       class="form-control"
                                       placeholder="Masukkan nama kategori"
                                       value="{{ old('nama_ktg_penjualan') }}">
                            </div>

                            <div class="form-group mb-3">
                                <label for="minimum_stok">Minimum Stok</label>
                                <input type="number"
                                       name="minimum_stok"
                                       class="form-control"
                                       placeholder="Masukkan minimum stok"
                                       value="{{ old('minimum_stok') }}">
                            </div>

                            <div class="form-group mb-3">
                                <label for="stok_wajib">Stok Wajib</label>
                                <input type="number"
                                       name="stok_wajib"
                                       class="form-control"
                                       placeholder="Masukkan stok wajib"
                                       value="{{ old('stok_wajib') }}">
                            </div>

                            <div class="form-group mb-4">
                                <label for="keterangan">Keterangan (opsional)</label>
                                <textarea name="keterangan"
                                          class="form-control"
                                          rows="3"
                                          placeholder="Tambahkan keterangan">{{ old('keterangan') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('kategori-penjualan.index') }}" class="btn btn-danger">Batal</a>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
