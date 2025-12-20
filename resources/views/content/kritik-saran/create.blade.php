@extends('layouts.app')

@section('title', 'Tambah Kritik & Saran')

@section('content')

<h1>Tambah Kritik & Saran</h1>

<div class="card">
    <div class="card-header">
        <div class="card-title fw-bold">
            Form Kritik & Saran
        </div>
    </div>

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
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan
                </button>

                <a href="{{ route('kritik-saran.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
