@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2>Pengembalian</h2>

    <div class="card">
        <div class="card-header">
            Transaksi Return ( <b>{{ auth()->user()->name ?? '-' }}</b> )
        </div>

        <div class="card-body">

            @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
            @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </div>
            @endif

            {{-- HEADER (model lama: no nota editable) --}}
            <div class="row mb-3">
                <div class="col-md-2 d-flex align-items-center"><b>No Nota</b></div>
                <div class="col-md-4">
                    <input type="text" id="no_data" class="form-control" value="{{ old('no_data', $draft['no_data']) }}">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-2 d-flex align-items-center"><b>Tanggal</b></div>
                <div class="col-md-4">
                    <input type="date" id="tanggal" class="form-control" value="{{ old('tanggal', $draft['tanggal']) }}">
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-2 d-flex align-items-center"><b>Supplier</b></div>
                <div class="col-md-4">
                    <select id="id_supplier" class="form-control">
                        <option value="">Pilih Supplier...</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id_supplier }}"
                                {{ (string)old('id_supplier', $draft['id_supplier']) === (string)$s->id_supplier ? 'selected' : '' }}>
                                {{ $s->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <hr>

            {{-- INPUT ITEM (kode/nama/stok/qty) --}}
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label>Kode Barang</label>
                    <input type="text" id="kode_barang" class="form-control" autocomplete="off">
                </div>

                <div class="col-md-3">
                    <label>Nama Barang</label>
                    <input type="text" id="nama_barang" class="form-control" autocomplete="off">
                </div>

                <div class="col-md-1">
                    <label>Stok</label>
                    <input type="text" id="stok" class="form-control" readonly>
                </div>

                <div class="col-md-1">
                    <label>Qty</label>
                    <input type="number" id="qty" class="form-control" min="1">
                </div>

                <div class="col-md-4 text-end">
                    {{-- SIMPAN ITEM --}}
                    <form id="form-add" action="{{ route('return_supplier.cart.add') }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="no_data" id="h_no_data">
                        <input type="hidden" name="tanggal" id="h_tanggal">
                        <input type="hidden" name="id_supplier" id="h_id_supplier">

                        <input type="hidden" name="id_barang" id="id_barang">
                        <input type="hidden" name="qty" id="h_qty">

                        <button class="btn btn-primary" type="submit">Simpan Item</button>
                    </form>

                    <button class="btn btn-warning" type="button" id="btn-batal-item">Batal Item</button>

                    {{-- HAPUS SEMUA --}}
                    <form id="form-clear" action="{{ route('return_supplier.cart.clear') }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="no_data" class="hh_no_data">
                        <input type="hidden" name="tanggal" class="hh_tanggal">
                        <input type="hidden" name="id_supplier" class="hh_id_supplier">
                        <button class="btn btn-danger" type="submit">Hapus Semua</button>
                    </form>
                </div>
            </div>

            {{-- suggestion box --}}
            <div class="row">
                <div class="col-md-6 position-relative">
                    <div id="suggestions" class="suggestions d-none"></div>
                </div>
            </div>

            {{-- TABLE CART --}}
            <table class="table table-bordered mt-4" style="max-width: 900px;">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Qty</th>
                        <th>Harga Satuan</th>
                        <th>Harga Akhir</th>
                        <th>Opsi</th>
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
                                <form action="{{ route('return_supplier.cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="no_data" class="hh_no_data">
                                    <input type="hidden" name="tanggal" class="hh_tanggal">
                                    <input type="hidden" name="id_supplier" class="hh_id_supplier">
                                    <input type="hidden" name="index" value="{{ $i }}">
                                    <button class="btn btn-danger btn-sm" type="submit">🗑</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">Belum ada item</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{-- SUBTOTAL --}}
            <div class="row mt-4" style="max-width: 900px;">
                <div class="col-md-2"><b>Sub Total</b></div>
                <div class="col-md-1"><b>:</b></div>
                <div class="col-md-1"><b>Rp.</b></div>
                <div class="col-md-4">
                    <input type="text" class="form-control" value="{{ number_format($subtotal, 0, ',', '.') }}" readonly>
                </div>
            </div>

            {{-- BUTTON SIMPAN / BATAL --}}
            <div class="mt-4" style="max-width: 900px;">
                <form id="form-store" action="{{ route('return_supplier.store') }}" method="POST" class="d-inline">
                    @csrf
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
</div>

<style>
.suggestions{
    position:absolute;
    z-index:1000;
    background:#fff;
    border:1px solid #ddd;
    width:100%;
    max-height:240px;
    overflow:auto;
    border-radius:6px;
    margin-top:4px;
}
.suggestions .item{ padding:8px 10px; cursor:pointer; }
.suggestions .item:hover{ background:#f4f4f4; }
</style>

<script>
const kodeInput = document.getElementById('kode_barang');
const namaInput = document.getElementById('nama_barang');
const stokInput = document.getElementById('stok');
const qtyInput  = document.getElementById('qty');
const idBarang  = document.getElementById('id_barang');

const box = document.getElementById('suggestions');
let timer = null;

function hideBox(){ box.classList.add('d-none'); box.innerHTML=''; }

function syncHeaderHidden() {
  const noData = document.getElementById('no_data').value;
  const tanggal = document.getElementById('tanggal').value;
  const supplier = document.getElementById('id_supplier').value;

  document.getElementById('h_no_data').value = noData;
  document.getElementById('h_tanggal').value = tanggal;
  document.getElementById('h_id_supplier').value = supplier;

  document.getElementById('s_no_data').value = noData;
  document.getElementById('s_tanggal').value = tanggal;
  document.getElementById('s_id_supplier').value = supplier;

  document.querySelectorAll('.hh_no_data').forEach(el => el.value = noData);
  document.querySelectorAll('.hh_tanggal').forEach(el => el.value = tanggal);
  document.querySelectorAll('.hh_id_supplier').forEach(el => el.value = supplier);
}

function renderSuggestions(list){
  if(!list.length) return hideBox();
  box.innerHTML = list.map(b => `
    <div class="item"
      data-id="${b.id_barang}"
      data-kode="${b.kode_barang}"
      data-nama="${b.nama_barang}"
      data-stok="${b.stok ?? 0}">
      <b>${b.kode_barang}</b> — ${b.nama_barang}
    </div>
  `).join('');
  box.classList.remove('d-none');

  box.querySelectorAll('.item').forEach(el => {
    el.addEventListener('click', () => {
      idBarang.value = el.dataset.id;
      kodeInput.value = el.dataset.kode;
      namaInput.value = el.dataset.nama;
      stokInput.value = el.dataset.stok;
      hideBox();
      qtyInput.focus();
    });
  });
}

async function doSearch(q){
  const res = await fetch(`{{ route('return_supplier.barang.search') }}?q=${encodeURIComponent(q)}`);
  const data = await res.json();
  renderSuggestions(data);
}

function onType(q){
  clearTimeout(timer);
  idBarang.value = '';
  stokInput.value = '';
  if(q.trim().length < 1) return hideBox();
  timer = setTimeout(() => doSearch(q), 200);
}

kodeInput.addEventListener('input', () => onType(kodeInput.value));
namaInput.addEventListener('input', () => onType(namaInput.value));

document.addEventListener('click', (e) => {
  if (!box.contains(e.target) && e.target !== kodeInput && e.target !== namaInput) hideBox();
});

document.getElementById('btn-batal-item').addEventListener('click', () => {
  kodeInput.value = '';
  namaInput.value = '';
  stokInput.value = '';
  qtyInput.value  = '';
  idBarang.value  = '';
  hideBox();
  kodeInput.focus();
});

document.getElementById('form-add').addEventListener('submit', (e) => {
  syncHeaderHidden();
  document.getElementById('h_qty').value = qtyInput.value;

  if(!document.getElementById('h_id_supplier').value){
    e.preventDefault(); alert('Supplier harus dipilih dulu'); return;
  }
  if(!idBarang.value){
    e.preventDefault(); alert('Pilih barang dari list yang muncul'); return;
  }
  if(!qtyInput.value || parseInt(qtyInput.value) <= 0){
    e.preventDefault(); alert('Qty harus diisi'); return;
  }
});

document.getElementById('form-store').addEventListener('submit', () => {
  syncHeaderHidden();
});

// init
syncHeaderHidden();
</script>
@endsection
