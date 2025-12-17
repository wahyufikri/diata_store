@extends('layouts.app')

@push('css')
    <style>
        /* Custom width class for the Harga Satuan input */
        .custom-satuan {
            width: auto;
        }

        .custom-diskon {
            width: auto;
        }

        .custom-qty {
            width: auto;
        }

        @media (min-width: 992px) {
            .custom-satuan {
                width: 120px;
            }

            .custom-diskon {
                width: 100px;
            }

            .custom-qty {
                width: 110px;
            }
        }
    </style>
@endpush

@section('title', 'Data Penjualan Barang')

@section('content')

    {{-- PAGE HEADER (opsional ala Kaiadmin) --}}
    <div class="page-header">
        <h4 class="page-title mb-0">Transaksi Jual <span class="text-muted">(kasir)</span></h4>
    </div>

    {{-- CARD UTAMA --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title mb-0">Transaksi Jual (kasir)</div>
        </div>

        <div class="card-body">
            {{-- INFO TRANSAKSI --}}
            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">No Nota</label>
                        </div>
                        <div class="col-12 col-md-8">
                            <input type="text" class="form-control" value="25121720005" readonly>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Tanggal</label>
                        </div>
                        <div class="col-12 col-md-8">
                            <input type="date" class="form-control" value="2025-12-17" readonly>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Pelanggan</label>
                        </div>
                        <div class="col-12 col-md-8">
                            <select class="form-select">
                                <option selected disabled>Pilih Pelanggan</option>
                                <option>Umum</option>
                                <option>Member - Andi</option>
                                <option>Member - Sari</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Tipe harga</label>
                        </div>
                        <div class="col-12 col-md-8">
                            <select class="form-select">
                                <option selected>Eceran</option>
                                <option>Grosir</option>
                                <option>Member</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            {{-- INPUT ITEM (2 tombol atas, 1 bawah + diskon dilebarkan) --}}
            <div class="row g-2 align-items-end">

                <div class="col-12 col-md-3 col-lg-2">
                    <label class="form-label fw-semibold">Kode Barang</label>
                    <select class="form-select" id="kode_barang" data-placeholder="Scan / ketik kode"></select>
                </div>

                <div class="col-12 col-md-5 col-lg-3">
                    <label class="form-label fw-semibold">Nama Barang</label>
                    <select class="form-select" id="nama_barang" data-placeholder="Ketik nama barang"></select>
                </div>

                <input type="hidden" id="id_barang">

                <div class="col-6 col-md-2 col-lg-1">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="text" class="form-control" id="stok" readonly>
                </div>

                <div class="col-6 col-md-3 col-lg-2 custom-satuan">
                    <label class="form-label fw-semibold">Harga Satuan (Rp.)</label>
                    <input type="text" class="form-control" id="harga_satuan">
                </div>

                <div class="col-6 col-md-2 col-lg-1 custom-qty">
                    <label class="form-label fw-semibold">Qty</label>
                    <input type="number" class="form-control" id="qty" value="1" min="1">
                </div>

                {{-- DISKON: dilebarkan (dari lg-1 -> lg-2) --}}
                <div class="col-6 col-md-2 col-lg-2 custom-diskon">
                    <label class="form-label fw-semibold">Diskon (%)</label>
                    <input type="number" class="form-control" id="diskon" value="0" min="0" max="100">
                </div>

                {{-- TOMBOL: 2 atas, 1 bawah --}}
                <div class="col-12 col-lg-2">
                    <label class="form-label fw-semibold d-none d-lg-block">&nbsp;</label>

                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary btn-sm w-50" id="btnSimpanItem">Simpan
                                Item</button>
                            <button type="button" class="btn btn-warning btn-sm w-50" id="btnBatalItem">Batal Item</button>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm w-100" id="btnHapusSemua">Hapus Semua</button>
                    </div>
                </div>

            </div>

            {{-- TABEL ITEM --}}
            <div class="table-responsive mt-4">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px">No</th>
                            <th style="width:160px">Kode Barang</th>
                            <th>Nama Barang</th>
                            <th style="width:140px">Harga Satuan</th>
                            <th style="width:90px">Qty</th>
                            <th style="width:140px">Disc (Rp)</th>
                            <th style="width:150px">Harga Akhir</th>
                            <th style="width:120px">Opsi</th>
                        </tr>
                    </thead>

                    {{-- hanya tambah id, tampilan tidak berubah --}}
                    <tbody id="cartBody">
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada item</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- PEMBAYARAN + SUMMARY --}}
            <div class="row g-3 mt-2">
                <div class="col-12 col-lg-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Sub Total Harga</label>
                            <input type="text" class="form-control" id="sub_total_harga" readonly>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Diskon Rupiah</label>
                            <input type="number" class="form-control" id="diskon_rupiah" value="0"
                                min="0">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Diskon Persen</label>
                            <input type="number" class="form-control" id="diskon_persen" value="0" min="0"
                                max="100">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Total Harga</label>
                            <input type="text" class="form-control" id="total_harga" readonly>
                        </div>

                        <div class="col-12 ">
                            <label class="form-label fw-semibold">Bayar</label>
                            <input type="number" class="form-control" id="bayar" value="0" min="0">
                        </div>

                        <div class="col-12 ">
                            <label class="form-label fw-semibold">Kembalian</label>
                            <input type="text" class="form-control" id="kembalian" value="0" readonly>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Jatuh Tempo</label>
                            <input type="date" class="form-control" value="">
                            <div class="form-text">Isi jika metode pembayaran tempo/kredit.</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Metode Pembayaran</label>
                            <select class="form-select">
                                <option selected>Cash</option>
                                <option>QRIS</option>
                                <option>Debit</option>
                                <option>Transfer</option>
                                <option>Tempo</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-primary">Simpan</button>
                                <button type="button" class="btn btn-danger">Batal</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-8">
                    <div class="card border shadow-sm">
                        <div class="card-body p-4 p-lg-5">
                            <div class="text-start">
                                {{-- TAGIHAN --}}
                                <div class="mb-4">
                                    <div class="fw-bold display-4 text-danger" id="tagihan_text">
                                        Tagihan: Rp. 0
                                    </div>
                                </div>

                                {{-- KEMBALIAN --}}
                                <div>
                                    <div class="fw-bold display-4 text-danger" id="kembalian_text">
                                        Kembalian: Rp. 0
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div> {{-- /card-body --}}
    </div> {{-- /card --}}

