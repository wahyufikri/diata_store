@extends('layouts.app')

@section('title', 'Edit Metode Pembayaran')

@section('content')

<div class="page-header">
    <h3 class="fw-bold mb-3">Edit Metode Pembayaran</h3>

    <ul class="breadcrumbs mb-3">
        <li class="nav-home">
            <a href="{{ route('dashboard') }}"
            class="{{ request()->routeIs('dashboard') ? 'text-primary fw-bold' : '' }}">
                <i class="icon-home"></i>
            </a>
        </li>

        <li class="separator">
            <i class="icon-arrow-right"></i>
        </li>

        <li class="nav-item">
            <a href="{{ route('data-penjualan.index') }}"
            class="{{ request()->routeIs('data-penjualan.*') ? 'text-primary fw-bold' : '' }}">
                Data Transaksi Penjualan
            </a>
        </li>
        <li class="separator">
            <i class="icon-arrow-right"></i>
        </li>
        <li class="nav-item">
            <a href="{{ route('data-penjualan.edit', $penjualan->id_penjualan) }}"
            class="{{ request()->routeIs('data-penjualan.*') ? 'text-primary fw-bold' : '' }}">
                Edit
            </a>
        </li>
    </ul>
</div>

{{-- info transaksi --}}
<div class="card mb-3">
    <div class="card-body">

        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th>No Nota</th>
                        <td>: {{ $penjualan->no_nota }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>: {{ $penjualan->tanggal }}</td>
                    </tr>
                    <tr>
                        <th>Kasir</th>
                        <td>: {{ $penjualan->user->name ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            <div class="col-md-6">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th>Member</th>
                        <td>: {{ $penjualan->member->nama_lengkap ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Metode Bayar Saat Ini</th>
                        <td>: {{ $penjualan->ktgPembayaran->nama_pembayaran ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Total Belanja</th>
                        <td class="fw-bold">
                            : Rp {{ number_format($totalBelanja, 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- form edit metode pembayaran --}}
<div class="card">
    <div class="card-body">

        <h5 class="mb-3">Ubah Metode Pembayaran</h5>

        <form action="{{ route('data-penjualan.update', $penjualan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row mb-3">
                <label class="col-md-3 col-form-label">Metode Pembayaran<span class="text-danger">*</span></label>
                <div class="col-md-5">
                    <select name="ktg_pembayaran_id" class="form-control" required>
                        @foreach ($metodePembayaran as $item)
                            <option value="{{ $item->id_ktg_pembayaran }}"
                                {{ $penjualan->id_ktg_pembayaran == $item->id_ktg_pembayaran ? 'selected' : '' }}>
                                {{ $item->nama_pembayaran }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('data-penjualan.index') }}" class="btn btn-sm" style="color: grey">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>

                <button type="submit" class="btn btn-success btn-sm">
                    <i class="fa fa-save"></i> Simpan
                </button>
            </div>
        </form>

    </div>
</div>

@endsection
