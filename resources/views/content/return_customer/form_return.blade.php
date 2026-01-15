@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Return Customer</h4>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('return.store') }}">
            @csrf

            {{-- =======================
                NO NOTA & TANGGAL
            ======================= --}}
            <div class="row g-2">
                <div class="col-lg-6 col-md-6">
                    <label class="form-label">No Nota Penjualan <span class="text-danger">*</span></label>
                    <select id="no_nota"
                            name="no_nota"
                            class="form-control select2-nota"
                            required>
                        @if(session('penjualan_data'))
                            @php $p = session('penjualan_data'); @endphp
                            <option selected>
                                {{ $p['no_nota'] }} - {{ $p['tanggal'] }} ({{ $p['member'] }})
                            </option>
                        @else
                            <option value="">-- Pilih No Nota --</option>
                        @endif
                    </select>

                    <input type="hidden"
                           name="id_penjualan"
                           id="id_penjualan"
                           value="{{ session('id_penjualan_selected') }}">
                </div>

                <div class="col-lg-4 col-md-6">
                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date"
                           name="tanggal"
                           value="{{ date('Y-m-d') }}"
                           class="form-control"
                           required>
                </div>
            </div>

            <hr>

            {{-- =======================
                INPUT BARANG
            ======================= --}}
            <div class="row g-2 align-items-end">
                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Kode Barang</label>
                    <input type="text"
                           id="kode_barang"
                           class="form-control"
                           {{ session('id_penjualan_selected') ? '' : 'disabled' }}>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Nama Barang</label>
                    <select id="nama_barang"
                            class="form-control select2-barang"
                            {{ session('id_penjualan_selected') ? '' : 'disabled' }}>
                        <option value="">Pilih Barang</option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-4">
                    <label class="form-label">Qty Jual</label>
                    <input type="text"
                           id="qty_jual"
                           class="form-control"
                           readonly>
                </div>

                <div class="col-lg-2 col-md-4">
                    <label class="form-label">Qty Return</label>
                    <input type="number"
                           id="qty"
                           class="form-control"
                           min="1"
                           {{ session('id_penjualan_selected') ? '' : 'disabled' }}>
                </div>

                <div class="col-lg-2 col-md-4">
                    <div class="d-flex gap-1 flex-wrap">
                        <button type="button"
                                id="btnTambah"
                                class="btn btn-secondary btn-sm flex-fill"
                                {{ session('id_penjualan_selected') ? '' : 'disabled' }}>
                            Tambah
                        </button>

                        <a href="{{ route('return.clearItems') }}"
                           class="btn btn-warning btn-sm flex-fill">
                            Clear
                        </a>
                    </div>
                </div>
            </div>

            {{-- =======================
                TABEL RETURN (RESPONSIVE WRAPPER)
            ======================= --}}
            <div class="table-responsive mt-4">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th style="min-width: 50px;">No</th>
                            <th style="min-width: 100px;">Kode</th>
                            <th style="min-width: 200px;">Nama</th>
                            <th style="min-width: 80px;">Qty</th>
                            <th style="min-width: 120px;">Harga Return</th>
                            <th style="min-width: 120px;">Subtotal</th>
                            <th style="min-width: 80px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @php $total = 0; @endphp
                    @foreach(session('return_items', []) as $i => $item)
                        @php $total += $item['subtotal']; @endphp
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $item['kode_barang'] }}</td>
                            <td>{{ $item['nama_barang'] }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>Rp {{ number_format($item['harga_jual']) }}</td>
                            <td>Rp {{ number_format($item['subtotal']) }}</td>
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
            </div>

            <h5 class="mt-3">
                Total Return : <strong>Rp {{ number_format($total) }}</strong>
            </h5>

            {{-- =======================
                ACTION
            ======================= --}}
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="submit"
                        class="btn btn-primary"
                        {{ session('id_penjualan_selected') ? '' : 'disabled' }}>
                    Simpan Return
                </button>

                <a href="{{ route('return.clearItems') }}"
                    class="btn btn-danger"
                    onclick="confirmCancel(event, '{{ route('return.clearItems') }}')">
                        Batal
                </a>

                <a href="{{ url('/data_return_customer') }}" class="btn" style="background:#6c757d;color:white;">
                    Kembali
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

    /* Pastikan table responsive tidak overflow dari card */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    /* Pastikan form tidak overflow */
    .card-body {
        overflow-x: hidden;
    }

    /* Pastikan row tidak melebihi lebar card */
    .row {
        margin-left: 0;
        margin-right: 0;
    }

    /* Optional: Styling untuk button group agar lebih rapi di mobile */
    @media (max-width: 768px) {
        .d-flex.gap-2.flex-wrap {
            gap: 0.5rem !important;
        }

        .d-flex.gap-2.flex-wrap > * {
            min-width: auto;
        }
    }

    @media (max-width: 576px) {
        .btn-sm {
            font-size: 0.875rem;
            padding: 0.25rem 0.5rem;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {

    const hasSelectedPenjualan = {{ session('id_penjualan_selected') ? 'true' : 'false' }};

    $('.select2-nota').select2({
        theme: 'bootstrap-5',
        width: '100%',
        dropdownParent: $('.card-body'),
        ajax: {
            url: "{{ route('return.searchNota') }}",
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { q: params.term };
            },
            processResults: function (data) {
                return {
                    results: data.map(item => ({
                        id: item.no_nota,
                        text: item.no_nota + ' - ' + item.tanggal + ' (' + item.member + ')',
                        id_penjualan: item.id_penjualan
                    }))
                };
            }
        },
        placeholder: '-- Pilih atau ketik no nota --'
    });

    $('#no_nota').on('select2:select', function (e) {
        let data = e.params.data;
        $('#id_penjualan').val(data.id_penjualan);

        fetch("{{ route('return.setPenjualan') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ id_penjualan: data.id_penjualan })
        })
        .then(() => {
            enableInputs();
            initSelect2Barang();
        });
    });

    function initSelect2Barang() {
        if ($('.select2-barang').data('select2')) {
            $('.select2-barang').select2('destroy');
        }

        $('.select2-barang').select2({
            theme: 'bootstrap-5',
            width: '100%',
            dropdownParent: $('.card-body'),
            ajax: {
                url: "{{ route('return.searchBarangFromPenjualan') }}",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term || '',
                        id_penjualan: $('#id_penjualan').val()
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.map(item => ({
                            id: item.kode_barang,
                            text: item.nama_barang + ' (' + item.kode_barang + ') - Qty: ' + item.qty_jual,
                            kode_barang: item.kode_barang,
                            qty_jual: item.qty_jual
                        }))
                    };
                }
            },
            placeholder: '-- Pilih barang --'
        });
    }

    $(document).on('select2:select', '.select2-barang', function (e) {
        let data = e.params.data;
        $('#kode_barang').val(data.kode_barang);
        $('#qty_jual').val(data.qty_jual);
        $('#qty').attr('max', data.qty_jual).focus();
    });

    $('#kode_barang').on('change', function () {
        let kode = this.value;
        let idPenjualan = $('#id_penjualan').val();
        if (!kode || !idPenjualan) return;

        fetch("{{ route('return.getBarangFromPenjualan') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ kode_barang: kode, id_penjualan: idPenjualan })
        })
        .then(res => res.json())
        .then(res => {
            if (res.status === 'ok') {
                let opt = new Option(
                    res.nama_barang + ' (' + kode + ') - Qty: ' + res.qty_jual,
                    kode, true, true
                );
                $('.select2-barang').append(opt).trigger('change');
                $('#qty_jual').val(res.qty_jual);
                $('#qty').attr('max', res.qty_jual).focus();
            } else {
                swal({
                    title: "Barang tidak ditemukan",
                    text: res.message,
                    icon: "error",
                    button: {
                        text: "OK",
                        className: "btn btn-danger"
                    }
                }).then(() => clearFormBarang());
            }
        })
        .catch(() => {
            swal({
                title: "Oops!",
                text: "Terjadi kesalahan sistem",
                icon: "error",
                button: {
                    text: "OK",
                    className: "btn btn-danger"
                }
            });
        });
    });

    $('#btnTambah').on('click', function () {
        let kode = $('#kode_barang').val();
        let qty = $('#qty').val();
        let qtyJual = $('#qty_jual').val();

        if (!kode || !qty) {
            swal({
                title: "Data belum lengkap",
                text: "Kode barang dan Qty wajib diisi",
                icon: "warning",
                button: {
                    text: "OK",
                    className: "btn btn-danger"
                }
            });
            return;
        }

        if (parseInt(qty) > parseInt(qtyJual)) {
            swal({
                title: "Qty tidak valid",
                text: "Qty return tidak boleh lebih dari qty jual (" + qtyJual + ")",
                icon: "error",
                button: {
                    text: "OK",
                    className: "btn btn-danger"
                }
            });
            return;
        }

        fetch("{{ route('return.addItem') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ kode_barang: kode, quantity: qty })
        }).then(() => location.reload());
    });

    $('#btnHapus').on('click', function () {
        clearFormBarang();
    });

    // clear form
    function clearFormBarang() {
        $('#kode_barang').val('').focus();
        $('#qty_jual').val('');
        $('#qty').val('').removeAttr('max');
        $('.select2-barang').val(null).trigger('change');
    }

    function enableInputs() {
        ['kode_barang', 'nama_barang', 'qty', 'btnTambah', 'btnHapus']
            .forEach(id => $('#' + id).removeAttr('disabled'));
    }

    if (hasSelectedPenjualan) {
        initSelect2Barang();
        setTimeout(() => $('#kode_barang').focus(), 500);
    }
});
</script>
<script>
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
        dangerMode: true
    }).then((willConfirm) => {
        if (willConfirm) {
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
        dangerMode: true
    }).then((willConfirm) => {
        if (willConfirm) {
            window.location.href = url;
        }
    });
}
</script>

@endpush
@endsection
