@extends('layouts.app')

@section('title', 'Detail Return Supplier')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Detail Return Supplier</h1>
        <a href="{{ route('data_return_supplier.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Info Header Return --}}
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="fw-bold">No Nota Pembelian</div>
                    <div>{{ $data->no_data ?? '-' }}</div>
                </div>

                <div class="col-md-3">
                    <div class="fw-bold">Tanggal Return</div>
                    <div>{{ \Carbon\Carbon::parse($data->tanggal)->format('d/m/Y') }}</div>
                </div>

                <div class="col-md-3">
                    <div class="fw-bold">Supplier</div>
                    <div>{{ $data->supplier->nama_supplier ?? '-' }}</div>
                </div>

                <div class="col-md-3">
                    <div class="fw-bold">User</div>
                    <div>{{ $data->user->name ?? '-' }}</div>
                </div>
            </div>

            {{-- Diskon & PPN diambil dari tabel pembelian --}}
            <hr class="my-3">

            <div class="row g-3">
                <div class="col-md-3">
                    <div class="fw-bold">Diskon (Pembelian)</div>
                    <div>
                        {{ number_format($data->pembelian->diskon ?? 0, 0) }}%
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="fw-bold">PPN (Pembelian)</div>
                    <div>
                        {{ number_format($data->pembelian->ppn ?? 0, 0) }}%
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="fw-bold">Total Return</div>
                    <div class="fs-5">
                        Rp {{ number_format($data->total ?? 0, 0, ',', '.') }}
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Detail Barang yang Di-Return --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Detail Barang yang Di-Return</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="detail-return-table" class="display table table-striped table-hover table-bordered">
                    <thead>
                        <tr>
                            <th width="50" class="text-center">No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Qty Return</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($data->details as $index => $detail)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $detail->barang->kode_barang ?? '-' }}</td>
                                <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                                <td class="text-end">Rp {{ number_format($detail->harga ?? 0, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $detail->qty ?? 0 }}</td>
                                <td class="text-end">Rp {{ number_format($detail->subtotal ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada detail barang return</td>
                            </tr>
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr class="table-danger">
                            <th colspan="5" class="text-start">TOTAL RETURN</th>
                            <th class="text-end">Rp {{ number_format($data->total ?? 0, 0, ',', '.') }}</th>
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
        $('#detail-return-table').DataTable({
            pageLength: 10,
            ordering: true,
            searching: true,
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [0] }
            ]
        });
    });
</script>
@endpush
