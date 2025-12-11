@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="container-fluid">
    <h1>Manajemen User</h1>

    {{-- Alert Success (Hidden, will be shown via SweetAlert) --}}
    @if(session('success'))
        <div class="d-none" id="success-message">{{ session('success') }}</div>
    @endif

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data User dan Detail</h4>
        </div>
        <div class="card-body">
            {{-- Nav Pills Tabs with Button --}}
            <div class="d-flex justify-content-between align-items-center">
                <ul class="nav nav-pills nav-secondary nav-pills-no-bd" id="pills-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="pills-users-tab" data-bs-toggle="pill" href="#pills-users" role="tab" aria-controls="pills-users" aria-selected="true">
                            <i class="fas fa-users"></i> Data User
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="pills-details-tab" data-bs-toggle="pill" href="#pills-details" role="tab" aria-controls="pills-details" aria-selected="false">
                            <i class="fas fa-id-card"></i> Detail User
                        </a>
                    </li>
                </ul>

                <div>
                    <a href="{{ route('users.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Tambah User
                    </a>
                </div>
            </div>

            {{-- Tab Content --}}
            <div class="tab-content mt-3 mb-3" id="pills-tabContent">

                {{-- TAB 1: DATA USER --}}
                <div class="tab-pane fade show active" id="pills-users" role="tabpanel" aria-labelledby="pills-users-tab">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th width="50">#</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th width="150">Role</th>
                                    {{-- <th>Tanggal Dibuat</th> --}}
                                    <th width="200">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $index => $user)
                                    <tr>
                                        <td>{{ $users->firstItem() + $index }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @if($user->detailUser)
                                                @if($user->detailUser->role == 'admin')
                                                    <span class="badge bg-danger p-2">Admin</span>
                                                @elseif($user->detailUser->role == 'kasir')
                                                    <span class="badge bg-primary p-2">Kasir</span>
                                                @elseif($user->detailUser->role == 'spv')
                                                    <span class="badge bg-warning text-dark p-2">Supervisor</span>
                                                @endif
                                            @else
                                                <span class="badge bg-secondary p-2">Belum ada</span>
                                            @endif
                                        </td>
                                        {{-- <td>{{ $user->created_at->format('d M Y H:i') }}</td> --}}
                                        <td>
                                            <a href="{{ route('users.show', $user->id) }}"
                                               class="btn btn-info btn-sm"
                                               title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('users.edit', $user->id) }}"
                                               class="btn btn-warning btn-sm"
                                               title="Edit">
                                                <i class="fa fa-pen"></i>
                                            </a>

                                            <form action="{{ route('users.destroy', $user->id) }}"
                                                  method="POST"
                                                  class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        class="btn btn-danger btn-sm btn-delete"
                                                        title="Hapus">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada data user</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination User --}}
                    <div class="mt-3">
                        {{ $users->links() }}
                    </div>
                </div>

                {{-- TAB 2: DETAIL USER --}}
                <div class="tab-pane fade" id="pills-details" role="tabpanel" aria-labelledby="pills-details-tab">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th width="50">#</th>
                                    <th>User</th>
                                    {{-- <th>Role</th> --}}
                                    <th>Nama Lengkap</th>
                                    <th>Jenis Kelamin</th>
                                    <th>No Telepon</th>
                                    <th>Alamat</th>
                                    {{-- <th>Action</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users->where('detailUser', '!=', null) as $index => $user)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $user->name }}</td>
                                        {{-- <td>
                                            @if($user->detailUser->role == 'admin')
                                                <span class="badge bg-danger p-2">Admin</span>
                                            @elseif($user->detailUser->role == 'kasir')
                                                <span class="badge bg-primary p-2">Kasir</span>
                                            @elseif($user->detailUser->role == 'spv')
                                                <span class="badge bg-warning text-dark p-2">Supervisor</span>
                                            @else
                                                <span class="badge bg-secondary p-2">{{ ucfirst($user->detailUser->role) }}</span>
                                            @endif
                                        </td> --}}
                                        <td>{{ $user->detailUser->nama_lengkap }}</td>
                                        <td>{{ $user->detailUser->jenis_kelamin }}</td>
                                        <td>{{ $user->detailUser->no_telp ?? '-' }}</td>
                                        <td>{{ Str::limit($user->detailUser->alamat, 50) }}</td>
                                        {{-- <td>
                                            <a href="{{ route('users.show', $user->id) }}"
                                               class="btn btn-info btn-sm"
                                               title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('users.edit', $user->id) }}"
                                               class="btn btn-warning btn-sm"
                                               title="Edit">
                                                <i class="fa fa-pen"></i>
                                            </a>
                                        </td> --}}
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Tidak ada detail user</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
      var SweetAlert2Demo = (function () {
        var initDemos = function () {

          // SHOW SUCCESS ALERT IF EXISTS
          var successMessage = $('#success-message').text();
          if (successMessage) {
            swal({
              title: "Berhasil!",
              text: successMessage,
              icon: "success",
              buttons: {
                confirm: {
                  className: "btn btn-success",
                },
              },
            });
          }

          // DELETE CONFIRMATION
          $(".btn-delete").click(function (e) {
            e.preventDefault();
            var form = $(this).closest('form');

            swal({
              title: "Apakah Anda yakin?",
              text: "Data user dan detail user akan dihapus permanen!",
              icon: "warning",
              buttons: {
                cancel: {
                  visible: true,
                  text: "Batal",
                  className: "btn btn-secondary",
                },
                confirm: {
                  text: "Ya, Hapus!",
                  className: "btn btn-danger",
                },
              },
              dangerMode: true,
            }).then((willDelete) => {
              if (willDelete) {
                form.submit();
              }
            });
          });
        };

        return {
          init: function () {
            initDemos();
          },
        };
      })();

      jQuery(document).ready(function () {
        SweetAlert2Demo.init();
      });
    </script>
@endpush

@endsection
