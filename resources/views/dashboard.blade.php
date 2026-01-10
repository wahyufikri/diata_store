@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')

<h2 class="mb-4">{{ $dashboardTitle }}</h2>



<div class="row mb-4">

    <div class="col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <h6>Total Penjualan Hari Ini</h6>
                <h4 class="fw-bold">Rp {{ number_format($totalPenjualanHariIni) }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <h6>Jumlah Transaksi</h6>
                <h4 class="fw-bold">{{ $totalTransaksiHariIni }} transaksi</h4>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <h6>Produk Terjual</h6>
                <h4 class="fw-bold">{{ $totalProdukTerjual }} pcs</h4>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <h6>Keuntungan Hari Ini</h6>
                <h4 class="fw-bold">Rp {{ number_format($totalProfitHariIni) }}</h4>
            </div>
        </div>
    </div>

</div>


<div class="row">

    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Grafik Penjualan 7 Hari Terakhir</h5>
            </div>
            <div class="card-body">
                <canvas id="penjualanChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Produk Terlaris Bulan Ini</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse ($produkTerlaris as $item)
                        <li class="list-group-item d-flex justify-content-between">
                            {{ $item->barang?->nama_barang ?? 'Barang tidak ditemukan' }}

                            <span class="badge bg-success">
                                {{ $item->total_terjual }} pcs
                            </span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted">
                            Belum ada penjualan
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="card mb-4 border-danger">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0">⚠️ Stok Menipis</h5>
    </div>
    <div class="card-body p-0">
        <ul class="list-group list-group-flush">
            @forelse ($stokMenipis as $stok)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>{{ $stok->barang?->nama_barang ?? 'Barang tidak ditemukan' }}
</span>
                    <span class="badge bg-danger">
                        {{ $stok->jumlah_stok }} pcs
                    </span>
                </li>
            @empty
                <li class="list-group-item text-center text-muted">
                    Semua stok aman 👍
                </li>
            @endforelse
        </ul>
    </div>
</div>

    </div>

</div>

<div class="row">

    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Jumlah Transaksi Harian</h5>
            </div>
            <div class="card-body">
                <canvas id="transaksiChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Profit Bulanan</h5>
            </div>
            <div class="card-body">
                <canvas id="profitChart"></canvas>
            </div>
        </div>
    </div>

</div>

{{-- ====== QUICK ACTION ====== --}}
<div class="mt-3">
    <a href="{{ route('penjualan.create') }}" class="btn btn-primary">+ Transaksi Baru</a>
    <a href="{{ route('laporan.penjualan.index') }}" class="btn btn-success">📄 Laporan Penjualan</a>
</div>

{{-- ====== CHART JS ====== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/* Grafik Penjualan */
new Chart(document.getElementById('penjualanChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($penjualanHarian->pluck('tanggal')) !!},
        datasets: [{
            label: 'Penjualan (Rp)',
            data: {!! json_encode($penjualanHarian->pluck('total')) !!},
            borderWidth: 2,
            fill: true
        }]
    }
});

/* Grafik Transaksi */
new Chart(document.getElementById('transaksiChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($transaksiHarian->pluck('tanggal')) !!},
        datasets: [{
            label: 'Jumlah Transaksi',
            data: {!! json_encode($transaksiHarian->pluck('jumlah')) !!}
        }]
    }
});

/* Grafik Profit */
new Chart(document.getElementById('profitChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($profitBulanan->pluck('bulan')) !!},
        datasets: [{
            label: 'Profit (Rp)',
            data: {!! json_encode($profitBulanan->pluck('profit')) !!}
        }]
    }
});
</script>

@endsection
