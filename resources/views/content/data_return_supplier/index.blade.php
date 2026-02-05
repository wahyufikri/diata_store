@extends('layouts.app')

@section('title', 'Data Return Supplier')

@section('content')
    <div class="container-fluid">

        {{-- JUDUL --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Data Return Supplier</h1>
        </div>

        {{-- FILTER TANGGAL --}}
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('data_return_supplier.index') }}">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label for="tanggal_dari" class="form-label">Dari Tanggal</label>
                            <input type="date" name="tanggal_dari" id="tanggal_dari" class="form-control"
                                value="{{ request('tanggal_dari') }}">
                        </div>

                        <div class="col-md-4">
                            <label for="tanggal_sampai" class="form-label">Sampai Tanggal</label>
                            <input type="date" name="tanggal_sampai" id="tanggal_sampai" class="form-control"
                                value="{{ request('tanggal_sampai') }}" disabled>
                        </div>

                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-filter"></i> Filter
                            </button>

                            <a href="{{ route('data_return_supplier.index') }}" class="btn btn-black ms-2">
                                <i class="fas fa-redo"></i> Reset
                            </a>

                            {{-- print route opsional, kalau belum ada boleh kamu comment dulu --}}
                            <a href="{{ route('data_return_supplier.print', [
                                'tanggal_dari' => request('tanggal_dari'),
                                'tanggal_sampai' => request('tanggal_sampai'),
                            ]) }}"
                                class="btn btn-success ms-2" target="_blank">
                                <i class="fas fa-print"></i> Print
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title mb-0">Daftar Return Supplier</h4>
                <a href="{{ route('return_supplier.create') }}" class="btn btn-primary">+ Tambah Data</a>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="return-supplier-table" class="display table table-striped table-hover table-bordered">
                        <thead>
                            <tr>
                                <th width="50" class="text-center">No</th>
                                <th>No Nota</th>
                                <th>Tanggal</th>
                                <th>Supplier</th>
                                <th>Kasir</th>
                                <th class="text-end">Total Harga</th>
                                <th class="text-end">Diskon</th>
                                <th class="text-end">PPn</th>
                                <th class="text-end">Total Bayar</th>
                                <th width="80" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($returnSuppliers as $index => $rs)
                                @php
                                    $totalReturn = (float) ($rs->total ?? 0);

                                    $diskonPersen = (float) ($rs->pembelian->diskon ?? 0);
                                    $ppnPersen = (float) ($rs->pembelian->ppn ?? 0);

                                    $jumlahDiskon = ($diskonPersen / 100) * $totalReturn;
                                    $afterDiskon = $totalReturn - $jumlahDiskon;

                                    $jumlahPpn = ($ppnPersen / 100) * $afterDiskon;
                                    $totalBayar = $afterDiskon + $jumlahPpn;
                                @endphp

                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>

                                    <td>
                                        <a href="{{ route('data_return_supplier.show', $rs->id_return_supplier) }}">
                                            {{ $rs->no_data ?? '-' }}
                                        </a>
                                    </td>

                                    <td>{{ \Carbon\Carbon::parse($rs->tanggal)->format('d/m/Y') }}</td>

                                    <td>{{ $rs->supplier->nama_supplier ?? '-' }}</td>

                                    <td>{{ $rs->user->name ?? '-' }}</td>

                                    <td class="text-end">
                                        Rp {{ number_format($totalReturn, 0, ',', '.') }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($diskonPersen, 0) }}%
                                        <br>
                                        <small class="text-muted">
                                            (Rp {{ number_format($jumlahDiskon, 0, ',', '.') }})
                                        </small>
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($ppnPersen, 0) }}%
                                        <br>
                                        <small class="text-muted">
                                            (Rp {{ number_format($jumlahPpn, 0, ',', '.') }})
                                        </small>
                                    </td>

                                    <td class="text-end">
                                        Rp {{ number_format($totalBayar, 0, ',', '.') }}
                                    </td>

                                    {{-- kalau mau aksi detail/hapus, buka ini --}}

                                    <td class="text-center">
                                        <form
                                            action="{{ route('data_return_supplier.destroy', $rs['id_return_supplier']) }}"
                                            method="POST" class="form-delete" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-icon btn-icon-sm btn-delete">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">
                                        Tidak ada data return supplier
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        <tfoot>
                            <tr class="table-primary">
                                <th colspan="5" class="text-start">TOTAL RETURN</th>
                                <th class="text-end">
                                    Rp {{ number_format($grandTotalReturn, 0, ',', '.') }}
                                </th>
                                <th class="text-end">
                                    Rp {{ number_format($grandTotalDiskon, 0, ',', '.') }}
                                </th>
                                <th class="text-end">
                                    Rp {{ number_format($grandTotalPpn, 0, ',', '.') }}
                                </th>
                                <th class="text-end">
                                    Rp {{ number_format($grandTotalBayar, 0, ',', '.') }}
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>

                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            const dari = $('#tanggal_dari');
            const sampai = $('#tanggal_sampai');

            function toggleSampai() {
                if (dari.val()) {
                    sampai.prop('disabled', false);
                    sampai.attr('min', dari.val());
                } else {
                    sampai.prop('disabled', true);
                    sampai.val('');
                }
            }

            toggleSampai();

            dari.on('change', function() {
                toggleSampai();
            });

            $('#return-supplier-table').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                responsive: true,
                columnDefs: [
                    // non-orderable kolom No dan kolom terakhir (kalau nanti ada aksi)
                    {
                        orderable: false,
                        targets: [0]
                    }
                ]
            });
            $(document).on('click', '.btn-delete', function(e) {
                e.preventDefault();

                let form = $(this).closest('form');

                swal({
                    // title: "",
                    text: "Apakah kamu yakin menghapus data ini?",
                    buttons: {
                        confirm: {
                            text: "Yes, delete it!",
                            visible: true,
                            className: "btn btn-success",
                            closeModal: true,
                        },
                        cancel: {
                            text: "Cancel",
                            visible: true,
                            className: "btn btn-danger",
                            closeModal: true,
                        },
                    },
                }).then(function(willDelete) {
                    if (willDelete) {
                        form.submit(); // kalau klik "Yes, delete it!"
                    }
                });
            });
        });
    </script>
@endpush