@endsection

@push('custom-js')
    <script>
        // =========================
        // Helper
        // =========================
        function rupiah(n) {
            n = Number(n || 0);
            return n.toLocaleString('id-ID');
        }

        function toNumber(val) {
            const clean = String(val ?? '').replace(/[^\d]/g, '');
            return clean ? Number(clean) : 0;
        }

        const TEMP = {
            items: "{{ route('temp-detail-penjualan.items') }}",
            add: "{{ route('temp-detail-penjualan.addItem') }}",
            remove: "{{ route('temp-detail-penjualan.removeItem') }}",
            clear: "{{ route('temp-detail-penjualan.clear') }}",
        };

        const SELECT2 = {
            kode: "{{ route('select2.barang.kode') }}",
            nama: "{{ route('select2.barang.nama') }}",
        };

        function csrf() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        }

        function apiGet(url) {
            return $.ajax({
                url,
                method: 'GET',
                dataType: 'json',
            });
        }

        function apiPost(url, data) {
            return $.ajax({
                url,
                method: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': csrf()
                },
                data,
            });
        }

        // =========================
        // SUBTOTAL -> TOTAL FINAL (diskon transaksi)
        // =========================
        function hitungTotalFinal() {
            const subTotal = Number(document.getElementById('sub_total_harga')?.value || 0);

            let diskonRp = Number(document.getElementById('diskon_rupiah')?.value || 0);
            let diskonPct = Number(document.getElementById('diskon_persen')?.value || 0);

            // guard
            diskonRp = Math.max(0, diskonRp);
            diskonPct = Math.min(Math.max(0, diskonPct), 100);

            const diskonDariPersen = Math.round(subTotal * (diskonPct / 100));
            const totalFinal = Math.max(0, subTotal - diskonRp - diskonDariPersen);

            // ✅ total akhir
            document.getElementById('total_harga').value = totalFinal;

            // Panel kanan (sesuaikan teks kalau kamu mau)
            document.getElementById('tagihan_text').innerText = 'Tagihan: Rp. ' + rupiah(totalFinal);

            hitungKembalian();
        }

        function hitungKembalian() {
            // ✅ pakai total akhir
            const total = Number(document.getElementById('total_harga').value || 0);
            const bayar = Number(document.getElementById('bayar').value || 0);
            const kembali = Math.max(0, bayar - total);

            document.getElementById('kembalian').value = kembali;
            document.getElementById('kembalian_text').innerText = 'Kembalian: Rp. ' + rupiah(kembali);
        }

        // =========================
        // Render cart (from server)
        // =========================
        function renderCartFromServer(payload) {
            const items = payload.items || [];
            const subTotalServer = Number(payload.total || 0);

            const tbody = document.getElementById('cartBody');
            tbody.innerHTML = '';

            if (items.length === 0) {
                tbody.innerHTML = `<tr><td colspan="8" class="text-center text-muted py-4">Belum ada item</td></tr>`;
            } else {
                items.forEach((it, idx) => {
                    const kode = it.barang?.kode_barang ?? '-';
                    const nama = it.barang?.nama_barang ?? '-';
                    const harga = Number(it.harga_jual || 0);
                    const qty = Number(it.qty || 0);
                    const disc = Number(it.diskon || 0); // diskon rp per qty
                    const sub = Number(it.subtotal || 0);

                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                    <td>${idx + 1}</td>
                    <td>${kode}</td>
                    <td>${nama}</td>
                    <td class="text-end">${rupiah(harga)}</td>
                    <td class="text-center">${qty}</td>
                    <td class="text-end">${rupiah(disc)}</td>
                    <td class="text-end fw-semibold">${rupiah(sub)}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-outline-danger btn-sm btn-hapus"
                                type="button"
                                data-id-barang="${it.id_barang}">
                                Hapus
                            </button>
                        </div>
                    </td>
                `;
                    tbody.appendChild(tr);
                });
            }

            // ✅ subtotal item masuk ke Sub Total Harga
            document.getElementById('sub_total_harga').value = subTotalServer;

            // ✅ total final dihitung dari subtotal + diskon transaksi
            hitungTotalFinal();
        }

        function refreshCart() {
            return apiGet(TEMP.items).done(renderCartFromServer);
        }

        // =========================
        // Select2: kode <-> nama sync
        // =========================
        let syncLock = false;

        function setSelected(selectEl, id, text, extraData = {}) {
            const option = new Option(text, id, true, true);
            $(selectEl).append(option).trigger('change');

            const data = Object.assign({
                id,
                text
            }, extraData);
            $(selectEl).trigger({
                type: 'select2:select',
                params: {
                    data
                }
            });
        }

        function applyBarangToInputs(data) {
            document.getElementById('id_barang').value = data.id || '';
            if (data.harga_jual != null) document.getElementById('harga_satuan').value = data.harga_jual;

            // isi stok dari response select2
            if (data.stok != null) document.getElementById('stok').value = data.stok;
        }

        function initSelect2Barang() {
            $('#kode_barang').select2({
                width: '100%',
                placeholder: $('#kode_barang').data('placeholder'),
                allowClear: true,
                ajax: {
                    url: SELECT2.kode,
                    dataType: 'json',
                    delay: 250,
                    data: params => ({
                        q: params.term
                    }),
                    processResults: data => data
                }
            });

            $('#nama_barang').select2({
                width: '100%',
                placeholder: $('#nama_barang').data('placeholder'),
                allowClear: true,
                ajax: {
                    url: SELECT2.nama,
                    dataType: 'json',
                    delay: 250,
                    data: params => ({
                        q: params.term
                    }),
                    processResults: data => data
                }
            });

            $('#kode_barang').on('select2:select', function(e) {
                if (syncLock) return;
                const d = e.params.data;

                syncLock = true;
                applyBarangToInputs(d);
                setSelected('#nama_barang', d.id, d.nama_barang, d);
                syncLock = false;
            });

            $('#nama_barang').on('select2:select', function(e) {
                if (syncLock) return;
                const d = e.params.data;

                syncLock = true;
                applyBarangToInputs(d);
                setSelected('#kode_barang', d.id, d.kode_barang, d);
                syncLock = false;
            });

            $('#kode_barang, #nama_barang').on('select2:clear', function() {
                if (syncLock) return;
                syncLock = true;

                $('#kode_barang').val(null).trigger('change');
                $('#nama_barang').val(null).trigger('change');
                document.getElementById('id_barang').value = '';
                document.getElementById('stok').value = '';

                syncLock = false;
            });
        }

        // =========================
        // Buttons: add / remove / clear
        // =========================
        function clearInputItem() {
            syncLock = true;
            $('#kode_barang').val(null).trigger('change');
            $('#nama_barang').val(null).trigger('change');
            syncLock = false;

            document.getElementById('id_barang').value = '';
            document.getElementById('stok').value = '';
            document.getElementById('qty').value = 1;
            document.getElementById('diskon').value = 0;
            document.getElementById('kode_barang').focus();
        }

        document.addEventListener('DOMContentLoaded', () => {
            initSelect2Barang();
            refreshCart();

            // diskon transaksi => update total otomatis
            document.getElementById('diskon_rupiah')?.addEventListener('input', hitungTotalFinal);
            document.getElementById('diskon_persen')?.addEventListener('input', hitungTotalFinal);

            document.getElementById('bayar').addEventListener('input', hitungKembalian);

            document.getElementById('btnSimpanItem').addEventListener('click', () => {
                const id_barang = document.getElementById('id_barang').value;
                const qty = Number(document.getElementById('qty').value || 0);
                const diskon_persen = Number(document.getElementById('diskon').value || 0);
                const harga_jual = toNumber(document.getElementById('harga_satuan').value);

                if (!id_barang) return alert('Pilih barang dulu (kode/nama).');
                if (qty <= 0) return alert('Qty minimal 1.');
                if (diskon_persen < 0 || diskon_persen > 100) return alert('Diskon harus 0 - 100.');

                apiPost(TEMP.add, {
                        id_barang,
                        qty,
                        diskon_persen,
                        harga_jual
                    })
                    .done((payload) => {
                        renderCartFromServer(payload);
                        clearInputItem();
                    })
                    .fail((xhr) => {
                        // ValidationException biasanya ada di errors.qty
                        const msg = xhr.responseJSON?.errors?.qty?.[0] || xhr.responseJSON?.message ||
                            'Gagal menambah item.';
                        alert(msg);
                    });
            });

            document.getElementById('btnBatalItem').addEventListener('click', clearInputItem);

            document.getElementById('btnHapusSemua').addEventListener('click', () => {
                if (!confirm('Yakin hapus semua item?')) return;

                apiPost(TEMP.clear, {})
                    .done(() => refreshCart())
                    .fail((xhr) => alert(xhr.responseJSON?.message || 'Gagal hapus semua.'));
            });

            document.getElementById('cartBody').addEventListener('click', (e) => {
                const btn = e.target.closest('.btn-hapus');
                if (!btn) return;

                const id_barang = btn.getAttribute('data-id-barang');
                apiPost(TEMP.remove, {
                        id_barang
                    })
                    .done(renderCartFromServer)
                    .fail((xhr) => alert(xhr.responseJSON?.message || 'Gagal hapus item.'));
            });
        });
    </script>
@endpush
