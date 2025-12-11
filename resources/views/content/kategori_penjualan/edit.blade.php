@extends('layouts.app')

@section('title', 'Edit Kategori Penjualan')

@section('content')

<div class="container">
    <div class="page-inner">
        
        {{-- Page Header --}}
        <div class="page-header">
            <h3 class="fw-bold mb-3">Edit Kategori Penjualan</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item">
                    <a href="{{ route('kategori-penjualan.index') }}">Kategori Penjualan</a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Edit Data</a></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Form Edit Kategori Penjualan</div>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('kategori-penjualan.update', $kategori->id_ktg_penjualan) }}"
                              method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label for="nama_ktg_penjualan">Nama Kategori</label>
                                <input type="text"
                                       name="nama_ktg_penjualan"
                                       class="form-control @error('nama_ktg_penjualan') is-invalid @enderror"
                                       placeholder="Masukkan nama kategori"
                                       value="{{ old('nama_ktg_penjualan', $kategori->nama_ktg_penjualan) }}">

                                @error('nama_ktg_penjualan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="minimum_stok">Minimum Stok</label>
                                <input type="number"
                                       name="minimum_stok"
                                       class="form-control @error('minimum_stok') is-invalid @enderror"
                                       placeholder="Masukkan minimum stok"
                                       value="{{ old('minimum_stok', $kategori->minimum_stok) }}">

                                @error('minimum_stok')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="stok_wajib">Stok Wajib</label>
                                <input type="number"
                                       name="stok_wajib"
                                       class="form-control @error('stok_wajib') is-invalid @enderror"
                                       placeholder="Masukkan stok wajib"
                                       value="{{ old('stok_wajib', $kategori->stok_wajib) }}">

                                @error('stok_wajib')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="keterangan">Keterangan (opsional)</label>
                                <textarea name="keterangan"
                                          class="form-control @error('keterangan') is-invalid @enderror"
                                          rows="3"
                                          placeholder="Tambahkan keterangan">{{ old('keterangan', $kategori->keterangan) }}</textarea>

                                @error('keterangan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('kategori-penjualan.index') }}" class="btn btn-danger">Batal</a>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
{{-- <script>
document.addEventListener('DOMContentLoaded', function () {
    @if ($errors->any())
        let errorHtml = `
            <ul style="text-align:left;margin-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        `;

        Swal.fire({
            title: 'Error Input',
            html: errorHtml,
            icon: 'error',
            confirmButtonText: 'OK',
        });
    @endif
});
</script> --}}
@endpush
