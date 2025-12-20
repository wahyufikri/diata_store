@extends('layouts.app')

@section('title', 'Data Return Customer')

@section('content')
<div class="container-fluid">

    {{-- JUDUL --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Data Return Customer</h1>

    </div>

    {{-- FILTER TANGGAL --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('data_return_customer.index') }}">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label for="tanggal_dari" class="form-label">Dari Tanggal</label>
                        <input
                            type="date"
                            name="tanggal_dari"
                            id="tanggal_dari"
                            class="form-control"
                            value="{{ request('tanggal_dari') }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <label for="tanggal_sampai" class="form-label">Sampai Tanggal</label>
                        <input
                            type="date"
                            name="tanggal_sampai"
                            id="tanggal_sampai"
                            class="form-control"
                            value="{{ request('tanggal_sampai') }}"
                            disabled
                        >
                    </div>

                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-filter"></i> Filter
                        </button>

                        <a href="{{ route('data_return_customer.index') }}" class="btn btn-black ms-2">
                            <i class="fas fa-redo"></i> Reset
                        </a>

                        <a href="{{ route('data_return_customer.print', [
                                    'tanggal_dari' => request('tanggal_dari'),
                                    'tanggal_sampai' => request('tanggal_sampai')
                                ]) }}"
                           class="btn btn-success ms-2" target="_blank">
                            <i class="fas fa-print"></i> Print
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLE DATATABLE --}}
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">Daftar Return Customer</h4>
            <div>
            <a href="{{ route('return.create') }}">
                <button class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i>
                    Tambah Return Customer
                </button>
            </a>

        </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table
                    id="return-customer-table"
                    class="display table table-striped table-hover table-bordered"
                >
                    <thead>
                        <tr>
                            <th width="50" class="text-center">No</th>
                            <th>No Nota</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th class="text-end">Total Harga</th>
                            <th class="text-end">Diskon</th>
                            {{-- <th class="text-end">PPn</th> --}}
                            <th class="text-end">Total Bayar</th>
                            {{-- <th width="80" class="text-center">Aksi</th> --}}
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($penjualanWithReturn as $index => $penjualan)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td><a href="{{ route('data_return_customer.show', $penjualan->returnCustomers->first()->id_return_customer) }}">{{ $penjualan->no_nota }}</a></td>
                            <td>{{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $penjualan->user->name ?? '-' }}</td>
                            {{-- <td class="text-end">
                                Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}
                            </td> --}}
                            @php
                                $totalReturn = $penjualan->returnCustomers->first()->total_return ?? 0;
                            @endphp

                            <td class="text-end">
                                Rp {{ number_format($totalReturn, 0, ',', '.') }}
                            </td>

                            {{-- <td class="text-end">
                                {{ number_format($penjualan->diskon, 0, ',', '.') }} %
                            </td> --}}
                            <td class="text-end">
                                @php
                                    $jumlahDiskon = ($penjualan->diskon / 100) * $penjualan->total_harga;
                                @endphp

                                {{ number_format($penjualan->diskon, 0) }}%
                                <br>
                                <small class="text-muted">
                                    (Rp {{ number_format($jumlahDiskon, 0, ',', '.') }})
                                </small>
                            </td>

                            {{-- <td class="text-end">
                                Rp {{ number_format($penjualan->ppn, 0, ',', '.') }}
                            </td> --}}
                            {{-- <td class="text-end">
                                Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}
                            </td> --}}
                            <td class="text-end">
                                Rp {{ number_format($totalReturn, 0, ',', '.') }}
                            </td>
                            {{-- <td class="text-center">
                                <button type="button" class="btn btn-info btn-icon btn-icon-sm">
                                    <a
                                        href="{{ route('data_return_customer.show', $penjualan->returnCustomers->first()->id_return_customer) }}"
                                        data-bs-toggle="tooltip"
                                        title="Detail Return"
                                    >
                                    <i class="fa fa-eye text-white"></i>
                                </a>
                                </button>
                            </td> --}}
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                Tidak ada data return customer
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr class="table-primary">
                            <th colspan="4" class="text-start">
                                TOTAL RETURN
                            </th>
                            <th class="text-end">
                                Rp {{ number_format($grandTotalReturn, 0, ',', '.') }}
                            </th>
                            <th class="text-end">
                                Rp {{ number_format($grandTotalDiskon, 0, ',', '.') }}
                            </th>
                            <th class="text-end">
                                Rp {{ number_format($grandTotalReturn, 0, ',', '.') }}
                            </th>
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
    $(document).ready(function () {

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

        dari.on('change', function () {
            toggleSampai();
        });

        $('#return-customer-table').DataTable({
            pageLength: 10,
            ordering: true,
            searching: true,
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [0, 7] }
            ]
        });
    });
</script>
@endpush
