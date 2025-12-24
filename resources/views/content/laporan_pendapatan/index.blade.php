@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Laporan Pendapatan</h4>
    </div>

    <div class="card-body">
        {{-- FILTER --}}
        <form method="GET" action="{{ route('pendapatan.index') }}" class="row g-2 mb-4">
            <div class="col-md-3">
                <select name="tahun" class="form-control">
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Cari
                </button>

                <a href="{{ route('pendapatan.cetak', ['tahun' => $tahun]) }}"
                target="_blank"
                class="btn btn-success">
                    Cetak
                </a>
            </div>
        </form>

        {{-- TABEL LAPORAN --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th width="20%">Bulan</th>
                        <th>Pendapatan Penjualan</th>
                        <th>Biaya Lainnya</th>
                        <th>Pendapatan Bersih</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalPenjualan = 0;
                        $totalBiaya = 0;
                        $totalBersih = 0;
                    @endphp

                    @foreach($data as $row)
                        @php
                            $totalPenjualan += $row['pendapatan_penjualan'];
                            $totalBiaya += $row['biaya_lainnya'];
                            $totalBersih += $row['pendapatan_bersih'];
                        @endphp
                        <tr>
                            <td>{{ $row['bulan'] }}</td>
                            <td>Rp {{ number_format($row['pendapatan_penjualan']) }}</td>
                            <td>Rp {{ number_format($row['biaya_lainnya']) }}</td>
                            <td>Rp {{ number_format($row['pendapatan_bersih']) }}</td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot class="table-light fw-bold">
                    <tr>
                        <td>Total</td>
                        <td>Rp {{ number_format($totalPenjualan) }}</td>
                        <td>Rp {{ number_format($totalBiaya) }}</td>
                        <td>Rp {{ number_format($totalBersih) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
