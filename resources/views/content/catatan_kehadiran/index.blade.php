@extends('layouts.app')

@section('title', 'Catatan Kehadiran Kasir')

@section('content')

<h1>Catatan Kehadiran Kasir</h1>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="card-title">
            Data Catatan Kehadiran Kasir <b>Bulan Ini</b>
        </div>
        <a href="{{ route('catatan_kehadiran.create') }}" class="btn btn-primary">
                + Tambah Data
            </a>
    </div>

    <div class="card-body">

        <form action="{{ route('catatan_kehadiran.index') }}" method="GET" class="mb-4">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Kasir</label>
                    <select name="kasir" class="form-select">
                        <option value="all" {{ ($kasirId ?? 'all')=='all' ? 'selected' : '' }}>Semua Kasir</option>
                        @foreach($listKasir as $k)
                            <option value="{{ $k->id }}" {{ (string)($kasirId ?? 'all') === (string)$k->id ? 'selected' : '' }}>
                                {{ $k->detailUser->nama_lengkap ?? $k->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Dari</label>
                    <input id="fromDate" type="date" name="from" value="{{ $from }}" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Sampai</label>
                    <input id="toDate" type="date" name="to" value="{{ $to }}" class="form-control">
                </div>

                <div class="col-md-3 mt-3 mt-md-0">
                    <button type="submit" class="btn btn-danger mt-4">
                        <i class="fa fa-search"></i> Cari
                    </button>

                    <a href="{{ route('catatan_kehadiran.index') }}" class="btn btn-secondary mt-4">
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
                        <th>No</th>
                        <th>Kasir</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th style="width: 12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                        @php
                            $namaKasir = $item->user?->detailUser?->nama_lengkap ?? $item->user?->name ?? '-';
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $namaKasir }}</td>
                            <td>{{ optional($item->tanggal)->format('d-m-Y') }}</td>
                            <td class="text-capitalize">{{ $item->status }}</td>
                            <td>{{ $item->keterangan }}</td>
                            <td>
                                <a href="{{ route('catatan_kehadiran.show', $item->id_kehadiran) }}"
                                    class="btn btn-info btn-icon btn-icon-sm" title="Detail">
                                    <i class="fa fa-search"></i>
                                </a>

                                <form action="{{ route('catatan_kehadiran.destroy', $item->id_kehadiran) }}"
                                      method="POST"
                                      style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-icon btn-icon-sm btn-delete" title="Hapus">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const from = document.getElementById('fromDate');
    const to = document.getElementById('toDate');

    function syncMinTo() {
        if (!from.value) return;

        to.min = from.value;

        if (to.value && to.value < from.value) {
            to.value = from.value;
        }
    }

    from.addEventListener('change', syncMinTo);
    to.addEventListener('change', function () {
        if (from.value && to.value && to.value < from.value) {
            to.value = from.value;
        }
    });

    syncMinTo();
});

$(document).ready(function () {
    $('#add-row').DataTable({
        pageLength: 10,
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            paginate: {
                previous: "Sebelumnya",
                next: "Berikutnya"
            }
        }
    });

    $(document).on('click', '.btn-delete', function (e) {
        e.preventDefault();
        let form = $(this).closest('form');

        swal({
            title: "",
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
        }).then(function (willDelete) {
            if (willDelete) {
                form.submit();
            }
        });
    });

    $(document).on('click', '.btn-detail', async function () {
        const id = $(this).data('id');
        const url = `{{ url('catatan-kehadiran') }}/${id}`;

        const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
        const data = await res.json();

        $('#dKasir').text(data.kasir ?? '-');
        $('#dTanggal').text(data.tanggal ?? '-');
        $('#dStatus').text(data.status ?? '-');
        $('#dKet').text(data.keterangan ?? '-');

        const modal = new bootstrap.Modal(document.getElementById('modalDetail'));
        modal.show();
    });
});
</script>
@endpush
