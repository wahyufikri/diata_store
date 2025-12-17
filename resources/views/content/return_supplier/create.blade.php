@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Transaksi Return Supplier</h3>
        <a href="{{ route('return_supplier.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="card">
        <div class="card-header">
            Transaksi Return ( <b>{{ auth()->user()->name ?? '-' }}</b> )
        </div>

        <div class="card-body">

            {{-- HEADER: pilih NO NOTA pembelian --}}
            <div class="row mb-3">
                <div class="col-md-2 d-flex align-items-center"><b>No Nota</b></div>
                <div class="col-md-4 position-relative">
                    <input type="text" id="no_nota_pembelian" class="form-control"
                           value="{{ $draft['no_data'] ?? '' }}" placeholder="ketik no nota pembelian..." autocomplete="off">
                    <input type="hidden" id="id_pembelian" value="{{ $draft['id_pembelian'] ?? '' }}">
                    <div id="nota_suggestions" class="suggestions d-none"></div>
                </div>
            </div>

            {{-- tanggal retur --}}
            <div class="row mb-3">
                <div class="col-md-2 d-flex align-items-center"><b>Tanggal</b></div>
                <div class="col-md-4">
                    <input type="date" id="tanggal" class="form-control" value="{{ $draft['tanggal'] ?? date('Y-m-d') }}">
                </div>
            </div>

            {{-- supplier otomatis --}}
            <div class="row mb-4">
                <div class="col-md-2 d-flex align-items-center"><b>Supplier</b></div>
                <div class="col-md-4">
                    <input type="text" id="nama_supplier" class="form-control" value="{{ $draft['nama_supplier'] ?? '' }}" readonly>
                    <input type="hidden" id="id_supplier" value="{{ $draft['id_supplier'] ?? '' }}">
                </div>
            </div>

            <hr>

            {{-- INPUT ITEM --}}
            <div class="row align-items-end mb-2">
                <div class="col-md-3">
                    <label>Kode Barang</label>
                    <input type="text" id="kode_barang" class="form-control" autocomplete="off" placeholder="ketik kode...">
                </div>

                <div class="col-md-3">
                    <label>Nama Barang</label>
                    <input type="text" id="nama_barang" class="form-control" autocomplete="off" placeholder="ketik nama...">
                </div>

                <div class="col-md-1">
                    <label>Qty Beli</label>
                    <input type="text" id="qty_beli" class="form-control" readonly>
                </div>

                <div class="col-md-1">
                    <label>Qty Retur</label>
                    <input type="number" id="qty" class="form-control" min="1">
                </div>

                <div class="col-md-4 text-end">
                    {{-- SIMPAN ITEM --}}
                    <form id="form-add" action="{{ route('return_supplier.cart.add') }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="id_pembelian" id="h_id_pembelian">
                        <input type="hidden" name="no_data" id="h_no_data">
                        <input type="hidden" name="tanggal" id="h_tanggal">
                        <input type="hidden" name="id_supplier" id="h_id_supplier">

                        <input type="hidden" name="id_barang" id="id_barang">
                        <input type="hidden" name="qty" id="h_qty">

                        <button type="submit" class="btn btn-primary">Simpan Item</button>
                    </form>

                    <button type="button" id="btn-batal-item" class="btn btn-warning">Batal Item</button>

                    <form action="{{ route('return_supplier.cart.clear') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger">Hapus Semua</button>
                    </form>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6 position-relative">
                    <div id="barang_suggestions" class="suggestions d-none"></div>
                </div>
            </div>

            {{-- TABLE CART --}}
            <table class="table table-bordered mt-3" style="max-width: 950px;">
                <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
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
                        <td>Rp. {{ number_format($it['harga'],0,',','.') }}</td>
                        <td>Rp. {{ number_format($it['subtotal'],0,',','.') }}</td>
                        <td>
                            <form action="{{ route('return_supplier.cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="index" value="{{ $i }}">
                                <button class="btn btn-danger btn-sm" type="submit">🗑</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada item</td></tr>
                @endforelse
                </tbody>
            </table>

            {{-- SUBTOTAL --}}
            <div class="row mt-4" style="max-width: 950px;">
                <div class="col-md-2"><b>Sub Total</b></div>
                <div class="col-md-1"><b>:</b></div>
                <div class="col-md-1"><b>Rp.</b></div>
                <div class="col-md-4">
                    <input class="form-control" value="{{ number_format($subtotal,0,',','.') }}" readonly>
                </div>
            </div>

            {{-- SIMPAN / BATAL --}}
            <div class="d-flex justify-content-center gap-2 mt-4">
                <form id="form-store" action="{{ route('return_supplier.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_pembelian" id="s_id_pembelian">
                    <input type="hidden" name="no_data" id="s_no_data">
                    <input type="hidden" name="tanggal" id="s_tanggal">
                    <input type="hidden" name="id_supplier" id="s_id_supplier">

                    <button class="btn btn-primary px-4" type="submit" {{ count($cart) ? '' : 'disabled' }}>
                        Simpan
                    </button>
                </form>

                <form action="{{ route('return_supplier.cancel') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger px-4" type="submit">Batal</button>
                </form>
            </div>

        </div>
    </div>
</div>

