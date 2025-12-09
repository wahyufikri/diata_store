@extends('layouts.app')

@section('title', 'Tambah satuan Barang')
@section('satuan', 'active')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">Tambah satuan barang</div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 col-lg-6">
                    <form action="{{ route('satuan.store') }}" method="POST">
                        @csrf
                        <div class="form-group @error('nama_satuan') has-error has-feedback @enderror">
                            <label for="nama_satuan">Nama Satuan Barang</label>

                            <input type="text" class="form-control @error('nama_satuan') is-invalid @enderror"
                                maxlength="20" id="nama_satuan" name="nama_satuan" placeholder="Masukkan Nama Satuan Barang"
                                value="{{ old('nama_satuan') }}" required>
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
                                name="keterangan" placeholder="Masukkan Keterangan">{{ old('keterangan') }}</textarea>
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
