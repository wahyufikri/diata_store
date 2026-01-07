@extends('layouts.app')

@section('content')
<div class="container-fluid">

<h1>Data Return Supplier</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <div class="">
                <h4>Return Supplier</h4>
            </div>
            <div>
                <a href="{{ route('return_supplier.create') }}" class="btn btn-primary btn-sm">+ Tambah Return Supplier</a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No Nota (Pembelian)</th>
                        <th>Tanggal Retur</th>
                        <th>Supplier</th>
                        <th>Total</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $row)
                        <tr>
                            <td>{{ $row->no_data }}</td>
                            <td>{{ $row->tanggal }}</td>
                            <td>{{ $row->supplier->nama_supplier ?? '-' }}</td>
                            <td>Rp. {{ number_format($row->total,0,',','.') }}</td>
                            <td>
                                <a href="{{ route('data_return_supplier.show', $row->id_return_supplier) }}" class="btn btn-sm btn-info">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $data->links() }}
        </div>
    </div>
</div>
@endsection
