@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">Edit Barang</div>
        </div>
        <div class="card-body">

            <form action="{{ route('barang.update', $dataBarang->id_barang) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- ======================== --}}
                    {{--        KOLOM KIRI        --}}
                    {{-- ======================== --}}
                    <div class="col-md-6">

                        {{-- Kode Barang --}}
                        <div class="form-group mb-3">
                            <label for="kode_barang">Kode Barang</label>
                            <input type="text" class="form-control @error('kode_barang') is-invalid @enderror"
                                maxlength="20" id="kode_barang" name="kode_barang" placeholder="Masukkan Kode Barang"
                                value="{{ old('kode_barang', $dataBarang->kode_barang) }}" required>
                            <small class="form-text text-muted">*Maksimal 20 karakter</small>
                            @error('kode_barang')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Nama Barang --}}
                        <div class="form-group mb-3">
                            <label for="nama_barang">Nama Barang</label>
                            <input type="text" class="form-control @error('nama_barang') is-invalid @enderror"
                                maxlength="50" id="nama_barang" name="nama_barang" placeholder="Masukkan Nama Barang"
                                value="{{ old('nama_barang', $dataBarang->nama_barang) }}" required>
                            <small class="form-text text-muted">*Maksimal 50 karakter</small>
                            @error('nama_barang')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Kategori Barang --}}
                        <div class="form-group mb-3">
                            <label for="id_kategori_barang">Kategori Barang</label>
                            <select id="id_kategori_barang" name="id_kategori_barang"
                                class="form-select @error('id_kategori_barang') is-invalid @enderror"
                                data-placeholder="Pilih kategori">
                                <option value=""></option>

                                @if ($dataBarang->kategoriBarang)
                                    <option value="{{ $dataBarang->id_kategori_barang }}" selected>
                                        {{ $dataBarang->kategoriBarang->nama_kategori_barang }}
                                    </option>
                                @endif
                            </select>
                            @error('id_kategori_barang')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Satuan --}}
                        <div class="form-group mb-3">
                            <label for="id_satuan">Satuan</label>
                            <select id="id_satuan" name="id_satuan"
                                class="form-select @error('id_satuan') is-invalid @enderror"
                                data-placeholder="Pilih satuan">
                                <option value=""></option>

                                @if ($dataBarang->satuan)
                                    <option value="{{ $dataBarang->id_satuan }}" selected>
                                        {{ $dataBarang->satuan->nama_satuan }}
                                    </option>
                                @endif
                            </select>
                            @error('id_satuan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Kategori Penjualan --}}
                        <div class="form-group mb-3">
                            <label for="id_kategori_penjualan">Kategori Penjualan</label>
                            <select id="id_kategori_penjualan" name="id_kategori_penjualan"
                                class="form-select @error('id_kategori_penjualan') is-invalid @enderror"
                                data-placeholder="Pilih kategori penjualan">
                                <option value=""></option>

                                @if ($dataBarang->kategoriPenjualan)
                                    <option value="{{ $dataBarang->id_kategori_penjualan }}" selected>
                                        {{ $dataBarang->kategoriPenjualan->nama_ktg_penjualan }}
                                    </option>
                                @endif
                            </select>
                            @error('id_kategori_penjualan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Tanggal Masuk --}}
                        <div class="form-group mb-3">
                            <label for="tanggal_masuk">Tanggal Masuk</label>
                            <input type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror"
                                id="tanggal_masuk" name="tanggal_masuk"
                                value="{{ old('tanggal_masuk', \Carbon\Carbon::parse($dataBarang->tanggal_masuk)->format('Y-m-d')) }}"
                                required>
                            @error('tanggal_masuk')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    {{-- ======================== --}}
                    {{--        KOLOM KANAN       --}}
                    {{-- ======================== --}}
                    <div class="col-md-6">

                        {{-- Harga Beli --}}
                        <div class="form-group mb-3">
                            <label for="harga_beli">Harga Beli</label>
                            <input type="number" step="0.01" min="0"
                                class="form-control @error('harga_beli') is-invalid @enderror" id="harga_beli"
                                name="harga_beli" placeholder="Masukkan harga beli"
                                value="{{ old('harga_beli', $dataBarang->harga_beli) }}" required>
                            @error('harga_beli')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Harga Jual --}}
                        <div class="form-group mb-3">
                            <label for="harga_jual">Harga Jual</label>
                            <input type="number" step="0.01" min="0"
                                class="form-control @error('harga_jual') is-invalid @enderror" id="harga_jual"
                                name="harga_jual" placeholder="Masukkan harga jual"
                                value="{{ old('harga_jual', $dataBarang->harga_jual) }}" required>
                            <small class="form-text text-muted">*Mengisi harga jual akan menghitung persentase
                                otomatis</small>
                            @error('harga_jual')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Persentase Keuntungan --}}
                        <div class="form-group mb-3">
                            <label for="persentase_keuntungan">Persentase Keuntungan (%)</label>
                            <input type="number" step="0.01" min="0" max="100"
                                class="form-control @error('persentase_keuntungan') is-invalid @enderror"
                                id="persentase_keuntungan" name="persentase_keuntungan" placeholder="Masukkan persentase"
                                value="{{ old('persentase_keuntungan', $dataBarang->persentase_keuntungan) }}" required>
                            <small class="form-text text-muted">*Mengisi persentase akan menghitung harga jual
                                otomatis</small>
                            @error('persentase_keuntungan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Harga Grosir --}}
                        <div class="form-group mb-3">
                            <label for="harga_grosir">Harga Grosir</label>
                            <input type="number" step="0.01" min="0"
                                class="form-control @error('harga_grosir') is-invalid @enderror" id="harga_grosir"
                                name="harga_grosir" placeholder="Masukkan harga grosir"
                                value="{{ old('harga_grosir', $dataBarang->harga_grosir) }}" required>
                            @error('harga_grosir')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Diskon --}}
                        <div class="form-group mb-3">
                            <label for="diskon">Diskon (%)</label>
                            <input type="number" step="0.01" min="0" max="100"
                                class="form-control @error('diskon') is-invalid @enderror" id="diskon" name="diskon"
                                placeholder="Masukkan diskon" value="{{ old('diskon', $dataBarang->diskon) }}">
                            @error('diskon')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="card-action">
                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="{{ route('barang.index') }}" class="btn btn-danger">Cancel</a>
                </div>
            </form>

        </div>
    </div>
