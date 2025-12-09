@extends('layouts.app')

@section('title', 'Create Permintaan Konsumen')

@section('content')

    <h2>Create Permintaan Konsumen</h2>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Form Add Permintaan Konsumen</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="{{ route('permintaan_konsumens.store') }}" method="POST" id="permintaanKonsumenForm">
                        @csrf
                        <!-- Date Picker -->
                       <div class="form-group">
                            <label for="tanggal">Tanggal</label>
                            <input
                                type="date"
                                name="tanggal"
                                class="form-control @error('tanggal') is-invalid @enderror"
                                id="tanggal"
                                placeholder="Masukkan Nama Barang"
                                value="{{ old('tanggal') }}"
                            />
                            @error('nama_barang')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Nama Barang -->
                        <div class="form-group">
                            <label for="nama_barang">Nama Barang</label>
                            <input
                                type="text"
                                name="nama_barang"
                                class="form-control @error('nama_barang') is-invalid @enderror"
                                id="nama_barang"
                                placeholder="Masukkan Nama Barang"
                                value="{{ old('nama_barang') }}"
                            />
                            @error('nama_barang')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>


                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{ route('permintaan_konsumens.index') }}" class="btn btn-danger">Cancel</a>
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
            const textInputs = ['tanggal', 'nama_barang'];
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
        });

    </script>
    @endpush
@endsection
