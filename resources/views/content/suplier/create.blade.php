@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('content')

<div class="container">
    <div class="page-inner">
        
        {{-- Page Header --}}
        <div class="page-header">
            <h3 class="fw-bold mb-3">Tambah Supplier</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item">

                    <a href="{{ route('supplier.index') }}">Data Supplier</a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Tambah Data</a></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Form Supplier</div>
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

                        {{-- FORM --}}
                        <form action="{{ route('supplier.store') }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="nama_supplier">Nama Supplier</label>
                                <input type="text"
                                       name="nama_supplier"
                                       class="form-control"
                                       placeholder="Masukkan nama supplier"
                                       value="{{ old('nama_supplier') }}">
                            </div>

                            <div class="form-group mb-3">
                                <label for="nama_sales">Nama Sales</label>
                                <input type="text"
                                       name="nama_sales"
                                       class="form-control"
                                       placeholder="Masukkan nama sales"
                                       value="{{ old('nama_sales') }}">
                            </div>

                            <div class="form-group mb-3">
                                <label for="notelp_sales">No Telepon Sales</label>
                                <input type="text"
                                       name="notelp_sales"
                                       class="form-control"
                                       placeholder="Masukkan no telepon sales"
                                       value="{{ old('notelp_sales') }}">
                            </div>

                            <div class="form-group mb-3">
                                <label for="alamat">Alamat</label>
                                <textarea name="alamat"
                                          class="form-control"
                                          rows="3"
                                          placeholder="Masukkan alamat supplier">{{ old('alamat') }}</textarea>
                            </div>

                            <div class="form-group mb-3">
                                <label for="notelp_supplier">No Telepon Supplier</label>
                                <input type="text"
                                       name="notelp_supplier"
                                       class="form-control"
                                       placeholder="Masukkan no telepon supplier"
                                       value="{{ old('notelp_supplier') }}">
                            </div>

                            <div class="form-group mb-3">
                                <label for="noizin_pt">No Izin PT</label>
                                <input type="text"
                                       name="noizin_pt"
                                       class="form-control"
                                       placeholder="Masukkan no izin PT"
                                       value="{{ old('noizin_pt') }}">
                            </div>

                            <div class="form-group mb-4">
                                <label for="npwp">NPWP</label>
                                <input type="text"
                                       name="npwp"
                                       class="form-control"
                                       placeholder="Masukkan NPWP"
                                       value="{{ old('npwp') }}">
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('supplier.index') }}" class="btn btn-danger">Batal</a>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
