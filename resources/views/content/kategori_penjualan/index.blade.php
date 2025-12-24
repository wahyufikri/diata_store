@extends('layouts.app')

@section('title', 'Data Kategori Penjualan')

@section('content')
    <h1>Kategori Penjualan</h1>

    {{-- ALERT SUCCESS --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- CARD --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title">Data Kategori Penjualan</div>

            <div class="card-tools">
                <a href="{{ route('kategori-penjualan.create') }}"
                   class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Kategori Penjualan
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="table-kategori-penjualan">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kategori</th>
                            <th>Minimum Stok</th>
                            <th>Stok Wajib</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($kategori as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->nama_ktg_penjualan }}</td>
                                <td>{{ $row->minimum_stok }}</td>
                                <td>{{ $row->stok_wajib }}</td>
                                <td>
                                    <a href="{{ route('kategori-penjualan.edit', $row->id_ktg_penjualan) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="fa fa-pencil-alt"></i>
                                    </a>

                                    <form action="{{ route('kategori-penjualan.destroy', $row->id_ktg_penjualan) }}"
                                          method="POST"
                                          class="d-inline form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-danger btn-sm btn-delete-kategori">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
@endsection


