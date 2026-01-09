@extends('layouts.app')

@section('title', 'Detail Catatan Kehadiran')

@section('content')

<h1>Catatan Kehadiran Kasir</h1>

@php
    $namaKasir = $row->user?->detailUser?->nama_lengkap ?? $row->user?->name ?? '-';
    $tanggalTampil = \Carbon\Carbon::parse($row->tanggal)->locale('id')->translatedFormat('d F Y');
@endphp

<div class="card">
    <div class="card-header">
        <div class="card-title">Detail Catatan Kehadiran</div>
    </div>

    <div class="card-body">
        <div class="row mb-2">
            <div class="col-md-2">Tanggal</div>
            <div class="col-md-1">:</div>
            <div class="col-md-9">{{ $tanggalTampil }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-2">Kasir</div>
            <div class="col-md-1">:</div>
            <div class="col-md-9">{{ $namaKasir }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-2">Status</div>
            <div class="col-md-1">:</div>
            <div class="col-md-9 text-capitalize">{{ $row->status }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-2">Keterangan</div>
            <div class="col-md-1">:</div>
            <div class="col-md-9">{{ $row->keterangan ?? '-' }}</div>
        </div>
    </div>

    <div class="card-action">
        <a href="{{ route('catatan_kehadiran.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

@endsection
