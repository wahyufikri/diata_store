@extends('layouts.app')

@section('title', 'Tambah Pengelolaan Modal')

@section('content')

<h2>Tambah Pengelolaan Modal</h2>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="card-title mb-0">Form Tambah Pengelolaan Modal</h4>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-6">

                <form action="{{ route('pengelolaan_modal.store') }}" method="POST">
                    @csrf

                    <!-- User Selection -->
                    <div class="form-group">
                        <label for="id_user">User</label>
                        <select
                            name="id_user"
                            class="form-select form-control @error('id_user') is-invalid @enderror"
                            id="id_user"
                        >
                            <option value="">-- Pilih User --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('id_user') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_user')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kode Modal -->
                    <div class="form-group">
                        <label for="kode_modal">Kode Modal</label>
                        <input
                            type="text"
                            name="kode_modal"
                            class="form-control @error('kode_modal') is-invalid @enderror"
                            id="kode_modal"
                            placeholder="Masukkan Kode Modal"
                            value="{{ old('kode_modal') }}"
                        />
                        @error('kode_modal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Date Picker -->
                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input
                            type="date"
                            name="tanggal"
                            class="form-control @error('tanggal') is-invalid @enderror"
                            id="tanggal"
                            value="{{ old('tanggal') }}"
                        />
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jumlah Modal -->
                    <div class="form-group">
                        <label for="jumlah_modal">Jumlah Modal</label>
                        <input
                            type="number"
                            name="jumlah_modal"
                            class="form-control @error('jumlah_modal') is-invalid @enderror"
                            id="jumlah_modal"
                            placeholder="Masukkan Jumlah Modal"
                            value="{{ old('jumlah_modal') }}"
                        />
                        @error('jumlah_modal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="form-group mt-3">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('pengelolaan_modal.index') }}" class="btn btn-danger">Batal</a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
