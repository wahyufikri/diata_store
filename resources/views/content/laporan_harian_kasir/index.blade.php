@extends('layouts.app')

@section('title', 'Laporan Harian Kasir')

@section('content')
    <h1>Laporan Harian Kasir</h1>

    {{-- FORM INPUT LAPORAN --}}
    @if (hasRole(['kasir']))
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
                                <input type="date" class="form-control @error('tanggal') is-invalid @enderror"
                                    id="tanggal" name="tanggal" value="{{ old('tanggal', $today) }}"
                                    min="{{ $yesterday }}" max="{{ $today }}" required>
                                <small class="form-text text-muted">Hanya bisa memilih hari ini atau kemarin</small>
                                @error('tanggal')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="uang_laci">Total Uang Laci <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control currency-input @error('uang_laci') is-invalid @enderror"
                                    id="uang_laci" name="uang_laci" placeholder="0" value="{{ old('uang_laci') }}" required>
                                <small class="form-text text-muted">Uang fisik yang ada di laci kasir</small>
                                @error('uang_laci')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="total_konter_cash">Total Penjualan Konter Cash <span
                                        class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control currency-input @error('total_konter_cash') is-invalid @enderror"
                                    id="total_konter_cash" name="total_konter_cash" placeholder="0"
                                    value="{{ old('total_konter_cash') }}" required>
                                <small class="form-text text-muted">Total penjualan cash menurut sistem</small>
                                @error('total_konter_cash')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Kategori Pembayaran - Kolom Kiri (Separuh Pertama) --}}
                            @php
                                $halfCount = ceil($kategoriPembayaran->count() / 2);
                            @endphp

                            @foreach ($kategoriPembayaran->take($halfCount) as $kategori)
                                <div class="form-group mb-3">
                                    <label for="kategori_{{ $kategori->id_ktg_pembayaran }}">
                                        Total {{ $kategori->nama_pembayaran }}
                                    </label>
                                    <input type="text" class="form-control kategori-readonly"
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
                            @foreach ($kategoriPembayaran->slice($halfCount) as $kategori)
                                <div class="form-group mb-3">
                                    <label for="kategori_{{ $kategori->id_ktg_pembayaran }}">
                                        Total {{ $kategori->nama_pembayaran }}
                                    </label>
                                    <input type="text" class="form-control kategori-readonly"
                                        id="kategori_{{ $kategori->id_ktg_pembayaran }}"
                                        value="{{ isset($rekapPenjualan[$kategori->id_ktg_pembayaran]) ? 'Rp ' . number_format($rekapPenjualan[$kategori->id_ktg_pembayaran]->total, 0, ',', '.') : 'Rp 0' }}"
                                        readonly>
                                    <small class="form-text text-muted">Data otomatis dari sistem</small>
                                </div>
                            @endforeach

                            <div class="form-group mb-3">
                                <label for="total_member">Total Member</label>
                                <input type="number" class="form-control" id="total_member" value="{{ $totalMember }}"
                                    readonly>
                                <small class="form-text text-muted">Member yang bertransaksi hari ini</small>
                            </div>

                            <div class="form-group mb-3">
                                <label for="lainnya">Catatan Lainnya</label>
                                <textarea class="form-control @error('lainnya') is-invalid @enderror" id="lainnya" name="lainnya" rows="3"
                                    placeholder="Catatan tambahan (opsional)">{{ old('lainnya') }}</textarea>
                                @error('lainnya')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary" id="btn-simpan">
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

    {{-- MODAL UNIVERSAL UNTUK PENYESUAIAN --}}
    <div class="modal fade" id="modalPenyesuaian" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle"></i> <span id="modal-title-text">Selisih Kas</span>
                    </h5>
                </div>

                <div class="modal-body">
                    <div class="alert alert-warning">
                        <strong>Kekurangan:</strong>
                        <span id="text-selisih" class="text-danger fw-bold fs-5"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Apakah akan dilakukan penyesuaian?</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis_tindakan" id="radio_sesuaikan"
                                value="sesuaikan">
                            <label class="form-check-label" for="radio_sesuaikan">
                                Ya, saya akan menyesuaikan
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis_tindakan" id="radio_tidak"
                                value="tidak" checked>
                            <label class="form-check-label" for="radio_tidak">
                                Tidak, catat saja
                            </label>
                        </div>
                    </div>

                    <div id="form_penyesuaian" style="display:none;">
                        <hr>
                        <div class="mb-3">
                            <label for="nominal_penyesuaian" class="form-label">
                                Jumlah yang akan disesuaikan <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control currency-input-modal" id="nominal_penyesuaian"
                                    placeholder="0" value="{{ number_format($nominal_penyesuaian ?? 0, 0, ',', '.') }}">
                            </div>
                            <small class="text-muted">
                                Maksimal: <span id="max_penyesuaian"></span>
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan (opsional)</label>
                            <textarea class="form-control" id="keterangan_penyesuaian" rows="2" placeholder="Catatan penyesuaian..."></textarea>
                        </div>

                        <div class="alert alert-info">
                            <small>
                                <i class="fas fa-info-circle"></i>
                                Penyesuaian akan tercatat atas nama: <strong>{{ Auth::user()->name }}</strong>
                            </small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="btn-batal-modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="btn-konfirmasi-penyesuaian">
                        <i class="fas fa-check"></i> Konfirmasi
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- CARD FILTER & STATISTIK UNTUK SPV --}}
    @if (Auth::user()->detailUser && Auth::user()->detailUser->role === 'spv')
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    Filter & Statistik Laporan
                </h5>
            </div>
            <div class="card-body">
                <div class="row align-items-end">
                    {{-- Filter Tanggal --}}
                    <div class="col-md-3">
                        <label for="filter_tanggal_dari" class="form-label">Tanggal Dari</label>
                        <input type="date" class="form-control" id="filter_tanggal_dari">
                    </div>
                    <div class="col-md-3">
                        <label for="filter_tanggal_sampai" class="form-label">Tanggal Sampai</label>
                        <input type="date" class="form-control" id="filter_tanggal_sampai">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" class="btn btn-primary me-2" id="btn-filter">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <button type="button" class="btn btn-secondary" id="btn-reset-filter">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                    </div>
                </div>

                <hr class="my-4">

                {{-- Statistik Selisih --}}
                <div class="row">
                    <div class="col-md-3">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <h6 class="text-muted mb-2">Total Selisih Positif</h6>
                                <h3 class="text-success mb-0" id="total-selisih-positif">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-danger">
                            <div class="card-body text-center">
                                <h6 class="text-muted mb-2">Total Selisih Negatif</h6>
                                <h3 class="text-danger mb-0" id="total-selisih-negatif">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <h6 class="text-muted mb-2">Total Laporan</h6>
                                <h3 class="text-primary mb-0" id="total-laporan">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-info">
                            <div class="card-body text-center">
                                <h6 class="text-muted mb-2">Selisih Bersih</h6>
                                <h3 class="mb-0" id="selisih-bersih">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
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
                            @if (Auth::user()->detailUser && Auth::user()->detailUser->role === 'spv')
                                <th>Nama Kasir</th>
                            @endif
                            <th>Tanggal</th>
                            <th>Uang Laci</th>

                            @foreach ($kategoriPembayaran as $kategori)
                                <th>{{ $kategori->nama_pembayaran }}</th>
                            @endforeach

                            <th>Konter Cash</th>
                            <th>Selisih awal</th>
                            <th>Selisih</th>
                            <th>Keterangan</th>
                            <th>Member</th>
                            <th>Lainnya</th>
                            <th>Aksi</th>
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
            'use strict';

            // ============================================
            // CURRENCY FORMATTING
            // ============================================

            function formatRupiah(value) {
                let number = value.replace(/\D/g, '');
                if (!number) return '';
                return number.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            function removeFormat(value) {
                if (!value) return '0';
                return value.toString().replace(/\D/g, '');
            }

            $('.currency-input').on('input', function() {
                let cursorPosition = this.selectionStart;
                let oldLength = $(this).val().length;
                let value = $(this).val();
                let formatted = formatRupiah(value);

                $(this).val(formatted);

                let newLength = formatted.length;
                let newCursorPosition = cursorPosition + (newLength - oldLength);
                this.setSelectionRange(newCursorPosition, newCursorPosition);
            });

            $(document).on('input', '.currency-input-modal', function() {
                let cursorPosition = this.selectionStart;
                let oldLength = $(this).val().length;
                let value = $(this).val();
                let formatted = formatRupiah(value);

                $(this).val(formatted);

                let newLength = formatted.length;
                let newCursorPosition = cursorPosition + (newLength - oldLength);
                this.setSelectionRange(newCursorPosition, newCursorPosition);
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
                    $('.kategori-readonly').val('Loading...');

                    $.ajax({
                        url: '{{ route('laporan_harian_kasir.get-data') }}',
                        method: 'GET',
                        data: {
                            tanggal: tanggal
                        },
                        success: function(response) {
                            if (response.success) {
                                @foreach ($kategoriPembayaran as $kategori)
                                    if (response.data[
                                            'kategori_{{ $kategori->id_ktg_pembayaran }}'] !==
                                        undefined) {
                                        $('#kategori_{{ $kategori->id_ktg_pembayaran }}').val(
                                            'Rp ' + response.data[
                                                'kategori_{{ $kategori->id_ktg_pembayaran }}'
                                            ]);
                                    } else {
                                        $('#kategori_{{ $kategori->id_ktg_pembayaran }}').val(
                                            'Rp 0');
                                    }
                                @endforeach

                                $('#total_member').val(response.data.total_member);
                            }
                        },
                        error: function(xhr) {
                            alert('Gagal mengambil data. Silakan refresh halaman.');
                            $('.kategori-readonly').val('Rp 0');
                        }
                    });
                }
            });

            // ============================================
            // VARIABEL GLOBAL - SINGLE SOURCE OF TRUTH
            // ============================================

            let modalMode = '';
            let selisihGlobal = 0;
            let idLaporanGlobal = null;
            let isProcessing = false;
            let ajaxRequest = null;

            // ============================================
            // HANDLE SUBMIT FORM LAPORAN
            // ============================================

            $('#formLaporan').on('submit', function(e) {
                e.preventDefault();

                let uangLaci = parseInt(removeFormat($('#uang_laci').val()));
                let konterCash = parseInt(removeFormat($('#total_konter_cash').val()));

                if (!uangLaci || uangLaci === 0 || isNaN(uangLaci)) {
                    alert('Total Uang Laci harus diisi!');
                    return false;
                }

                if (!konterCash || konterCash === 0 || isNaN(konterCash)) {
                    alert('Total Penjualan Konter Cash harus diisi!');
                    return false;
                }

                let cashSistem = 0;
                @foreach ($kategoriPembayaran as $kategori)
                    @if (stripos($kategori->nama_pembayaran, 'cash') !== false || stripos($kategori->nama_pembayaran, 'tunai') !== false)
                        cashSistem += parseInt(removeFormat($(
                            '#kategori_{{ $kategori->id_ktg_pembayaran }}').val())) || 0;
                    @endif
                @endforeach

                selisihGlobal = uangLaci - (konterCash + cashSistem);

                console.log('📝 SUBMIT FORM - Selisih:', selisihGlobal);

                if (selisihGlobal < 0) {
                    modalMode = 'submit';
                    bukaModalPenyesuaian(Math.abs(selisihGlobal), 'Uang Kurang');
                    $('#uang_laci').data('nilai-murni', uangLaci);
                    $('#total_konter_cash').data('nilai-murni', konterCash);
                    return false;
                }

                $('#uang_laci').val(uangLaci);
                $('#total_konter_cash').val(konterCash);
                this.submit();
            });

            // ============================================
            // HANDLE KLIK TOMBOL SESUAIKAN - SINGLE HANDLER
            // ============================================

            $(document).on('click', '.btn-penyesuaian', function(e) {
                e.preventDefault();
                e.stopImmediatePropagation();

                // CRITICAL: Cek flag processing
                if (isProcessing) {
                    console.warn('⛔ BLOCKED: Already processing');
                    return false;
                }

                let $btn = $(this);
                let idLaporan = $btn.data('id');
                let selisih = parseInt($btn.data('selisih'));

                console.log('🔘 KLIK SESUAIKAN - ID:', idLaporan, 'Selisih:', selisih);

                // Disable tombol immediately
                $btn.prop('disabled', true);

                modalMode = 'edit';
                idLaporanGlobal = idLaporan;
                selisihGlobal = selisih;

                bukaModalPenyesuaian(Math.abs(selisih), 'Penyesuaian Kas');

                // Re-enable setelah modal muncul
                setTimeout(() => {
                    $btn.prop('disabled', false);
                }, 500);
            });

            // ============================================
            // FUNGSI BUKA MODAL
            // ============================================

            function bukaModalPenyesuaian(nominalKurang, titleText) {
                console.log('🪟 MODAL OPEN - Mode:', modalMode, 'Nominal:', nominalKurang);

                $('#modal-title-text').text(titleText);
                $('#text-selisih').text('Rp ' + nominalKurang.toLocaleString('id-ID'));
                $('#max_penyesuaian').text('Rp ' + nominalKurang.toLocaleString('id-ID'));

                $('input[name="jenis_tindakan"]').prop('checked', false);
                $('#radio_tidak').prop('checked', true);
                $('#form_penyesuaian').hide();
                let nominalFormatted = formatRupiah(nominalKurang.toString());
                $('#nominal_penyesuaian').val(nominalFormatted);
                $('#keterangan_penyesuaian').val('');

                $('#modalPenyesuaian').data('max-selisih', nominalKurang);
                $('#modalPenyesuaian').modal('show');
            }

            // ============================================
            // TOGGLE FORM PENYESUAIAN
            // ============================================

            $('input[name="jenis_tindakan"]').on('change', function() {
                if ($(this).val() === 'sesuaikan') {
                    $('#form_penyesuaian').slideDown();
                } else {
                    $('#form_penyesuaian').slideUp();
                }
            });

            // ============================================
            // KONFIRMASI MODAL - SINGLE HANDLER
            // ============================================

            $('#btn-konfirmasi-penyesuaian').one('click', function handler() {
                // CRITICAL: Cek flag processing
                if (isProcessing) {
                    console.warn('⛔ BLOCKED: Already processing confirmation');
                    // Re-bind untuk click berikutnya
                    $('#btn-konfirmasi-penyesuaian').one('click', handler);
                    return false;
                }

                let aksi = $('input[name="jenis_tindakan"]:checked').val();
                let nominal = 0;
                let keterangan = '';

                if (aksi === 'sesuaikan') {
                    nominal = parseInt(removeFormat($('#nominal_penyesuaian').val()));
                    keterangan = $('#keterangan_penyesuaian').val();
                    let maxSelisih = $('#modalPenyesuaian').data('max-selisih');

                    if (!nominal || nominal <= 0 || isNaN(nominal)) {
                        alert('Nominal penyesuaian wajib diisi');
                        // Re-bind
                        $('#btn-konfirmasi-penyesuaian').one('click', handler);
                        return false;
                    }

                    if (nominal > maxSelisih) {
                        alert('Nominal penyesuaian tidak boleh melebihi kekurangan');
                        // Re-bind
                        $('#btn-konfirmasi-penyesuaian').one('click', handler);
                        return false;
                    }
                }

                console.log('✅ KONFIRMASI - Mode:', modalMode, 'Aksi:', aksi, 'Nominal:', nominal);

                // Tutup modal
                $('#modalPenyesuaian').modal('hide');

                // Proses sesuai mode
                setTimeout(() => {
                    if (modalMode === 'submit') {
                        prosesSubmitLaporan(aksi, nominal, keterangan);
                    } else if (modalMode === 'edit') {
                        prosesEditPenyesuaian(aksi, nominal, keterangan);
                    }

                    // Re-bind untuk next time
                    $('#btn-konfirmasi-penyesuaian').one('click', handler);
                }, 300);
            });

            // ============================================
            // PROSES SUBMIT LAPORAN
            // ============================================

            function prosesSubmitLaporan(aksi, nominal, keterangan) {
                console.log('💾 PROSES SUBMIT');

                $('#formLaporan').find('input[name="penyesuaian_nominal"]').remove();
                $('#formLaporan').find('input[name="penyesuaian_keterangan"]').remove();

                if (aksi === 'sesuaikan') {
                    $('<input>').attr({
                        type: 'hidden',
                        name: 'penyesuaian_nominal',
                        value: nominal
                    }).appendTo('#formLaporan');

                    $('<input>').attr({
                        type: 'hidden',
                        name: 'penyesuaian_keterangan',
                        value: keterangan || 'Penyesuaian kas saat input laporan'
                    }).appendTo('#formLaporan');
                }

                let uangLaci = $('#uang_laci').data('nilai-murni');
                let konterCash = $('#total_konter_cash').data('nilai-murni');

                $('#uang_laci').val(uangLaci);
                $('#total_konter_cash').val(konterCash);

                $('#formLaporan')[0].submit();
            }

            // ============================================
            // PROSES EDIT PENYESUAIAN - CRITICAL FIX
            // ============================================

            function prosesEditPenyesuaian(aksi, nominal, keterangan) {
                if (aksi === 'tidak') {
                    console.log('❌ User cancel penyesuaian');
                    return;
                }

                // CRITICAL: Double check processing flag
                if (isProcessing) {
                    console.error('⛔ ABORT: isProcessing = true');
                    return;
                }

                // CRITICAL: Cancel previous request
                if (ajaxRequest && ajaxRequest.readyState !== 4) {
                    console.warn('⚠️ Aborting previous request');
                    ajaxRequest.abort();
                }

                // SET FLAG IMMEDIATELY
                isProcessing = true;

                console.group('🌐 AJAX PENYESUAIAN');
                console.log('⏰ Time:', new Date().toISOString());
                console.log('📋 ID:', idLaporanGlobal);
                console.log('💰 Nominal:', nominal);
                console.log('📝 Keterangan:', keterangan);

                // Disable ALL buttons
                $('.btn-penyesuaian').prop('disabled', true);
                $('#btn-konfirmasi-penyesuaian').prop('disabled', true);
                $('#btn-batal-modal').prop('disabled', true);

                ajaxRequest = $.ajax({
                    url: '/laporan-harian-kasir/' + idLaporanGlobal + '/penyesuaian',
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        nominal: nominal,
                        keterangan: keterangan || 'Penyesuaian kas'
                    },
                    timeout: 15000,
                    cache: false,
                    beforeSend: function(jqXHR, settings) {
                        console.log('📤 Sending...');
                        console.log('URL:', settings.url);
                        console.log('Data:', settings.data);

                        $('#btn-konfirmasi-penyesuaian').html(
                            '<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
                    },
                    success: function(response) {
                        console.log('✅ Success:', response);
                        console.groupEnd();

                        let alertHtml = `
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Berhasil!</strong> ${response.message}
                        Selisih: ${response.data.selisih_formatted}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;

                        $('.alert-success').remove();
                        $('h1').after(alertHtml);

                        // Reload table
                        table.ajax.reload(null, false);

                        setTimeout(() => {
                            $('.alert').fadeOut('slow');
                        }, 5000);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error('❌ Error:', {
                            status: jqXHR.status,
                            textStatus: textStatus,
                            errorThrown: errorThrown,
                            response: jqXHR.responseJSON
                        });
                        console.groupEnd();

                        if (textStatus === 'abort') {
                            console.log('Request was aborted');
                            return;
                        }

                        let errorMsg = 'Terjadi kesalahan';
                        if (jqXHR.responseJSON && jqXHR.responseJSON.error) {
                            errorMsg = jqXHR.responseJSON.error;
                        }

                        alert('Error: ' + errorMsg);
                    },
                    complete: function(jqXHR, textStatus) {
                        console.log('🏁 Complete. Status:', textStatus);

                        ajaxRequest = null;

                        // CRITICAL: Delay before enabling buttons (debounce)
                        setTimeout(() => {
                            isProcessing = false;
                            $('.btn-penyesuaian').prop('disabled', false);
                            $('#btn-konfirmasi-penyesuaian')
                                .prop('disabled', false)
                                .html('<i class="fas fa-check"></i> Konfirmasi');
                            $('#btn-batal-modal').prop('disabled', false);

                            console.log('🔓 Processing unlocked');
                        }, 2000);
                    }
                });
            }

            // ============================================
            // BATAL MODAL
            // ============================================

            $('#btn-batal-modal').on('click', function() {
                if (ajaxRequest) {
                    ajaxRequest.abort();
                }
                $('#modalPenyesuaian').modal('hide');
            });

            // ============================================
            // MODAL CLOSE EVENT
            // ============================================

            $('#modalPenyesuaian').on('hidden.bs.modal', function() {
                console.log('🚪 Modal closed');

                modalMode = '';
                selisihGlobal = 0;
                idLaporanGlobal = null;

                if ($('#uang_laci').data('nilai-murni')) {
                    let uangLaci = $('#uang_laci').data('nilai-murni');
                    let konterCash = $('#total_konter_cash').data('nilai-murni');

                    $('#uang_laci').val(formatRupiah(uangLaci.toString()));
                    $('#total_konter_cash').val(formatRupiah(konterCash.toString()));

                    $('#uang_laci').removeData('nilai-murni');
                    $('#total_konter_cash').removeData('nilai-murni');
                }
            });

            // ============================================
            // DATATABLES
            // ============================================

            let table = $('#table-laporan-harian').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('laporan_harian_kasir.index') }}",
                    type: 'GET',
                    data: function(d) {
                        d.ajax = 1;
                        @if (Auth::user()->detailUser && Auth::user()->detailUser->role === 'spv')
                            d.tanggal_dari = $('#filter_tanggal_dari').val();
                            d.tanggal_sampai = $('#filter_tanggal_sampai').val();
                        @endif
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },

                    @if (Auth::user()->detailUser && Auth::user()->detailUser->role === 'spv')
                        {
                            data: 'kasir',
                            name: 'kasir'
                        }, // ← Kolom kasir untuk SPV
                    @endif

                    {
                        data: 'tanggal',
                        name: 'tanggal'
                    },
                    {
                        data: 'uang_laci',
                        name: 'uang_laci',
                        className: 'text-end'
                    },

                    @foreach ($kategoriPembayaran as $kategori)
                        {
                            data: 'kategori_{{ $kategori->id_ktg_pembayaran }}',
                            name: 'kategori_{{ $kategori->id_ktg_pembayaran }}',
                            className: 'text-end',
                            defaultContent: 'Rp 0'
                        },
                    @endforeach

                    {
                        data: 'total_konter_cash',
                        name: 'total_konter_cash',
                        className: 'text-end'
                    },
                    {
                        data: 'selisih_awal',
                        name: 'selisih_awal',
                        className: 'text-end'
                    },
                    {
                        data: 'selisih',
                        name: 'selisih',
                        className: 'text-end'
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan'
                    },
                    {
                        data: 'total_member',
                        name: 'total_member',
                        className: 'text-center'
                    },
                    {
                        data: 'lainnya',
                        name: 'lainnya',
                        defaultContent: '-'
                    },
                    {
                        data: 'aksi',
                        name: 'aksi',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    }
                ],
                order: [
                    [
                        @if (Auth::user()->role === 'spv')
                            2 // Kolom tanggal index ke-2 (karena ada kolom kasir)
                        @else
                            1 // Kolom tanggal index ke-1 (tidak ada kolom kasir)
                        @endif , 'desc'
                    ]
                ],
                language: {
                    processing: "Memproses...",
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data",
                    zeroRecords: "Tidak ada data",
                    emptyTable: "Belum ada laporan",
                    paginate: {
                        first: "Pertama",
                        previous: "Sebelumnya",
                        next: "Selanjutnya",
                        last: "Terakhir"
                    }
                }
            });

            // Auto hide alert
            setTimeout(() => {
                $('.alert').fadeOut('slow');
            }, 3000);

            // ============================================
            // FUNGSI LOAD STATISTIK (KHUSUS SPV)
            // ============================================

            @if (Auth::user()->detailUser && Auth::user()->detailUser->role === 'spv')
                function loadStatistik() {
                    let tanggalDari = $('#filter_tanggal_dari').val();
                    let tanggalSampai = $('#filter_tanggal_sampai').val();

                    // Validasi tanggal
                    if (new Date(tanggalDari) > new Date(tanggalSampai)) {
                        alert('Tanggal dari tidak boleh lebih besar dari tanggal sampai!');
                        return;
                    }

                    // Show loading
                    $('#total-selisih-positif').html('<i class="fas fa-spinner fa-spin"></i>');
                    $('#total-selisih-negatif').html('<i class="fas fa-spinner fa-spin"></i>');
                    $('#total-laporan').html('<i class="fas fa-spinner fa-spin"></i>');
                    $('#selisih-bersih').html('<i class="fas fa-spinner fa-spin"></i>');

                    $.ajax({
                        url: '{{ route('laporan_harian_kasir.statistik') }}',
                        method: 'GET',
                        data: {
                            tanggal_dari: tanggalDari,
                            tanggal_sampai: tanggalSampai
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#total-selisih-positif').html(response.data
                                    .total_selisih_positif_formatted);
                                $('#total-selisih-negatif').html(response.data
                                    .total_selisih_negatif_formatted);
                                $('#total-laporan').html(response.data.total_laporan);

                                // Warna selisih bersih
                                let selisihBersih = response.data.selisih_bersih;
                                let colorClass = selisihBersih > 0 ? 'text-success' :
                                    (selisihBersih < 0 ? 'text-danger' : 'text-muted');

                                $('#selisih-bersih')
                                    .removeClass('text-success text-danger text-muted')
                                    .addClass(colorClass)
                                    .html(response.data.selisih_bersih_formatted);
                            }
                        },
                        error: function(xhr) {
                            alert('Gagal mengambil statistik. Silakan refresh halaman.');
                            $('#total-selisih-positif').html('Rp 0');
                            $('#total-selisih-negatif').html('Rp 0');
                            $('#total-laporan').html('0');
                            $('#selisih-bersih').html('Rp 0');
                        }
                    });
                }

                // Event handler filter
                $('#btn-filter').on('click', function() {
                    loadStatistik();

                    // Reload tabel dengan filter tanggal
                    table.ajax.reload();
                });

                $('#btn-reset-filter').on('click', function() {
                    $('#filter_tanggal_dari').val('{{ now()->startOfMonth()->format('Y-m-d') }}');
                    $('#filter_tanggal_sampai').val('{{ now()->format('Y-m-d') }}');
                    loadStatistik();
                    table.ajax.reload();
                });

                // Load statistik saat halaman pertama kali dimuat
                loadStatistik();
            @endif
        });
    </script>
@endpush
