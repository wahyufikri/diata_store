@extends('layouts.app')

@section('title', 'Permintaan Konsumen')

@section('content')
<div class="container-fluid">
    <h1>Permintaan Konsumen</h1>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- BUTTON TAMBAH --}}
    {{-- <div class="mb-3">
        <a href="{{ route('detail_users.create') }}" class="btn btn-primary">
            <i class="fa fa-plus"></i> Tambah Data
        </a>
    </div> --}}

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title mb-3">Data Permintaan Konsumen</div>
            <div class="">
                <a href="{{ route('permintaan_konsumens.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Tambah Data
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($permintaanKonsumens as $index => $permintaan)
                            <tr>
                                <th scope="row">{{ $permintaanKonsumens->firstItem() + $index }}</th>
                                <td>{{ $permintaan->tanggal }}</td>
                                <td>{{ $permintaan->nama_barang }}</td>
                                <td>
                                    <a href="{{ route('permintaan_konsumens.show', $permintaan->id_permintaan) }}"
                                       class="btn btn-info btn-icon btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('permintaan_konsumens.edit', $permintaan->id_permintaan) }}"
                                       class="btn btn-warning btn-icon btn-sm">
                                        <i class="fa fa-pen"></i>
                                    </a>

                                    <form action="{{ route('permintaan_konsumens.destroy', $permintaan->id_permintaan) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-icon btn-sm">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $permintaanKonsumens->links() }}
            </div>
        </div>
    </div>
</div>

@endsection
