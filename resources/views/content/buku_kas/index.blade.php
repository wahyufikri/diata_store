@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')

    <h2>KAS</h2>

    @if (session('success'))
        <div class="alert alert-success " role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger " role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Data Kas</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                {{-- BUTTONS ADD --}}
                <div class="mb-3">
                    <a href="{{ route('kas-masuk.create') }}" class="btn btn-primary">
                        + Add Penerimaan
                    </a>
                    <a href="{{ route('kas-keluar.create') }}" class="btn btn-primary">
                        + Add Pengeluaran
                    </a>
                </div>
                {{-- TABLE --}}
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 8px">No</th>
                            <th>Tanggal</th>
                            <th>Uraian</th>
                            <th>Pemasukan</th>
                            <th>Pengeluaran</th>
                            <th>Saldo</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <th>{{ $item->id }}</th>
                                <th>{{ $item->tanggal }}</th>
                                <th>{{ $item->keterangan }}</th>
                                <th>Rp. {{ number_format($item->pemasukan, 0, ',', '.') }}</th>
                                <th>Rp. {{ number_format($item->pengeluaran, 0, ',', '.') }}</th>
                                <th>Rp. {{ number_format($item->saldo, 0, ',', '.') }}</th>
                                <th>
                                    {{-- Tombol Edit --}}
                                    @if($item->tipe == 'masuk')
                                        <a href="{{ route('kas-masuk.edit', $item->id) }}"
                                        class="btn btn-warning btn-icon btn-icon-sm">
                                            <i class="fa fa-pen"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('kas-keluar.edit', $item->id) }}"
                                        class="btn btn-warning btn-icon btn-icon-sm">
                                            <i class="fa fa-pen"></i>
                                        </a>
                                    @endif

                                    {{-- Tombol Delete --}}
                                    @if($item->tipe == 'masuk')
                                        <form action="{{ route('kas-masuk.delete', $item->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-icon btn-icon-sm"
                                                    onclick="return confirm('Hapus data pemasukan ini?')">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('kas-keluar.delete', $item->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-icon btn-icon-sm"
                                                    onclick="return confirm('Hapus data pengeluaran ini?')">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </th>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="3">Total</th>
                            <th>Rp. {{ number_format($data->sum('pemasukan'), 0, ',', '.') }}</th>
                            <th>Rp. {{ number_format($data->sum('pengeluaran'), 0, ',', '.') }}</th>
                            <th>Rp. {{ number_format($saldo, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
