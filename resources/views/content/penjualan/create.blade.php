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

            {{-- ✅ FORM START --}}
            <form id="formPenjualan" action="{{ route('penjualan.store') }}" method="POST">
                @csrf

                {{-- ✅ hidden cart_key untuk store() --}}
                <input type="hidden" id="cart_key" name="cart_key">

                {{-- INFO TRANSAKSI --}}
                <div class="row g-3">
                    <div class="col-12 col-lg-6">
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label fw-semibold">No Nota</label>
                            </div>
                            <div class="col-12 col-md-8">
                                {{-- ✅ tambah name --}}
                                <input type="text" class="form-control" id="no_nota" name="no_nota"
                                    value="{{ $noNota ?? '' }}" readonly>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label fw-semibold">Tanggal</label>
                            </div>
                            <div class="col-12 col-md-8">
                                {{-- ✅ tambah name --}}
                                <input type="date" class="form-control" id="tanggal" name="tanggal"
                                    value="{{ $today ?? date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6">
                        <div class="row g-3">
                            {{-- Pelanggan --}}
                            <div class="col-12 col-md-4">
                                <label class="form-label fw-semibold mb-0">Pelanggan</label>
                            </div>
                            <div class="col-12 col-md-8">
                                {{-- ✅ tambah name --}}
                                <select class="form-select" id="id_member" name="id_member"
                                    data-placeholder="Pilih member (atau Umum)"></select>
                                <input type="hidden" id="member_text" value="">
                            </div>

                            {{-- Tipe Harga Item (tidak perlu dikirim ke store) --}}
                            <div class="col-12 col-md-4">
                                <label class="form-label fw-semibold mb-0">Tipe Harga Item</label>
                            </div>
                            <div class="col-12 col-md-8">
                                <select class="form-select" id="tipe_harga_item">
                                    <option value="eceran" selected>Eceran</option>
                                    <option value="grosir">Grosir</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                {{-- INPUT ITEM --}}
                <div class="d-flex gap-3 align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="inputManual">
                        <label class="form-check-label" for="inputManual">Input manual</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="printNota" name="print_nota" value="1"
                            checked>
                        <label class="form-check-label" for="printNota">Print nota</label>
                    </div>

                </div>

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

                    <div class="col-6 col-md-2 col-lg-2 custom-diskon">
                        <label class="form-label fw-semibold">Diskon (%)</label>
                        <input type="number" class="form-control" id="diskon" value="0" min="0"
                            max="100">
                    </div>

                    <div class="col-12 col-lg-2">
                        <label class="form-label fw-semibold d-none d-lg-block">&nbsp;</label>
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-primary btn-sm w-50" id="btnSimpanItem">Simpan
                                    Item</button>
                                <button type="button" class="btn btn-warning btn-sm w-50" id="btnBatalItem">Batal
                                    Item</button>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm w-100" id="btnHapusSemua">Hapus
                                Semua</button>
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
                                {{-- ✅ name harus sub_total_pembayaran sesuai request --}}
                                <input type="text" class="form-control" id="sub_total_harga"
                                    name="sub_total_pembayaran" readonly>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">Diskon Rupiah</label>
                                {{-- ✅ tambah name --}}
                                <input type="text" inputmode="numeric" class="form-control" id="diskon_rupiah"
                                    name="diskon_rupiah" placeholder="0" autocomplete="off">
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">Diskon Persen</label>
                                {{-- ✅ tambah name --}}
                                <input type="text" class="form-control" id="diskon_persen" name="diskon_persen"
                                    placeholder="0">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Total Harga</label>
                                {{-- ✅ name total_pembayaran --}}
                                <input type="text" class="form-control" id="total_harga" name="total_pembayaran"
                                    readonly>
                            </div>

                            <div class="col-12 ">
                                <label class="form-label fw-semibold">Bayar</label>
                                {{-- ✅ name jumlah_bayar --}}
                                <input type="text" inputmode="numeric" class="form-control" id="bayar"
                                    name="jumlah_bayar" placeholder="0" autocomplete="off">
                            </div>

                            <div class="col-12 ">
                                <label class="form-label fw-semibold">Kembalian</label>
                                {{-- ✅ name kembalian --}}
                                <input type="text" class="form-control" id="kembalian" name="kembalian"
                                    value="0" readonly>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">Jatuh Tempo</label>
                                {{-- optional: kalau belum dipakai, biarkan tanpa name --}}
                                <input type="date" class="form-control" value="">
                                <div class="form-text">Isi jika metode pembayaran tempo/kredit.</div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">Metode Pembayaran</label>
                                {{-- ✅ tambah name --}}
                                <select class="form-select" id="id_ktg_pembayaran" name="id_ktg_pembayaran"
                                    data-placeholder="Pilih metode pembayaran"></select>
                            </div>

                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    {{-- ✅ submit --}}
                                    <button type="submit" class="btn btn-primary"
                                        id="btnSimpanPenjualan">Simpan</button>
                                    <a href="{{ route('data-penjualan.index') }}" type="button"
                                        class="btn btn-danger">Batal</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-8">
                        <div class="card border shadow-sm">
                            <div class="card-body p-4 p-lg-5">
                                <div class="text-start">
                                    <div class="mb-4">
                                        <div class="fw-bold display-4 text-danger" id="tagihan_text">
                                            Tagihan: Rp. 0
                                        </div>
                                    </div>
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
            </form>
            {{-- ✅ FORM END --}}

        </div>
    </div>
