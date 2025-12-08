@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Catatan Pengembangan Usaha</title>
</head>
<body>

    <h1>Catatan Pengembangan Usaha</h1>
    

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header">
        <div class="card-title">Catatan Pengembangan Usaha <b>Bulan Ini</b></div>
        <a href="{{ route('pengembangan_usaha.create') }}" class="btn btn-primary">
            + Tambah Data
        </a>
        </div>

        <div class="card-body">
            <form action="{{ route('pengembangan_usaha.index') }}" method="GET" class="mb-4">
                    <div class="row align-items-end">
                        <div class="col-md-3">
                            <label for="dari" class="form-label">Dari</label>
                            <input
                                type="date"
                                id="dari"
                                name="dari"
                                class="form-control"
                                value="{{ request('dari') }}"
                            >
                        </div>

                        <div class="col-md-3">
                            <label for="sampai" class="form-label">Sampai</label>
                            <input
                                type="date"
                                id="sampai"
                                name="sampai"
                                class="form-control"
                                value="{{ request('sampai') }}"
                            >
                        </div>

                        <div class="col-md-3 mt-3 mt-md-0">
                            <button type="submit" class="btn btn-danger mt-4">
                                <i class="fa fa-search"></i> Cari
                            </button>

                            <a href="{{ route('pengembangan_usaha.index') }}" class="btn btn-secondary mt-4">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>

        <div class="table-responsive">
            <table class="table table-bordered">
            <thead>
                <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Jumalah</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $item['tanggal'] }}</td>
                <td>{{ $item['keterangan'] }}</td>
                <td>Rp.{{ $item['jumlah'] }}</td>
                <td>

                    <a href="{{ route('pengembangan_usaha.edit', $item->id_ctt) }}"
                    class="btn btn-warning btn-icon btn-icon-sm">
                        <i class="fa fa-pen"></i>
                    </a>

                    <form action="{{ route('pengembangan_usaha.destroy', $item->id_ctt) }}"
                        method="POST"
                        style="display: inline-block;"
                        onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-icon btn-icon-sm">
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

</body>

</html>
@endsection
