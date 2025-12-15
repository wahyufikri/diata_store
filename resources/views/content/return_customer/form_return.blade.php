@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
            <h4 class="card-title">Return Customer</h4>
        </div>
    <div class="card-body">
        <form method="POST" action="{{ route('return.store') }}">
            @csrf

            <div class="row">
                <div class="col-md-4">
                    <label>No Nota</label>
                    <input type="text" name="no_nota" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal"
                           value="{{ date('Y-m-d') }}"
                           class="form-control">
                </div>
            </div>

            <hr class="my-4">

            <div class="row my-3">
                <div class="col-md-3">
                    <label>Kode Barang</label>
                    <input type="text" id="kode_barang" class="form-control">
                </div>

                <div class="col-md-3">
                    <label>Nama Barang</label>
                    <input type="text" id="nama_barang" class="form-control" readonly>
                </div>

                <div class="col-md-1">
                    <label>Stok</label>
                    <input type="text" id="stok" class="form-control" readonly>
                </div>

                <div class="col-md-1">
                    <label>Qty</label>
                    <input type="number" id="qty" class="form-control" min="1">
                </div>

                <div class="col-md-3 mt-4 d-flex gap-2">
                    <button type="button" id="btnTambah" class="btn btn-secondary">
                        Tambah Item
                    </button>
                    <button type="button"  id="btnHapus" class="btn btn-warning">
                        Clear Item
                    </button>
                </div>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total_return = 0; @endphp
                    @foreach(session('return_items', []) as $i => $item)
                        @php $total_return += $item['subtotal']; @endphp
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $item['kode_barang'] }}</td>
                            <td>{{ $item['nama_barang'] }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>{{ number_format($item['harga']) }}</td>
                            <td>{{ number_format($item['subtotal']) }}</td>
                            <td>
                                <a href="{{ route('return.removeItem', $i) }}"
                                class="btn btn-danger btn-sm"
                                onclick="confirmDeleteItem(event, this)">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <h5>Total : Rp {{ number_format($total_return) }}</h5>

            <div class="col-md-2 mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('return.clearItems') }}"
                        class="btn btn-danger"
                        onclick="confirmCancel(event, '{{ route('return.clearItems') }}')">
                        Cancel
                    </a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('kode_barang').addEventListener('change', function () {

    fetch("{{ route('return.getBarang') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            kode_barang: this.value
        })
    })
    .then(res => res.json())
    .then(res => {
        if (res.status === 'ok') {
            document.getElementById('nama_barang').value = res.nama_barang;
            document.getElementById('stok').value = res.stok;
            document.getElementById('qty').focus();
        } else {
            alert(res.message);
        }
    });
});

document.getElementById('btnTambah').addEventListener('click', function () {

    fetch("{{ route('return.addItem') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            kode_barang: document.getElementById('kode_barang').value,
            quantity: document.getElementById('qty').value
        })
    }).then(() => location.reload());
});

document.getElementById('btnHapus').addEventListener('click', function () {
    document.getElementById('kode_barang').value = '';
    document.getElementById('nama_barang').value = '';
    document.getElementById('stok').value = '';
    document.getElementById('qty').value = '';

    document.getElementById('kode_barang').focus();
});

function confirmCancel(event, url) {
    event.preventDefault();

    swal({
        title: "Batalkan transaksi?",
        text: "Semua item return akan dihapus",
        icon: "warning",
        buttons: {
            cancel: {
                text: "Tidak",
                visible: true,
                className: "btn btn-secondary"
            },
            confirm: {
                text: "Ya, batalkan",
                className: "btn btn-danger"
            }
        },
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            window.location.href = url;
        }
    });
}

function confirmDeleteItem(event, el) {
    event.preventDefault();

    let url = el.getAttribute('href');

    swal({
        title: "Yakin hapus item?",
        text: "Item ini akan dihapus dari daftar return",
        icon: "warning",
        buttons: {
            cancel: {
                text: "Batal",
                visible: true,
                className: "btn btn-secondary"
            },
            confirm: {
                text: "Ya, hapus",
                className: "btn btn-danger"
            }
        },
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            window.location.href = url;
        }
    });
}
</script>
@endsection
