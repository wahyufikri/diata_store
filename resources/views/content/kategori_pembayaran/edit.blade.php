@extends('layouts.app')

@section('title', 'Edit Kategori Pembayaran')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">Edit kategori pembayaran</div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 col-lg-6">
                    <form action="{{ route('ktg-pembayaran.update', $ktgPembayaran->id_ktg_pembayaran) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Nama Pembayaran --}}
                        <div class="form-group @error('nama_pembayaran') has-error has-feedback @enderror">
                            <label for="nama_pembayaran">
                                Nama Pembayaran <span class="text-danger">*</span>
                            </label>

                            <input type="text" class="form-control @error('nama_pembayaran') is-invalid @enderror"
                                maxlength="50" id="nama_pembayaran" name="nama_pembayaran"
                                placeholder="Masukkan Nama Pembayaran"
                                value="{{ old('nama_pembayaran', $ktgPembayaran->nama_pembayaran ?? '') }}" required>

                            <small class="form-text text-muted">
                                *Nama pembayaran maksimal 50 karakter
                            </small>

                            @error('nama_pembayaran')
                                <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Keterangan --}}
                        <div class="form-group">
                            <label for="keterangan">Keterangan</label>

                            <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" rows="5"
                                name="keterangan" placeholder="Masukkan Keterangan (opsional)">{{ old('keterangan', $ktgPembayaran->keterangan ?? '') }}</textarea>

                            @error('keterangan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Action --}}
                        <div class="card-action">
                            <button type="submit" class="btn btn-success">Submit</button>
                            <a href="{{ route('ktg-pembayaran.index') }}" class="btn btn-danger">Cancel</a>
                        </div>

                        <small class="text-muted d-block mt-2">
                            <span class="text-danger">*</span> Wajib diisi
                        </small>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
