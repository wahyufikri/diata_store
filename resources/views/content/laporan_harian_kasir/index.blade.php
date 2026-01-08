@extends('layouts.app')

@section('title', 'Laporan Harian Kasir')

@section('content')
<h1>Laporan Harian Kasir</h1>
<div class="card">
    <div class="card-header">
        <div class="container-fluid px-0">

            {{-- ROW 1 : JUDUL --}}
            <div class="row">
                <div class="col-12">
                    <h5 class="card-title mb-2">Data Laporan Harian Kasir</h5>
                </div>
            </div>
            {{-- ROW 2 : TOOLBAR --}}
            @if (hasRole(['admin','kasir']))
            <div class="row g-2 align-items-center">
                <div class="col-6">
                    <div class="form-group mb-3">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" class="form-control @error('tanggal') is-invalid @enderror"
                            maxlength="20" id="tanggal" name="tanggal" placeholder="Masukkan Tanggal"
                            value="#" required>
                        {{-- <small class="form-text text-muted">*Maksimal 20 karakter</small> --}}
                        {{-- @error('tanggal')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror --}}
                    </div>
                    <div class="form-group mb-3">
                        <label for="uang_laci">Total Uang Laci</label>
                        <input type="number" class="form-control @error('uang_laci') is-invalid @enderror"
                            maxlength="20" id="uang_laci" name="uang_laci" placeholder="Masukkan Total Uang Laci"
                            value="#" required>
                        {{-- <small class="form-text text-muted">*Maksimal 20 karakter</small> --}}
                        {{-- @error('uang_laci')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror --}}
                    </div>
                    <div class="form-group mb-3">
                        <label for="total">Total Penjualan Debit/EDC</label>
                        <input type="number" class="form-control @error('total') is-invalid @enderror"
                            maxlength="20" id="total" name="total" placeholder="Total Penjualan Debit/EDC"
                            value="#" readonly>
                        {{-- <small class="form-text text-muted">*Maksimal 20 karakter</small> --}}
                        {{-- @error('total')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror --}}
                    </div>
                    <div class="form-group mb-3">
                        <label for="total">Total Penjualan QRIS BRI</label>
                        <input type="number" class="form-control @error('total') is-invalid @enderror"
                            maxlength="20" id="total" name="total" placeholder="Total Penjualan QRIS BRI"
                            value="#" readonly>
                        {{-- <small class="form-text text-muted">*Maksimal 20 karakter</small> --}}
                        {{-- @error('total')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror --}}
                    </div>
                    <div class="form-group mb-3">
                        <label for="total">Total Penjualan QRIS Nagari</label>
                        <input type="number" class="form-control @error('total') is-invalid @enderror"
                            maxlength="20" id="total" name="total" placeholder="Total Penjualan QRIS Nagari"
                            value="#" readonly>
                        {{-- <small class="form-text text-muted">*Maksimal 20 karakter</small> --}}
                        {{-- @error('total')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror --}}
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group mb-3">
                        <label for="total">Total Penjualan Via GRAB</label>
                        <input type="number" class="form-control @error('total') is-invalid @enderror"
                            maxlength="20" id="total" name="total" placeholder="Total Penjualan Via GRAB"
                            value="#" readonly>
                        {{-- <small class="form-text text-muted">*Maksimal 20 karakter</small> --}}
                        {{-- @error('total')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror --}}
                    </div>
                    <div class="form-group mb-3">
                        <label for="total">Total Hutang</label>
                        <input type="number" class="form-control @error('total') is-invalid @enderror"
                            maxlength="20" id="total" name="total" placeholder="Total Hutang"
                            value="#" readonly>
                        {{-- <small class="form-text text-muted">*Maksimal 20 karakter</small> --}}
                        {{-- @error('total')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror --}}
                    </div>
                    <div class="form-group mb-3">
                        <label for="uang_laci">Total Penjualan Konter Cash</label>
                        <input type="number" class="form-control @error('uang_laci') is-invalid @enderror"
                            maxlength="20" id="uang_laci" name="uang_laci" placeholder="Masukkan Total Penjualan Konter Cash"
                            value="#" required>
                        {{-- <small class="form-text text-muted">*Maksimal 20 karakter</small> --}}
                        {{-- @error('uang_laci')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror --}}
                    </div>
                    <div class="form-group mb-3">
                        <label for="total">Total Member</label>
                        <input type="number" class="form-control @error('total') is-invalid @enderror"
                            maxlength="20" id="total" name="total" placeholder="Total Member"
                            value="#" readonly>
                        {{-- <small class="form-text text-muted">*Maksimal 20 karakter</small> --}}
                        {{-- @error('total')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror --}}
                    </div>
                    <div class="form-group mb-3">
                        <label for="uang_laci">Lainnya</label>
                        <input type="textarea" class="form-control @error('uang_laci') is-invalid @enderror"
                            id="uang_laci" name="uang_laci" placeholder="Lainnya"
                            value="" required>
                        {{-- <small class="form-text text-muted">*Maksimal 20 karakter</small> --}}
                        {{-- @error('uang_laci')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror --}}
                    </div>
                </div>
            </div>
            <div class="row g-2 mt-2 align-items-center">
                <div class="col-12 d-flex justify-content-start">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="container-fluid px-0">
            {{-- ROW 1 : JUDUL --}}
            <div class="row">
                <div class="col-12">
                    <h5 class="card-title mb-2">Data Laporan Harian Terbaru Anda</h5>
                </div>
            </div>
            {{-- ROW 2 : Table --}}
            {{-- @if (hasRole(['admin','kasir'])) --}}
            <div class="row g-2 align-items-center">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Uang Laci</th>
                                    <th>Debit/EDC</th>
                                    <th>QRIS BRI</th>
                                    <th>QRIS Nagari</th>
                                    <th>Via GRAB</th>
                                    <th>Hutang</th>
                                    <th>Selisih</th>
                                    <th style="width: 20%">Keterangan</th>
                                    <th>Konter</th>
                                    <th>Member</th>
                                    <th>Lainnya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>2024-06-01</td>
                                    <td>Rp. 1,000,000</td>
                                    <td>Rp. 500,000</td>
                                    <td>Rp. 200,000</td>
                                    <td>Rp. 150,000</td>
                                    <td>Rp. 100,000</td>
                                    <td>Rp. 50,000</td>
                                    <td>0</td>
                                    <td>Berlebih 100.000</td>
                                    <td>Rp. 300,000</td>
                                    <td>20</td>
                                    <td>Rp. 0</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            {{-- @endif --}}
        </div>
    </div>
</div>
@endsection
