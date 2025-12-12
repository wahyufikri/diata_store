@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')

    <h2>KAS</h2>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Form Update Data Penerimaan</h4>
        </div>
        <div class="card-body">
            <div class="row">
                {{-- FORM UPDATE PENERIMAAN --}}
                <div class="col-md-6">
                    <form action="{{ route('kas-masuk.update', $masuk->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label><span class="text-danger">*</span>
                            <input type="date" class="form-control @error('jumlah_pengeluaran') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', $masuk->tanggal) }}" required>
                            @error('tanggal')
                                <p class="text-danger d-block mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jumlah_penerimaan" class="form-label">Jumlah Penerimaan</label><span class="text-danger">*</span>
                            <input type="number" class="form-control @error('jumlah_penerimaan') is-invalid @enderror" id="jumlah_penerimaan" name="jumlah_penerimaan" value="{{ old('jumlah_penerimaan', $masuk->jumlah_penerimaan) }}" required>
                            @error('jumlah_penerimaan')
                                <p class="text-danger d-block mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label><span class="text-danger">*</span>
                            <input type="text" class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" value="{{ old('keterangan', $masuk->keterangan) }}" required>
                            @error('keterangan')
                                <p class="text-danger d-block mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('buku-kas.index') }}" class="btn btn-danger">Cancel</a>
                    </form>
                </div>
                {{-- FORM UPDATE PENERIMAAN --}}
            </div>
        </div>
    </div>

@endsection
