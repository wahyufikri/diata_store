@extends('layouts.app') {{-- atau layout standar yang ada --}}
@section('kategori_penjualan', 'active')

@section('content')
    <div class="container">
        <h1>Kategori Penjualan</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('kategori-penjualan.create') }}" class="btn btn-primary mb-3">
            + Input Kategori
        </a>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Minimum Stok</th>
                    <th>Stok Wajib</th>
                    <th>Keterangan</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategori as $index => $row)
                    <tr>
                        <td>{{ $kategori->firstItem() + $index }}</td>
                        <td>{{ $row->nama_ktg_penjualan }}</td>
                        <td>{{ $row->minimum_stok }}</td>
                        <td>{{ $row->stok_wajib }}</td>
                        <td>{{ $row->keterangan }}</td>
                        <td>
                            <a href="{{ route('kategori-penjualan.edit', $row->id_ktg_penjualan) }}"
                                class="btn btn-sm btn-success">
                                Edit
                            </a>
                            <form action="{{ route('kategori-penjualan.destroy', $row->id_ktg_penjualan) }}" method="POST"
                                style="display:inline-block"
                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada kategori penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $kategori->links() }}
    </div>
@endsection
