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
                    <label>No Nota</label><span class="text-danger">*</span>
                    <input type="text" name="no_nota" class="form-control @error('no_nota') is-invalid @enderror" required>
                </div>

                <div class="col-md-4">
                    <label>Tanggal</label><span class="text-danger">*</span>
                    <input type="date" name="tanggal"
                           value="{{ date('Y-m-d') }}"
                           class="form-control @error('tanggal') is-invalid @enderror" required>
                </div>
            </div>

            <hr class="my-4">

            <div class="row my-3">
                <div class="col-md-3">
                    <label>Kode Barang</label>
                    <input type="text" id="kode_barang" class="form-control @error('kode_barang') is-invalid @enderror">
                </div>

                <div class="col-md-3">
                    <label>Nama Barang</label>
                    <select id="nama_barang" class="form-control select2 @error('nama_barang') is-invalid @enderror">
                        <option value="">Pilih Barang</option>
                    </select>
                </div>

                <div class="col-md-1">
                    <label>Stok</label>
                    <input type="text" id="stok" class="form-control" readonly>
                </div>

                <div class="col-md-1">
                    <label>Qty</label>
                    <input type="number" id="qty" class="form-control @error('qty') is-invalid @enderror" min="1">
                </div>

                <div class="col-md-3 mt-4 d-flex gap-2">
                    <button type="button" id="btnTambah" class="btn btn-secondary">
                        Tambah Item
                    </button>
                    <button type="button" id="btnHapus" class="btn btn-warning">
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
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
$(document).ready(function() {
    $('#nama_barang').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('.card-body'),
        ajax: {
            url: "{{ route('return.searchBarang') }}",
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term
                };
            },
            processResults: function (data) {
                return {
                    results: data.map(function(item) {
                        return {
                            id: item.kode_barang,
                            text: item.nama_barang + ' (' + item.kode_barang + ')',
                            kode_barang: item.kode_barang,
                            nama_barang: item.nama_barang,
                            stok: item.stok,
                            harga: item.harga_jual
                        };
                    })
                };
            }
        }
    });

    $('#nama_barang').on('select2:select', function (e) {
        var data = e.params.data;

        document.getElementById('kode_barang').value = data.kode_barang;
        document.getElementById('stok').value = data.stok;
        document.getElementById('qty').focus();
    });

    document.getElementById('kode_barang').addEventListener('change', function () {
        var kodeBarang = this.value;

        if (!kodeBarang) return;

        fetch("{{ route('return.getBarang') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                kode_barang: kodeBarang
            })
        })
        .then(res => res.json())
        .then(res => {
            if (res.status === 'ok') {
                // Update select2 dengan option baru
                var newOption = new Option(
                    res.nama_barang + ' (' + kodeBarang + ')',
                    kodeBarang,
                    true,
                    true
                );
                $('#nama_barang').append(newOption).trigger('change');

                document.getElementById('stok').value = res.stok;
                document.getElementById('qty').focus();
            } else {
                alert(res.message);
                clearForm();
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan');
        });
    });

    // Tombol Tambah Item
    document.getElementById('btnTambah').addEventListener('click', function () {
        var kodeBarang = document.getElementById('kode_barang').value;
        var qty = document.getElementById('qty').value;

        if (!kodeBarang || !qty) {
            alert('Kode barang dan qty harus diisi');
            return;
        }

        fetch("{{ route('return.addItem') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                kode_barang: kodeBarang,
                quantity: qty
            })
        }).then(() => location.reload());
    });

    // Tombol Clear/Hapus
    document.getElementById('btnHapus').addEventListener('click', function () {
        clearForm();
    });

    function clearForm() {
        document.getElementById('kode_barang').value = '';
        document.getElementById('stok').value = '';
        document.getElementById('qty').value = '';
        $('#nama_barang').val(null).trigger('change');
        document.getElementById('kode_barang').focus();
    }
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
@endpush
@endsection
