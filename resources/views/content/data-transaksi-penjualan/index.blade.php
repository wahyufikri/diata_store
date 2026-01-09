@extends('layouts.app')

@section('title', 'Data Transaksi Penjualan')

@section('content')

    <div class="page-header">
        <h3 class="fw-bold mb-3">Transaksi Penjualan</h3>

        {{-- <ul class="breadcrumbs mb-3">
            {{-- <li class="nav-home">
                <a href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard') ? 'text-primary fw-bold' : '' }}">
                    <i class="icon-home"></i>
                </a>
            </li> --}}

            {{-- <li class="separator">
                <i class="icon-arrow-right"></i>
            </li>

            <li class="nav-item">
                <a href="{{ route('data-penjualan.index') }}"
                    class="{{ request()->routeIs('data-penjualan.*') ? 'text-primary fw-bold' : '' }}">
                    Data Transaksi Penjualan
                </a>
            </li> 
        </ul> --}}
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <h4>Data Transaksi Penjualan</h4>
            </div>
            <div>
                <a href="{{ route('penjualan.create') }}">
                    <button class="btn btn-primary btn-sm">
                        <i class="fa fa-plus"></i>
                        Tambah Penjualan
                    </button>
                </a>
            </div>
        </div>

        <div class="card-body">

            {{-- FILTER TANGGAL --}}
            <form action="{{ route('data-penjualan.index') }}" method="GET" class="mb-4">
                <div class="row align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Dari</label>
                        <input type="date" id="dari" name="dari" class="form-control"
                            value="{{ request('dari') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Sampai</label>
                        <input type="date" id="sampai" name="sampai" class="form-control"
                            value="{{ request('sampai') }}">
                    </div>

                    <div class="col-md-3 mt-3 mt-md-0">
                        <button class="btn btn-danger mt-4">
                            <i class="fa fa-search"></i> Cari
                        </button>
                        <a href="{{ route('data-penjualan.index') }}" class="btn btn-secondary mt-4">
                            Reset
                        </a>
                    </div>
                </div>
            </form>


            {{-- TABLE --}}
            <div class="table-responsive">
                <table id="add-row" class="display table table-striped table-hover">
                    <thead>
                        <tr>
                            {{-- <th>No</th> --}}
                            <th>No Nota</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Total Harga</th>
                            <th>Bayar</th>
                            <th>Kembalian</th>
                            <th>Sisa Bayar</th>
                            <th>Metode</th>
                            <th style="width: 10%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                {{-- <td>{{ $loop->iteration }}</td> --}}
                                <td>{{ $item->no_nota ?? '-' }}</td>
                                <td>{{ $item->member->nama_lengkap ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td class="text-end">Rp {{ number_format($item->total_pembayaran ?? 0, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($item->jumlah_bayar ?? 0, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($item->kembalian ?? 0, 0, ',', '.') }}</td>
                                <td class="text-end">
                                    @php
                                        $sisaPembayaran = ($item->total_pembayaran ?? 0) - ($item->jumlah_bayar ?? 0);
                                    @endphp
                                    @if ($sisaPembayaran > 0)
                                        <span class="badge bg-warning text-dark">Rp
                                            {{ number_format($sisaPembayaran, 0, ',', '.') }}</span>
                                    @else
                                        <span class="badge bg-success">Lunas</span>
                                    @endif
                                </td>
                                <td>{{ $item->ktgPembayaran->nama_pembayaran ?? '-' }}</td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('data-penjualan.show', $item->id_penjualan) }}"
                                                class="btn btn-info btn-sm" title="Detail Transaksi">
                                                <i class="fa fa-eye"></i>
                                            </a>

                                            <a href="{{ route('penjualan.print', $item->id_penjualan) }}"
                                                class="btn btn-secondary btn-sm" title="Cetak Struk" target="_blank">
                                                <i class="fa fa-print"></i>
                                            </a>
                                        </div>

                                        <div class="d-flex gap-1">
                                            <a href="{{ route('data-penjualan.edit', $item->id_penjualan) }}"
                                                class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fa fa-pencil-alt"></i>
                                            </a>

                                            <form action="{{ route('data-penjualan.destroy', $item->id_penjualan) }}"
                                                method="POST" class="d-inline form-delete">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>

@endsection


@push('script')
    <script>
        $(document).on('submit', '.form-delete', function(e) {
            e.preventDefault();

            const form = this;

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data penjualan ini akan di hapus secara permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
        $(document).ready(function() {

            $('#add-row').DataTable({
                pageLength: 10,

                order: [
                    [2, 'desc']
                ],

                columnDefs: [{
                        targets: [0, 1, 3, 4, 5, 6, 7, 8, 9],
                        orderable: false
                    },
                    {
                        targets: 2,
                        orderable: true
                    }
                ],

                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    }
                },
            });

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

            $('#dari').on('change', function() {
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
            });

            $('#sampai').on('change', function() {
                let sampai = $(this).val();

                $('#dari').attr('max', sampai);

                if ($('#dari').val() && $('#dari').val() > sampai) {
                    $('#dari').val(sampai);
                }
            });

        });
    </script>
@endpush
