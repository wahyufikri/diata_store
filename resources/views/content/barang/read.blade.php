@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">Detail Barang</div>
        </div>
        <div class="card-body">
            <div class="row">
                {{-- ======================== --}}
                {{--        KOLOM KIRI        --}}
                {{-- ======================== --}}
                <div class="col-md-6">

                    {{-- Kode Barang --}}
                    <div class="form-group mb-3">
                        <label for="kode_barang">Kode Barang</label>
                        <input type="text" class="form-control" id="kode_barang" name="kode_barang"
                            value="{{ $dataBarang->kode_barang }}" readonly>
                    </div>

                    {{-- Nama Barang --}}
                    <div class="form-group mb-3">
                        <label for="nama_barang">Nama Barang</label>
                        <input type="text" class="form-control" id="nama_barang" name="nama_barang"
                            value="{{ $dataBarang->nama_barang }}" readonly>
                    </div>

                    {{-- Kategori Barang --}}
                    <div class="form-group mb-3">
                        <label for="kategori_barang">Kategori Barang</label>
                        <input type="text" class="form-control" id="kategori_barang" name="kategori_barang"
                            value="{{ $dataBarang->kategoriBarang->nama_kategori_barang ?? '-' }}" readonly>
                    </div>

                    {{-- Satuan --}}
                    <div class="form-group mb-3">
                        <label for="satuan">Satuan</label>
                        <input type="text" class="form-control" id="satuan" name="satuan"
                            value="{{ $dataBarang->satuan->nama_satuan ?? '-' }}" readonly>
                    </div>

                    {{-- Kategori Penjualan --}}
                    <div class="form-group mb-3">
                        <label for="kategori_penjualan">Kategori Penjualan</label>
                        <input type="text" class="form-control" id="kategori_penjualan" name="kategori_penjualan"
                            value="{{ $dataBarang->kategoriPenjualan->nama_ktg_penjualan ?? '-' }}" readonly>
                    </div>

                    {{-- Tanggal Masuk --}}
                    <div class="form-group mb-3">
                        <label for="tanggal_masuk">Tanggal Masuk</label>
                        <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk"
                            value="{{ \Carbon\Carbon::parse($dataBarang->tanggal_masuk)->format('Y-m-d') }}" readonly>
                    </div>

                </div>

                {{-- ======================== --}}
                {{--        KOLOM KANAN       --}}
                {{-- ======================== --}}
                <div class="col-md-6">

                    {{-- Harga Beli --}}
                    <div class="form-group mb-3">
                        <label for="harga_beli">Harga Beli</label>
                        <input type="number" class="form-control" id="harga_beli" name="harga_beli"
                            value="{{ $dataBarang->harga_beli }}" readonly>
                    </div>

                    {{-- Harga Jual --}}
                    <div class="form-group mb-3">
                        <label for="harga_jual">Harga Jual</label>
                        <input type="number" class="form-control" id="harga_jual" name="harga_jual"
                            value="{{ $dataBarang->harga_jual }}" readonly>
                    </div>

                    {{-- Persentase Keuntungan --}}
                    <div class="form-group mb-3">
                        <label for="persentase_keuntungan">Persentase Keuntungan (%)</label>
                        <input type="number" class="form-control" id="persentase_keuntungan" name="persentase_keuntungan"
                            value="{{ $dataBarang->persentase_keuntungan }}" readonly>
                    </div>

                    {{-- Harga Grosir --}}
                    <div class="form-group mb-3">
                        <label for="harga_grosir">Harga Grosir</label>
                        <input type="number" class="form-control" id="harga_grosir" name="harga_grosir"
                            value="{{ $dataBarang->harga_grosir }}" readonly>
                    </div>

                    {{-- Diskon --}}
                    <div class="form-group mb-3">
                        <label for="diskon">Diskon (%)</label>
                        <input type="number" class="form-control" id="diskon" name="diskon"
                            value="{{ $dataBarang->diskon }}" readonly>
                    </div>

                </div>
            </div>

            <div class="card-action">
                @if (hasRole(['admin']))
                <a href="{{ route('barang.edit', $dataBarang->id_barang) }}" class="btn btn-success">Edit</a>
                @endif
                <a href="{{ route('barang.index') }}" class="btn btn-danger">Kembali</a>
            </div>
        </div>
    </div>
@endsection
