@extends('layouts.app')

@section('title', 'Edit Pengelolaan Modal')

@section('content')

    <h2>Edit Pengelolaan Modal</h2>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Form Edit Pengelolaan Modal</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="{{ route('pengelolaan_modal.update', $kelolaModal->id_modal) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- User Selection -->
                        <div class="form-group">
                            <label for="user_id">User</label>
                            <select
                                name="user_id"
                                class="form-select form-control"
                                id="user_id"
                                disabled
                            >
                                {{-- <option value="">-- Pilih User --</option> --}}
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ (old('user_id', $kelolaModal->user_id) == $user->id) ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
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
                                value="{{ old('kode_modal', $kelolaModal->kode_modal) }}"
                                disabled
                            />
                            @error('kode_modal')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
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
                                placeholder="Masukkan Tanggal"
                                value="{{ old('tanggal', $kelolaModal->tanggal) }}"
                                disabled
                            />
                            @error('tanggal')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="form-group">
                            <label for="nama_barang">Jumlah Modal</label>
                            <input
                                type="text"
                                name="jumlah_modal"
                                class="form-control @error('jumlah_modal') is-invalid @enderror"
                                id="jumlah_modal"
                                placeholder="Masukkan Jumlah Modal"
                                value="{{ old('jumlah_modal', $kelolaModal->jumlah_modal) }}"
                            />
                            @error('jumlah_modal')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('pengelolaan_modal.index') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
