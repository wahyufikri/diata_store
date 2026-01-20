@extends('layouts.app')

@section('title', 'Transaksi Pembelian')

@section('content')

@push('css')
<style>
  .required-star { color: #dc3545; font-weight: 700; }
</style>
@endpush

<div class="row">
  <div class="col-md-12">

    {{-- CARD: HEADER TRANSAKSI --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title">Form Transaksi Pembelian</div>
      </div>

      <div class="card-body">

        {{-- @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif --}}

        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label>No Nota</label>
              <input type="text" class="form-control" value="{{ $noNota }}" readonly>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label>Tanggal</label>
              <input type="text" class="form-control" value="{{ $tanggal }}" readonly>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              {{-- 1 --}}
                <label>
                  Supplier <span class="text-danger">*</span>
                </label>
                @php
                  $selectedSupplier = old('id_supplier', session('pembelian_id_supplier'));
                @endphp

                <select name="id_supplier"
                        class="form-control @error('id_supplier') is-invalid @enderror"
                        required
                        form="form-simpan">
                  <option value="">-- pilih supplier --</option>
                  @foreach($suppliers as $s)
                    <option value="{{ $s->id_supplier }}"
                      {{ (string)$selectedSupplier === (string)$s->id_supplier ? 'selected' : '' }}>
                      {{ $s->nama_supplier }}
                    </option>
                  @endforeach
                </select>

            </div>

          </div>
        </div>

      </div>
    </div>

    {{-- CARD: TAMBAH ITEM --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title">Tambah Item</div>
      </div>

      <form method="POST" action="{{ route('pembelian.cart.add') }}">
        @csrf
        <div class="card-body">

          <input type="hidden" name="id_barang" id="id_barang">

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Kode Barang</label>
                <input type="text" id="kode_barang" class="form-control" placeholder="Ketik kode barang" autocomplete="off">
              </div>
            </div>

            <div class="col-md-4" style="position:relative;">
              <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" id="nama_barang" class="form-control" placeholder="Ketik nama barang" autocomplete="off">
                <div id="nama_suggestions"
                     style="position:absolute; z-index:9999; background:#fff; border:1px solid #ddd; width:100%; display:none; max-height:220px; overflow:auto;">
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Stok</label>
                <input type="text" id="stok" class="form-control" readonly>
                <small class="form-text text-muted">Stok otomatis dari tabel stok.</small>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Harga Beli (Rp.)</label>
                <div class="input-group">
                  <span class="input-group-text">Rp</span>
                  <input type="number" name="harga_beli" id="harga_beli" class="form-control" min="0" required>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                
                <label>
                  Qty <span class="text-danger">*</span>
                </label>

                <input type="number"
                      name="qty"
                      id="qty"
                      class="form-control @error('qty') is-invalid @enderror"
                      min="1"
                      required>

              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Diskon Item (%)</label>
                <input type="number" name="diskon" class="form-control js-zeroable" min="0" max="100" value="0">
              </div>
            </div>
          </div>

        </div>

        <div class="card-action">
          <button type="submit" class="btn btn-primary">Tambah ke Keranjang</button>
        </div>
      </form>
    </div>

    {{-- CARD: KERANJANG --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title">Keranjang</div>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th style="width:100px;">Stok</th>
                <th style="width:160px;">Harga Beli</th>
                <th style="width:90px;">Qty</th>
                <th style="width:110px;">Diskon (%)</th>
                <th style="width:160px;">Sub Total</th>
                <th style="width:90px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($cart as $item)
                <tr>
                  <td>{{ $item['kode_barang'] ?? '-' }}</td>
                  <td>{{ $item['nama_barang'] ?? '-' }}</td>
                  <td>{{ $item['stok'] ?? 0 }}</td>
                  <td>Rp {{ number_format($item['harga_beli'], 0, ',', '.') }}</td>
                  <td>{{ $item['qty'] }}</td>
                  <td>{{ $item['diskon'] ?? 0 }}</td>
                  <td>Rp {{ number_format($item['sub_total'], 0, ',', '.') }}</td>
                  <td>
                    <form method="POST" action="{{ route('pembelian.cart.remove') }}">
                      @csrf
                      <input type="hidden" name="id_barang" value="{{ $item['id_barang'] }}">
                      <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center">Keranjang kosong.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="card-action">
        <form method="POST" action="{{ route('pembelian.cart.clear') }}">
          @csrf
          <button type="submit" class="btn btn-danger">Hapus Semua</button>
        </form>
      </div>
    </div>



    {{-- CARD RINGKASAN --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title">Ringkasan</div>
      </div>

      <div class="card-body">
        <form id="form-simpan" method="POST" action="{{ route('pembelian.store') }}">
          @csrf

          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label>Sub Total</label>
                <input type="text" class="form-control" value="Rp {{ number_format($subtotal,0,',','.') }}" readonly>
                <input type="hidden" id="subtotal_raw" value="{{ $subtotal }}">
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group">
                <label>Diskon Global (%)</label>
                <input type="number" name="diskon_global" id="diskon_global"
                  class="form-control js-zeroable" min="0" max="100" value="0">
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group">
                <label>PPN (%)</label>
                <input type="number" name="ppn_global" id="ppn_global"
                      class="form-control js-zeroable" min="0" max="100" value="0">              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group">
                <label>Total Tagihan</label>
                <input type="text" id="total_tagihan_view" class="form-control" readonly>
                <input type="hidden" name="total_tagihan" id="total_tagihan_raw">
              </div>
            </div>
          </div>

          <hr>

          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label>Bayar</label>
                <div class="input-group">
                  <span class="input-group-text">Rp</span>
                  <input type="number" name="bayar_awal" id="bayar_awal"
                        class="form-control js-zeroable" min="0" value="0">
                </div>
                <small class="form-text text-muted">Tidak boleh melebihi total tagihan.</small>
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group">
                <label>Sisa Pembayaran</label>
                <input type="text" id="sisa_view" class="form-control" readonly>
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group">
                <label>Keterangan Pembayaran</label>
                <input type="text" name="keterangan_bayar" class="form-control" placeholder="DP / Cicilan ke-1 (opsional)">
              </div>
            </div>
          </div>

          <div class="card-action">
            <button type="submit" class="btn btn-success">Simpan Transaksi</button>
            <a href="{{ route('pembelian.index') }}" class="btn btn-danger">Kembali</a>
          </div>
        </form>
      </div>
    </div>


  </div>
</div>

{{-- JS  --}}
<script>
  const searchUrl = "{{ route('ajax.barang.search') }}";
  const lookupUrl = "{{ route('ajax.barang.lookup') }}";

  const elId = document.getElementById('id_barang');
  const elKode = document.getElementById('kode_barang');
  const elNama = document.getElementById('nama_barang');
  const elStok = document.getElementById('stok');
  const elHarga = document.getElementById('harga_beli');
  const elQty = document.getElementById('qty');
  const elSug = document.getElementById('nama_suggestions');

  let isFilling = false;
  let tNama = null;

  function hideSug() {
    elSug.style.display = 'none';
    elSug.innerHTML = '';
  }

  function fillBarang(d) {
    isFilling = true;
    elId.value = d.id_barang;
    elKode.value = d.kode_barang;
    elNama.value = d.nama_barang;
    elStok.value = d.stok;
    elHarga.value = d.harga_beli;

    isFilling = false;
  }

  async function searchNama(q) {
    const params = new URLSearchParams({ q });
    const res = await fetch(`${searchUrl}?${params.toString()}`, { headers: { 'Accept': 'application/json' }});
    const json = await res.json();
    if (!json.ok) return [];
    return json.data || [];
  }

  function renderSug(items) {
    if (!items.length) { hideSug(); return; }

    elSug.innerHTML = items.map((it, idx) => `
      <div data-idx="${idx}" style="padding:8px; cursor:pointer; border-bottom:1px solid #eee;">
        <strong>${it.nama_barang}</strong><br>
        <small>Kode: ${it.kode_barang} | Stok: ${it.stok}</small>
      </div>
    `).join('');

    elSug.style.display = 'block';

    elSug.querySelectorAll('div[data-idx]').forEach(div => {
      div.addEventListener('click', () => {
        const it = items[parseInt(div.dataset.idx, 10)];
        fillBarang(it);
        hideSug();
      });
    });
  }

  elNama.addEventListener('input', () => {
    if (isFilling) return;

    const q = (elNama.value || '').trim();
    if (tNama) clearTimeout(tNama);

    if (q.length < 2) { hideSug(); return; }

    tNama = setTimeout(async () => {
      const items = await searchNama(q);
      renderSug(items);
    }, 250);
  });

  document.addEventListener('click', (e) => {
    if (!elSug.contains(e.target) && e.target !== elNama) hideSug();
  });

  async function lookupKode(value) {
    value = (value || '').trim();
    if (value.length < 2) return;

    const params = new URLSearchParams({ field: 'kode_barang', value });
    const res = await fetch(`${lookupUrl}?${params.toString()}`, { headers: { 'Accept': 'application/json' }});
    const json = await res.json();
    if (!json.ok) return;
    fillBarang(json.data);
  }

  elKode.addEventListener('input', () => {
    if (isFilling) return;
    lookupKode(elKode.value);
  });


  function rupiah(n) {
    n = Math.round(Number(n || 0));
    return 'Rp ' + n.toLocaleString('id-ID');
  }

  function recalc() {
    const subtotal = Number(document.getElementById('subtotal_raw').value || 0);
    const diskon = Math.min(100, Math.max(0, Number(document.getElementById('diskon_global').value || 0)));
    const ppn = Math.min(100, Math.max(0, Number(document.getElementById('ppn_global').value || 0)));

    const diskonRp = subtotal * (diskon / 100);
    const dpp = subtotal - diskonRp;
    const ppnRp = dpp * (ppn / 100);
    const total = dpp + ppnRp;

    document.getElementById('total_tagihan_view').value = rupiah(total);
    document.getElementById('total_tagihan_raw').value = total.toFixed(2);

    // bayar dan sisa
    const bayarEl = document.getElementById('bayar_awal');
    let bayar = Number(bayarEl.value || 0);


    if (bayar > total) {
      bayar = total;
      bayarEl.value = Math.floor(total); // biar tidak kepanjangan
    }

    const sisa = total - bayar;
    document.getElementById('sisa_view').value = rupiah(sisa);
  }

  document.getElementById('diskon_global').addEventListener('input', recalc);
  document.getElementById('ppn_global').addEventListener('input', recalc);
  document.getElementById('bayar_awal').addEventListener('input', recalc);

  // init
  recalc();
  const supplierSelect = document.querySelector('select[name="id_supplier"]');

  supplierSelect.addEventListener('change', async () => {
    await fetch("{{ route('pembelian.session.supplier') }}", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": "{{ csrf_token() }}",
        "Accept": "application/json"
      },
      body: JSON.stringify({ id_supplier: supplierSelect.value })
    });
  });



document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('input.js-zeroable').forEach((el) => {
    el.addEventListener('focus', () => {
      if (el.value === '0') el.value = '';
    });

    el.addEventListener('blur', () => {
      if (el.value.trim() === '') el.value = '0';
    });
  });
});
</script>




@endsection


