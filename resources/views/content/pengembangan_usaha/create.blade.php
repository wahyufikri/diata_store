@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Form Catatan Pengembangan Usaha</div>
            </div>

            <form action="{{ route('pengembangan_usaha.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="tanggal">Tanggal</label>
                            <input
                                type="date"
                                name="tanggal"
                                id="tanggal"
                                class="form-control @error('tanggal') is-invalid @enderror"
                                value="{{ old('tanggal') }}"
                            >
                            @error('tanggal')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="keterangan">Keterangan</label>
                            <textarea
                                name="keterangan"
                                id="keterangan"
                                rows="4"
                                class="form-control @error('keterangan') is-invalid @enderror"
                                placeholder="Tuliskan keterangan pengembangan usaha"
                            >{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="jumlah">Jumlah</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input
                                    type="number"
                                    step="0.01"
                                    name="jumlah"
                                    id="jumlah"
                                    class="form-control @error('jumlah') is-invalid @enderror"
                                    value="{{ old('jumlah') }}"
                                    placeholder="0"
                                >
                            </div>
                            @error('jumlah')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <small class="form-text text-muted">
                                Masukkan jumlah dalam bentuk angka.
                            </small>
                        </div>
                    </div>
                </div>

                <div class="card-action">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('pengembangan_usaha.index') }}" class="btn btn-danger">Hapus</a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
