@extends('layouts.app')

@section('title', 'Edit Kritik & Saran')

@section('content')

<h1>Edit Kritik & Saran</h1>

<div class="card">
    <div class="card-header">
        <div class="card-title fw-bold">
            Edit Kritik & Saran
        </div>
    </div>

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
                <button class="btn btn-primary">
                    <i class="fas fa-save"></i> Update
                </button>

                <a href="{{ route('kritik-saran.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>

    </div>
</div>

@endsection
