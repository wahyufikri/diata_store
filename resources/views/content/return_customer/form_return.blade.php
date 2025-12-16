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
                    <label>No Nota Penjualan</label><span class="text-danger">*</span>
                    <select name="no_nota" id="no_nota" class="form-control select2-nota @error('no_nota') is-invalid @enderror" required>
                        <option value="">-- Pilih No Nota --</option>
                    </select>
                    <input type="hidden" id="id_penjualan" name="id_penjualan">
                    @error('no_nota')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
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
                    <input type="text" id="kode_barang" class="form-control" {{ session('id_penjualan_selected') ? '' : 'disabled' }}>
                </div>

                <div class="col-md-3">
                    <label>Nama Barang</label>
                    <select id="nama_barang" class="form-control select2-barang" {{ session('id_penjualan_selected') ? '' : 'disabled' }}>
                        <option value="">Pilih Barang</option>
                    </select>
                </div>

                <div class="col-md-1">
                    <label>Qty Jual</label>
                    <input type="text" id="qty_jual" class="form-control" readonly>
                </div>

                <div class="col-md-1">
                    <label>Qty Return</label>
                    <input type="number" id="qty" class="form-control" min="1" {{ session('id_penjualan_selected') ? '' : 'disabled' }}>
                </div>

                <div class="col-md-3 mt-4 d-flex gap-2">
                    <button type="button" id="btnTambah" class="btn btn-secondary" {{ session('id_penjualan_selected') ? '' : 'disabled' }}>
                        Tambah Item
                    </button>
                    <button type="button" id="btnHapus" class="btn btn-warning" {{ session('id_penjualan_selected') ? '' : 'disabled' }}>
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
                        <th>Qty Return</th>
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
                <button type="submit" class="btn btn-primary" {{ session('id_penjualan_selected') ? '' : 'disabled' }}>Simpan</button>
                <a href="{{ route('return.clearItems') }}"
                    class="btn btn-danger"
                    onclick="confirmCancel(event, '{{ route('return.clearItems') }}')">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 38px;
    }
    .select2-container {
        width: 100% !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Select2 untuk No Nota Penjualan
    $('.select2-nota').select2({
        theme: 'bootstrap-5',
        ajax: {
            url: "{{ route('return.searchNota') }}",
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
                            id: item.no_nota,
                            text: item.no_nota + ' - ' + item.tanggal + ' (' + item.member + ')',
                            id_penjualan: item.id_penjualan,
                            id_member: item.id_member,
                            nama_member: item.member
                        };
                    })
                };
            },
            cache: true
        },
        placeholder: '-- Pilih atau ketik no nota --',
    });

    // Event ketika No Nota dipilih
    $('#no_nota').on('select2:select', function (e) {
        var data = e.params.data;

        console.log('Nota dipilih:', data);

        var idPenjualanEl = document.getElementById('id_penjualan');
        var namaMemberEl = document.getElementById('nama_member');

        if (idPenjualanEl) idPenjualanEl.value = data.id_penjualan;
        if (namaMemberEl) namaMemberEl.value = data.nama_member;

        // Simpan id_penjualan ke session via AJAX
        fetch("{{ route('return.setPenjualan') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                id_penjualan: data.id_penjualan
            })
        })
        .then(res => res.json())
        .then(res => {
            console.log('Set penjualan response:', res);
            // Enable input fields
            enableInputs();
            // Inisialisasi select2 barang setelah nota dipilih
            initSelect2Barang();
            console.log('Input fields enabled');
        })
        .catch(err => {
            console.error('Error setPenjualan:', err);
        });
    });

    // Select2 untuk Nama Barang (dari detail penjualan)
    function initSelect2Barang() {
        console.log('Inisialisasi Select2 Barang...');

        // Destroy dulu jika sudah ada
        if ($('.select2-barang').data('select2')) {
            $('.select2-barang').select2('destroy');
        }

        $('.select2-barang').select2({
            theme: 'bootstrap-5',
            ajax: {
                url: "{{ route('return.searchBarangFromPenjualan') }}",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var idPenjualan = document.getElementById('id_penjualan').value;
                    console.log('Searching barang with id_penjualan:', idPenjualan, 'query:', params.term);
                    return {
                        q: params.term || '',
                        id_penjualan: idPenjualan
                    };
                },
                processResults: function (data) {
                    console.log('Barang results:', data);
                    return {
                        results: data.map(function(item) {
                            return {
                                id: item.kode_barang,
                                text: item.nama_barang + ' (' + item.kode_barang + ') - Qty: ' + item.qty_jual,
                                kode_barang: item.kode_barang,
                                nama_barang: item.nama_barang,
                                harga: item.harga,
                                qty_jual: item.qty_jual,
                                id_barang: item.id_barang
                            };
                        })
                    };
                },
                cache: true
            },
            placeholder: '-- Pilih atau ketik nama barang --',
        });

        console.log('Select2 Barang initialized');
    }

    // Event ketika Nama Barang dipilih
    $(document).on('select2:select', '.select2-barang', function (e) {
        var data = e.params.data;

        console.log('Barang dipilih:', data);

        var kodeBarangEl = document.getElementById('kode_barang');
        var qtyJualEl = document.getElementById('qty_jual');
        var qtyEl = document.getElementById('qty');

        if (kodeBarangEl) kodeBarangEl.value = data.kode_barang;
        if (qtyJualEl) qtyJualEl.value = data.qty_jual;
        if (qtyEl) {
            qtyEl.setAttribute('max', data.qty_jual);
            qtyEl.focus();
        }
    });

    // Event ketika Kode Barang diinput manual
    document.getElementById('kode_barang').addEventListener('change', function () {
        var kodeBarang = this.value;
        var idPenjualan = document.getElementById('id_penjualan').value;

        if (!kodeBarang || !idPenjualan) return;

        fetch("{{ route('return.getBarangFromPenjualan') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                kode_barang: kodeBarang,
                id_penjualan: idPenjualan
            })
        })
        .then(res => res.json())
        .then(res => {
            if (res.status === 'ok') {
                var newOption = new Option(
                    res.nama_barang + ' (' + kodeBarang + ') - Qty: ' + res.qty_jual,
                    kodeBarang,
                    true,
                    true
                );
                $('.select2-barang').append(newOption).trigger('change');

                document.getElementById('qty_jual').value = res.qty_jual;
                document.getElementById('qty').setAttribute('max', res.qty_jual);
                document.getElementById('qty').focus();
            } else {
                alert(res.message);
                clearFormBarang();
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
        var qtyJual = document.getElementById('qty_jual').value;

        if (!kodeBarang || !qty) {
            alert('Kode barang dan qty harus diisi');
            return;
        }

        if (parseInt(qty) > parseInt(qtyJual)) {
            alert('Qty return tidak boleh lebih dari qty penjualan (' + qtyJual + ')');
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
        clearFormBarang();
    });

    function clearFormBarang() {
        var kodeBarangEl = document.getElementById('kode_barang');
        var qtyJualEl = document.getElementById('qty_jual');
        var qtyEl = document.getElementById('qty');

        if (kodeBarangEl) {
            kodeBarangEl.value = '';
            kodeBarangEl.focus();
        }
        if (qtyJualEl) qtyJualEl.value = '';
        if (qtyEl) {
            qtyEl.value = '';
            qtyEl.removeAttribute('max');
        }

        $('.select2-barang').val(null).trigger('change');
    }

    function enableInputs() {
        console.log('Enabling inputs...');

        var elements = [
            'kode_barang',
            'nama_barang',
            'qty',
            'btnTambah',
            'btnHapus'
        ];

        elements.forEach(function(id) {
            var el = document.getElementById(id);
            if (el) {
                el.removeAttribute('disabled');
                console.log('Enabled:', id);
            } else {
                console.error('Element not found:', id);
            }
        });

        console.log('All inputs enabled');
    }

    // Inisialisasi jika sudah ada penjualan terpilih
    @if(session('id_penjualan_selected'))
        initSelect2Barang();
    @endif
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
