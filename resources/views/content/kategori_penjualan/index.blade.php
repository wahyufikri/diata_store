@extends('layouts.app')

@section('title', 'Kategori Penjualan')

@section('content')

<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="page-header">
            <h3 class="fw-bold mb-3">Kategori Penjualan</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Kategori Penjualan</a></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title mb-0">Data Kategori</h4>

                            {{-- tombol di kanan --}}
                            <div class="ms-auto">
                                <a href="{{ route('kategori-penjualan.create') }}"
                                   class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus"></i> Input kategori
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">
                            <table id="kategori-table" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kategori</th>
                                        <th>Minimum Stok</th>
                                        <th>Stok Wajib</th>
                                        <th style="width: 15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kategori as $row)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $row->nama_ktg_penjualan }}</td>
                                            <td>{{ $row->minimum_stok }}</td>
                                            <td>{{ $row->stok_wajib }}</td>
                                            <td>
                                                <a href="{{ route('kategori-penjualan.edit', $row->id_ktg_penjualan) }}"
                                                   class="btn btn-warning btn-sm">
                                                    <i class="fa fa-pencil-alt"></i>
                                                </a>

                                                <form action="{{ route('kategori-penjualan.destroy', $row->id_ktg_penjualan) }}"
                                                      method="POST"
                                                      style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')


                                                    <button type="submit"
                                                            class="btn btn-danger btn-sm btn-delete-kategori">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof $ !== 'undefined' && $.fn.dataTable) {
            if ($.fn.DataTable.isDataTable('#kategori-table')) {
                $('#kategori-table').DataTable().destroy();
            }

            $('#kategori-table').DataTable({
                dom: 'lfrtip',
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50, 100],
            });
        }
    });
</script>
