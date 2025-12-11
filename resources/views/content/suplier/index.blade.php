@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')

<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="page-header">
            <h3 class="fw-bold mb-3">Data Supplier</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Supplier</a></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title mb-0">Daftar Supplier</h4>

                            {{-- tombol di kanan --}}
                            <div class="ms-auto">
                                <a href="{{ route('supplier.create') }}"
                                   class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus"></i> Tambah Data
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">



                        <div class="table-responsive">
                            <table id="supplier-table" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Supplier</th>
                                        <th>Nama Sales</th>
                                        <th>No Telpon Sales</th>
                                        <th>Alamat</th>
                                        <th>No Telpon Supplier</th>
                                        <th>No Izin PT</th>
                                        <th>NPWP</th>
                                        <th style="width: 15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($suplier as $row)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $row->nama_supplier }}</td>
                                            <td>{{ $row->nama_sales }}</td>
                                            <td>{{ $row->notelp_sales }}</td>
                                            <td>{{ $row->alamat }}</td>
                                            <td>{{ $row->notelp_supplier }}</td>
                                            <td>{{ $row->noizin_pt }}</td>
                                            <td>{{ $row->npwp }}</td>

                                            <td>
                                                <a href="{{ route('supplier.edit', $row->id_supplier) }}"
                                                   class="btn btn-warning btn-sm">
                                                    <i class="fa fa-pen"></i>
                                                </a>

                                                <form action="{{ route('supplier.destroy', $row->id_supplier) }}"
                                                      method="POST"
                                                      style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')


                                                    <button type="submit"
                                                            class="btn btn-danger btn-sm">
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
            if ($.fn.DataTable.isDataTable('#supplier-table')) {
                $('#supplier-table').DataTable().destroy();
            }

            $('#supplier-table').DataTable({
                dom: 'lfrtip',
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50, 100],
                columnDefs: [
                    {
                        targets: [3, 4, 5, 6, 7, 8],
                        searchable: false,
                        orderable: false,
                    }
                ]
            });
        }
    });
</script>

