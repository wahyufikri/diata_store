@extends('layouts.app')

@section('title', 'Setting')

@section('content')
    <h1>Setting</h1>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">Setting</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('setting.store') }}" method="POST" class="mt-3" enctype="multipart/form-data">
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

                <div class="mb-3 row">
                    <label for="logo" class="col-sm-2 col-form-label fw-bold">Logo (Gambar/PDF)</label>
                    <div class="col-sm-10">

                        @if (!empty($setting?->logo))
                            @php
                                $ext = strtolower(pathinfo($setting->logo, PATHINFO_EXTENSION));
                                $url = asset('storage/' . $setting->logo);
                            @endphp

                            <div class="mb-2">
                                @if (in_array($ext, ['jpg','jpeg','png','webp','gif']))
                                    <img src="{{ $url }}" alt="Logo" style="height:70px; object-fit:contain;">
                                @elseif ($ext === 'pdf')
                                    <a href="{{ $url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        Lihat PDF Logo
                                    </a>
                                @else
                                    <a href="{{ $url }}" target="_blank">Buka file</a>
                                @endif
                            </div>
                        @endif

                        <input
                            type="file"
                            id="logo"
                            name="logo"
                            class="form-control @error('logo') is-invalid @enderror"
                            accept="image/*,.pdf"
                        >
                        <small class="text-muted">Format: jpg/png/webp/gif/pdf, max 5MB</small>

                        @error('logo')
                            <div><small class="text-danger">{{ $message }}</small></div>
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
