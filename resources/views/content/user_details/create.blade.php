@extends('layouts.app')

@section('title', 'Create Detail User')

@section('content')

    <h2>Create Detail User</h2>
    <div class="card">@extends('layouts.app')

@section('title', 'Create Detail User')

@section('content')

    <h2>Create Detail User</h2>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Form Add Detail Users</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="{{ route('detail_users.store') }}" method="POST" id="detailUserForm">
                        @csrf

                        <!-- User Selection -->
                        <div class="form-group">
                            <label for="user_id">User</label>
                            <select
                                name="user_id"
                                class="form-select form-control @error('user_id') is-invalid @enderror"
                                id="user_id"
                            >
                                <option value="">-- Pilih User --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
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

                        <!-- Nama Lengkap -->
                        <div class="form-group">
                            <label for="nama_lengkap">Nama Lengkap</label>
                            <input
                                type="text"
                                name="nama_lengkap"
                                class="form-control @error('nama_lengkap') is-invalid @enderror"
                                id="nama_lengkap"
                                placeholder="Masukkan Nama Lengkap"
                                value="{{ old('nama_lengkap') }}"
                            />
                            @error('nama_lengkap')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Gender -->
                        <div class="form-group">
                            <label>Gender</label><br />
                            <div class="d-flex">
                                <div class="form-check">
                                    <input
                                        class="form-check-input @error('jenis_kelamin') is-invalid @enderror"
                                        type="radio"
                                        name="jenis_kelamin"
                                        id="male"
                                        value="Laki-laki"
                                        {{ old('jenis_kelamin') == 'Laki-laki' ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="male">
                                        Laki-laki
                                    </label>
                                </div>
                                <div class="form-check ms-3">
                                    <input
                                        class="form-check-input @error('jenis_kelamin') is-invalid @enderror"
                                        type="radio"
                                        name="jenis_kelamin"
                                        id="female"
                                        value="Perempuan"
                                        {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="female">
                                        Perempuan
                                    </label>
                                </div>
                            </div>
                            @error('jenis_kelamin')
                                <small class="text-danger" id="jenis_kelamin_error">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- No Telp -->
                        <div class="form-group">
                            <label for="no_telp">No Telp</label>
                            <input
                                type="text"
                                name="no_telp"
                                class="form-control @error('no_telp') is-invalid @enderror"
                                id="no_telp"
                                placeholder="Masukkan Nomor Telepon"
                                value="{{ old('no_telp') }}"
                            />
                            @error('no_telp')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea
                                name="alamat"
                                class="form-control @error('alamat') is-invalid @enderror"
                                id="alamat"
                                rows="5"
                                placeholder="Masukkan Alamat Lengkap"
                            >{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{ route('detail_users.index') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fungsi untuk menghilangkan error
            function removeError(element) {
                element.classList.remove('is-invalid');
                const feedback = element.parentElement.querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.style.display = 'none';
                }
            }

            // Event listener untuk input text (user_id, nama_lengkap, no_telp)
            const textInputs = ['user_id', 'nama_lengkap', 'no_telp'];
            textInputs.forEach(function(inputId) {
                const input = document.getElementById(inputId);
                if (input) {
                    // Untuk select dan input text
                    input.addEventListener('change', function() {
                        if (this.value.trim() !== '') {
                            removeError(this);
                        }
                    });

                    // Tambahan untuk input text (real-time saat mengetik)
                    if (input.tagName !== 'SELECT') {
                        input.addEventListener('input', function() {
                            if (this.value.trim() !== '') {
                                removeError(this);
                            }
                        });
                    }
                }
            });

            // Event listener untuk radio button (jenis_kelamin)
            const radioButtons = document.querySelectorAll('input[name="jenis_kelamin"]');
            radioButtons.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    // Hilangkan class is-invalid dari semua radio button
                    radioButtons.forEach(function(rb) {
                        rb.classList.remove('is-invalid');
                    });

                    // Hilangkan pesan error
                    const errorMessage = document.getElementById('jenis_kelamin_error');
                    if (errorMessage) {
                        errorMessage.style.display = 'none';
                    }
                });
            });

            // Event listener untuk textarea (alamat)
            const alamatTextarea = document.getElementById('alamat');
            if (alamatTextarea) {
                alamatTextarea.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        removeError(this);
                    }
                });
            }
        });
    </script>
    @endpush

@endsection
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Form Add Detail Users</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="{{ route('detail_users.store') }}" method="POST">
                        @csrf

                        <!-- User Selection -->
                        <div class="form-group">
                            <label for="user_id">User</label>
                            <select
                                name="user_id"
                                class="form-select form-control @error('user_id') is-invalid @enderror"
                                id="user_id"
                            >
                                <option value="">-- Pilih User --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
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

                        <!-- Nama Lengkap -->
                        <div class="form-group">
                            <label for="nama_lengkap">Nama Lengkap</label>
                            <input
                                type="text"
                                name="nama_lengkap"
                                class="form-control @error('nama_lengkap') is-invalid @enderror"
                                id="nama_lengkap"
                                placeholder="Masukkan Nama Lengkap"
                                value="{{ old('nama_lengkap') }}"
                            />
                            @error('nama_lengkap')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Gender -->
                        <div class="form-group">
                            <label>Gender</label><br />
                            <div class="d-flex">
                                <div class="form-check">
                                    <input
                                        class="form-check-input @error('jenis_kelamin') is-invalid @enderror"
                                        type="radio"
                                        name="jenis_kelamin"
                                        id="male"
                                        value="Laki-laki"
                                        {{ old('jenis_kelamin') == 'Laki-laki' ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="male">
                                        Laki-laki
                                    </label>
                                </div>
                                <div class="form-check ms-3">
                                    <input
                                        class="form-check-input @error('jenis_kelamin') is-invalid @enderror"
                                        type="radio"
                                        name="jenis_kelamin"
                                        id="female"
                                        value="Perempuan"
                                        {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="female">
                                        Perempuan
                                    </label>
                                </div>
                            </div>
                            @error('jenis_kelamin')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- No Telp -->
                        <div class="form-group">
                            <label for="no_telp">No Telp</label>
                            <input
                                type="text"
                                name="no_telp"
                                class="form-control @error('no_telp') is-invalid @enderror"
                                id="no_telp"
                                placeholder="Masukkan Nomor Telepon"
                                value="{{ old('no_telp') }}"
                            />
                            @error('no_telp')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea
                                name="alamat"
                                class="form-control @error('alamat') is-invalid @enderror"
                                id="alamat"
                                rows="5"
                                placeholder="Masukkan Alamat Lengkap"
                            >{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{ route('detail_users.index') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
