@extends('layouts.app')

{{-- @section('title', 'Data Kategori Barang')
@section('kategori_barang', 'active') --}}

@section('content')
    {{-- BUTTON --}}
    <button type="button" class="btn btn-primary">+ Tambah Data</button>
    <button type="button" class="btn btn-primary">Submit</button>
    <button type="button" class="btn btn-danger">Delete</button>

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
@endsection
