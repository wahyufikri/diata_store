@extends('layouts.app')

@section('title', 'Data Cicilan')

@section('content')
    <h3 class="fw-bold mb-3">Data Cicilan Penjualan</h3>

    <div class="card">
        <div class="card-header">
            <p class="mb-0 mt-2">
                No Nota: <strong>{{ $penjualan->no_nota ?? '-' }}</strong><br>
                Tanggal: <strong>{{ date('d/m/Y', strtotime($penjualan->tanggal)) }}</strong><br>
                Customer: <strong>{{ $penjualan->member->nama ?? 'Umum' }}</strong>
            </p>
        </div>

        <div class="card-body">
            <div class="row mb-1">
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <small>Total Tagihan</small>
                            <h5 class="mb-0">Rp {{ number_format($penjualan->total_pembayaran, 0, ',', '.') }}</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <small>Total Dibayar</small>
                            <h5 class="mb-0">Rp {{ number_format($penjualan->jumlah_bayar, 0, ',', '.') }}
                            </h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card {{ $sisaHutang > 0 ? 'bg-danger' : 'bg-success' }} text-white">
                        <div class="card-body text-center">
                            @if ($sisaHutang > 0)
                                <small>Sisa Hutang</small>
                                <h5 class="mb-0">
                                    Rp {{ number_format($sisaHutang, 0, ',', '.') }}
                                </h5>
                            @else
                                <h5 class="mb-0 fw-bold">LUNAS</h5>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            <div class="table-responsive">
                <table id="table-cicilan" class="display table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Bayar</th>
                            <th>Jumlah Bayar</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cicilans as $cicilan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ date('d/m/Y', strtotime($cicilan->tanggal_bayar)) }}</td>
                                <td><strong>Rp {{ number_format($cicilan->jumlah_bayar, 0, ',', '.') }}</strong></td>
                                <td>{{ $cicilan->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada cicilan</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($cicilans->count() > 0)
                        <tfoot>
                            <tr class="table-light">
                                <th colspan="2" class="text-end">TOTAL CICILAN:</th>
                                <th colspan="3"><strong>Rp {{ number_format($totalCicilan, 0, ',', '.') }}</strong></th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('data-penjualan.index') }}" class="btn btn-sm" style="color: grey">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>

                @if ($sisaHutang > 0)
                    <button type="button"
                            class="btn btn-primary btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#modalTambahCicilan">
                        <i class="fa fa-plus"></i> Tambah Cicilan
                    </button>
                @endif
            </div>
        </div>
    </div>

    @include('content.data-transaksi-penjualan.create-cicilan')

@endsection

@push('script')
    <script>
        $(document).ready(function() {
            // DataTable
            $('#table-cicilan').DataTable({
                pageLength: 10,
                ordering: true,
                order: [[1, 'desc']],
                columnDefs: [
                    { targets: [0], orderable: false },
                    { targets: [4], orderable: false }
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                    infoFiltered: "(difilter dari _MAX_ total data)",
                    zeroRecords: "Tidak ada data yang ditemukan",
                    emptyTable: "Belum ada cicilan",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    }
                }
            });

            // Konfirmasi hapus
            $(document).on('submit', '.form-delete', function(e) {
                e.preventDefault();
                const form = this;

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: 'Data cicilan akan dihapus permanen!',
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
        });
    </script>
@endpush