@endsection

@push('custom-js')
    <script>
        /* =========================
         * CART KEY (per tab) - Anti duplicate tab via localStorage lock + heartbeat
         * ========================= */
        function uuidv4Fallback() {
            return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
                const r = Math.random() * 16 | 0;
                const v = c === 'x' ? r : (r & 0x3 | 0x8);
                return v.toString(16);
            });
        }

        function newUUID() {
            return (window.crypto && crypto.randomUUID) ? crypto.randomUUID() : uuidv4Fallback();
        }

        const CART_STORAGE_KEY = 'tp_cart_key';
        const LOCK_STORAGE_KEY = 'tp_cart_lock_map';
        const TAB_INSTANCE_ID = newUUID();
        const HEARTBEAT_MS = 2000;
        const EXPIRE_MS = 20000;

        let CART_KEY = null;
        let LAST_BARANG = null;

        function readLockMap() {
            try {
                return JSON.parse(localStorage.getItem(LOCK_STORAGE_KEY) || '{}');
            } catch {
                return {};
            }
        }

        function writeLockMap(map) {
            localStorage.setItem(LOCK_STORAGE_KEY, JSON.stringify(map));
        }

        function pruneLocks(map) {
            const now = Date.now();
            for (const [ck, info] of Object.entries(map)) {
                if (!info || !info.t || (now - info.t) > EXPIRE_MS) delete map[ck];
            }
            return map;
        }

        function getOrCreateCartKeyFromSession() {
            let k = sessionStorage.getItem(CART_STORAGE_KEY);
            if (!k) {
                k = newUUID();
                sessionStorage.setItem(CART_STORAGE_KEY, k);
            }
            return k;
        }

        function setCartKey(k) {
            CART_KEY = k;
            sessionStorage.setItem(CART_STORAGE_KEY, k);

            // ✅ penting: hidden input form ikut update
            const el = document.getElementById('cart_key');
            if (el) el.value = k;
        }

        function claimCartKeyOnce() {
            let k = getOrCreateCartKeyFromSession();
            let map = pruneLocks(readLockMap());
            const now = Date.now();

            const lock = map[k];

            if (lock && lock.owner !== TAB_INSTANCE_ID) {
                if ((now - lock.t) <= EXPIRE_MS) k = newUUID();
            }

            map[k] = {
                owner: TAB_INSTANCE_ID,
                t: now
            };
            writeLockMap(map);

            setCartKey(k);
            return k;
        }

        function heartbeat() {
            if (!CART_KEY) return;
            let map = pruneLocks(readLockMap());
            map[CART_KEY] = {
                owner: TAB_INSTANCE_ID,
                t: Date.now()
            };
            writeLockMap(map);
        }

        function startCartLock() {
            claimCartKeyOnce();

            setInterval(heartbeat, HEARTBEAT_MS);

            window.addEventListener('storage', (e) => {
                if (e.key !== LOCK_STORAGE_KEY) return;
                let map = pruneLocks(readLockMap());
                const lock = map[CART_KEY];
                if (lock && lock.owner !== TAB_INSTANCE_ID) {
                    claimCartKeyOnce();
                    refreshCart();
                    triggerNota();
                }
            });

            window.addEventListener('beforeunload', () => {
                try {
                    let map = readLockMap();
                    if (map[CART_KEY]?.owner === TAB_INSTANCE_ID) {
                        delete map[CART_KEY];
                        writeLockMap(map);
                    }
                } catch {}
            });
        }

        /* =========================
         * Helper
         * ========================= */
        function rupiah(n) {
            n = Number(n || 0);
            return n.toLocaleString('id-ID');
        }

        function setRupiahInput(el, value) {
            if (!el) return;
            const num = Number(value || 0);
            el.value = num ? rupiah(num) : ''; // kalau 0 -> kosong (biar bersih)
        }

        function getNumberFromInput(el) {
            if (!el) return 0;
            // untuk input type="text" yang berisi 15.000
            return toNumber(el.value);
        }


        function toNumber(val) {
            const clean = String(val ?? '').replace(/[^\d]/g, '');
            return clean ? Number(clean) : 0;
        }

        function parsePercent(val) {
            const s = String(val ?? '').replace(',', '.');
            const n = parseFloat(s);
            return isNaN(n) ? 0 : n;
        }

        function formatPercent(n) {
            const fixed = Number(n || 0).toFixed(2);
            return fixed.replace('.', ',');
        }

        const TEMP = {
            items: "{{ route('temp-detail-penjualan.items') }}",
            add: "{{ route('temp-detail-penjualan.addItem') }}",
            remove: "{{ route('temp-detail-penjualan.removeItem') }}",
            clear: "{{ route('temp-detail-penjualan.clear') }}",
        };

        const SELECT2 = {
            kode: "{{ route('api.select2.barang.kode') }}",
            nama: "{{ route('api.select2.barang.nama') }}",
            member: "{{ route('api.select2.member') }}",
            pembayaran: "{{ route('api.select2.pembayaran') }}",
        };


        const NOTA = {
            trigger: "{{ route('trigger-nota') }}",
        };

        function csrf() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        }

        function apiToken() {
            return document.querySelector('meta[name="api-token"]')?.getAttribute('content');
        }

        function authHeaders() {
            const t = apiToken();
            return t ? {
                Authorization: 'Bearer ' + t
            } : {};
        }

        function apiGet(url, data = {}) {
            return $.ajax({
                url,
                method: 'GET',
                dataType: 'json',
                data: Object.assign({}, data, {
                    cart_key: CART_KEY
                }),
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
                data: Object.assign({}, data, {
                    cart_key: CART_KEY
                }),
            });
        }

        function apiPostNota(url, data) {
            return $.ajax({
                url,
                method: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': csrf()
                },
                data: Object.assign({}, data),
            });
        }

        function setManualMode(isManual) {
            const harga = document.getElementById('harga_satuan');
            const qty = document.getElementById('qty');

            // harga mengikuti checkbox manual
            if (harga) harga.readOnly = !isManual;

            // qty SELALU boleh diketik
            if (qty) qty.readOnly = false;

            // jangan paksa qty balik 1 saat non-manual
            // (biar user tetap bisa input manual qty meskipun inputManual tidak dicentang)
            if (!isManual) {
                refreshHargaByTipeItem();
            }
        }


        let syncDiskonLock = false;

        function getSubTotal() {
            return toNumber(document.getElementById('sub_total_harga')?.value || 0);
        }

        function hitungKembalian() {
            const total = toNumber(document.getElementById('total_harga').value || 0);
            const bayar = toNumber(document.getElementById('bayar').value || 0); // bayar tetap number input

            const kembali = Math.max(0, bayar - total);

            setRupiahInput(document.getElementById('kembalian'), kembali);
            document.getElementById('kembalian_text').innerText = 'Kembalian: Rp. ' + rupiah(kembali);
        }

        function hitungTotalFinal() {
            const subTotal = getSubTotal();

            // ✅ baca diskon pakai toNumber
            let diskonRp = toNumber(document.getElementById('diskon_rupiah')?.value || 0);
            diskonRp = Math.max(0, diskonRp);
            if (diskonRp > subTotal) diskonRp = subTotal;

            const totalFinal = Math.max(0, subTotal - diskonRp);

            // ✅ JANGAN set "0", biar placeholder
            setRupiahInput(document.getElementById('diskon_rupiah'), diskonRp);

            setRupiahInput(document.getElementById('total_harga'), totalFinal);
            document.getElementById('tagihan_text').innerText = 'Tagihan: Rp. ' + rupiah(totalFinal);

            hitungKembalian();
        }


        function syncDiskonFromRupiah() {
            if (syncDiskonLock) return;
            syncDiskonLock = true;

            const subTotal = getSubTotal();

            // ✅ PASTIIN baca diskon pakai toNumber (bukan Number)
            let diskonRp = toNumber(document.getElementById('diskon_rupiah')?.value || 0);
            diskonRp = Math.max(0, diskonRp);
            if (diskonRp > subTotal) diskonRp = subTotal;

            const pct = (subTotal > 0) ? (diskonRp / subTotal) * 100 : 0;

            // ✅ tulis balik dalam format rupiah, dan kalau 0 -> kosong (placeholder muncul)
            setRupiahInput(document.getElementById('diskon_rupiah'), diskonRp);
            document.getElementById('diskon_persen').value = diskonRp ? formatPercent(pct) : '';

            syncDiskonLock = false;
            hitungTotalFinal();
        }


        function syncDiskonFromPersen() {
            if (syncDiskonLock) return;
            syncDiskonLock = true;

            const subTotal = getSubTotal();

            let pct = parsePercent(document.getElementById('diskon_persen').value || 0);
            pct = Math.min(Math.max(pct, 0), 100);

            const diskonRp = Math.round(subTotal * (pct / 100));

            setRupiahInput(document.getElementById('diskon_rupiah'), diskonRp);
            document.getElementById('diskon_persen').value = formatPercent(pct);

            syncDiskonLock = false;
            hitungTotalFinal();
        }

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
                    const disc = Number(it.diskon || 0);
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
                                <button class="btn btn-outline-danger btn-sm btn-hapus" type="button" data-id-temp="${it.id_temp_detail}">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            }

            setRupiahInput(document.getElementById('sub_total_harga'), subTotalServer);

            const dr = toNumber(document.getElementById('diskon_rupiah').value || 0);
            const dp = parsePercent(document.getElementById('diskon_persen').value || 0);
            if (dr > 0) syncDiskonFromRupiah();
            else if (dp > 0) syncDiskonFromPersen();
            else hitungTotalFinal();
        }

        function refreshCart() {
            return apiGet(TEMP.items).done(renderCartFromServer);
        }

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
            LAST_BARANG = data;
            document.getElementById('id_barang').value = data.id || '';
            if (data.stok != null) document.getElementById('stok').value = data.stok;
            refreshHargaByTipeItem();

            // const isManual = document.getElementById('inputManual')?.checked;
            // if (!isManual) document.getElementById('qty').value = 1;
        }

        function refreshHargaByTipeItem() {
            const isManual = document.getElementById('inputManual')?.checked;
            if (isManual) return;
            if (!LAST_BARANG) return;

            const tipe = document.getElementById('tipe_harga_item')?.value || 'eceran';
            const hargaJual = toNumber(LAST_BARANG.harga_jual ?? 0);
            const hargaGrosir = toNumber(LAST_BARANG.harga_grosir ?? 0);

            const harga = (tipe === 'grosir') ? hargaGrosir : hargaJual;
            setRupiahInput(document.getElementById('harga_satuan'), harga);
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
                    headers: authHeaders(),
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
                    headers: authHeaders(),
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

                LAST_BARANG = null;
                document.getElementById('id_barang').value = '';
                document.getElementById('stok').value = '';
                document.getElementById('harga_satuan').value = '';
                document.getElementById('qty').value = 1;
                document.getElementById('diskon').value = 0;

                syncLock = false;
            });
        }

        function initSelect2MemberPembayaran() {
            $('#id_member').select2({
                width: '100%',
                placeholder: $('#id_member').data('placeholder'),
                allowClear: true,
                ajax: {
                    url: SELECT2.member,
                    dataType: 'json',
                    delay: 250,
                    headers: authHeaders(),
                    data: params => ({
                        q: params.term,
                        page: params.page || 1
                    }),
                    processResults: (data, params) => {
                        params.page = params.page || 1;
                        return data;
                    }
                }
            });

            const umumOpt = new Option('Umum', '', true, true);
            $('#id_member').append(umumOpt).trigger('change');
            $('#member_text').val('Umum');

            $('#id_member').on('select2:select', function(e) {
                $('#member_text').val(e.params.data?.text || 'Umum');
            });

            $('#id_member').on('select2:clear', function() {
                $('#id_member').val('').trigger('change');
                $('#member_text').val('Umum');
            });

            const DEFAULT_PEMBAYARAN_ID = 1;

            $('#id_ktg_pembayaran').select2({
                width: '100%',
                placeholder: $('#id_ktg_pembayaran').data('placeholder'),
                allowClear: true,
                ajax: {
                    url: SELECT2.pembayaran,
                    dataType: 'json',
                    delay: 250,
                    headers: authHeaders(),
                    data: params => ({
                        q: params.term,
                        page: params.page || 1
                    }),
                    processResults: data => data
                }
            });

            // ✅ ambil text dari DB via endpoint yang sama
            if (DEFAULT_PEMBAYARAN_ID) {
                $.ajax({
                    url: SELECT2.pembayaran,
                    method: 'GET',
                    dataType: 'json',
                    headers: authHeaders(),
                    data: {
                        id: DEFAULT_PEMBAYARAN_ID
                    }
                }).done(function(res) {
                    if (res.results && res.results.length) {
                        const d = res.results[0];
                        const opt = new Option(d.text, d.id, true, true);
                        $('#id_ktg_pembayaran').append(opt).trigger('change');
                    }
                }).fail(function(xhr) {
                    console.error('Default pembayaran gagal', xhr.status, xhr.responseText);
                });
            }


        }

        function clearInputItem() {
            syncLock = true;
            $('#kode_barang').val(null).trigger('change');
            $('#nama_barang').val(null).trigger('change');
            syncLock = false;

            LAST_BARANG = null;

            document.getElementById('id_barang').value = '';
            document.getElementById('stok').value = '';
            document.getElementById('qty').value = 1;
            document.getElementById('diskon').value = 0;
            document.getElementById('harga_satuan').value = '';

            $('#kode_barang').select2('open');
        }

        let notaDebounce = null;

        function triggerNota() {
            clearTimeout(notaDebounce);
            notaDebounce = setTimeout(() => {
                const tanggal = document.getElementById('tanggal')?.value || '';
                const id_member = ($('#id_member').val() || '');

                if (!tanggal) return;

                apiPostNota(NOTA.trigger, {
                        tanggal,
                        id_member
                    })
                    .done((res) => {
                        const nota = res?.no_nota || '';
                        const notaEl = document.getElementById('no_nota');
                        if (notaEl) notaEl.value = nota;
                    })
                    .fail((xhr) => {
                        console.error('[triggerNota] failed', xhr.status, xhr.responseText);
                        alert(xhr.responseJSON?.message || 'Gagal trigger nomor nota.');
                    });
            }, 200);
        }

        document.addEventListener('DOMContentLoaded', () => {
            startCartLock();

            initSelect2Barang();
            initSelect2MemberPembayaran();

            refreshCart();

            setManualMode(document.getElementById('inputManual')?.checked);

            document.getElementById('inputManual')?.addEventListener('change', (e) => {
                setManualMode(e.target.checked);
            });

            document.getElementById('tipe_harga_item')?.addEventListener('change', refreshHargaByTipeItem);

            document.getElementById('diskon_rupiah')?.addEventListener('input', syncDiskonFromRupiah);
            document.getElementById('diskon_persen')?.addEventListener('input', syncDiskonFromPersen);
            document.getElementById('bayar')?.addEventListener('input', hitungKembalian);

            document.getElementById('btnSimpanItem')?.addEventListener('click', () => {
                const id_barang = document.getElementById('id_barang').value;
                const qty = Number(document.getElementById('qty').value || 0);
                const diskon_persen = Number(document.getElementById('diskon').value || 0);
                const harga_jual = toNumber(document.getElementById('harga_satuan').value);
                const stok = Number(document.getElementById('stok').value || 0);

                if (!id_barang) return alert('Pilih barang dulu (kode/nama).');
                if (harga_jual <= 0) return alert('Harga satuan wajib diisi.');
                if (qty <= 0) return alert('Qty minimal 1.');
                if (diskon_persen < 0 || diskon_persen > 100) return alert('Diskon harus 0 - 100.');
                if (stok > 0 && qty > stok) return alert('Qty melebihi stok.');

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
                        const msg = xhr.responseJSON?.errors?.qty?.[0] ||
                            xhr.responseJSON?.message || 'Gagal menambah item.';
                        alert(msg);
                    });
            });

            document.getElementById('btnBatalItem')?.addEventListener('click', clearInputItem);

            document.getElementById('btnHapusSemua')?.addEventListener('click', () => {
                if (!confirm('Yakin hapus semua item?')) return;

                apiPost(TEMP.clear, {})
                    .done(() => refreshCart())
                    .fail((xhr) => alert(xhr.responseJSON?.message || 'Gagal hapus semua.'));
            });

            document.getElementById('cartBody')?.addEventListener('click', (e) => {
                const btn = e.target.closest('.btn-hapus');
                if (!btn) return;

                const id_temp_detail = btn.getAttribute('data-id-temp');
                apiPost(TEMP.remove, {
                        id_temp_detail
                    })
                    .done(renderCartFromServer)
                    .fail((xhr) => alert(xhr.responseJSON?.message || 'Gagal hapus item.'));
            });
            document.getElementById('harga_satuan')?.addEventListener('input', (e) => {
                // hanya format kalau manual mode (biar tidak ganggu auto-fill)
                const isManual = document.getElementById('inputManual')?.checked;
                if (!isManual) return;

                const el = e.target;
                const caret = el.selectionStart;
                const n = toNumber(el.value);
                const formatted = n ? rupiah(n) : '';
                el.value = formatted;
                // simpel: taruh caret di akhir
                el.setSelectionRange(el.value.length, el.value.length);
            });

            function bindRupiahTyping(id) {
                const el = document.getElementById(id);
                if (!el) return;

                el.addEventListener('input', () => {
                    const n = toNumber(el.value);
                    el.value = n ? rupiah(n) : '';
                    el.setSelectionRange(el.value.length, el.value.length);
                });

                // optional: kalau user focus dan nilainya kosong, biar enak ngetik
                el.addEventListener('focus', () => {
                    if (el.value === '0') el.value = '';
                });
            }

            bindRupiahTyping('diskon_rupiah');
            bindRupiahTyping('bayar');



            triggerNota();
            document.getElementById('tanggal')?.addEventListener('change', triggerNota);
            $('#id_member').on('select2:select', triggerNota);
            $('#id_member').on('select2:clear', triggerNota);
        });
    </script>
@endpush
