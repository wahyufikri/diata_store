@extends('layouts.app')

@section('title', 'Catatan Kehadiran Kasir')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">

            <div class="card-header">
                <div class="card-title">Tambah Catatan Kehadiran</div>
            </div>

            <form action="{{ route('catatan_kehadiran.store') }}" method="POST">
                @csrf

                <div class="card-body">
                    <div class="col-12">

                        <div class="form-group">
                            <label for="id_user">Kasir <span class="text-danger">*</span></label>
                            <select
                                name="id_user"
                                id="id_user"
                                class="form-select @error('id_user') is-invalid @enderror"
                                required
                            >
                                <option value="" disabled {{ old('id_user') ? '' : 'selected' }}>--Pilih Kasir--</option>
                                @foreach($listKasir as $k)
                                    <option value="{{ $k->id }}" {{ (string)old('id_user') === (string)$k->id ? 'selected' : '' }}>
                                        {{ $k->detailUser->nama_lengkap ?? $k->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('id_user')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tanggal">Tanggal <span class="text-danger">*</span></label>
                            <input
                                type="date"
                                name="tanggal"
                                id="tanggal"
                                class="form-control @error('tanggal') is-invalid @enderror"
                                value="{{ old('tanggal', \Carbon\Carbon::now()->toDateString()) }}"
                                required
                            >
                            @error('tanggal')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            @php $st = old('status'); @endphp
                            <select
                                name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required
                            >
                                <option value="" disabled {{ $st ? '' : 'selected' }}>--Pilih Status--</option>
                                <option value="izin"   {{ $st==='izin' ? 'selected' : '' }}>Izin</option>
                                <option value="lembur"  {{ $st==='lembur' ? 'selected' : '' }}>Lembur</option>
                            </select>

                            @error('status')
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
                                placeholder="Tuliskan keterangan..."
                            >{{ old('keterangan') }}</textarea>

                            @error('keterangan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="card-action">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('catatan_kehadiran.index') }}" class="btn btn-danger">Kembali</a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
