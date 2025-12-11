@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

    <h2>Edit User</h2>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Form Edit User dan Detail</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Kolom Kiri: Data User -->
                    <div class="col-md-6">
                        <h5 class="mb-3">Data Akun User</h5>

                        <!-- Nama -->
                        <div class="form-group">
                            <label for="name">Nama <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                id="name"
                                placeholder="Masukkan Nama"
                                value="{{ old('name', $user->name) }}"
                            />
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">Email <span class="text-danger">*</span></label>
                            <input
                                type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                placeholder="Masukkan Email"
                                value="{{ old('email', $user->email) }}"
                            />
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label for="password">Password <small class="text-muted">(Kosongkan jika tidak ingin mengubah)</small></label>
                            <input
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                id="password"
                                placeholder="Masukkan Password Baru (minimal 8 karakter)"
                            />
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Password Confirmation -->
                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <input
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                id="password_confirmation"
                                placeholder="Masukkan Ulang Password Baru"
                            />
                        </div>
                    </div>

                    <!-- Kolom Kanan: Detail User -->
                    <div class="col-md-6">
                        <h5 class="mb-3">Detail Informasi User</h5>

                        <!-- Role -->
                        <div class="form-group">
                            <label for="role">Role <span class="text-danger">*</span></label>
                            <select
                                name="role"
                                class="form-select form-control @error('role') is-invalid @enderror"
                                id="role"
                            >
                                <option value="">-- Pilih Role --</option>
                                <option value="admin" {{ old('role', $user->detailUser->role ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="kasir" {{ old('role', $user->detailUser->role ?? '') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                                <option value="spv" {{ old('role', $user->detailUser->role ?? '') == 'spv' ? 'selected' : '' }}>Supervisor</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="form-group">
                            <label for="nama_lengkap">Nama Lengkap <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="nama_lengkap"
                                class="form-control @error('nama_lengkap') is-invalid @enderror"
                                id="nama_lengkap"
                                placeholder="Masukkan Nama Lengkap"
                                value="{{ old('nama_lengkap', $user->detailUser->nama_lengkap ?? '') }}"
                            />
                            @error('nama_lengkap')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Gender -->
                        <div class="form-group">
                            <label>Jenis Kelamin <span class="text-danger">*</span></label><br />
                            <div class="d-flex">
                                <div class="form-check">
                                    <input
                                        class="form-check-input @error('jenis_kelamin') is-invalid @enderror"
                                        type="radio"
                                        name="jenis_kelamin"
                                        id="male"
                                        value="Laki-laki"
                                        {{ old('jenis_kelamin', $user->detailUser->jenis_kelamin ?? '') == 'Laki-laki' ? 'checked' : '' }}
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
                                        {{ old('jenis_kelamin', $user->detailUser->jenis_kelamin ?? '') == 'Perempuan' ? 'checked' : '' }}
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
                            <label for="no_telp">No Telepon <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="no_telp"
                                class="form-control @error('no_telp') is-invalid @enderror"
                                id="no_telp"
                                placeholder="Masukkan Nomor Telepon"
                                value="{{ old('no_telp', $user->detailUser->no_telp ?? '') }}"
                            />
                            @error('no_telp')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="form-group">
                            <label for="alamat">Alamat <span class="text-danger">*</span></label>
                            <textarea
                                name="alamat"
                                class="form-control @error('alamat') is-invalid @enderror"
                                id="alamat"
                                rows="3"
                                placeholder="Masukkan Alamat Lengkap"
                            >{{ old('alamat', $user->detailUser->alamat ?? '') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('users.index') }}" class="btn btn-danger">Batal</a>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                function removeError(element) {
                    element.classList.remove('is-invalid');
                    const feedback = element.parentElement.querySelector('.invalid-feedback');
                    if (feedback) {
                        feedback.style.display = 'none';
                    }
                }

                // Text inputs
                const textInputs = ['name', 'email', 'password', 'role', 'nama_lengkap', 'no_telp'];
                textInputs.forEach(function(inputId) {
                    const input = document.getElementById(inputId);
                    if (input) {
                        input.addEventListener('input', function() {
                            if (this.value.trim() !== '') {
                                removeError(this);
                            }
                        });

                        if (input.tagName === 'SELECT') {
                            input.addEventListener('change', function() {
                                if (this.value.trim() !== '') {
                                    removeError(this);
                                }
                            });
                        }
                    }
                });

                // Radio buttons
                const radioButtons = document.querySelectorAll('input[name="jenis_kelamin"]');
                radioButtons.forEach(function(radio) {
                    radio.addEventListener('change', function() {
                        radioButtons.forEach(function(rb) {
                            rb.classList.remove('is-invalid');
                        });
                    });
                });

                // Textarea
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
