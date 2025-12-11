@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('content')

<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="page-header">
            <h3 class="fw-bold mb-3">Edit Supplier</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('supplier.index') }}">Data Supplier</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Edit Data</a></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Form Edit Supplier</div>
                    </div>

                    <div class="card-body">


                        {{-- FORM --}}
                        <form action="{{ route('supplier.update', $suplier->id_supplier) }}" method="POST">
                            @csrf
                            @method('PUT')

                           <div class="form-group mb-3">
                                <label for="nama_supplier">Nama Supplier</label>
                                <input type="text"
                                       name="nama_supplier"
                                       class="form-control @error('nama_supplier') is-invalid @enderror"
                                       value="{{ old('nama_supplier', $suplier->nama_supplier) }}"
                                       placeholder="Masukkan nama supplier">
                                @error('nama_supplier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="nama_sales">Nama Sales</label>
                                <input type="text"
                                       name="nama_sales"
                                       class="form-control @error('nama_sales') is-invalid @enderror"
                                       value="{{ old('nama_sales', $suplier->nama_sales) }}"
                                       placeholder="Masukkan nama sales">
                                @error('nama_sales')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="notelp_sales">No Telepon Sales</label>
                                <input type="text"
                                       name="notelp_sales"
                                       class="form-control @error('notelp_sales') is-invalid @enderror"
                                       value="{{ old('notelp_sales', $suplier->notelp_sales) }}"
                                       placeholder="Masukkan no telepon sales">
                                @error('notelp_sales')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="alamat">Alamat</label>
                                <textarea name="alamat"
                                          class="form-control @error('alamat') is-invalid @enderror"
                                          rows="3"
                                          placeholder="Masukkan alamat supplier">{{ old('alamat', $suplier->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="notelp_supplier">No Telepon Supplier</label>
                                <input type="text"
                                       name="notelp_supplier"
                                       class="form-control @error('notelp_supplier') is-invalid @enderror"
                                       value="{{ old('notelp_supplier', $suplier->notelp_supplier) }}"
                                       placeholder="Masukkan no telepon supplier">
                                @error('notelp_supplier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                           <div class="form-group mb-3">
                                <label for="noizin_pt">No Izin PT</label>
                                <input type="text"
                                       name="noizin_pt"
                                       class="form-control @error('noizin_pt') is-invalid @enderror"
                                       value="{{ old('noizin_pt', $suplier->noizin_pt) }}"
                                       placeholder="Masukkan no izin PT">
                                @error('noizin_pt')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="npwp">NPWP</label>
                                <input type="text"
                                       name="npwp"
                                       class="form-control @error('npwp') is-invalid @enderror"
                                       value="{{ old('npwp', $suplier->npwp) }}"
                                       placeholder="Masukkan NPWP">
                                @error('npwp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                           <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('supplier.index') }}" class="btn btn-danger">Batal</a>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
