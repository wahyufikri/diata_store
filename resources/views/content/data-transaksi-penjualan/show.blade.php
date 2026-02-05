@extends('layouts.app')

@section('title', 'Detail Transaksi Penjualan')

@section('content')

<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h2 class="fw-bold text-dark mb-2">Detail Transaksi Penjualan</h2>
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge bg-primary fs-6 px-3 py-2">{{ $penjualan->no_nota ?? '-' }}</span>
                        @php
                            $sisaBayar = ($penjualan->total_pembayaran ?? 0) - ($penjualan->jumlah_bayar ?? 0);
                        @endphp
                        @if ($sisaBayar > 0)
                            <span class="badge bg-warning text-dark fs-6 px-3 py-2">Belum Lunas</span>
                        @else
                            <span class="badge bg-success fs-6 px-3 py-2">Lunas</span>
                        @endif
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('data-penjualan.index') }}" class="btn btn-outline-secondary">
                        <i class="fa fa-arrow-left me-2"></i>Kembali
                    </a>
                    <a href="{{ route('penjualan.print', $penjualan->id_penjualan) }}" class="btn btn-primary" target="_blank">
                        <i class="fa fa-print me-2"></i>Cetak Struk
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI TRANSAKSI --}}
    <div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white border-0">
                <h5 class="mb-0 fw-bold">Informasi Transaksi</h5>
            </div>
            <div class="card-body">
                <div class="row align-items-stretch">

                    {{-- KIRI --}}
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <td class="text-muted" width="40%">No Nota</td>
                                        <td width="5%">:</td>
                                        <td class="fw-bold">{{ $penjualan->no_nota ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Tanggal</td>
                                        <td>:</td>
                                        <td class="fw-bold">
                                            {{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d F Y') }}
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <div class="col-md-6">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <td class="text-muted" width="40%">Kasir</td>
                                        <td width="5%">:</td>
                                        <td class="fw-bold">{{ $penjualan->user->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Pelanggan</td>
                                        <td>:</td>
                                        <td class="fw-bold">
                                            {{ $penjualan->member->nama_lengkap ?? 'Non Member' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Metode Bayar</td>
                                        <td>:</td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $penjualan->ktgPembayaran->nama_pembayaran ?? '-' }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- KANAN --}}
                    <div class="col-md-4 d-flex flex-column gap-2">

                        {{-- TOTAL ITEM --}}
                        <div class="flex-fill bg-light rounded p-3 text-center">
                            <small class="text-muted d-block mb-1">Total Item</small>
                            @php $totalItems = $penjualan->detailPenjualan->sum('qty'); @endphp
                            <h4 class="fw-bold text-primary mb-0">{{ $totalItems }}</h4>
                        </div>

                        {{-- TOTAL PEMBAYARAN --}}
                        <div class="bg-primary rounded p-3 text-center">
                            <small class="text-white d-block mb-1">Total Pembayaran</small>
                            <h4 class="fw-bold text-white mb-0">
                                Rp {{ number_format($penjualan->total_pembayaran ?? 0, 0, ',', '.') }}
                            </h4>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


    {{-- DETAIL BARANG --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Detail Barang</h5>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="35%">Nama Barang</th>
                                    <th width="10%" class="text-center">Qty</th>
                                    <th width="15%" class="text-end">Harga Satuan</th>
                                    <th width="12%" class="text-end">Diskon</th>
                                    <th width="18%" class="text-end">Subtotal</th>
                                    <th width="5%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($penjualan->detailPenjualan as $detail)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="fw-bold">{{ $detail->barang->nama_barang ?? '-' }}</div>
                                            @if($detail->barang)
                                                <small class="text-muted">{{ $detail->barang->kode_barang ?? '' }}</small>
                                            @endif
                                            @if ($detail->barang && $detail->barang->deleted_at)
                                                <span class="badge bg-danger ms-2" style="font-size: 0.65rem;">Dihapus</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary">{{ rtrim(rtrim($detail->qty, '0'), '.') }}</span>
                                        </td>
                                        <td class="text-end fw-bold">Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}</td>
                                        <td class="text-end">
                                            @if ($detail->diskon > 0)
                                                <span class="text-danger fw-bold">Rp {{ number_format($detail->diskon, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold text-success">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('detail-penjualan.destroy', $detail->id_dtl_penjualan) }}"
                                                method="POST" class="d-inline form-delete-detail">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus Item">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <h6 class="text-muted">Tidak ada detail barang</h6>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($penjualan->detailPenjualan->count() > 0)
                            <tfoot class="table-light border-top border-2">
                                <tr>
                                    <th colspan="2">Total</th>
                                    <th class="text-center">
                                        <span class="badge bg-success">{{ $totalItems }}</span>
                                    </th>
                                    <th colspan="2" class="text-end">Total Diskon Item:</th>
                                    <th class="text-end fw-bold text-danger">
                                        Rp {{ number_format($penjualan->detailPenjualan->sum('diskon'), 0, ',', '.') }}
                                    </th>
                                    <th></th>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PEMBAYARAN --}}
    <div class="row">
        {{-- Rincian Perhitungan --}}
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0 fw-bold">Rincian Perhitungan</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="py-2 text-muted">Total Kotor</td>
                            <td class="text-end py-2 fw-bold">Rp {{ number_format($penjualan->total_kotor ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-bottom">
                            <td class="py-2 text-muted">Total Diskon Item</td>
                            <td class="text-end py-2 fw-bold text-danger">- Rp {{ number_format($penjualan->detailPenjualan->sum('diskon'), 0, ',', '.') }}</td>
                        </tr>
                        <tr class="bg-light">
                            <td class="py-2 fw-bold">Subtotal</td>
                            <td class="text-end py-2 fw-bold text-primary">Rp {{ number_format($penjualan->sub_total_pembayaran ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-bottom">
                            <td class="py-2 text-muted">Diskon Tambahan ({{ $penjualan->diskon_persen ?? 0 }}%)</td>
                            <td class="text-end py-2 fw-bold text-danger">- Rp {{ number_format($penjualan->diskon_rupiah ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="bg-primary bg-opacity-10 border-2 border-primary border-top">
                            <td class="py-3 fw-bold fs-5">TOTAL PEMBAYARAN</td>
                            <td class="text-end py-3 fw-bold text-primary fs-4">Rp {{ number_format($penjualan->total_pembayaran ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Detail Pembayaran --}}
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white border-0">
                    <h5 class="mb-0 fw-bold">Detail Pembayaran</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-3">
                        <tr>
                            <td class="py-2 text-muted">Jumlah Bayar</td>
                            <td class="text-end py-2">
                                <h5 class="mb-0 fw-bold text-success">Rp {{ number_format($penjualan->jumlah_bayar ?? 0, 0, ',', '.') }}</h5>
                            </td>
                        </tr>
                        <tr class="border-bottom">
                            <td class="py-2 pb-3 text-muted">Kembalian</td>
                            <td class="text-end py-2 pb-3">
                                <h5 class="mb-0 fw-bold text-info">
                                    @if ($penjualan->kembalian > 0)
                                        Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </h5>
                            </td>
                        </tr>
                    </table>

                    @php
                        $sisaBayar = ($penjualan->total_pembayaran ?? 0) - ($penjualan->jumlah_bayar ?? 0);
                    @endphp

                    @if ($sisaBayar > 0)
                        <div class="alert alert-warning mb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong>Sisa Pembayaran</strong>
                                <h4 class="mb-0 fw-bold">Rp {{ number_format($sisaBayar, 0, ',', '.') }}</h4>
                            </div>
                            <hr class="my-2">
                            <small class="text-muted">Pembayaran belum lunas</small>
                        </div>
                    @else
                        <div class="alert alert-success mb-0 text-center">
                            <h4 class="fw-bold mb-2">PEMBAYARAN LUNAS</h4>
                            <p class="mb-0 text-muted">Transaksi telah diselesaikan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@push('script')
<script>
    $(document).ready(function() {
        $('.form-delete-detail').on('submit', function(e) {
            e.preventDefault();
            const form = this;

            Swal.fire({
                title: 'Hapus Item Ini?',
                text: "Item akan dihapus dari transaksi dan stok akan dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Menghapus...',
                        text: 'Mohon tunggu',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
