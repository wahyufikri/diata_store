@extends('layouts.app')

@section('title', 'Laporan Mutasi Stok')

@section('content')

<div class="page-header">
    <h3 class="fw-bold mb-3">Laporan Mutasi Stok</h3>

    {{-- <ul class="breadcrumbs mb-3">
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
            <a href="{{ route('laporan-mutasi-stok.index') }}"
               class="{{ request()->routeIs('laporan-mutasi-stok.*') ? 'text-primary fw-bold' : '' }}">
                Laporan Mutasi Stok
            </a>
        </li>
    </ul> --}}
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <h4>Laporan Mutasi Stok</h4>
        </div>
    </div>

    <div class="card-body">

        {{-- FILTER TANGGAL --}}
        <form action="{{ route('laporan-mutasi-stok.index') }}" method="GET" id="filterForm">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" id="dari" name="dari" class="form-control"
                        value="{{ request('dari') }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" id="sampai" name="sampai" class="form-control"
                        value="{{ request('sampai') }}" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Jenis Mutasi</label>
                    <select name="jenis_mutasi" class="form-control">
                        <option value="">-- Semua --</option>
                        <option value="masuk" {{ request('jenis_mutasi') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                        <option value="keluar" {{ request('jenis_mutasi') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-secondary btn-sm">
                            <i class="fa fa-search"></i> Cek
                        </button>
                        <a href="{{ route('laporan-mutasi-stok.index') }}" class="btn btn-danger btn-sm">
                            <i class="fa fa-redo"></i> Reset
                        </a>
                        <a href="#"
                           id="btn-cetak-pdf"
                           class="btn btn-success btn-sm {{ !request()->has('dari') || !request()->has('sampai') ? 'disabled' : '' }}"
                           {{ !request()->has('dari') || !request()->has('sampai') ? 'aria-disabled=true tabindex=-1' : '' }}
                           target="_blank">
                            <i class="fa fa-file-pdf"></i> Cetak PDF
                        </a>
                    </div>
                </div>
            </div>
        </form>

        <hr class="my-4">

        {{-- INFO PERIODE --}}
        @if(request()->has('dari') && request()->has('sampai'))
        <div class="alert alert-info">
            <strong>Periode:</strong> {{ \Carbon\Carbon::parse(request('dari'))->format('d/m/Y') }}
            s/d {{ \Carbon\Carbon::parse(request('sampai'))->format('d/m/Y') }}
            @if(request('jenis_mutasi'))
                | <strong>Jenis:</strong> {{ ucfirst(request('jenis_mutasi')) }}
            @endif
        </div>
        @endif

        {{-- TABLE --}}
        @if(request()->has('dari') && request()->has('sampai'))
        <div class="table-responsive">
            <table id="mutasi-table" class="display table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Barang</th>
                        <th>Jenis Mutasi</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_mutasi)->format('d/m/Y') }}</td>
                            <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                            <td>
                                @if($item->jenis_mutasi == 'masuk')
                                    <span class="badge bg-success">
                                        <i class="fa fa-arrow-down"></i> Masuk
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fa fa-arrow-up"></i> Keluar
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">{{ number_format($item->jumlah_mutasi, 0, ',', '.') }}</td>
                            <td>
                                @if($item->status == 'pending')
                                    <span class="badge bg-warning text-dark">
                                        <i class="fa fa-clock"></i> Pending
                                    </span>
                                @elseif($item->status == 'disetujui')
                                    <span class="badge bg-success">
                                        <i class="fa fa-check"></i> Disetujui
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fa fa-times"></i> Ditolak
                                    </span>
                                @endif
                            </td>
                            <td>{{ $item->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data mutasi stok pada periode ini</td>
                        </tr>
                    @endforelse
                </tbody>

                @if($data->count() > 0)
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="4" class="text-end">Total Mutasi:</td>
                        <td class="text-end">
                            @php
                                $totalMasuk = $data->where('jenis_mutasi', 'masuk')->sum('jumlah_mutasi');
                                $totalKeluar = $data->where('jenis_mutasi', 'keluar')->sum('jumlah_mutasi');
                            @endphp
                            <span class="text-success">Masuk: {{ number_format($totalMasuk, 0, ',', '.') }}</span><br>
                            <span class="text-danger">Keluar: {{ number_format($totalKeluar, 0, ',', '.') }}</span>
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
        @else
        <div class="alert alert-warning text-center">
            <i class="fa fa-info-circle"></i>
            Silakan pilih periode tanggal dan klik tombol <strong>Cek</strong> untuk menampilkan data mutasi stok.
        </div>
        @endif

    </div>
</div>

@endsection

@push('script')
<script>
$(document).ready(function () {

    let dariVal = $('#dari').val();
    let sampaiVal = $('#sampai').val();

    if (!dariVal) {
        $('#sampai').prop('disabled', true);
    } else {
        $('#sampai').attr('min', dariVal);
    }

    if (sampaiVal) {
        $('#dari').attr('max', sampaiVal);
    }

    function updateCetakPdfButton() {
        let dari = $('#dari').val();
        let sampai = $('#sampai').val();
        let jenisMutasi = $('select[name="jenis_mutasi"]').val();
        let btnPdf = $('#btn-cetak-pdf');

        if (dari && sampai) {
            btnPdf.removeClass('disabled')
                  .removeAttr('aria-disabled')
                  .removeAttr('tabindex');

            let url = "{{ route('laporan-mutasi-stok.cetak-pdf') }}?dari=" + dari + "&sampai=" + sampai;
            if (jenisMutasi) {
                url += "&jenis_mutasi=" + jenisMutasi;
            }
            btnPdf.attr('href', url);
        } else {
            btnPdf.addClass('disabled')
                  .attr('aria-disabled', 'true')
                  .attr('tabindex', '-1')
                  .attr('href', '#');
        }
    }

    $('#dari').on('change', function () {
        let dari = $(this).val();

        if (dari) {
            $('#sampai').prop('disabled', false);
            $('#sampai').attr('min', dari);

            if ($('#sampai').val() && $('#sampai').val() < dari) {
                $('#sampai').val(dari);
            }
        } else {
            $('#sampai').prop('disabled', true);
            $('#sampai').val('');
        }

        updateCetakPdfButton();
    });

    $('#sampai').on('change', function () {
        let sampai = $(this).val();

        $('#dari').attr('max', sampai);

        if ($('#dari').val() && $('#dari').val() > sampai) {
            $('#dari').val(sampai);
        }

        updateCetakPdfButton();
    });

    $('select[name="jenis_mutasi"]').on('change', function () {
        updateCetakPdfButton();
    });

    $('#btn-cetak-pdf').on('click', function(e) {
        if ($(this).hasClass('disabled')) {
            e.preventDefault();
            return false;
        }
    });
    updateCetakPdfButton();


    @if(request()->has('dari') && request()->has('sampai') && $data->count() > 0)
    $('#mutasi-table').DataTable({
        pageLength: 10,
        order: [[1, 'desc']],
        columnDefs: [
            {
                targets: [0, 2, 3, 4, 5, 6],
                orderable: false
            },
            {
                targets: 1,
                orderable: true
            }
        ],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(difilter dari _MAX_ total data)",
            zeroRecords: "Tidak ada data yang cocok",
            emptyTable: "Tidak ada data tersedia",
            paginate: {
                previous: "Sebelumnya",
                next: "Berikutnya"
            }
        }
    });
    @endif

});
</script>
@endpush