<style>
.suggestions{
    position:absolute; z-index:1000; background:#fff; border:1px solid #ddd;
    width:100%; max-height:240px; overflow:auto; border-radius:6px; margin-top:4px;
}
.suggestions .item{ padding:8px 10px; cursor:pointer; }
.suggestions .item:hover{ background:#f4f4f4; }
</style>

<script>
const notaInput = document.getElementById('no_nota_pembelian');
const idPembelianInput = document.getElementById('id_pembelian');
const supplierName = document.getElementById('nama_supplier');
const supplierId = document.getElementById('id_supplier');
const tanggalInput = document.getElementById('tanggal');
const notaBox = document.getElementById('nota_suggestions');

const kodeInput = document.getElementById('kode_barang');
const namaInput = document.getElementById('nama_barang');
const qtyBeliInput = document.getElementById('qty_beli');
const qtyInput = document.getElementById('qty');
const idBarang = document.getElementById('id_barang');
const barangBox = document.getElementById('barang_suggestions');

let t1=null, t2=null;

function hide(box){ box.classList.add('d-none'); box.innerHTML=''; }

function syncHidden() {
  const idp = idPembelianInput.value;
  const noData = notaInput.value;
  const tgl = tanggalInput.value;
  const sup = supplierId.value;

  // add item
  document.getElementById('h_id_pembelian').value = idp;
  document.getElementById('h_no_data').value = noData;
  document.getElementById('h_tanggal').value = tgl;
  document.getElementById('h_id_supplier').value = sup;

  // store
  document.getElementById('s_id_pembelian').value = idp;
  document.getElementById('s_no_data').value = noData;
  document.getElementById('s_tanggal').value = tgl;
  document.getElementById('s_id_supplier').value = sup;
}

async function searchPembelian(q){
  const res = await fetch(`{{ route('return_supplier.pembelian.search') }}?q=${encodeURIComponent(q)}`);
  const data = await res.json();
  if(!data.length){ hide(notaBox); return; }

  notaBox.innerHTML = data.map(p => `
    <div class="item" data-id="${p.id_pembelian}" data-nota="${p.no_nota}">
      <b>${p.no_nota}</b> <small class="text-muted">(${p.tanggal})</small>
    </div>
  `).join('');
  notaBox.classList.remove('d-none');

  notaBox.querySelectorAll('.item').forEach(el => {
    el.addEventListener('click', async () => {
      const idp = el.dataset.id;
      const nota = el.dataset.nota;

      notaInput.value = nota;
      idPembelianInput.value = idp;

      // ambil supplier dari pembelian
      const infoRes = await fetch(`{{ route('return_supplier.pembelian.info') }}?id_pembelian=${encodeURIComponent(idp)}`);
      const info = await infoRes.json();

      supplierName.value = info.nama_supplier || '';
      supplierId.value = info.id_supplier || '';

      // reset input barang
      kodeInput.value=''; namaInput.value=''; qtyBeliInput.value=''; qtyInput.value=''; idBarang.value='';
      hide(notaBox);
      syncHidden();
    });
  });
}

notaInput.addEventListener('input', () => {
  clearTimeout(t1);
  supplierName.value=''; supplierId.value=''; idPembelianInput.value='';
  t1 = setTimeout(() => {
    const q = notaInput.value.trim();
    if(q.length < 1) return hide(notaBox);
    searchPembelian(q);
  }, 200);
});

async function searchBarang(q){
  const idp = idPembelianInput.value;
  if(!idp) return hide(barangBox);

  const res = await fetch(`{{ route('return_supplier.barang.search') }}?id_pembelian=${encodeURIComponent(idp)}&q=${encodeURIComponent(q)}`);
  const data = await res.json();
  if(!data.length){ hide(barangBox); return; }

  barangBox.innerHTML = data.map(b => `
    <div class="item"
      data-id="${b.id_barang}"
      data-kode="${b.kode_barang}"
      data-nama="${b.nama_barang}"
      data-qtybeli="${b.qty_beli}"
      data-harga="${b.harga_beli}">
      <b>${b.kode_barang}</b> — ${b.nama_barang}
      <small class="text-muted">(qty beli: ${b.qty_beli})</small>
    </div>
  `).join('');
  barangBox.classList.remove('d-none');

  barangBox.querySelectorAll('.item').forEach(el => {
    el.addEventListener('click', () => {
      idBarang.value = el.dataset.id;
      kodeInput.value = el.dataset.kode;
      namaInput.value = el.dataset.nama;
      qtyBeliInput.value = el.dataset.qtybeli;
      hide(barangBox);
      qtyInput.focus();
    });
  });
}

function onTypeBarang(v){
  clearTimeout(t2);
  idBarang.value=''; qtyBeliInput.value='';
  const q = v.trim();
  if(q.length < 1) return hide(barangBox);
  t2 = setTimeout(() => searchBarang(q), 200);
}

kodeInput.addEventListener('input', () => onTypeBarang(kodeInput.value));
namaInput.addEventListener('input', () => onTypeBarang(namaInput.value));

document.addEventListener('click', (e) => {
  if(!notaBox.contains(e.target) && e.target !== notaInput) hide(notaBox);
  if(!barangBox.contains(e.target) && e.target !== kodeInput && e.target !== namaInput) hide(barangBox);
});

document.getElementById('btn-batal-item').addEventListener('click', () => {
  kodeInput.value=''; namaInput.value=''; qtyBeliInput.value=''; qtyInput.value=''; idBarang.value='';
  hide(barangBox);
  kodeInput.focus();
});

document.getElementById('form-add').addEventListener('submit', (e) => {
  syncHidden();
  document.getElementById('h_qty').value = qtyInput.value;

  if(!idPembelianInput.value){
    e.preventDefault(); alert('Pilih No Nota pembelian dulu'); return;
  }
  if(!supplierId.value){
    e.preventDefault(); alert('Supplier belum terisi'); return;
  }
  if(!idBarang.value){
    e.preventDefault(); alert('Pilih barang dari list'); return;
  }
  if(!qtyInput.value || parseInt(qtyInput.value) <= 0){
    e.preventDefault(); alert('Qty retur harus diisi'); return;
  }
});

document.getElementById('form-store').addEventListener('submit', () => {
  syncHidden();
});

syncHidden();
</script>
@endsection
