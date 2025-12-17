@extends('layouts.app')

@section('title', 'Return Supplier')

@section('content')

<h1>Pengembalian</h1>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div class="card-title">
            Transaksi Return ( <b>{{ auth()->user()->name ?? '-' }}</b> )
        </div>
        <a href="{{ route('return_supplier.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card-body">

        {{-- Ini boleh kamu hapus kalau udah pakai swal global --}}
        {{-- @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif --}}

        {{-- ===== URL CONFIG (tanpa @json) ===== --}}
        <div id="rs-url"
             data-pembelian-search="{{ route('return_supplier.pembelian.search') }}"
             data-pembelian-info="{{ route('return_supplier.pembelian.info') }}"
             data-pembelian-barang="{{ route('return_supplier.pembelian.barang') }}">
        </div>

        {{-- ===== HEADER ===== --}}
        <div class="row mb-3">
            <div class="col-md-2 d-flex align-items-center"><b>No Nota</b></div>
            <div class="col-md-4">
                <select id="pembelian_select" class="form-control" style="width:100%">
                    @if(!empty($draft['id_pembelian']))
                        <option value="{{ $draft['id_pembelian'] }}" selected>{{ $draft['no_data'] }}</option>
                    @endif
                </select>
                <small class="text-muted">* Pilih No Nota pembelian</small>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-2 d-flex align-items-center"><b>Tanggal</b></div>
            <div class="col-md-4">
                <input type="date" id="tanggal" class="form-control"
                       value="{{ old('tanggal', $draft['tanggal'] ?? date('Y-m-d')) }}">
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-2 d-flex align-items-center"><b>Supplier</b></div>
            <div class="col-md-4">
                <input type="text" id="nama_supplier" class="form-control"
                       value="{{ old('nama_supplier', $draft['nama_supplier'] ?? '') }}" readonly>
                <small class="text-muted">* Otomatis dari No Nota</small>
            </div>
        </div>

        {{-- hidden draft --}}
        <input type="hidden" id="id_pembelian" value="{{ $draft['id_pembelian'] ?? '' }}">
        <input type="hidden" id="no_data" value="{{ $draft['no_data'] ?? '' }}">
        <input type="hidden" id="id_supplier" value="{{ $draft['id_supplier'] ?? '' }}">

        <hr>

        {{-- ===== INPUT ITEM ===== --}}
        <div class="row align-items-end">
            <div class="col-md-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" id="kode_barang" class="form-control" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">Nama Barang</label>
                <select id="barang_select" class="form-control" style="width:100%" disabled>
                    <option value="">Pilih barang...</option>
                </select>
                {{-- <small class="text-muted">* Barang sesuai no nota</small> --}}
            </div>

            <div class="col-md-1">
                <label class="form-label">Qty Beli</label>
                <input type="text" id="qty_beli" class="form-control" readonly>
            </div>

            <div class="col-md-1">
                <label class="form-label">Qty Retur</label>
                <input type="number" id="qty" class="form-control" min="1">
            </div>

            <div class="col-md-4 text-end">
                <form id="form-add" action="{{ route('return_supplier.cart.add') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="id_pembelian" id="h_id_pembelian">
                    <input type="hidden" name="no_data" id="h_no_data">
                    <input type="hidden" name="tanggal" id="h_tanggal">
                    <input type="hidden" name="id_supplier" id="h_id_supplier">
                    <input type="hidden" name="id_barang" id="h_id_barang">
                    <input type="hidden" name="qty" id="h_qty">

                    <button class="btn btn-primary" type="submit">Simpan Item</button>
                </form>

                <button class="btn btn-warning" type="button" id="btn-batal-item">Batal Item</button>

            </div>
        </div>

        {{-- ===== TABLE CART ===== --}}
        <div class="table-responsive mt-4">
            <table class="display table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Qty</th>
                        <th>Harga Satuan</th>
                        <th>Harga Akhir</th>
                        <th style="width:10%">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cart as $i => $it)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $it['kode_barang'] }}</td>
                            <td>{{ $it['nama_barang'] }}</td>
                            <td>{{ $it['qty'] }}</td>
                            <td>Rp. {{ number_format($it['harga'], 0, ',', '.') }}</td>
                            <td>Rp. {{ number_format($it['subtotal'], 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('return_supplier.cart.remove') }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <input type="hidden" name="index" value="{{ $i }}">
                                    <button class="btn btn-danger btn-icon btn-icon-sm" type="submit">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">Belum ada item</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <form id="form-clear" action="{{ route('return_supplier.cart.clear') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-danger" type="submit">Hapus Semua</button>
                </form>

        {{-- ===== SUBTOTAL ===== --}}
        <div class="row mt-3" style="max-width: 900px;">
            <div class="col-md-2"><b>Sub Total</b></div>
            <div class="col-md-1"><b>:</b></div>
            <div class="col-md-1"><b>Rp.</b></div>
            <div class="col-md-4">
                <input type="text" class="form-control" value="{{ number_format($subtotal, 0, ',', '.') }}" readonly>
            </div>
        </div>

        {{-- ===== SIMPAN / BATAL ===== --}}
        <div class="mt-4">
            <form id="form-store" action="{{ route('return_supplier.store') }}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" name="id_pembelian" id="s_id_pembelian">
                <input type="hidden" name="no_data" id="s_no_data">
                <input type="hidden" name="tanggal" id="s_tanggal">
                <input type="hidden" name="id_supplier" id="s_id_supplier">

                <button class="btn btn-primary px-4" type="submit" {{ count($cart) ? '' : 'disabled' }}>
                    Simpan
                </button>
            </form>

            <form action="{{ route('return_supplier.cancel') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-danger px-4" type="submit">Batal</button>
            </form>
        </div>

    </div>
</div>

@endsection

@push('script')
<script>
$(document).ready(function () {
    const $cfg = $('#rs-url');
    const urlPembelianSearch = $cfg.data('pembelian-search');
    const urlPembelianInfo   = $cfg.data('pembelian-info');
    const urlPembelianBarang = $cfg.data('pembelian-barang');

    const $pembelian = $('#pembelian_select');
    const $barang    = $('#barang_select');

    function syncHidden() {
        $('#h_id_pembelian').val($('#id_pembelian').val());
        $('#h_no_data').val($('#no_data').val());
        $('#h_tanggal').val($('#tanggal').val());
        $('#h_id_supplier').val($('#id_supplier').val());
        $('#h_id_barang').val($barang.val() || '');

        $('#s_id_pembelian').val($('#id_pembelian').val());
        $('#s_no_data').val($('#no_data').val());
        $('#s_tanggal').val($('#tanggal').val());
        $('#s_id_supplier').val($('#id_supplier').val());
    }

    function resetItemForm() {
        $('#kode_barang').val('');
        $('#qty_beli').val('');
        $('#qty').val('');
        $barang.val(null).trigger('change');
        syncHidden();
    }

    function resetBarangDropdown() {
        $barang.prop('disabled', true);
        $barang.empty().append(new Option('Pilih barang...', '', true, false)).trigger('change');
        resetItemForm();
    }

    function setHeaderFromInfo(info) {
        $('#id_pembelian').val(info.id_pembelian || '');
        $('#no_data').val(info.no_nota || '');
        $('#id_supplier').val(info.id_supplier || '');
        $('#nama_supplier').val(info.nama_supplier || '');
        syncHidden();
    }

    // SELECT2 Pembelian
    $pembelian.select2({
        theme: 'bootstrap-5',
        placeholder: 'Pilih No Nota...',
        allowClear: false,
        ajax: {
            url: urlPembelianSearch,
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { q: params.term || '' };
            },
            processResults: function (data) {
                return {
                    results: data.map(row => ({
                        id: row.id_pembelian,
                        text: row.no_nota
                    }))
                };
            }
        }
    });

    // SELECT2 Barang (options akan diisi setelah pilih pembelian)
    $barang.select2({
        theme: 'bootstrap-5',
        placeholder: 'Pilih barang...',
        allowClear: false
    });

    async function loadBarangForPembelian(idPembelian) {
        resetBarangDropdown();
        if (!idPembelian) return;

        const list = await $.get(urlPembelianBarang, { id_pembelian: idPembelian });

        list.forEach(b => {
            const opt = new Option(`${b.kode_barang} - ${b.nama_barang}`, b.id_barang, false, false);
            $(opt).attr('data-kode', b.kode_barang);
            $(opt).attr('data-qtybeli', b.qty_beli);
            $barang.append(opt);
        });

        $barang.prop('disabled', false).trigger('change');
    }

    // Event pilih pembelian
    $pembelian.on('select2:select', async function (e) {
        const id = e.params.data.id;

        const info = await $.get(urlPembelianInfo, { id_pembelian: id });
        setHeaderFromInfo(info);

        await loadBarangForPembelian(id);

        // langsung buka list barang
        $barang.select2('open');
    });

    $pembelian.on('select2:clear', function () {
        setHeaderFromInfo({ id_pembelian: '', no_nota: '', id_supplier: '', nama_supplier: '' });
        resetBarangDropdown();
    });

    // pilih barang -> isi kode + qty beli
    $barang.on('select2:select', function () {
        const opt = $(this).find(':selected');
        $('#kode_barang').val(opt.data('kode') || '');
        $('#qty_beli').val(opt.data('qtybeli') || '');
        syncHidden();
        $('#qty').focus();
    });

    // Tanggal berubah
    $('#tanggal').on('change', syncHidden);

    // Submit add item
    $('#form-add').on('submit', function (e) {
        syncHidden();
        $('#h_qty').val($('#qty').val());

        if (!$('#id_pembelian').val()) { e.preventDefault(); swal("Gagal!", "Pilih No Nota pembelian dulu", "error"); return; }
        if (!$('#id_supplier').val()) { e.preventDefault(); swal("Gagal!", "Supplier belum terisi", "error"); return; }
        if (!$barang.val())           { e.preventDefault(); swal("Gagal!", "Pilih barang dulu", "error"); return; }

        const q = parseInt($('#qty').val() || '0', 10);
        if (q <= 0) { e.preventDefault(); swal("Gagal!", "Qty retur harus diisi", "error"); return; }
    });

    // Submit store
    $('#form-store').on('submit', function (e) {
        syncHidden();
        if (!$('#id_pembelian').val()) { e.preventDefault(); swal("Gagal!", "Pilih No Nota pembelian dulu", "error"); return; }
    });

    $('#btn-batal-item').on('click', function () {
        resetItemForm();
    });

    // INIT
    syncHidden();

    // kalau reload dan draft ada id_pembelian, load barangnya
    const existingId = $('#id_pembelian').val();
    if (existingId) {
        loadBarangForPembelian(existingId).then(() => {
            $barang.prop('disabled', false).trigger('change');
        });
    }
});
</script>
@endpush
