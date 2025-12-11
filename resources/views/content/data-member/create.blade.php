@extends('layouts.app')

@section('title', 'Tambah Member')

@section('content')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="page-header">
            <h3 class="fw-bold mb-3">Tambah Member</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item">
                    <a href="{{ route('data-member.index') }}">Data Member</a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Tambah Data</a></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Form Member</div>
                    </div>

                    <div class="card-body">
{{-- 

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Terjadi kesalahan!</strong>
                                <ul class="mt-2 mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif --}}

                        <form action="{{ route('data-member.store') }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="kode_member">Kode Member</label>
                                <input type="text"
                                       name="kode_member"
                                       class="form-control @error('kode_member') is-invalid @enderror"
                                       value="{{ old('kode_member') }}"
                                       placeholder="Masukkan kode member">
                                @error('kode_member')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="nama_lengkap">Nama Lengkap</label>
                                <input type="text"
                                       name="nama_lengkap"
                                       class="form-control @error('nama_lengkap') is-invalid @enderror"
                                       value="{{ old('nama_lengkap') }}"
                                       placeholder="Masukkan nama lengkap">
                                @error('nama_lengkap')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="no_telp">No Telepon</label>
                                <input type="text"
                                       name="no_telp"
                                       class="form-control @error('no_telp') is-invalid @enderror"
                                       value="{{ old('no_telp') }}"
                                       placeholder="Masukkan no telepon">
                                @error('no_telp')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror">
                                    <option value="">-- Pilih --</option>
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                                        Laki-laki
                                    </option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                                        Perempuan
                                    </option>
                                </select>
                                @error('jenis_kelamin')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="poin">Poin</label>
                                <input type="number"
                                       name="poin"
                                       class="form-control"
                                       value="{{ old('poin', 0) }}"
                                       min="0"
                                       placeholder="Masukkan poin (boleh 0)">
                            </div>

                            <div class="form-group mb-4">
                                <label for="tanggal_daftar">Tanggal Daftar</label>
                                <input type="date"
                                       name="tanggal_daftar"
                                       class="form-control @error('tanggal_daftar') is-invalid @enderror"
                                       value="{{ old('tanggal_daftar') }}">
                                @error('tanggal_daftar')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div> 

                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('data-member.index') }}" class="btn btn-danger">Batal</a>
                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
