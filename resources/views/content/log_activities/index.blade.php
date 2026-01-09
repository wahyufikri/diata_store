@extends('layouts.app')

@section('title', 'Log Activity')

@section('content')

    <h1>Log Activity</h1>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div class="card-title">
                <h4>Log Aktivitas Sistem</h4>
            </div>
        </div>

        <div class="card-body">

            {{-- FILTER TANGGAL --}}
            <form action="{{ route('logactivity.index') }}" method="GET" class="mb-4">
                <div class="row align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Dari</label>
                        <input type="date" name="dari" class="form-control" value="{{ request('dari') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Sampai</label>
                        <input type="date" name="sampai" class="form-control" value="{{ request('sampai') }}">
                    </div>

                    <div class="col-md-3 mt-3 mt-md-0">
                        <button class="btn btn-danger mt-4">
                            <i class="fa fa-search"></i> Cari
                        </button>
                        <a href="{{ route('logactivity.index') }}" class="btn btn-secondary mt-4">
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
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Role</th>
                            <th>Aktivitas</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($logs as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->created_at->format('d-m-Y H:i:s') }}</td>
                                <td>
                                    {{ $item->user->detailUser->username ?? '-' }}
                                </td>

                                <td>{{ $item->role ?? '-' }}</td>
                                <td>
                                    @php
                                        $badge = match ($item->activity) {
                                            'create' => 'success',
                                            'update' => 'warning',
                                            'delete' => 'danger',
                                            'login' => 'primary',
                                            'logout' => 'secondary',
                                            'import' => 'info',
                                            default => 'dark',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badge }}">
                                        {{ strtoupper($item->activity) }}
                                    </span>
                                </td>
                                <td>{{ $item->description }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#add-row').DataTable({
                pageLength: 10,
                order: [
                    [1, 'desc']
                ], // urutkan dari waktu terbaru
                columnDefs: [{
                    targets: [5],
                    orderable: false
                }],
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
        });
    </script>
@endpush
