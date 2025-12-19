@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')

    <h2>KAS</h2>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data Kas</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                {{-- BUTTONS ADD --}}
                <div class="mb-5">
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ route('kas-masuk.create') }}" class="btn btn-primary">
                                <i class="fa fa-plus"></i> Add Penerimaan
                            </a>
                            <a href="{{ route('kas-keluar.create') }}" class="btn btn-primary">
                                <i class="fa fa-minus"></i> Add Pengeluaran
                            </a>
                            <button type="button" class="btn btn-success" onclick="cetakLaporan()">
                                <i class="fa fa-print"></i> Cetak Laporan
                            </button>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <form action="{{ route('buku-kas.index') }}" method="GET" class="form-inline">
                                <div class="row align-items-end">
                                    <div class="col-md-3">
                                        <div class="form-group-relative mb-4">
                                            <label for="tanggal_dari" class="form-label">Dari Tanggal</label>
                                            <input type="date"
                                                class="form-control @error('tanggal_dari') is-invalid @enderror"
                                                id="tanggal_dari"
                                                name="tanggal_dari"
                                                value="{{ $tanggalDari ?? '' }}">

                                            @error('tanggal_dari')
                                                <div class="invalid-feedback d-block position-absolute error-absolute">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group-relative mb-4">
                                            <label for="tanggal_sampai" class="form-label">Sampai Tanggal</label>
                                            <input type="date"
                                                class="form-control @error('tanggal_sampai') is-invalid @enderror"
                                                id="tanggal_sampai"
                                                name="tanggal_sampai"
                                                value="{{ $tanggalSampai ?? '' }}">

                                            @error('tanggal_sampai')
                                                <div class="invalid-feedback d-block position-absolute error-absolute">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-4">
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fa fa-search"></i> Filter
                                        </button>
                                        <a href="{{ route('buku-kas.index') }}" class="btn btn-info">
                                            <i class="fa fa-refresh"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                {{-- TABLE --}}
                <table id="kas-datatables" class="display table table-striped table-hover">
                    <thead>
                        <tr>
                            <th style="width: 8px">No</th>
                            <th>Tanggal</th>
                            <th>Uraian</th>
                            <th>Sumber Transaksi</th>
                            <th>Pemasukan</th>
                            <th>Pengeluaran</th>
                            <th>Saldo</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->tanggal }}</td>
                                <td>{{ $item->keterangan }}</td>
                                <td>{{ $item->sumber }}</td>
                                <td>Rp. {{ number_format($item->pemasukan, 0, ',', '.') }}</td>
                                <td>Rp. {{ number_format($item->pengeluaran, 0, ',', '.') }}</td>
                                <td>Rp. {{ number_format($item->saldo, 0, ',', '.') }}</td>
                                <th>
                                    {{-- Tombol Edit --}}
                                    @if($item->tipe == 'masuk')
                                        <a href="{{ route('kas-masuk.edit', $item->id) }}"
                                        class="btn btn-warning btn-icon btn-icon-sm">
                                            <i class="fa fa-pen"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('kas-keluar.edit', $item->id) }}"
                                        class="btn btn-warning btn-icon btn-icon-sm">
                                            <i class="fa fa-pen"></i>
                                        </a>
                                    @endif

                                    {{-- Tombol Delete --}}
                                    @if($item->tipe == 'masuk')
                                        <form action="{{ route('kas-masuk.delete', $item->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="button"
                                                    class="btn btn-danger btn-icon btn-icon-sm"
                                                    onclick="confirmDelete(this)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('kas-keluar.delete', $item->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="button"
                                                    class="btn btn-danger btn-icon btn-icon-sm"
                                                    onclick="confirmDelete(this)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </th>
                            </tr>
                        @endforeach
                        </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4">Total</th>
                            <th>Rp. {{ number_format($data->sum('pemasukan'), 0, ',', '.') }}</th>
                            <th>Rp. {{ number_format($data->sum('pengeluaran'), 0, ',', '.') }}</th>
                            <th>Rp. {{ number_format($saldo, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    @push('script')
        <script>
            $(document).ready(function () {
                $('#kas-datatables').DataTable();
            });

            function confirmDelete(button) {
                event.preventDefault();

                swal({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    buttons: {
                        cancel: {
                            visible: true,
                            text: "Batal",
                            className: "btn btn-secondary",
                        },
                        confirm: {
                            text: "Yes, delete it!",
                            className: "btn btn-danger"
                        },

                    },
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        button.closest("form").submit();
                    }
                });
            }

            function cetakLaporan() {
                const tanggalDari = document.getElementById('tanggal_dari').value;
                const tanggalSampai = document.getElementById('tanggal_sampai').value;

                let url = '{{ route("buku-kas.cetak") }}';
                const params = new URLSearchParams();

                if (tanggalDari) {
                    params.append('tanggal_dari', tanggalDari);
                }
                if (tanggalSampai) {
                    params.append('tanggal_sampai', tanggalSampai);
                }

                if (params.toString()) {
                    url += '?' + params.toString();
                }

                window.open(url, '_blank');
            }
        </script>
    @endpush
@endsection
