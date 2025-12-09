@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')

<h1 class="mb-4">Data Supplier</h1>

{{-- Notifikasi --}}
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- CARD TABEL --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="card-title">Daftar Supplier</div>

        <a href="{{ route('supplier.create') }}" class="btn btn-primary">
            + Tambah Data
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Supplier</th>
                        <th>Nama Sales</th>
                        <th>No Telpon Sales</th>
                        <th>Alamat</th>
                        <th>No Telpon Supplier</th>
                        <th>No Izin PT</th>
                        <th>NPWP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($suplier as $index => $row)
                        <tr>
                            <td>{{ $suplier->firstItem() + $index }}</td>
                            <td>{{ $row->nama_supplier }}</td>
                            <td>{{ $row->nama_sales }}</td>
                            <td>{{ $row->notelp_sales }}</td>
                            <td>{{ $row->alamat }}</td>
                            <td>{{ $row->notelp_supplier }}</td>
                            <td>{{ $row->noizin_pt }}</td>
                            <td>{{ $row->npwp }}</td>

                            <td>
                                {{-- BUTTON EDIT --}}
                                <a href="{{ route('supplier.edit', $row->id_supplier) }}"
                                    class="btn btn-warning btn-icon btn-icon-sm">
                                    <i class="fa fa-pen"></i>
                                </a>

                                {{-- BUTTON DELETE --}}
                                <form action="{{ route('supplier.destroy', $row->id_supplier) }}"
                                      method="POST"
                                      style="display: inline-block;"
                                      onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">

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
                            <td colspan="9" class="text-center text-muted">
                                Belum ada data supplier
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $suplier->links() }}
        </div>

    </div>
</div>

@endsection
