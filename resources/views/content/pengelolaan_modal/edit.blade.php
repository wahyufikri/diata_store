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
                            <label for="id_user">User</label>
                            <select class="form-select form-control" disabled>
                                @foreach($users as $user)
                                    <option {{ ($kelolaModal->id_user == $user->id) ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            <!-- Hidden input untuk mengirim data -->
                            <input type="hidden" name="id_user" value="{{ $kelolaModal->id_user }}">
                            @error('id_user')
                                <div class="invalid-feedback d-block">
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
                                readonly
                            />
                            @error('kode_modal')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Tanggal -->
                        <div class="form-group">
                            <label for="tanggal">Tanggal</label>
                            <input
                                type="date"
                                name="tanggal"
                                class="form-control @error('tanggal') is-invalid @enderror"
                                id="tanggal"
                                placeholder="Masukkan Tanggal"
                                value="{{ old('tanggal', $kelolaModal->tanggal) }}"
                                readonly
                            />
                            @error('tanggal')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Jumlah Modal -->
                        {{-- <div class="form-group">
                            <label for="jumlah_modal">Jumlah Modal</label>
                            <input
                                type="number"
                                step="0.01"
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
                        </div> --}}

                        <div class="form-group">
                            <label for="jumlah_modal">Jumlah Modal <span class="text-danger">*</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input
                                    type="text"
                                    name="jumlah_modal"
                                    id="jumlah_modal"
                                    class="form-control @error('jumlah_modal') is-invalid @enderror"
                                    placeholder="Masukkan Jumlah Modal"
                                    value="{{ old('jumlah_modal', $kelolaModal->jumlah_modal) }}"
                                >
                            </div>
                            @error('jumlah_modal')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group mt-3">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('pengelolaan_modal.index') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@push('script')
<script>
    const jumlahModalInput = document.getElementById('jumlah_modal');

    jumlahModalInput.addEventListener('input', function (e) {
        let value = e.target.value.replace(/[^,\d]/g, '');
        let split = value.split(',');
        let sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        e.target.value = rupiah;
    });
</script>

@endpush

@endsection
