@extends('layouts.app')

@section('title', 'Tambah Kritik & Saran')

@section('content')

<div class="page-header">
    <h3 class="fw-bold mb-3">Tambah Kritik & Saran</h3>

    <ul class="breadcrumbs mb-3">
        <li class="nav-home">
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'text-primary fw-bold' : '' }}">
                <i class="icon-home"></i>
            </a>
        </li>

        <li class="separator">
            <i class="icon-arrow-right"></i>
        </li>

        <li class="nav-item">
            <a href="{{ route('kritik-saran.index') }}"
               class="{{ request()->routeIs('kritik-saran.*') ? 'text-primary fw-bold' : '' }}">
                Kritik & Saran
            </a>
        </li>

        <li class="separator">
            <i class="icon-arrow-right"></i>
        </li>

        <li class="nav-item">
            <span class="text-primary fw-bold">
                Tambah Data
            </span>
        </li>
    </ul>
</div>

<div class="card">

    <div class="card-body">

        <form action="{{ route('kritik-saran.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kritik</label>
                <textarea name="kritik"
                          class="form-control @error('kritik') is-invalid @enderror"
                          rows="3"
                          placeholder="Masukkan kritik...">{{ old('kritik') }}</textarea>
                @error('kritik')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Saran</label>
                <textarea name="saran"
                          class="form-control @error('saran') is-invalid @enderror"
                          rows="3"
                          placeholder="Masukkan saran...">{{ old('saran') }}</textarea>
                @error('saran')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('kritik-saran.index') }}" class="btn btn-sm" style="color: grey">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fa fa-save"></i> Simpan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
