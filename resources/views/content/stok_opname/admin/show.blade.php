@extends('layouts.app')

@section('title', 'Detail Stok Opname')

@section('content')
<h1>Stok Opname</h1>

<div class="card">
    <div class="card-header">
        <div class="card-title">
            Detail Stok Opname <b>{{ $tanggalLabel }}</b> - {{ $namaUser }}
        </div>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered" id="table-stokopname-admin-detail">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jam</th>
                        <th>Nama Barang</th>
                        <th>Stok Sisa</th>
                        <th>Stok Input</th>
                        <th>Total Harga Stok</th>
                        <th>Selisih</th>
                        <th>Total Harga Stok Selisih</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $totalHargaStok = 0;
                        $totalHargaSelisih = 0;
                    @endphp

                    @foreach($details as $d)
                        @php
                            $totalHargaStok += (float) $d->total_harga_stok;
                            $totalHargaSelisih += (float) $d->total_harga_selisih;
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $d->jam }}</td>
                            <td>{{ $d->nama_barang }}</td>
                            <td>{{ $d->stok_sisa }}</td>
                            <td>{{ $d->stok_input }}</td>
                            <td class="text-end">{{ number_format($d->total_harga_stok,0,',','.') }}</td>
                            <td>{{ $d->selisih }}</td>
                            <td class="text-end">{{ number_format($d->total_harga_selisih,0,',','.') }}</td>
                            <td>
                                <form action="{{ route('stok_opname.admin.detail.destroy', $d->id_detail) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-icon btn-icon-sm btn-delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="5">Total</th>
                        <th class="text-end">{{ number_format($totalHargaStok,0,',','.') }}</th>
                        <th></th>
                        <th class="text-end">{{ number_format($totalHargaSelisih,0,',','.') }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-3">
            <a href="{{ route('stok_opname.admin.index') }}" class="btn btn-secondary">Kembali</a>

            {{-- tombol ACC / Tolak (optional kalau kamu udah bikin) --}}
            {{-- @if(isset($header) && $header->status === 'pending')
                <form action="{{ route('stok_opname.admin.approve', $header->id_stok_opname) }}" method="POST" style="display:inline-block;">
                    @csrf
                    <button class="btn btn-success">ACC</button>
                </form>

                <form action="{{ route('stok_opname.admin.reject', $header->id_stok_opname) }}" method="POST" style="display:inline-block;">
                    @csrf
                    <button class="btn btn-danger">Tolak</button>
                </form>
            @endif --}}
        </div>
    </div>
</div>
@endsection

@push('custom-js')
<script>
setTimeout(() => {
    const el = document.querySelector('.alert');
    if(el){
        el.classList.remove('show');
        el.classList.add('fade');
    }
}, 3000);
</script>

<script>
$(document).on('click', '.btn-delete', function (e) {
    e.preventDefault();
    let form = $(this).closest('form');

    swal({
        title: "",
        text: "Apakah kamu yakin menghapus item ini?",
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
        if (willDelete) form.submit();
    });
});
</script>
@endpush
