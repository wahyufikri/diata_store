@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')

    <h2>KAS</h2>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Form Add Data Pengeluaran</h4>
        </div>
        <div class="card-body">
            <div class="row">
                {{-- FORM CREATE PENGELUARAN --}}
                <div class="col-md-6">
                    <form action="{{ route('kas-keluar.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                            @error('tanggal')
                                <p class="text-danger d-block mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="jumlah_pengeluaran" class="form-label">Jumlah Pengeluaran</label>
                            <input type="number" class="form-control" id="jumlah_pengeluaran" name="jumlah_pengeluaran" placeholder="Rp. " required>
                            @error('jumlah_pengeluaran')
                                <p class="text-danger d-block mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="input keterangan" required>
                            @error('keterangan')
                                <p class="text-danger d-block mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            {{-- FORM CREATE PENGELUARAN --}}
            </div>
        </div>
    </div>

@endsection
