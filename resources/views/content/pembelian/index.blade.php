@extends('layouts.app')

@section('title', 'Data Transaksi Pembelian')

@section('content')
{{-- ini sesuaikan ke detail wahyu --}}
<div class="row">
  <div class="col-md-12">
    <div class="card">

      <div class="card-header">
        <div class="card-title">Data Transaksi Pembelian</div>
      </div>

      <div class="card-body">

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th style="width:70px;">No</th>
                <th>No Nota</th>
                <th>Tanggal</th>
                <th>Supplier</th>
                <th style="width:140px;">Diskon (%)</th>
                <th style="width:120px;">PPN (%)</th>
                <th style="width:140px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($pembelian as $index => $row)
                <tr>
                  <td>{{ $pembelian->firstItem() + $index }}</td>
                  <td>{{ $row->no_nota }}</td>
                  <td>{{ $row->tanggal }}</td>
                  <td>{{ $row->suplier->nama_supplier ?? '-' }}</td>
                  <td>{{ $row->diskon ?? 0 }}</td>
                  <td>{{ $row->ppn ?? 0 }}</td>
                  <td>
                    <a href="{{ route('pembelian.show', $row->id_pembelian) }}" class="btn btn-sm btn-primary">
                      Detail
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center">Belum ada transaksi pembelian.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-3">
          {{ $pembelian->links() }}
        </div>

      </div>

      <div class="card-action">
        <a href="{{ route('pembelian.create') }}" class="btn btn-primary">Tambah Pembelian</a>
      </div>

    </div>
  </div>
</div>
@endsection
