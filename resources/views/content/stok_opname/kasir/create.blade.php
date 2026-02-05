@extends('layouts.app')

@section('title', 'Input Stok Opname')

@section('content')
<h1>Stok Opname</h1>

<div class="card">
    <div class="card-header">
        <div class="card-title">Input Stok Opname</div>
    </div>

    <form action="{{ route('stok_opname.kasir.store', $barang->id_barang) }}" method="POST">
        @csrf

        <div class="card-body">
            <div class="row align-items-end g-2">
                <div class="col-md-10">
                    <label class="form-label">Input Stok Opname</label>
                    <input
                        type="number"
                        name="stok_input"
                        class="form-control @error('stok_input') is-invalid @enderror"
                        value="{{ old('stok_input') }}"
                        min="0"
                        placeholder="Input Stok Opname"
                        required
                    >
                    @error('stok_input')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-danger w-100">
                        Update
                    </button>
                </div>
            </div>
        </div>

        <div class="card-action">
            <a href="{{ route('stok_opname.kasir.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
