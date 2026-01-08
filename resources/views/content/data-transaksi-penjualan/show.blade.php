@extends('layouts.app')

@section('title', 'Detail Transaksi Penjualan')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Detail Transaksi Penjualan</h3>

            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="{{ route('dashboard') }}"
                        class="{{ request()->routeIs('dashboard') ? 'text-primary fw-bold' : '' }}">
                        <i class="icon-home"></i>
                    </a>
                </li>

                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>

                <li class="nav-item">
                    <a href="{{ route('data-penjualan.index') }}"
                        class="{{ request()->routeIs('data-penjualan.*') ? 'text-primary fw-bold' : '' }}">
                        Data Transaksi Penjualan
                    </a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="{{ route('data-penjualan.show', $penjualan->id_penjualan) }}"
                        class="{{ request()->routeIs('data-penjualan.*') ? 'text-primary fw-bold' : '' }}">
                        Detail
                    </a>
                </li>
            </ul>
        </div>
        <div>
            <a href="{{ route('data-penjualan.index') }}" class="btn btn-sm" style="color: grey">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('penjualan.print', $penjualan->id_penjualan) }}" class="btn btn-primary btn-sm"
                target="_blank">
                <i class="fa fa-print"></i> Cetak Struk
            </a>
        </div>
    </div>

    {{-- INFO TRANSAKSI --}}
    <div class="row mb-4">
        {{-- Kolom Kiri --}}
        <div class="col-lg-6 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Transaksi</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td width="40%" class="text-muted"><i class="fas fa-hashtag me-2"></i>No Nota</td>
                            <td width="5%">:</td>
                            <td class="fw-bold">{{ $penjualan->no_nota ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><i class="fas fa-calendar-alt me-2"></i>Tanggal</td>
                            <td>:</td>
                            <td class="fw-bold">{{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d F Y, H:i') }} WIB
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted"><i class="fas fa-user-tie me-2"></i>Kasir</td>
                            <td>:</td>
                            <td class="fw-bold">{{ $penjualan->user->name ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan --}}
        <div class="col-lg-6 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Pelanggan</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td width="40%" class="text-muted"><i class="fas fa-id-card me-2"></i>Nama Member</td>
                            <td width="5%">:</td>
                            <td class="fw-bold">{{ $penjualan->member->nama_lengkap ?? 'Non Member' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><i class="fas fa-credit-card me-2"></i>Metode Bayar</td>
                            <td>:</td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $penjualan->ktgPembayaran->nama_pembayaran ?? '-' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted"><i class="fas fa-percent me-2"></i>Diskon</td>
                            <td>:</td>
                            <td class="fw-bold text-danger">{{ $penjualan->diskon_persen ?? 0 }}%</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- DETAIL BARANG --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="fas fa-shopping-cart me-2 text-primary"></i>Detail Barang</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th width="30%" class="text-start">Nama Barang</th>
                            <th width="10%">Qty</th>
                            <th width="15%">Harga Satuan</th>
                            <th width="12%">Diskon</th>
                            <th width="18%">Subtotal</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalItems = 0; @endphp
                        @forelse ($penjualan->detailPenjualan as $detail)
                            @php $totalItems += $detail->qty; @endphp
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $detail->barang->nama_barang ?? '-' }}</strong>
                                    @if ($detail->barang && $detail->barang->deleted_at)
                                        <span class="badge bg-secondary ms-1" style="font-size: 0.7rem;">Dihapus</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ rtrim(rtrim($detail->qty, '0'), '.') }}</span>
                                </td>
                                <td class="text-end">Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}</td>
                                <td class="text-end text-danger">
                                    @if ($detail->diskon > 0)
                                        <i class="fas fa-tag me-1"></i>Rp {{ number_format($detail->diskon, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-end fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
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
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-box-open fa-3x mb-3 d-block"></i>
                                    Tidak ada detail barang
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="2" class="text-end">Total Item:</th>
                            <th class="text-center">
                                <span class="badge bg-success">{{ $totalItems }}</span>
                            </th>
                            <th colspan="3"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- RINGKASAN PEMBAYARAN --}}
    <div class="row justify-content-end">
        <div class="col-lg-5">
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-gradient text-white"
                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0"><i class="fas fa-calculator me-2"></i>Ringkasan Pembayaran</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="text-muted">Total Kotor</td>
                            <td class="text-end">Rp {{ number_format($penjualan->total_kotor ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Diskon</td>
                            <td class="text-end text-danger">- Rp
                                {{ number_format($penjualan->total_diskon ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Subtotal</td>
                            <td class="text-end">Rp
                                {{ number_format($penjualan->sub_total_pembayaran ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Diskon Tambahan ({{ $penjualan->diskon_persen ?? 0 }}%)</td>
                            <td class="text-end text-danger">- Rp
                                {{ number_format($penjualan->diskon_rupiah ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-top border-2">
                            <th class="fs-5 pt-3">Total Pembayaran</th>
                            <th class="text-end text-primary fs-4 pt-3">
                                Rp {{ number_format($penjualan->total_pembayaran ?? 0, 0, ',', '.') }}
                            </th>
                        </tr>
                        <tr class="border-top">
                            <td class="text-muted pt-2">Jumlah Bayar</td>
                            <td class="text-end text-success fw-bold pt-2">
                                Rp {{ number_format($penjualan->jumlah_bayar ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kembalian</td>
                            <td class="text-end fw-bold">
                                @if ($penjualan->kembalian > 0)
                                    <span class="text-info">Rp
                                        {{ number_format($penjualan->kembalian, 0, ',', '.') }}</span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @php
                            $sisaBayar = ($penjualan->total_pembayaran ?? 0) - ($penjualan->jumlah_bayar ?? 0);
                        @endphp
                        @if ($sisaBayar > 0)
                            <tr class="border-top border-warning">
                                <td class="text-muted pt-2"><strong>Sisa Pembayaran</strong></td>
                                <td class="text-end text-warning fw-bold pt-2">
                                    Rp {{ number_format($sisaBayar, 0, ',', '.') }}
                                </td>
                            </tr>
                        @else
                            <tr class="border-top border-success">
                                <td colspan="2" class="text-center pt-3">
                                    <span class="badge bg-success px-4 py-2 fs-6">
                                        <i class="fas fa-check-circle me-2"></i>LUNAS
                                    </span>
                                </td>
                            </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script>
        $(document).ready(function() {
            // Konfirmasi delete detail barang
            $('.form-delete-detail').on('submit', function(e) {
                e.preventDefault();
                const form = this;

                Swal.fire({
                    title: 'Hapus Item Ini?',
                    text: "Item akan dihapus dari transaksi dan stok akan dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
