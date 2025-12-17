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
                    <input type="text" class="form-control" id="kode_barang" value="8886007811076"
                        placeholder="Scan / ketik kode">
                </div>

                <div class="col-12 col-md-5 col-lg-3">
                    <label class="form-label fw-semibold">Nama Barang</label>
                    <input type="text" class="form-control" id="nama_barang" value="TEH SOSRO CELUP" readonly>
                </div>

                <div class="col-6 col-md-2 col-lg-1">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="text" class="form-control" id="stok" value="4" readonly>
                </div>

                <div class="col-6 col-md-3 col-lg-2 custom-satuan">
                    <label class="form-label fw-semibold">Harga Satuan (Rp.)</label>
                    <input type="text" class="form-control" id="harga_satuan" value="7000">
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
                            <th style="width:140px">Disc (Rp) / Qty</th>
                            <th style="width:150px">Harga Akhir</th>
                            <th style="width:120px">Opsi</th>
                        </tr>
                    </thead>

                    {{-- hanya tambah id, tampilan tidak berubah --}}
                    <tbody id="cartBody">
                        {{-- contoh data statis --}}
                        <tr data-subtotal="7000">
                            <td>1</td>
                            <td>8886007811076</td>
                            <td>TEH SOSRO CELUP</td>
                            <td class="text-end">7.000</td>
                            <td class="text-center">1</td>
                            <td class="text-end">0</td>
                            <td class="text-end fw-semibold">7.000</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-outline-danger btn-sm btn-hapus" type="button">Hapus</button>
                                </div>
                            </td>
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
                            <input type="text" class="form-control"readonly>
                        </div>


                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Diskon Rupiah</label>
                            <input type="number" class="form-control" value="0" min="0">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Diskon Persen</label>
                            <input type="number" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Total Harga</label>
                            <input type="text" class="form-control" id="total_harga" value="7000" readonly>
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
                                        Rp. 7.000
                                    </div>
                                </div>

                                {{-- KEMBALIAN --}}
                                <div>
                                    <div class="fw-bold display-4 text-danger" id="kembalian_text">
                                        Rp. 0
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
        // ==========================================
        // DEMO STATIS: tambah item, hapus, hitung total
        // TANPA MENGUBAH TAMPILAN / MARKUP UTAMA
        // ==========================================

        function rupiah(n) {
            n = Number(n || 0);
            return n.toLocaleString('id-ID');
        }

        function toNumber(val) {
            // dukung input "7.000" / "7000" / "Rp 7.000"
            const clean = String(val ?? '').replace(/[^\d]/g, '');
            return clean ? Number(clean) : 0;
        }

        function hitungLine(harga, qty, diskonPct) {
            const discPerQty = Math.round(harga * (diskonPct / 100));
            const subtotal = (harga * qty) - (discPerQty * qty);
            return {
                discPerQty,
                subtotal
            };
        }

        let cart = [];

        function loadCartFromDOM() {
            cart = [];
            document.querySelectorAll('#cartBody tr').forEach(tr => {
                const tds = tr.querySelectorAll('td');
                if (tds.length < 8) return;

                const kode = (tds[1]?.innerText || '').trim();
                const nama = (tds[2]?.innerText || '').trim();
                const harga = toNumber(tds[3]?.innerText);
                const qty = Number((tds[4]?.innerText || '0').trim()) || 0;
                const discPerQty = toNumber(tds[5]?.innerText);

                const diskonPct = harga > 0 ? Math.round((discPerQty / harga) * 100) : 0;

                cart.push({
                    kode,
                    nama,
                    harga,
                    qty,
                    diskonPct
                });
            });
        }

        function renderCart() {
            const tbody = document.getElementById('cartBody');
            tbody.innerHTML = '';

            if (cart.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada item</td>
                    </tr>
                `;
                hitungTotal();
                return;
            }

            cart.forEach((item, idx) => {
                const {
                    discPerQty,
                    subtotal
                } = hitungLine(item.harga, item.qty, item.diskonPct);

                const tr = document.createElement('tr');
                tr.setAttribute('data-index', idx);
                tr.setAttribute('data-subtotal', subtotal);

                tr.innerHTML = `
                    <td>${idx + 1}</td>
                    <td>${item.kode}</td>
                    <td>${item.nama}</td>
                    <td class="text-end">${rupiah(item.harga)}</td>
                    <td class="text-center">${item.qty}</td>
                    <td class="text-end">${rupiah(discPerQty)}</td>
                    <td class="text-end fw-semibold">${rupiah(subtotal)}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-outline-danger btn-sm btn-hapus" type="button">Hapus</button>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });

            hitungTotal();
        }

        function hitungTotal() {
            let total = 0;
            document.querySelectorAll('#cartBody tr[data-subtotal]').forEach(tr => {
                total += Number(tr.getAttribute('data-subtotal') || 0);
            });

            document.getElementById('total_harga').value = total;

            // Panel kanan kamu tetap tampil "Rp. x.xxx"
            document.getElementById('tagihan_text').innerText = 'Tagihan: Rp. ' + rupiah(total);

            hitungKembalian();
        }

        function hitungKembalian() {
            const total = Number(document.getElementById('total_harga').value || 0);
            const bayar = Number(document.getElementById('bayar').value || 0);
            const kembali = Math.max(0, bayar - total);

            document.getElementById('kembalian').value = kembali;
            document.getElementById('kembalian_text').innerText = 'Kembalian: Rp. ' + rupiah(kembali);
        }

        function clearInputItem() {
            document.getElementById('kode_barang').value = '';
            document.getElementById('qty').value = 1;
            document.getElementById('diskon').value = 0;
            document.getElementById('kode_barang').focus();
        }

        function getItemFromInput() {
            return {
                kode: document.getElementById('kode_barang').value.trim(),
                nama: document.getElementById('nama_barang').value.trim() || '(Nama belum diisi)',
                harga: toNumber(document.getElementById('harga_satuan').value),
                qty: Number(document.getElementById('qty').value || 0),
                diskonPct: Number(document.getElementById('diskon').value || 0),
            };
        }

        document.addEventListener('DOMContentLoaded', () => {
            // ambil row statis awal -> jadikan cart -> render ulang (tampilan tetap sama)
            loadCartFromDOM();
            renderCart();

            document.getElementById('bayar').addEventListener('input', hitungKembalian);

            document.getElementById('btnSimpanItem').addEventListener('click', () => {
                const item = getItemFromInput();

                if (!item.kode) return alert('Kode barang wajib diisi.');
                if (item.harga <= 0) return alert('Harga satuan wajib diisi.');
                if (item.qty <= 0) return alert('Qty minimal 1.');
                if (item.diskonPct < 0 || item.diskonPct > 100) return alert('Diskon harus 0 - 100.');

                // jika kode + harga + diskon sama => tambah qty
                const idx = cart.findIndex(x =>
                    x.kode === item.kode &&
                    x.harga === item.harga &&
                    x.diskonPct === item.diskonPct
                );

                if (idx >= 0) cart[idx].qty += item.qty;
                else cart.push(item);

                renderCart();
            });

            document.getElementById('btnBatalItem').addEventListener('click', () => {
                clearInputItem();
            });

            document.getElementById('btnHapusSemua').addEventListener('click', () => {
                if (!confirm('Yakin hapus semua item?')) return;
                cart = [];
                renderCart();
            });

            // hapus/edit per item (delegation)
            document.getElementById('cartBody').addEventListener('click', (e) => {
                const tr = e.target.closest('tr[data-index]');
                if (!tr) return;

                const idx = Number(tr.getAttribute('data-index'));

                if (e.target.classList.contains('btn-hapus')) {
                    cart.splice(idx, 1);
                    renderCart();
                }
            });

            // Enter di kode barang => simpan item
            document.getElementById('kode_barang').addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('btnSimpanItem').click();
                }
            });
        });
    </script>
@endpush
