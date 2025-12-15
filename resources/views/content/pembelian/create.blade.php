<h4>Tambah Item</h4>

<form method="POST" action="{{ route('pembelian.cart.add') }}">
  @csrf

  <table cellpadding="6">
    <tr>
      <td>Kode Barang</td>
      <td>
        <input type="text" name="id_barang" placeholder="ID / Kode Barang">
      </td>
    </tr>
    <tr>
      <td>Harga Beli (Rp)</td>
      <td>
        <input type="number" name="harga_beli" required>
      </td>
    </tr>
    <tr>
      <td>Qty</td>
      <td>
        <input type="number" name="qty" min="1" required>
      </td>
    </tr>
    <tr>
      <td>Diskon (%)</td>
      <td>
        <input type="number" name="diskon" min="0" max="100" value="0">
      </td>
    </tr>
    <tr>
      <td colspan="2">
        <button type="submit">Tambah Item</button>
      </td>
    </tr>
  </table>
</form>

<hr>



<h4>Keranjang</h4>

<table border="1" cellpadding="6" cellspacing="0">
  <thead>
    <tr>
      <th>Kode Barang</th>
      <th>Nama Barang</th>
      <th>Stok</th>
      <th>Harga Beli (Rp.)</th>
      <th>Qty</th>
      <th>Diskon (%)</th>
      <th>Sub Total (Rp.)</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse($cart as $item)
      <tr>
        <td>{{ $item['kode_barang'] ?? '-' }}</td>
        <td>{{ $item['nama_barang'] ?? '-' }}</td>
        <td>{{ $item['stok'] ?? '-' }}</td>
        <td>{{ number_format($item['harga_beli'], 0, ',', '.') }}</td>
        <td>{{ $item['qty'] }}</td>
        <td>{{ $item['diskon'] }}</td>
        <td>{{ number_format($item['sub_total'], 0, ',', '.') }}</td>
        <td>
          <!-- FORM REMOVE (sendiri) -->
          <form method="POST" action="{{ route('pembelian.cart.remove') }}">
            @csrf
            <input type="hidden" name="id_barang" value="{{ $item['id_barang'] }}">
            <button type="submit">🗑</button>
          </form>
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="8">Keranjang kosong</td>
      </tr>
    @endforelse
  </tbody>
</table>

<form method="POST" action="{{ route('pembelian.cart.clear') }}" style="margin-top:10px;">
  @csrf
  <button type="submit">Hapus Semua</button>
</form>


<hr>

<hr>
<h4>Ringkasan</h4>

<form method="GET">
<table cellpadding="6">
  <tr>
    <td>Sub Total</td>
    <td><strong>Rp {{ number_format($subtotal,0,',','.') }}</strong></td>
  </tr>

  <tr>
    <td>Diskon Global (%)</td>
    <td>
      <input type="number" name="diskon_global" min="0" max="100"
             value="{{ request('diskon_global', 0) }}">
    </td>
  </tr>

  <tr>
    <td>PPN (%)</td>
    <td>
      <input type="number" name="ppn_global" min="0" max="100"
             value="{{ request('ppn_global', 0) }}">
    </td>
  </tr>

  <tr>
    <td colspan="2">
      <button type="submit">Hitung</button>
    </td>
  </tr>
</table>
</form>
@if(isset($totalTagihan))
<table cellpadding="6">
  <tr>
    <td>Total Tagihan</td>
    <td>
      <strong>Rp {{ number_format($totalTagihan,0,',','.') }}</strong>
    </td>
  </tr>
</table>
@endif

<hr>

<h4>Simpan Transaksi</h4>

<form method="POST" action="{{ route('pembelian.store') }}">
  @csrf

  <input type="hidden" name="diskon_global" value="{{ $diskonGlobal ?? 0 }}">
  <input type="hidden" name="ppn_global" value="{{ $ppnGlobal ?? 0 }}">

  <div>
    <label>Supplier</label>
    <select name="id_supplier" required>
      <option value="">-- pilih supplier --</option>
      @foreach($suppliers as $s)
        <option value="{{ $s->id_supplier }}">{{ $s->nama_supplier }}</option>
      @endforeach
    </select>
  </div>

  <br>
  <button type="submit">Simpan Transaksi</button>
</form>



