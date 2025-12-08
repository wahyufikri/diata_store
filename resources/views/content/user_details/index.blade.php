@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="container-fluid">
    <h1>Detail User</h1>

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
            <div class="card-title mb-3">Data Detail User</div>
            <div class="">
                <a href="{{ route('detail_users.create') }}" class="btn btn-primary">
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
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>No Telepon</th>
                            <th>Alamat</th>
                            <th>User</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($detailUsers as $index => $detail)
                            <tr>
                                <th scope="row">{{ $detailUsers->firstItem() + $index }}</th>
                                <td>{{ $detail->nama_lengkap }}</td>
                                <td>{{ $detail->jenis_kelamin }}</td>
                                <td>{{ $detail->no_telp ?? '-' }}</td>
                                <td>{{ $detail->alamat }}</td>
                                <td>{{ $detail->user->name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('detail_users.show', $detail->id_detail) }}"
                                       class="btn btn-info btn-icon btn-sm">
                                        <i class="fa fa-search"></i>
                                    </a>

                                    <a href="{{ route('detail_users.edit', $detail->id_detail) }}"
                                       class="btn btn-warning btn-icon btn-sm">
                                        <i class="fa fa-pen"></i>
                                    </a>

                                    <form action="{{ route('detail_users.destroy', $detail->id_detail) }}"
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
                {{ $detailUsers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
