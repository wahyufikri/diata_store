@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- ================= HEADER ================= --}}
<div class="d-flex justify-content-between align-items-center mb-2">
    <div>
        <h5 class="fw-bold mb-0">Overview Dashboard</h5>
        <small class="text-muted" style="font-size:11px;">
            Ringkasan performa • {{ now()->format('d M Y') }}
        </small>
    </div>

    <div>
        <form method="GET" action="{{ route('dashboard') }}">
            <select name="range"
                    class="form-select form-select-sm"
                    style="font-size:11px;"
                    onchange="this.form.submit()">

                <option value="today" {{ $range=='today' ? 'selected' : '' }}>Hari Ini</option>
                <option value="month" {{ $range=='month' ? 'selected' : '' }}>Bulan Ini</option>
                <option value="year" {{ $range=='year' ? 'selected' : '' }}>Tahun Ini</option>
                <option value="all" {{ $range=='all' ? 'selected' : '' }}>Pertahun</option>

            </select>
        </form>
    </div>
</div>

{{-- ================= SUMMARY CARDS ================= --}}
<div class="row g-2 mb-2">

    @php
        $periodeText = match($range) {
            'today' => 'Hari Ini',
            'month' => 'Bulan Ini',
            'year'  => 'Tahun Ini',
            'all'   => 'Pertahun',
            default => 'Bulan Ini'
        };
    @endphp

    {{-- Total Income --}}
    <div class="col-md-3 col-6">
        <div class="card equip-card equip-card-sm">
            <div class="card-body">
                <div class="equip-icon bg-soft-primary">💵</div>
                <small class="text-muted">Income</small>
                <h5 class="fw-bold">Rp {{ number_format($totalPenjualanHariIni) }}</h5>
                <small class="text-muted">Periode: {{ $periodeText }}</small>
            </div>
        </div>
    </div>

    {{-- Net Profit --}}
    <div class="col-md-3 col-6">
        <div class="card equip-card equip-card-sm">
            <div class="card-body">
                <div class="equip-icon bg-soft-success">📈</div>
                <small class="text-muted">Profit</small>
                <h5 class="fw-bold">Rp {{ number_format($totalProfitHariIni) }}</h5>
                <small class="text-muted">Periode: {{ $periodeText }}</small>
            </div>
        </div>
    </div>

    {{-- Total Transaction --}}
    <div class="col-md-3 col-6">
        <div class="card equip-card equip-card-sm">
            <div class="card-body">
                <div class="equip-icon bg-soft-warning">🧾</div>
                <small class="text-muted">Transaksi</small>
                <h5 class="fw-bold">{{ $totalTransaksiHariIni }}</h5>
                <small class="text-muted">Periode: {{ $periodeText }}</small>
            </div>
        </div>
    </div>

    {{-- Total Members --}}
    <div class="col-md-3 col-6">
        <div class="card equip-card equip-card-sm">
            <div class="card-body">
                <div class="equip-icon bg-soft-info">👥</div>
                <small class="text-muted">Members</small>
                <h5 class="fw-bold">{{ number_format($totalMember) }}</h5>
                <small class="text-muted">Total</small>
            </div>
        </div>
    </div>

</div>

<div class="row g-2">

    {{-- Revenue Chart --}}
    <div class="col-md-8">
        <div class="card equip-card">
            <div class="card-header bg-white border-0 fw-semibold py-2">
                Revenue & Barang Terjual ({{ $periodeText }})
            </div>
            <div class="card-body" style="height:220px; padding:10px;">
                <canvas id="penjualanChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Top Selling --}}
    <div class="col-md-4">
        <div class="card equip-card">
            <div class="card-header bg-white border-0 fw-semibold py-2">
                Top Selling
            </div>
            <div class="card-body" style="padding:10px; max-height:220px; overflow-y:auto;">
                @forelse ($produkTerlaris as $i => $item)
                    <div class="d-flex align-items-center mb-2">
                        <div class="rank-circle me-2">{{ $i+1 }}</div>
                        <div class="flex-grow-1">
                            <div style="font-size:12px; font-weight:600;">
                                {{ $item->barang?->nama_barang ?? '-' }}
                            </div>
                            <small class="text-muted" style="font-size:10px;">
                                {{ $item->total_terjual }} terjual
                            </small>
                        </div>
                    </div>
                @empty
                    <div class="text-muted small">Belum ada data</div>
                @endforelse
            </div>
        </div>
    </div>

</div>

{{-- ================= LOW STOCK ================= --}}
<div class="card equip-card mt-2">
    <div class="card-header bg-white border-0 fw-semibold py-2 d-flex justify-content-between">
        <span>Low Stock</span>
        <a href="{{ route('stok.index') }}" class="small">See All</a>
    </div>
    <div class="card-body" style="padding:10px;">
        <div class="row g-2">
            @forelse ($stokMenipis->take(4) as $stok)
                <div class="col-md-3 col-6">
                    <div class="lowstock-card">
                        <div class="fw-semibold">
                            {{ $stok->barang?->nama_barang ?? '-' }}
                        </div>
                        <div class="text-danger fw-bold">
                            {{ $stok->jumlah_stok }}
                        </div>
                        <small class="text-muted">tersisa</small>
                    </div>
                </div>
            @empty
                <div class="text-muted small">Semua stok aman</div>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('penjualanChart');

// label mentah dari controller
const rawLabels = {!! json_encode($labels) !!};

// nama bulan
const monthNames = [
    '', 'Januari', 'Februari', 'Maret', 'April', 'Mei',
    'Juni', 'Juli', 'Agustus', 'September',
    'Oktober', 'November', 'Desember'
];

// olah label sesuai range
let labels = rawLabels;

@if($range === 'today')
    labels = ['{{ now()->translatedFormat("d F Y") }}'];
@elseif($range === 'year')
    labels = rawLabels.map(m => monthNames[m]);
@endif

new Chart(ctx, {
    data: {
        labels: labels,
        datasets: [
            {
                type: 'bar',
                label: 'Revenue (Rp)',
                data: {!! json_encode($revenueData) !!},
                backgroundColor: '#1f2a7c',
                yAxisID: 'y'
            },
            {
                type: 'bar',
                label: 'Barang Terjual',
                data: {!! json_encode($qtyData) !!},
                backgroundColor: '#f39c12',
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom' }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: val => 'Rp ' + val.toLocaleString()
                }
            },
            y1: {
                beginAtZero: true,
                position: 'right',
                grid: { drawOnChartArea: false }
            }
        }
    }
});
</script>


@endsection
