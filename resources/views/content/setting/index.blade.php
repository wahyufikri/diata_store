@extends('layouts.app')

@section('title', 'Setting')

@section('content')
    <h1>Setting</h1>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">Setting</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('setting.store') }}" method="POST" class="mt-3">
                @csrf

                <div class="mb-3 row">
                    <label for="nama_toko" class="col-sm-2 col-form-label fw-bold">Nama Toko</label>
                    <div class="col-sm-10">
                        <input
                            type="text"
                            id="nama_toko"
                            name="nama_toko"
                            class="form-control @error('nama_toko') is-invalid @enderror"
                            value="{{ old('nama_toko', $setting->nama_toko ?? '') }}"
                            placeholder="Isi nama toko"
                        >
                        @error('nama_toko')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="alamat" class="col-sm-2 col-form-label fw-bold">Alamat</label>
                    <div class="col-sm-10">
                        <input
                            type="text"
                            id="alamat"
                            name="alamat"
                            class="form-control @error('alamat') is-invalid @enderror"
                            value="{{ old('alamat', $setting->alamat ?? '') }}"
                            placeholder="Isi alamat toko"
                        >
                        @error('alamat')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>
            </form>
        </div>
    </div>
@endsection
