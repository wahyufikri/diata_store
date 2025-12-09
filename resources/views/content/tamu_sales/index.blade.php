@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <h1>Tamu Sales</h1>
    <button type="button" class="btn btn-primary"> + Tambah Data</button>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header">
        <div class="card-title">Data Tamu Sales Bulan Ini</div>
        </div>
        <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
            <thead>
                <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Perusahaan</th>
                <th>No HP</th>
                <th>Tanggal</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $item['nama'] }}</td>
                <td>{{ $item['perusahaan'] }}</td>
                <td>{{ $item['no_hp'] }}</td>
                <td>{{ $item['tanggal'] }}</td>
                <td>
                    <button type="button" class="btn btn-info btn-icon btn-icon-sm">
                        <i class="fa fa-search"></i>
                    </button>

                    <button type="button" class="btn btn-warning btn-icon btn-icon-sm">
                        <i class="fa fa-pen"></i>
                    </button>

                    <button type="button" class="btn btn-danger btn-icon btn-icon-sm">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
                </tr>
                @endforeach
            </tbody>
            </table>
        </div>
        </div>
    </div>

    {{-- BUTTON --}}
    
    <button type="button" class="btn btn-primary"> Submit </button>
    <button type="button" class="btn btn-danger">Delete</button>
    
    <br>
    <br>
    <br>
    
    

</body>

</html>
@endsection
