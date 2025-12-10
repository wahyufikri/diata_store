@extends('layouts.nolayout')

@section('title', 'Input Modal Kasir')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">

        <h3 class="text-center mb-4">Input Modal</h3>

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('pengelolaan_modal.kasir_store') }}" method="POST">
                    @csrf

                    {{-- Hidden auto --}}
                    <input type="hidden" name="kode_modal" value="{{ $nextKode }}">
                    <input type="hidden" name="user_id" value="1">
                    <input type="hidden" name="tanggal" value="{{ date('Y-m-d') }}">

                    <div class="form-group mb-3">
                        <label for="jumlah_modal">Jumlah Modal</label>
                        <input
                            type="number"
                            name="jumlah_modal"
                            class="form-control @error('jumlah_modal') is-invalid @enderror"
                            placeholder="Masukkan jumlah modal"
                            required
                        >
                        @error('jumlah_modal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn btn-primary w-100">Simpan</button>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
