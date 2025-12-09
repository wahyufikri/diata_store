@extends('layouts.app')

@section('title', 'Edit Permintaan Konsumen')

@section('content')

    <h2>Edit Permintaan Konsumen</h2>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Form Edit Permintaan Konsumen</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="{{ route('permintaan_konsumens.update', $permintaanKonsumens->id_permintaan) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Date Picker -->
                       <div class="form-group">
                            <label for="tanggal">Tanggal</label>
                            <input
                                type="date"
                                name="tanggal"
                                class="form-control @error('tanggal') is-invalid @enderror"
                                id="tanggal"
                                placeholder="Masukkan Nama Barang"
                                value="{{ old('tanggal', $permintaanKonsumens->tanggal) }}"
                            />
                            @error('nama_barang')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="form-group">
                            <label for="nama_barang">Nama Barang</label>
                            <input
                                type="text"
                                name="nama_barang"
                                class="form-control @error('nama_barang') is-invalid @enderror"
                                id="nama_barang"
                                placeholder="Masukkan Nama Barang"
                                value="{{ old('nama_barang', $permintaanKonsumens->nama_barang) }}"
                            />
                            @error('nama_barang')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('permintaan_konsumens.index') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
