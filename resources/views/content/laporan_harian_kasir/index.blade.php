@extends('layouts.app')

@section('title', 'Laporan Harian Kasir')

@section('content')
<h1>Laporan Harian Kasir</h1>

{{-- Alert Messages --}}
{{-- @if(session('success')) --}}
{{-- <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div> --}}
{{-- @endif --}}

{{-- @if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif --}}

{{-- FORM INPUT LAPORAN --}}
@if (hasRole(['admin','kasir']))
<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">Data Laporan Harian Kasir</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('laporan_harian_kasir.store') }}" method="POST" id="formLaporan">
            @csrf
            <div class="row">
                {{-- KOLOM KIRI --}}
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="tanggal">Tanggal <span class="text-danger">*</span></label>
                        <input type="date"
                            class="form-control @error('tanggal') is-invalid @enderror"
                            id="tanggal"
                            name="tanggal"
                            value="{{ old('tanggal', $today) }}"
                            min="{{ $yesterday }}"
                            max="{{ $today }}"
                            required>
                        <small class="form-text text-muted">Hanya bisa memilih hari ini atau kemarin</small>
                        @error('tanggal')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="uang_laci">Total Uang Laci <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text"
                                class="form-control currency-input @error('uang_laci') is-invalid @enderror"
                                id="uang_laci"
                                name="uang_laci"
                                placeholder="0"
                                value="{{ old('uang_laci') }}"
                                required>
                        </div>
                        <small class="form-text text-muted">Uang fisik yang ada di laci kasir</small>
                        @error('uang_laci')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="total_konter_cash">Total Penjualan Konter Cash <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text"
                                class="form-control currency-input @error('total_konter_cash') is-invalid @enderror"
                                id="total_konter_cash"
                                name="total_konter_cash"
                                placeholder="0"
                                value="{{ old('total_konter_cash') }}"
                                required>
                        </div>
                        <small class="form-text text-muted">Total penjualan cash menurut sistem</small>
                        @error('total_konter_cash')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Kategori Pembayaran - Kolom Kiri (Separuh Pertama) --}}
                    @php
                        $halfCount = ceil($kategoriPembayaran->count() / 2);
                    @endphp

                    @foreach($kategoriPembayaran->take($halfCount) as $kategori)
                    <div class="form-group mb-3">
                        <label for="kategori_{{ $kategori->id_ktg_pembayaran }}">
                            Total {{ $kategori->nama_pembayaran }}
                        </label>
                        <input type="text"
                            class="form-control kategori-readonly"
                            id="kategori_{{ $kategori->id_ktg_pembayaran }}"
                            value="{{ isset($rekapPenjualan[$kategori->id_ktg_pembayaran]) ? 'Rp ' . number_format($rekapPenjualan[$kategori->id_ktg_pembayaran]->total, 0, ',', '.') : 'Rp 0' }}"
                            readonly>
                        <small class="form-text text-muted">Data otomatis dari sistem</small>
                    </div>
                    @endforeach
                </div>

                {{-- KOLOM KANAN --}}
                <div class="col-md-6">
                    {{-- Kategori Pembayaran - Kolom Kanan (Separuh Kedua) --}}
                    @foreach($kategoriPembayaran->slice($halfCount) as $kategori)
                    <div class="form-group mb-3">
                        <label for="kategori_{{ $kategori->id_ktg_pembayaran }}">
                            Total {{ $kategori->nama_pembayaran }}
                        </label>
                        <input type="text"
                            class="form-control kategori-readonly"
                            id="kategori_{{ $kategori->id_ktg_pembayaran }}"
                            value="{{ isset($rekapPenjualan[$kategori->id_ktg_pembayaran]) ? 'Rp ' . number_format($rekapPenjualan[$kategori->id_ktg_pembayaran]->total, 0, ',', '.') : 'Rp 0' }}"
                            readonly>
                        <small class="form-text text-muted">Data otomatis dari sistem</small>
                    </div>
                    @endforeach

                    <div class="form-group mb-3">
                        <label for="total_member">Total Member</label>
                        <input type="number"
                            class="form-control"
                            id="total_member"
                            value="{{ $totalMember }}"
                            readonly>
                        <small class="form-text text-muted">Member yang bertransaksi hari ini</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="lainnya">Catatan Lainnya</label>
                        <textarea class="form-control @error('lainnya') is-invalid @enderror"
                            id="lainnya"
                            name="lainnya"
                            rows="3"
                            placeholder="Catatan tambahan (opsional)">{{ old('lainnya') }}</textarea>
                        @error('lainnya')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Laporan
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> Reset
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

