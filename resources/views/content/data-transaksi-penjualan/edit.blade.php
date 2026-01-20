@extends('layouts.app')

@section('title', 'Edit Transaksi Penjualan')

@section('content')

    <div class="container-fluid px-4">
        {{-- HEADER --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h2 class="fw-bold text-dark mb-2">Edit Transaksi Penjualan</h2>
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-primary fs-6 px-3 py-2">{{ $penjualan->no_nota ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('data-penjualan.show', $penjualan->id_penjualan) }}"
                            class="btn btn-outline-secondary">
                            <i class="fa fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('data-penjualan.update', $penjualan->id_penjualan) }}" method="POST" id="formEditPenjualan">
            @csrf
            @method('PUT')

            {{-- INFORMASI TRANSAKSI --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-primary text-white border-0">
                            <h5 class="mb-0 fw-bold">Informasi Transaksi</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label fw-bold">No Nota</label>
                                    <input type="text" class="form-control" value="{{ $penjualan->no_nota }}" readonly>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label fw-bold">Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control"
                                        value="{{ $penjualan->tanggal }}" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label fw-bold">Pelanggan</label>
                                    <select name="id_member" id="selectPelanggan" class="form-select" style="width: 100%">
                                        <option value="">Non Member</option>
                                        @foreach ($members as $member)
                                            <option value="{{ $member->id_member }}"
                                                {{ $penjualan->id_member == $member->id_member ? 'selected' : '' }}>
                                                {{ $member->nama_lengkap }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label fw-bold">Metode Bayar</label>
                                    <select name="id_ktg_pembayaran" class="form-select" required>
                                        @foreach ($ktgPembayaran as $ktg)
                                            <option value="{{ $ktg->id_ktg_pembayaran }}"
                                                {{ $penjualan->id_ktg_pembayaran == $ktg->id_ktg_pembayaran ? 'selected' : '' }}>
                                                {{ $ktg->nama_pembayaran }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAMBAH PRODUK BARU --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm border-success">
                        <div class="card-header bg-success text-white border-0">
                            <h5 class="mb-0 fw-bold"><i class="fa fa-plus-circle me-2"></i>Tambah Produk</h5>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-end">
                                <!-- Select Kode Barang -->
                                <div class="col-md-3 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">Kode Barang</label>
                                    <select id="selectKodeProduk" class="form-select" style="width: 100%">
                                        <option value="">-- Kode Barang --</option>
                                        @foreach ($barangs as $barang)
                                            <option value="{{ $barang->id_barang }}"
                                                data-harga="{{ $barang->harga_jual }}"
                                                data-stok="{{ $barang->stok->sum('jumlah_stok') }}">
                                                {{ $barang->kode_barang }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Select Nama Produk -->
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">Nama Produk</label>
                                    <select id="selectProduk" class="form-select" style="width: 100%">
                                        <option value="">-- Nama Produk --</option>
                                        @foreach ($barangs as $barang)
                                            <option value="{{ $barang->id_barang }}"
                                                data-harga="{{ $barang->harga_jual }}"
                                                data-stok="{{ $barang->stok->sum('jumlah_stok') }}">
                                                {{ $barang->nama_barang }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">Qty</label>
                                    <input type="number" id="inputQty" class="form-control" min="1" step="0.01"
                                        value="1">
                                </div>

                                <div class="col-md-2 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">Harga</label>

                                    <!-- DISPLAY -->
                                    <input type="text" id="inputHargaDisplay" class="form-control" readonly>

                                    <!-- VALUE ASLI -->
                                    <input type="hidden" id="inputHarga">
                                </div>


                                <div class="col-md-1">
                                    <button type="button" id="btnTambahProduk" class="btn btn-success w-100">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- DETAIL BARANG --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 fw-bold">Detail Barang</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" id="tableDetail">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%" class="text-center">No</th>
                                            <th width="30%">Nama Barang</th>
                                            <th width="12%" class="text-center">Qty</th>
                                            <th width="15%" class="text-end">Harga Satuan</th>
                                            <th width="13%" class="text-end">Diskon Item</th>
                                            <th width="18%" class="text-end">Subtotal</th>
                                            <th width="7%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bodyDetail">
                                        @forelse ($penjualan->detailPenjualan as $detail)
                                            <tr data-id="{{ $detail->id_dtl_penjualan }}">
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="fw-bold">{{ $detail->barang->nama_barang ?? '-' }}</div>
                                                    <small
                                                        class="text-muted">{{ $detail->barang->kode_barang ?? '' }}</small>
                                                    <input type="hidden"
                                                        name="details[{{ $loop->index }}][id_dtl_penjualan]"
                                                        value="{{ $detail->id_dtl_penjualan }}">
                                                    <input type="hidden" name="details[{{ $loop->index }}][id_barang]"
                                                        value="{{ $detail->id_barang }}">
                                                    <input type="hidden" class="detail-nama"
                                                        value="{{ $detail->barang->nama_barang ?? '' }}">
                                                    <input type="hidden" class="detail-kode"
                                                        value="{{ $detail->barang->kode_barang ?? '' }}">
                                                </td>
                                                <td class="text-center">
                                                    <input type="number" name="details[{{ $loop->index }}][qty]"
                                                        class="form-control form-control-sm text-center input-qty"
                                                        value="{{ $detail->qty }}" min="0.01" step="0.01"
                                                        required>
                                                </td>
                                                <td class="text-end">
                                                    <input type="number" name="details[{{ $loop->index }}][harga_jual]"
                                                        class="form-control form-control-sm text-end input-harga"
                                                        value="{{ $detail->harga_jual }}" min="0" step="1"
                                                        required>
                                                </td>
                                                <td class="text-end">
                                                    <input type="number" name="details[{{ $loop->index }}][diskon]"
                                                        class="form-control form-control-sm text-end input-diskon"
                                                        value="{{ $detail->diskon }}" min="0" step="1">
                                                </td>
                                                <td class="text-end">
                                                    <span class="fw-bold text-success subtotal-display">
                                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                                    </span>
                                                    <input type="hidden" name="details[{{ $loop->index }}][subtotal]"
                                                        class="input-subtotal" value="{{ $detail->subtotal }}">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-danger btn-sm btn-hapus-item"
                                                        title="Hapus">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr id="emptyRow">
                                                <td colspan="7" class="text-center py-5">
                                                    <h6 class="text-muted">Belum ada detail barang</h6>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot class="table-light border-top border-2">
                                        <tr>
                                            <th colspan="2">Total</th>
                                            <th class="text-center">
                                                <span class="badge bg-success" id="totalItems">0</span>
                                            </th>
                                            <th colspan="2" class="text-end">Total Diskon Item:</th>
                                            <th class="text-end fw-bold text-danger" id="totalDiskonItem">Rp 0</th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PEMBAYARAN --}}
            <div class="row">
                {{-- Rincian Perhitungan --}}
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-light border-0">
                            <h5 class="mb-0 fw-bold">Rincian Perhitungan</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <td class="py-2 text-muted">Total Kotor</td>
                                    <td class="text-end py-2 fw-bold" id="displayTotalKotor">Rp 0</td>
                                </tr>
                                <tr class="border-bottom">
                                    <td class="py-2 text-muted">Total Diskon Item</td>
                                    <td class="text-end py-2 fw-bold text-danger" id="displayTotalDiskonItem">- Rp 0</td>
                                </tr>
                                <tr class="bg-light">
                                    <td class="py-2 fw-bold">Subtotal</td>
                                    <td class="text-end py-2 fw-bold text-primary" id="displaySubtotal">Rp 0</td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label class="form-label fw-bold mb-0">Diskon Tambahan (%)</label>
                                    </td>
                                    <td class="text-end py-2">
                                        <input type="number" name="diskon_persen" id="inputDiskonPersen"
                                            class="form-control form-control-sm text-end"
                                            value="{{ $penjualan->diskon_persen ?? 0 }}" min="0" max="100"
                                            step="0.01">
                                    </td>
                                </tr>
                                <tr class="border-bottom">
                                    <td class="py-2 text-muted">Diskon Rupiah</td>
                                    <td class="text-end py-2 fw-bold text-danger" id="displayDiskonRupiah">- Rp 0</td>
                                </tr>
                                <tr class="bg-primary bg-opacity-10 border-2 border-primary border-top">
                                    <td class="py-3 fw-bold fs-5">TOTAL PEMBAYARAN</td>
                                    <td class="text-end py-3 fw-bold text-primary fs-4" id="displayTotalPembayaran">Rp 0
                                    </td>
                                </tr>
                            </table>
                            <input type="hidden" name="total_kotor" id="inputTotalKotor">
                            <input type="hidden" name="sub_total_pembayaran" id="inputSubtotal">
                            <input type="hidden" name="diskon_rupiah" id="inputDiskonRupiah">
                            <input type="hidden" name="total_pembayaran" id="inputTotalPembayaran">
                        </div>
                    </div>
                </div>

                {{-- Detail Pembayaran --}}
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-primary text-white border-0">
                            <h5 class="mb-0 fw-bold">Detail Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Jumlah Bayar</label>
                                <input type="number" name="jumlah_bayar" id="inputJumlahBayar" class="form-control"
                                    value="{{ $penjualan->jumlah_bayar }}" min="0" step="1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Kembalian</label>
                                <input type="number" name="kembalian" id="inputKembalian" class="form-control bg-light"
                                    value="{{ $penjualan->kembalian }}" readonly>
                            </div>
                            <div class="alert alert-info mb-0" id="statusPembayaran">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>Sisa Pembayaran</strong>
                                    <h4 class="mb-0 fw-bold" id="displaySisaBayar">Rp 0</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('data-penjualan.index', $penjualan->id_penjualan) }}"
                            class="btn btn-secondary">
                            <i class="fa fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>

        </form>

    </div>

@endsection

@push('script')
    <script>
        $(document).ready(function() {
            let detailIndex = {{ count($penjualan->detailPenjualan) }};

            // select pelanggan
            $('#selectPelanggan').select2({
                placeholder: 'Pilih Pelanggan',
                allowClear: true,
                theme: 'bootstrap-5',
                width: '100%'
            });

            // select produk
            $('#selectProduk').select2({
                placeholder: '-- Pilih Nama Produk --',
                theme: 'bootstrap-5',
                width: '100%',
                allowClear: true
            });

            $('#selectKodeProduk').on('select2:select', function() {
                const option = $(this).find(':selected');
                const harga = option.data('harga') || 0;

                $('#selectProduk').val(option.val()).trigger('change');

                $('#inputHarga').val(harga); // angka murni
                $('#inputHargaDisplay').val(formatRupiah(harga)); // Rp
            });


            $('#selectKodeProduk').on('select2:select', function() {
                const option = $(this).find(':selected');
                const id = option.val();

                $('#selectProduk').val(id).trigger('change');

                $('#inputHarga').val(option.data('harga') || 0);
            });

            $('#selectProduk').on('select2:select', function() {
                const option = $(this).find(':selected');
                const harga = option.data('harga') || 0;

                $('#selectKodeProduk').val(option.val()).trigger('change');

                $('#inputHarga').val(harga);
                $('#inputHargaDisplay').val(formatRupiah(harga));
            });


            $('#selectProduk, #selectKodeProduk').on('select2:clear', function() {
                $('#selectProduk').val(null).trigger('change');
                $('#selectKodeProduk').val(null).trigger('change');

                $('#inputHarga').val('');
                $('#inputHargaDisplay').val('');
                $('#inputQty').val(1);
                $('#inputDiskonItem').val(0);
            });


            function resetFormTambah() {
                $('#selectProduk').val(null).trigger('change');
                $('#selectKodeProduk').val(null).trigger('change');
                $('#inputQty').val(1);
                $('#inputHarga').val('');
                $('#inputDiskonItem').val(0);
            }

            // format rupiah
            function formatRupiah(angka) {
                return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
            }

            // Hitung subtotal per item
            function hitungSubtotalItem(row) {
                const qty = parseFloat(row.find('.input-qty').val()) || 0;
                const harga = parseFloat(row.find('.input-harga').val()) || 0;
                const diskon = parseFloat(row.find('.input-diskon').val()) || 0;

                const subtotal = (qty * harga) - diskon;

                row.find('.input-subtotal').val(subtotal);
                row.find('.subtotal-display').text(formatRupiah(subtotal));

                return subtotal;
            }

            // Hitung Total Keseluruhan
            function hitungTotal() {
                let totalKotor = 0;
                let totalDiskonItem = 0;
                let totalQty = 0;

                $('#bodyDetail tr').each(function() {
                    if ($(this).attr('id') !== 'emptyRow') {
                        const qty = parseFloat($(this).find('.input-qty').val()) || 0;
                        const harga = parseFloat($(this).find('.input-harga').val()) || 0;
                        const diskon = parseFloat($(this).find('.input-diskon').val()) || 0;

                        totalKotor += (qty * harga);
                        totalDiskonItem += diskon;
                        totalQty += qty;
                    }
                });

                const subtotal = totalKotor - totalDiskonItem;
                const diskonPersen = parseFloat($('#inputDiskonPersen').val()) || 0;
                const diskonRupiah = (subtotal * diskonPersen) / 100;
                const totalPembayaran = subtotal - diskonRupiah;

                // Update Display
                $('#displayTotalKotor').text(formatRupiah(totalKotor));
                $('#displayTotalDiskonItem, #totalDiskonItem').text(formatRupiah(totalDiskonItem));
                $('#displaySubtotal').text(formatRupiah(subtotal));
                $('#displayDiskonRupiah').text('- ' + formatRupiah(diskonRupiah));
                $('#displayTotalPembayaran').text(formatRupiah(totalPembayaran));
                $('#totalItems').text(totalQty.toFixed(2).replace(/\.?0+$/, ''));

                // Update Hidden Input
                $('#inputTotalKotor').val(totalKotor);
                $('#inputSubtotal').val(subtotal);
                $('#inputDiskonRupiah').val(diskonRupiah);
                $('#inputTotalPembayaran').val(totalPembayaran);

                hitungKembalian();
            }

            // Hitung Kembalian
            function hitungKembalian() {
                const totalPembayaran = parseFloat($('#inputTotalPembayaran').val()) || 0;
                const jumlahBayar = parseFloat($('#inputJumlahBayar').val()) || 0;
                const kembalian = jumlahBayar - totalPembayaran;
                const sisaBayar = totalPembayaran - jumlahBayar;

                $('#inputKembalian').val(kembalian > 0 ? kembalian : 0);

                if (sisaBayar > 0) {
                    $('#statusPembayaran').removeClass('alert-success').addClass('alert-warning');
                    $('#statusPembayaran').html(`
                <div class="d-flex justify-content-between align-items-center">
                    <strong>Sisa Pembayaran</strong>
                    <h4 class="mb-0 fw-bold text-danger">${formatRupiah(sisaBayar)}</h4>
                </div>
                <hr class="my-2">
                <small class="text-muted">Pembayaran belum lunas</small>
            `);
                } else {
                    $('#statusPembayaran').removeClass('alert-warning').addClass('alert-success');
                    $('#statusPembayaran').html(`
                <h4 class="fw-bold mb-2 text-center">PEMBAYARAN LUNAS</h4>
                <p class="mb-0 text-muted text-center">Kembalian: ${formatRupiah(kembalian)}</p>
            `);
                }
            }

            // Event: Pilih Produk
            $('#selectProduk').on('change', function() {
                const option = $(this).find(':selected');
                $('#inputHarga').val(option.data('harga') || 0);
                $('#inputDiskonItem').val(0);
            });

            // Event: Tambah Produk
            $('#btnTambahProduk').on('click', function() {
                const idBarang = $('#selectProduk').val();
                const namaBarang = $('#selectProduk option:selected').data('nama');
                const kodeBarang = $('#selectProduk option:selected').data('kode');
                const qty = parseFloat($('#inputQty').val()) || 0;
                const harga = parseFloat($('#inputHarga').val()) || 0;
                const diskon = parseFloat($('#inputDiskonItem').val()) || 0;
                const stok = parseFloat($('#selectProduk option:selected').data('stok')) || 0;

                if (!idBarang) {
                    Swal.fire('Error', 'Pilih produk terlebih dahulu!', 'error');
                    return;
                }

                if (qty <= 0) {
                    Swal.fire('Error', 'Qty harus lebih dari 0!', 'error');
                    return;
                }

                if (qty > stok) {
                    Swal.fire('Error', `Stok tidak mencukupi! Stok tersedia: ${stok}`, 'error');
                    return;
                }

                // Cek apakah produk sudah ada
                let sudahAda = false;
                $('#bodyDetail tr').each(function() {
                    const idBarangExist = $(this).find('input[name*="[id_barang]"]').val();
                    if (idBarangExist == idBarang) {
                        sudahAda = true;
                        const qtyLama = parseFloat($(this).find('.input-qty').val()) || 0;
                        $(this).find('.input-qty').val(qtyLama + qty).trigger('input');
                    }
                });

                if (sudahAda) {
                    Swal.fire('Info', 'Qty produk berhasil ditambahkan!', 'success');
                    resetFormTambah();
                    return;
                }

                // Hapus row kosong jika ada
                $('#emptyRow').remove();

                const subtotal = (qty * harga) - diskon;
                const rowNumber = $('#bodyDetail tr').length + 1;

                const newRow = `
            <tr>
                <td class="text-center">${rowNumber}</td>
                <td>
                    <div class="fw-bold">${namaBarang}</div>
                    <small class="text-muted">${kodeBarang}</small>
                    <input type="hidden" name="details[${detailIndex}][id_barang]" value="${idBarang}">
                    <input type="hidden" class="detail-nama" value="${namaBarang}">
                    <input type="hidden" class="detail-kode" value="${kodeBarang}">
                </td>
                <td class="text-center">
                    <input type="number" name="details[${detailIndex}][qty]"
                        class="form-control form-control-sm text-center input-qty"
                        value="${qty}" min="0.01" step="0.01" required>
                </td>
                <td class="text-end">
                    <input type="number" name="details[${detailIndex}][harga_jual]"
                        class="form-control form-control-sm text-end input-harga"
                        value="${harga}" min="0" step="1" required>
                </td>
                <td class="text-end">
                    <input type="number" name="details[${detailIndex}][diskon]"
                        class="form-control form-control-sm text-end input-diskon"
                        value="${diskon}" min="0" step="1">
                </td>
                <td class="text-end">
                    <span class="fw-bold text-success subtotal-display">${formatRupiah(subtotal)}</span>
                    <input type="hidden" name="details[${detailIndex}][subtotal]" class="input-subtotal" value="${subtotal}">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm btn-hapus-item" title="Hapus">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;

                $('#bodyDetail').append(newRow);
                detailIndex++;

                hitungTotal();
                resetFormTambah();
                updateRowNumbers();
            });

            // Reset Form Tambah
            function resetFormTambah() {
                $('#selectProduk').val('');
                $('#inputQty').val(1);
                $('#inputHarga').val('');
                $('#inputDiskonItem').val(0);
            }

            // Update Nomor Urut
            function updateRowNumbers() {
                $('#bodyDetail tr').each(function(index) {
                    if ($(this).attr('id') !== 'emptyRow') {
                        $(this).find('td:first').text(index + 1);
                    }
                });
            }

            // Event: Hapus Item
            $(document).on('click', '.btn-hapus-item', function() {
                const row = $(this).closest('tr');
                const namaBarang = row.find('.detail-nama').val();

                Swal.fire({
                    title: 'Hapus Item?',
                    text: `Hapus "${namaBarang}" dari transaksi?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        row.remove();
                        updateRowNumbers();
                        hitungTotal();

                        if ($('#bodyDetail tr').length === 0) {
                            $('#bodyDetail').html(`
                        <tr id="emptyRow">
                            <td colspan="7" class="text-center py-5">
                                <h6 class="text-muted">Belum ada detail barang</h6>
                            </td>
                        </tr>
                    `);
                        }
                    }
                });
            });

            // Event: Input Qty, Harga, Diskon Item
            $(document).on('input', '.input-qty, .input-harga, .input-diskon', function() {
                const row = $(this).closest('tr');
                hitungSubtotalItem(row);
                hitungTotal();
            });

            // Event: Diskon Persen
            $('#inputDiskonPersen').on('input', function() {
                hitungTotal();
            });

            // Event: Jumlah Bayar
            $('#inputJumlahBayar').on('input', function() {
                hitungKembalian();
            });

            // Submit Form
            $('#formEditPenjualan').on('submit', function(e) {
                if ($('#bodyDetail tr').length === 0 || $('#bodyDetail tr').attr('id') === 'emptyRow') {
                    e.preventDefault();
                    Swal.fire('Error', 'Minimal harus ada 1 item barang!', 'error');
                    return false;
                }

                const totalPembayaran = parseFloat($('#inputTotalPembayaran').val()) || 0;
                if (totalPembayaran <= 0) {
                    e.preventDefault();
                    Swal.fire('Error', 'Total pembayaran harus lebih dari 0!', 'error');
                    return false;
                }
            });

            // Inisialisasi
            hitungTotal();
        });
    </script>
@endpush
