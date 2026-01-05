@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
    <div class="container">
        <div class="page-inner">

            {{-- HEADER --}}
            <div class="page-header">
                <h3 class="fw-bold mb-3">Laporan Penjualan</h3>
            </div>

            {{-- TABS MODE LAPORAN --}}
            <div class="mb-3 d-flex gap-2 flex-wrap">
                @foreach ([
            'harian' => 'Harian',
            'bulanan' => 'Bulanan',
            'tahunan' => 'Tahunan',
            'perbarang' => 'Per Barang',
            'perkategori' => 'Per Kategori',
            'perkaryawan' => 'Per Karyawan',
            'permember' => 'Per Member',
        ] as $key => $label)
                    <a class="btn {{ $mode == $key ? 'btn-primary' : 'btn-light' }}"
                        href="{{ route('laporan.penjualan.index', array_merge(request()->query(), ['mode' => $key])) }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            {{-- FILTER --}}
            <div class="card mb-3">
                <div class="card-body">

                    <form method="GET" action="{{ route('laporan.penjualan.index') }}" class="row g-3 align-items-end">

                        <input type="hidden" name="mode" value="{{ $mode }}">

                        {{-- ================= HARIAN ================= --}}
                        @if ($mode == 'harian')

                            <div class="col-md-3">
                                <label class="form-label">Dari</label>
                                <input type="date" name="dari" value="{{ $dari }}" class="form-control">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Sampai</label>
                                <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
                            </div>

                            {{-- ================= BULANAN ================= --}}
                        @elseif($mode == 'bulanan')
                            <div class="col-md-3">
                                <label class="form-label">Bulan</label>
                                <select name="bulan" class="form-select">
                                    @for ($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create(null, $m, 1)->translatedFormat('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Tahun</label>
                                <input type="number" name="tahun" value="{{ $tahun }}" class="form-control">
                            </div>

                            {{-- ================= TAHUNAN / LAIN ================= --}}
                        @else
                            <div class="col-md-3">
                                <label class="form-label">Tahun</label>
                                <input type="number" name="tahun" value="{{ $tahun }}" class="form-control">
                            </div>

                        @endif

                        {{-- ================= SEARCH ================= --}}
                        <div class="col-md-3">
                            <label class="form-label">Pencarian</label>
                            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control"
                                placeholder="Cari nota / nama / barang / kategori ...">
                        </div>

                        {{-- ================= TOMBOL KANAN ================= --}}
                        <div class="col-md-3 d-flex justify-content-end align-items-end gap-2 ms-auto">

                            <button class="btn btn-primary btn-sm">
                                Tampilkan
                            </button>

                            <a href="{{ route('laporan.penjualan.index', ['mode' => $mode]) }}"
                                class="btn btn-secondary btn-sm">
                                Reset
                            </a>

                            <a href="{{ route('laporan.penjualan.pdf', request()->all()) }}" target="_blank"
                                class="btn btn-danger btn-sm">
                                Cetak PDF
                            </a>

                        </div>



                    </form>

                </div>
            </div>


            {{-- ===================== TABEL ===================== --}}
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">

                        {{-- ========================= HARIAN ========================= --}}
                        @if ($mode == 'harian')

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>No Nota</th>
                                        <th>Kasir</th>
                                        <th class="text-end">Modal</th>
                                        <th class="text-end">Total Harga</th>
                                        <th class="text-end">Pendapatan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($rekap as $i => $row)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $row->tanggal ?? '-' }}</td>
                                            <td>{{ $row->no_nota ?? '-' }}</td>
                                            <td>{{ $row->kasir ?? '-' }}</td>

                                            <td class="text-end">{{ number_format($row->total_kotor) }}</td>
                                            <td class="text-end">{{ number_format($row->total_pembayaran) }}</td>
                                            <td class="text-end">{{ number_format($row->pendapatan) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th colspan="4">TOTAL</th>
                                        <th class="text-end">{{ number_format($summary->total_modal ?? 0) }}</th>
                                        <th class="text-end">{{ number_format($summary->total_harga ?? 0) }}</th>
                                        <th class="text-end">{{ number_format($summary->total_pendapatan ?? 0) }}</th>
                                    </tr>
                                </tfoot>
                            </table>

                            {{-- ========================= BULANAN ========================= --}}
                        @elseif($mode == 'bulanan')
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th class="text-end">Jumlah</th>
                                        <th class="text-end">Modal</th>
                                        <th class="text-end">Total Harga</th>
                                        <th class="text-end">Pendapatan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($rekap as $i => $row)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $row->tanggal }}</td>
                                            <td class="text-end">{{ $row->jumlah_transaksi }}</td>
                                            <td class="text-end">{{ number_format($row->total_modal) }}</td>
                                            <td class="text-end">{{ number_format($row->total_harga) }}</td>
                                            <td class="text-end">{{ number_format($row->pendapatan) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th colspan="2">TOTAL</th>
                                        <th class="text-end">{{ number_format($summary->total_transaksi ?? 0) }}</th>
                                        <th class="text-end">{{ number_format($summary->total_modal ?? 0) }}</th>
                                        <th class="text-end">{{ number_format($summary->total_harga ?? 0) }}</th>
                                        <th class="text-end">{{ number_format($summary->total_pendapatan ?? 0) }}</th>
                                    </tr>
                                </tfoot>
                            </table>

                            {{-- ========================= TAHUNAN ========================= --}}
                        @elseif($mode == 'tahunan')
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Bulan</th>
                                        <th class="text-end">Jumlah</th>
                                        <th class="text-end">Rata-Rata</th>
                                        <th class="text-end">Total Omset</th>
                                        <th class="text-end">Rata-Rata Omset</th>
                                        <th class="text-end">Pendapatan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($rekap as $i => $row)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ \Carbon\Carbon::create()->month($row->bulan)->translatedFormat('F') }}
                                            </td>
                                            <td class="text-end">{{ $row->jumlah }}</td>
                                            <td class="text-end">{{ number_format($row->rata_rata) }}</td>
                                            <td class="text-end">{{ number_format($row->total_omset) }}</td>
                                            <td class="text-end">{{ number_format($row->rata_rata_omset) }}</td>
                                            <td class="text-end">{{ number_format($row->pendapatan) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">TOTAL</th>
                                        <th class="text-end">{{ number_format($rekap->sum('jumlah')) }}</th>
                                        <th></th>
                                        <th class="text-end">{{ number_format($rekap->sum('total_omset')) }}</th>
                                        <th></th>
                                        <th class="text-end">{{ number_format($rekap->sum('pendapatan')) }}</th>
                                    </tr>

                                    <tr>
                                        <th colspan="2">RATA-RATA</th>
                                        <th class="text-end">{{ number_format($rekap->avg('jumlah')) }}</th>
                                        <th class="text-end">{{ number_format($rekap->avg('rata_rata')) }}</th>
                                        <th class="text-end">{{ number_format($rekap->avg('total_omset')) }}</th>
                                        <th class="text-end">{{ number_format($rekap->avg('rata_rata_omset')) }}</th>
                                        <th class="text-end">{{ number_format($rekap->avg('pendapatan')) }}</th>
                                    </tr>
                                </tfoot>

                            </table>

                            {{-- ========================= PER BARANG ========================= --}}
                        @elseif($mode == 'perbarang')
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th class="text-end">Jumlah Terjual</th>
                                        <th class="text-end">Rata-Rata</th>
                                        <th class="text-end">Modal</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-end">Pendapatan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($rekap as $i => $row)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $row->nama_barang }}</td>
                                            <td class="text-end">{{ $row->jumlah_terjual }}</td>
                                            <td class="text-end">{{ $row->rata_rata }}</td>
                                            <td class="text-end">{{ number_format($row->modal) }}</td>
                                            <td class="text-end">{{ number_format($row->total) }}</td>
                                            <td class="text-end">{{ number_format($row->pendapatan) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">TOTAL</th>
                                        <th class="text-end">
                                            {{ number_format($rekap->sum('jumlah_terjual')) }}
                                        </th>
                                        <th></th>
                                        <th class="text-end">{{ number_format($rekap->sum('modal')) }}</th>
                                        <th class="text-end">{{ number_format($rekap->sum('total')) }}</th>
                                        <th class="text-end">{{ number_format($rekap->sum('pendapatan')) }}</th>
                                    </tr>
                                </tfoot>

                            </table>

                            {{-- ========================= PER KATEGORI ========================= --}}
                        @elseif($mode == 'perkategori')
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Kategori</th>
                                        <th class="text-end">Jumlah Terjual</th>
                                        <th class="text-end">Modal</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-end">Pendapatan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($rekap as $i => $row)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $row->nama_kategori }}</td>
                                            <td class="text-end">{{ $row->jumlah_terjual }}</td>
                                            <td class="text-end">{{ number_format($row->modal) }}</td>
                                            <td class="text-end">{{ number_format($row->total) }}</td>
                                            <td class="text-end">{{ number_format($row->pendapatan) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">TOTAL</th>
                                        <th class="text-end">{{ number_format($rekap->sum('jumlah_terjual')) }}</th>
                                        <th class="text-end">{{ number_format($rekap->sum('modal')) }}</th>
                                        <th class="text-end">{{ number_format($rekap->sum('total')) }}</th>
                                        <th class="text-end">{{ number_format($rekap->sum('pendapatan')) }}</th>
                                    </tr>
                                </tfoot>

                            </table>

                            {{-- ========================= PER KARYAWAN ========================= --}}
                        @elseif($mode == 'perkaryawan')
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Kasir</th>
                                        <th class="text-end">Struk</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-end">Rata-Rata</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($rekap as $i => $row)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $row->nama_kasir }}</td>
                                            <td class="text-end">{{ $row->struk }}</td>
                                            <td class="text-end">{{ number_format($row->total) }}</td>
                                            <td class="text-end">{{ number_format($row->rata_rata) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>


                            </table>

                            {{-- ========================= PER MEMBER ========================= --}}
                        @elseif($mode == 'permember')
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Member</th>
                                        <th class="text-end">Jumlah Transaksi</th>
                                        <th class="text-end">Total Transaksi</th>
                                        <th class="text-end">Pendapatan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($rekap as $i => $row)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $row->nama_member ?? '-' }}</td>
                                            <td class="text-end">{{ $row->jumlah_transaksi }}</td>
                                            <td class="text-end">{{ number_format($row->total_transaksi) }}</td>
                                            <td class="text-end">{{ number_format($row->pendapatan) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">TOTAL</th>
                                        <th class="text-end">{{ number_format($rekap->sum('jumlah_transaksi')) }}</th>
                                        <th class="text-end">{{ number_format($rekap->sum('total_transaksi')) }}</th>
                                        <th class="text-end">{{ number_format($rekap->sum('pendapatan')) }}</th>
                                    </tr>
                                </tfoot>

                            </table>

                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
