@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')

    <h2>KAS</h2>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Form Add Data Penerimaan</h4>
        </div>
        <div class="card-body">
            <div class="row">
                {{-- FORM CREATE PENERIMAAN --}}
                <div class="col-md-6">
                    <form action="{{ route('kas-masuk.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                            @error('tanggal')
                                <p class="text-danger d-block mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="jumlah_penerimaan" class="form-label">Jumlah Penerimaan</label>
                            <input type="number" class="form-control" id="jumlah_penerimaan" name="jumlah_penerimaan" placeholder="Rp. " required>
                            @error('jumlah_penerimaan')
                                <p class="text-danger d-block mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Input keterangan" required>
                            @error('keterangan')
                                <p class="text-danger d-block mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            {{-- FORM CREATE PENERIMAAN --}}
            </div>
        </div>
    </div>

@endsection