{{-- TABEL LAPORAN TERBARU --}}
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Data Laporan Harian Terbaru Anda</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="table-laporan-harian">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Uang Laci</th>

                        {{-- Header Dinamis untuk Kategori Pembayaran --}}
                        @foreach($kategoriPembayaran as $kategori)
                        <th>{{ $kategori->nama_pembayaran }}</th>
                        @endforeach

                        <th>Konter Cash</th>
                        <th>Selisih</th>
                        <th>Keterangan</th>
                        <th>Member</th>
                        <th>Lainnya</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // ============================================
    // CURRENCY FORMATTING
    // ============================================

    // Function untuk format ke Rupiah (1000000 -> 1.000.000)
    function formatRupiah(value) {
        // Hapus semua karakter non-digit
        let number = value.replace(/\D/g, '');

        // Jangan format jika kosong
        if (!number) return '';

        // Format dengan pemisah ribuan (titik)
        return number.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Function untuk remove format (1.000.000 -> 1000000)
    function removeFormat(value) {
        return value.replace(/\./g, '');
    }

    // Apply formatting saat user mengetik
    $('.currency-input').on('input', function() {
        let cursorPosition = this.selectionStart;
        let oldLength = $(this).val().length;
        let value = $(this).val();
        let formatted = formatRupiah(value);

        $(this).val(formatted);

        // Maintain cursor position
        let newLength = formatted.length;
        let newCursorPosition = cursorPosition + (newLength - oldLength);
        this.setSelectionRange(newCursorPosition, newCursorPosition);
    });

    // Sebelum submit, convert format ke angka murni
    $('#formLaporan').on('submit', function(e) {
        // Ambil nilai yang sudah diformat
        let uangLaci = removeFormat($('#uang_laci').val());
        let konterCash = removeFormat($('#total_konter_cash').val());

        // Validasi
        if (!uangLaci || uangLaci === '0' || uangLaci === '') {
            alert('Total Uang Laci harus diisi!');
            e.preventDefault();
            return false;
        }

        if (!konterCash || konterCash === '0' || konterCash === '') {
            alert('Total Penjualan Konter Cash harus diisi!');
            e.preventDefault();
            return false;
        }

        // Set nilai bersih (tanpa titik) ke input sebelum submit
        $('#uang_laci').val(uangLaci);
        $('#total_konter_cash').val(konterCash);

        return true;
    });

    // ============================================
    // VALIDASI TANGGAL
    // ============================================

    const today = new Date('{{ $today }}');
    const yesterday = new Date('{{ $yesterday }}');

    $('#tanggal').on('input', function() {
        const selectedDate = new Date($(this).val());

        if (selectedDate < yesterday || selectedDate > today) {
            alert('Tanggal hanya boleh dipilih hari ini atau kemarin!');
            $(this).val('{{ $today }}');
        }
    });

    // ============================================
    // AUTO-UPDATE DATA SAAT TANGGAL BERUBAH
    // ============================================

    $('#tanggal').on('change', function() {
        const tanggal = $(this).val();

        if (tanggal) {
            // Show loading indicator
            $('.kategori-readonly').val('Loading...');

            $.ajax({
                url: '{{ route("laporan_harian_kasir.get-data") }}',
                method: 'GET',
                data: { tanggal: tanggal },
                success: function(response) {
                    console.log('Response:', response); // Debug

                    if (response.success) {
                        // Update semua field kategori pembayaran
                        @foreach($kategoriPembayaran as $kategori)
                        if (response.data['kategori_{{ $kategori->id_ktg_pembayaran }}'] !== undefined) {
                            $('#kategori_{{ $kategori->id_ktg_pembayaran }}').val('Rp ' + response.data['kategori_{{ $kategori->id_ktg_pembayaran }}']);
                        } else {
                            $('#kategori_{{ $kategori->id_ktg_pembayaran }}').val('Rp 0');
                        }
                        @endforeach

                        // Update total member
                        $('#total_member').val(response.data.total_member);
                    } else {
                        alert('Gagal mengambil data: ' + (response.message || 'Unknown error'));
                        $('.kategori-readonly').val('Rp 0');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Ajax error:', xhr.responseJSON); // Debug

                    let errorMsg = 'Gagal mengambil data.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }

                    alert(errorMsg + ' Silakan refresh halaman.');
                    $('.kategori-readonly').val('Rp 0');
                }
            });
        }
    });

    // ============================================
    // DATATABLES
    // ============================================

    $('#table-laporan-harian').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('laporan_harian_kasir.index') }}",
            type: 'GET',
            data: function(d) {
                // Tambahkan parameter untuk identifikasi ajax request
                d.ajax = 1;
            },
            error: function(xhr, error, code) {
                console.log('DataTables Ajax error:', xhr);
                console.log('Status:', xhr.status);
                console.log('Response:', xhr.responseJSON);

                if (xhr.responseJSON && xhr.responseJSON.error) {
                    alert('Error: ' + xhr.responseJSON.error);
                } else if (xhr.status === 500) {
                    alert('Terjadi kesalahan server. Silakan cek log atau refresh halaman.');
                } else {
                    alert('Terjadi kesalahan saat memuat data. Silakan refresh halaman.');
                }
            }
        },
        columns: [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            {
                data: 'tanggal',
                name: 'tanggal',
                orderable: true,
                searchable: true
            },
            {
                data: 'uang_laci',
                name: 'uang_laci',
                orderable: true,
                searchable: false,
                className: 'text-end'
            },
            @foreach($kategoriPembayaran as $kategori)
            {
                data: 'kategori_{{ $kategori->id_ktg_pembayaran }}',
                name: 'kategori_{{ $kategori->id_ktg_pembayaran }}',
                orderable: true,
                searchable: false,
                className: 'text-end',
                defaultContent: 'Rp 0'
            },
            @endforeach
            {
                data: 'total_konter_cash',
                name: 'total_konter_cash',
                orderable: true,
                searchable: false,
                className: 'text-end'
            },
            {
                data: 'selisih',
                name: 'selisih',
                orderable: true,
                searchable: false,
                className: 'text-end'
            },
            {
                data: 'keterangan',
                name: 'keterangan',
                orderable: true,
                searchable: false
            },
            {
                data: 'total_member',
                name: 'total_member',
                orderable: true,
                searchable: false,
                className: 'text-center'
            },
            {
                data: 'lainnya',
                name: 'lainnya',
                orderable: true,
                searchable: false,
                defaultContent: '-'
            }
        ],
        order: [[1, 'desc']], // Sort by tanggal descending
        language: {
            processing: "Memproses...",
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            loadingRecords: "Memuat...",
            zeroRecords: "Tidak ada data yang ditemukan",
            emptyTable: "Belum ada data laporan",
            paginate: {
                first: "Pertama",
                previous: "Sebelumnya",
                next: "Selanjutnya",
                last: "Terakhir"
            }
        }
    });

    // ============================================
    // AUTO HIDE ALERT
    // ============================================

    setTimeout(() => {
        $('.alert').fadeOut('slow');
    }, 3000);
});
</script>
@endpush
