@extends('layouts.app')

@section('title', 'Edit Biaya Lainnya')
@section('biaya_lainnya', 'active')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">Edit Biaya Lainnya</div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 col-lg-6">
                    <form action="{{ route('biaya-lainnya.update', $biaya_lainnya->id_lainnya) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror"
                                   id="tanggal" name="tanggal"
                                   value="{{ old('tanggal', $biaya_lainnya->tanggal) }}" required>
                            @error('tanggal')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="keterangan">Keterangan</label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                      id="keterangan" name="keterangan" rows="5" placeholder="Masukkan Keterangan" required>{{ old('keterangan', $biaya_lainnya->keterangan) }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="jumlah">Jumlah</label>
                            <input type="number" step="0.01" class="form-control @error('jumlah') is-invalid @enderror"
                                   id="jumlah" name="jumlah" placeholder="Masukkan Jumlah Biaya"
                                   value="{{ old('jumlah', $biaya_lainnya->jumlah) }}" required>
                            @error('jumlah')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="card-action">
                            <button type="submit" class="btn btn-success">Submit</button>
                            <a href="{{ route('biaya-lainnya.index') }}" class="btn btn-danger">Cancel</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
