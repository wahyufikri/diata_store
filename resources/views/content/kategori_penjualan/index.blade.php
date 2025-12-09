@extends('layouts.app')

@section('title', 'Kategori Penjualan')

@section('content')

<h1 class="mb-4">Kategori Penjualan</h1>

{{-- Notifikasi --}}
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- CARD TABEL --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="card-title">Daftar Kategori Penjualan</div>

        <a href="{{ route('kategori-penjualan.create') }}" class="btn btn-primary">
            + Tambah Data
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Minimum Stok</th>
                        <th>Stok Wajib</th>
                        <th>Keterangan</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kategori as $index => $row)
                        <tr>
                            <td>{{ $kategori->firstItem() + $index }}</td>
                            <td>{{ $row->nama_ktg_penjualan }}</td>
                            <td>{{ $row->minimum_stok }}</td>
                            <td>{{ $row->stok_wajib }}</td>
                            <td>{{ $row->keterangan }}</td> 

                            <td>
                                {{-- BUTTON EDIT --}}
                                <a href="{{ route('kategori-penjualan.edit', $row->id_ktg_penjualan) }}"
                                    class="btn btn-warning btn-icon btn-icon-sm">
                                    <i class="fa fa-pen"></i>
                                </a>

                                {{-- BUTTON DELETE --}}
                                <form action="{{ route('kategori-penjualan.destroy', $row->id_ktg_penjualan) }}"
                                      method="POST"
                                      style="display: inline-block;"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-icon btn-icon-sm">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada kategori penjualan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $kategori->links() }}
        </div>

    </div>
</div>

@endsection
