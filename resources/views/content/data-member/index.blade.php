@extends('layouts.app')

@section('title', 'Data Member')

@section('content')



    <div class="container">
        <div class="page-inner">

            {{-- Page Header --}}
            <div class="page-header">
                <h3 class="fw-bold mb-3">Data Member</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home">
                        <a href="#"><i class="icon-home"></i></a>
                    </li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="#">Member</a></li>
                </ul>
            </div>

            <div class="row"> 
                <div class="col-md-12">

                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Daftar Member</h4>

                                <div class="ms-auto">
                                    <a href="{{ route('data-member.create') }}"
                                    class="btn btn-primary btn-sm me-2">
                                        <i class="fa fa-plus"></i> Tambah Member
                                    </a>

                                    <a href="{{ route('data-member.export') }}"
                                    class="btn btn-success btn-sm">
                                        <i class="fa fa-file-excel"></i> Export Excel
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">



                            <div class="table-responsive">
                                <table id="member-table"
                                       class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Member</th>
                                            <th>Nama Lengkap</th>
                                            <th>No Telp</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Poin</th>
                                            <th>Tanggal Daftar</th>
                                            <th style="width: 15%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($member as $row)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $row->kode_member }}</td>
                                                <td>{{ $row->nama_lengkap }}</td>
                                                <td>{{ $row->no_telp }}</td>
                                                <td>{{ $row->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                                <td>{{ $row->poin ?? 0 }}</td>
                                                <td>{{ $row->tanggal_daftar }}</td>
                                               <td>
                                                    <a href="{{ route('data-member.edit', $row->id_member) }}"
                                                    class="btn btn-warning btn-sm">
                                                        <i class="fa fa-pencil-alt"></i>
                                                    </a>

                                                    <form action="{{ route('data-member.destroy', $row->id_member) }}"
                                                        method="POST"
                                                        style="display:inline-block"
                                                        class="form-delete-member">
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

    {{-- jQuery + DataTables JS dari CDN --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#member-table').DataTable({
                dom: 'lfrtip',              
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50, 100],
                columnDefs: [
                    {
                        targets: [3, 4, 6, 7],
                        searchable: false,
                        orderable: false,
                    }
                ]
            });
        });
    </script>

@endsection
