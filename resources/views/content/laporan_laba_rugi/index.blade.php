@extends('layouts.app')

@section('title', 'Laporan Laba Rugi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Laporan Laba Rugi</h4>
    </div>

    {{-- Filter --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('laba_rugi.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Dari</label>
                    <input id="flromDate" type="date" name="from" value="{{ $from }}" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Sampai</label>
                    <input id="toDate" type="date" name="to" value="{{ $to }}" class="form-control">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary">Tampilkan</button>

                    <a target="_blank"
                    class="btn btn-success"
                    href="{{ route('laba_rugi.cetak', ['from' => $from, 'to' => $to]) }}">
                        Cetak
                    </a>
                </div>
            </form>
        </div>
    </div>

    @php
        $rp = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');
        $isPlus = fn($n) => (float)$n > 0;
        $isMinus = fn($n) => (float)$n < 0;
    @endphp

    {{-- Header Laporan --}}
    
    {{-- Tabel dalam card + responsive --}}
    <div class="card">
        <div class="card-header d-flex justify-content-center text-center">
            <div class="mb-0">
                <div class="fw-bold text-uppercase">{{ $namaPT }}</div>
                <div class="fw-bold">LAPORAN LABA RUGI</div>
                <div>
                    Laporan {{ \Carbon\Carbon::parse($from)->translatedFormat('j F Y') }}
                    - {{ \Carbon\Carbon::parse($to)->translatedFormat('j F Y') }}
                </div>
            </div>
        </div>


        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="text-center">
                        <tr>
                            <th style="width:5%">No</th>
                            <th style="width:55%">Keterangan</th>
                            <th style="width:20%">Pengeluaran</th>
                            <th style="width:20%">Pemasukan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row" class="text-center">1</th>
                            <td>Pendapatan Kotor</td>
                            <td class="text-end"></td>
                            <td class="text-end">{{ $rp($pendapatanKotor) }}</td>
                        </tr>

                        <tr>
                            <th scope="row" class="text-center">2</th>
                            <td>Potongan Harga Penjualan</td>
                            <td class="text-end">{{ $rp($potonganHarga) }}</td>
                            <td class="text-end"></td>
                        </tr>

                        <tr>
                            <th scope="row" class="text-center">3</th>
                            <td>Pengembalian Barang</td>
                            <td class="text-end">{{ $rp($pengembalianBarang) }}</td>
                            <td class="text-end"></td>
                        </tr>

                        <tr class="fw-bold">
                            <th scope="row" class="text-center">4</th>
                            <td>Penjualan Bersih</td>
                            <td class="text-end"></td>
                            <td class="text-end">{{ $rp($penjualanBersih) }}</td>
                        </tr>

                        <tr>
                            <th scope="row" class="text-center">5</th>
                            <td>HPP</td>
                            <td class="text-end">{{ $rp($hpp) }}</td>
                            <td class="text-end"></td>
                        </tr>

                        <tr class="fw-bold">
                            <th scope="row" class="text-center">6</th>
                            <td>Laba Kotor (Penjualan Bersih - HPP)</td>
                            <td class="text-end"></td>
                            <td class="text-end">{{ $rp($labaKotor) }}</td>
                        </tr>
                        <tr class="table-light fw-bold">
                            <td colspan="4">BIAYA OPERASIONAL</td>
                        </tr>

                        {{-- Rincian (opsional) --}}
                        @php $no = 7; @endphp
                        @forelse($rincianBiayaOperasional as $b)
                            <tr>
                                <th class="text-center">{{ $no++ }}</th>
                                <td>
                                    {{ $b->keterangan ?? 'Biaya Operasional' }}
                                    <div class="text-muted small">
                                        {{ \Carbon\Carbon::parse($b->tanggal)->translatedFormat('j F Y') }}
                                    </div>
                                </td>
                                <td class="text-end">{{ $rp($b->jumlah_pengeluaran) }}</td>
                                <td class="text-end"></td>
                            </tr>
                        @empty
                            <tr>
                                <th class="text-center">{{ $no++ }}</th>
                                <td>Biaya Operasional</td>
                                <td class="text-end">{{ $rp(0) }}</td>
                                <td class="text-end"></td>
                            </tr>
                        @endforelse

                        <tr class="fw-bold">
                            <th class="text-center">{{ $no++ }}</th>
                            <td>Total Biaya Operasional</td>
                            <td class="text-end">{{ $rp($totalBiayaOperasional) }}</td>
                            <td class="text-end"></td>
                        </tr>

                        <tr class="table-light fw-bold">
                            <td colspan="4">PENYESUAIAN STOK OPNAME</td>
                        </tr>

                        <tr>
                            <th class="text-center">{{ $no++ }}</th>
                            <td>Penyesuaian SO (nilai selisih)</td>

                            {{-- kalau negatif masuk pengeluaran, kalau positif masuk pemasukan --}}
                            <td class="text-end {{ $isMinus($penyesuaianSO) ? 'text-danger' : '' }}">
                                {{ $isMinus($penyesuaianSO) ? $rp(abs($penyesuaianSO)) : '' }}
                            </td>

                            <td class="text-end {{ $isPlus($penyesuaianSO) ? 'text-success' : '' }}">
                                {{ $isPlus($penyesuaianSO) ? $rp($penyesuaianSO) : '' }}
                            </td>
                        </tr>

                        <tr class="fw-bold table-warning">
                            <th class="text-center">{{ $no++ }}</th>
                            <td>LABA BERSIH</td>
                            <td class="text-end"></td>
                            <td class="text-end {{ $isMinus($labaBersih) ? 'text-danger' : 'text-success' }}">
                                {{ $rp($labaBersih) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const from = document.getElementById('fromDate');
    const to = document.getElementById('toDate');

    function syncMinTo() {
        if (!from.value) return;

        // to tidak boleh < from
        to.min = from.value;

        // kalau value to sudah terlanjur lebih kecil, paksa samain
        if (to.value && to.value < from.value) {
            to.value = from.value;
        }
    }

    from.addEventListener('change', syncMinTo);
    to.addEventListener('change', function () {
        if (from.value && to.value && to.value < from.value) {
            to.value = from.value;
        }
    });

    // set saat pertama kali load
    syncMinTo();
});
</script>
@endpush

@endsection