@endsection

@push('custom-js')
    <script>
        $(document).ready(function() {
            // Select2 Kategori Barang
            $('#id_kategori_barang').select2({
                theme: 'bootstrap-5',
                placeholder: $('#id_kategori_barang').data('placeholder'),
                allowClear: false,
                ajax: {
                    url: '{{ route('barang.kategori-barang') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });

            // Select2 Satuan
            $('#id_satuan').select2({
                theme: 'bootstrap-5',
                placeholder: $('#id_satuan').data('placeholder'),
                allowClear: false,
                ajax: {
                    url: '{{ route('barang.satuan') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });

            // Select2 Kategori Penjualan
            $('#id_kategori_penjualan').select2({
                theme: 'bootstrap-5',
                placeholder: $('#id_kategori_penjualan').data('placeholder'),
                allowClear: false,
                ajax: {
                    url: '{{ route('barang.kategori-penjualan') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });

            // ===== Sinkron harga_jual <-> persentase_keuntungan =====
            let isCalculating = false;

            function parseNumber(value) {
                var v = parseFloat(value);
                return isNaN(v) ? 0 : v;
            }

            $('#harga_beli').on('input', function() {
                if (isCalculating) return;
                isCalculating = true;

                const hargaBeli = parseNumber($('#harga_beli').val());
                const hargaJual = parseNumber($('#harga_jual').val());
                const persen = parseNumber($('#persentase_keuntungan').val());

                if (hargaBeli > 0) {
                    if (hargaJual > 0 && persen === 0) {
                        const p = ((hargaJual - hargaBeli) / hargaBeli) * 100;
                        $('#persentase_keuntungan').val(p.toFixed(2));
                    } else if (persen > 0 && hargaJual === 0) {
                        const hj = hargaBeli * (1 + (persen / 100));
                        $('#harga_jual').val(hj.toFixed(2));
                    }
                }

                isCalculating = false;
            });

            $('#harga_jual').on('input', function() {
                if (isCalculating) return;
                isCalculating = true;

                const hargaBeli = parseNumber($('#harga_beli').val());
                const hargaJual = parseNumber($('#harga_jual').val());

                if (hargaBeli > 0 && hargaJual > 0) {
                    const p = ((hargaJual - hargaBeli) / hargaBeli) * 100;
                    $('#persentase_keuntungan').val(p.toFixed(2));
                }

                isCalculating = false;
            });

            $('#persentase_keuntungan').on('input', function() {
                if (isCalculating) return;
                isCalculating = true;

                const hargaBeli = parseNumber($('#harga_beli').val());
                const persen = parseNumber($('#persentase_keuntungan').val());

                if (hargaBeli > 0 && persen >= 0) {
                    const hj = hargaBeli * (1 + (persen / 100));
                    $('#harga_jual').val(hj.toFixed(2));
                }

                isCalculating = false;
            });
        });
    </script>
@endpush
