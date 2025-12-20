@extends('layouts.app')

@section('title', 'Detail Return Customer')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Detail Return Customer</h1>
        <a href="{{ route('data_return_customer.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Detail Barang yang Di-Return --}}
    <div class="card mt-4">
        <div class="card-header  text-white">
            <h5 class="card-title mb-0">Detail Barang yang Di-Return</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table
                    id="detail-return-table"
                    class="display table table-striped table-hover table-bordered"
                >
                    <thead>
                        <tr>
                            <th width="50" class="text-center">No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Harga Jual</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($returnCustomer->detailReturnCustomers as $index => $detail)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $detail->barang->kode_barang ?? '-' }}</td>
                            <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                            <td class="text-end">
                                Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="text-end">
                                Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}
                            </td>
                            <td class="text-center">{{ $detail->quantity }}</td>
                            <td class="text-end">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada detail barang return</td>
                        </tr>
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr class="table-danger">
                            <th colspan="6" class="text-start">
                                TOTAL RETURN
                            </th>
                            <th class="text-end">
                                Rp {{ number_format($returnCustomer->total_return, 0, ',', '.') }}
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
