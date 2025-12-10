@extends('layouts.app')

@section('title', 'Edit Satuan Barang')
@section('satuan', 'active')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">Edit satuan barang</div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 col-lg-6">
                    <form action="{{ route('satuan.update', $satuan->id_satuan) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group @error('nama_satuan') has-error has-feedback @enderror">
                            <label for="nama_satuan">Nama Satuan Barang</label>

                            <input type="text" class="form-control @error('nama_satuan') is-invalid @enderror"
                                maxlength="20" id="nama_satuan" name="nama_satuan" placeholder="Masukkan Nama Satuan Barang"
                                value="{{ old('nama_satuan', $satuan->nama_satuan ?? '') }}" required>

                            <small class="form-text text-muted">
                                *Nama satuan barang maksimal 20 karakter
                            </small>

                            @error('nama_satuan')
                                <small class="form-text text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="comment">Keterangan</label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" rows="5"
                                name="keterangan" placeholder="Masukkan Keterangan">{{ old('keterangan', $satuan->keterangan ?? '') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="card-action">
                            <button type="submit" class="btn btn-success">Submit</button>
                            <a href="{{ route('satuan.index') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endsection
