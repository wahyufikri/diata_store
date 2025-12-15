@extends('layouts.app')

@section('title', 'Return Customer')

@section('content')

<div class="card">
    <div class="card-header">
        <h4>Return Customer ( {{ auth()->user()->name ?? 'admin' }} )</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('return.store') }}" method="POST">
            @csrf

            <div class="row mt-3">
                <div class="col-md-4">
                    <label>No Nota</label>
                    <input type="text" name="no_nota" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label for="">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>

            <hr class="my-5">

            {{-- Form Tambah Item --}}
            <div class="row">

                <div class="col-md-3">
                    <label>Kode Barang</label>
                    <input type="text" id="kode_barang" class="form-control" placeholder="Kode barang">
                </div>

                <div class="col-md-3">
                    <label>Nama Barang</label>
                    <input type="text" id="nama_barang" class="form-control" readonly>
                </div>

                <div class="col-md-2">
                    <label>Stok</label>
                    <input type="text" id="stok" class="form-control" readonly>
                </div>

                <div class="col-md-1">
                    <label>Qty</label>
                    <input type="number" id="qty" class="form-control" min="1">
                </div>

                <div class="col-md-2 mt-4">
                    <button type="button" class="btn btn-primary btn-sm" id="btnTambah">
                        Simpan Item
                    </button>

                    <a href="{{ route('return.clearItems') }}"
                    class="btn btn-warning btn-sm">Batal Item</a>

                    <a href="{{ route('return.clearItems') }}"
                    class="btn btn-danger btn-sm">Hapus Semua</a>
                </div>
            </div>
            <hr>

            {{-- TABEL ITEM --}}
            <table class="table table-bordered mt-3">
                <thead class="bg-light">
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
                    @php $subtotal = 0; @endphp

                    @foreach(session('return_items', []) as $i => $item)
                    @php
                        $subtotal += $item['subtotal'];
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item['kode_barang'] }}</td>
                        <td>{{ $item['nama_barang'] }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>Rp {{ number_format($item['harga']) }}</td>
                        <td>Rp {{ number_format($item['subtotal']) }}</td>
                        <td>
                            <a href="{{ route('return.removeItem', $i) }}"
                            class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- SUBTOTAL --}}
            <div class="row mt-3">
                <div class="col-md-3">
                    <label>Sub Total :</label>
                    <input type="text" class="form-control" value="{{ $subtotal }}" readonly>
                </div>
            </div>

            <br>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="#" class="btn btn-danger">Cancel</a>

        </form>
    </div>
</div>

{{-- SCRIPT AJAX AMBIL DATA BARANG --}}
<script>
document.getElementById('kode_barang').addEventListener('change', function () {

    let kode = this.value;

    if (kode.length === 0) return;

    fetch('/api/barang/by-kode/' + kode)
        .then(res => res.json())
        .then(data => {
            if (data.status === 'ok') {
                document.getElementById('nama_barang').value = data.barang.nama_barang;
                document.getElementById('stok').value = data.barang.stok;
                document.getElementById('qty').focus();
            } else {
                alert("Barang tidak ditemukan");
            }
        });
});

document.getElementById('btnTambah').addEventListener('click', function () {

    let kode = document.getElementById('kode_barang').value;
    let qty = document.getElementById('qty').value;

    if (kode === '' || qty === '') {
        alert("Lengkapi data item");
        return;
    }

    // Kirim post ke route add item
    fetch("{{ route('return.addItem') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            id_barang: kode,
            quantity: qty
        })
    }).then(() => {
        location.reload();
    });
});
</script>

@endsection
