@extends('layouts.app')

@section('title', 'Edit Kritik & Saran')

@section('content')

<div class="page-header">
        <h3 class="fw-bold mb-3">Edit Kritik & Saran</h3>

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
                <a href="{{ route('kritik-saran.edit', $kritikSaran->id_kritik_saran) }}"
                class="{{ request()->routeIs('kritik-saran.*') ? 'text-primary fw-bold' : '' }}">
                    Edit
                </a>
            </li>
        </ul>
    </div>


<div class="card">

    <div class="card-body">

        <form action="{{ route('kritik-saran.update', $kritikSaran) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kritik</label>
                <textarea name="kritik" rows="4"
                    class="form-control @error('kritik') is-invalid @enderror"
                    placeholder="Masukkan kritik">{{ old('kritik', $kritikSaran->kritik) }}</textarea>

                @error('kritik')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Saran</label>
                <textarea name="saran" rows="4"
                    class="form-control @error('saran') is-invalid @enderror"
                    placeholder="Masukkan saran">{{ old('saran', $kritikSaran->saran) }}</textarea>

                @error('saran')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('kritik-saran.index') }}" class="btn btn-sm" style="color: grey">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button class="btn btn-success btn-sm">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>
        </form>

    </div>
</div>

@endsection
