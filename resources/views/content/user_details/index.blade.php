@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="container-fluid">
    <h1>Detail User</h1>

    {{-- Alert Success (Hidden, will be shown via SweetAlert) --}}
    @if(session('success'))
        <div class="d-none" id="success-message">{{ session('success') }}</div>
    @endif

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title mb-3">Data Detail User</div>
            <div class="">
                <a href="{{ route('detail_users.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Tambah Data
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Role</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>No Telepon</th>
                            <th>Alamat</th>
                            <th>User</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($detailUsers as $index => $detail)
                            <tr>
                                <th scope="row">{{ $detailUsers->firstItem() + $index }}</th>
                                <td>
                                    @if($detail->role == 'admin')
                                        Admin
                                    @elseif($detail->role == 'kasir')
                                        Kasir
                                    @elseif($detail->role == 'spv')
                                        Supervisor
                                    @else
                                        {{ ucfirst($detail->role) }}
                                    @endif
                                </td>
                                <td>{{ $detail->nama_lengkap }}</td>
                                <td>{{ $detail->jenis_kelamin }}</td>
                                <td>{{ $detail->no_telp ?? '-' }}</td>
                                <td>{{ $detail->alamat }}</td>
                                <td>{{ $detail->user->name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('detail_users.show', $detail->id_detail) }}"
                                       class="btn btn-info btn-icon btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('detail_users.edit', $detail->id_detail) }}"
                                       class="btn btn-warning btn-icon btn-sm">
                                        <i class="fa fa-pen"></i>
                                    </a>

                                    <form action="{{ route('detail_users.destroy', $detail->id_detail) }}"
                                          method="POST"
                                          class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-icon btn-sm btn-delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $detailUsers->links() }}
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
      //== Class definition
      var SweetAlert2Demo = (function () {
        //== Demos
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
              text: "Data yang dihapus tidak dapat dikembalikan!",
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

          //== Sweetalert Demo 1
          $("#alert_demo_1").click(function (e) {
            swal("Good job!", {
              buttons: {
                confirm: {
                  className: "btn btn-success",
                },
              },
            });
          });

          //== Sweetalert Demo 2
          $("#alert_demo_2").click(function (e) {
            swal("Here's the title!", "...and here's the text!", {
              buttons: {
                confirm: {
                  className: "btn btn-success",
                },
              },
            });
          });

          //== Sweetalert Demo 3
          $("#alert_demo_3_1").click(function (e) {
            swal("Good job!", "You clicked the button!", {
              icon: "warning",
              buttons: {
                confirm: {
                  className: "btn btn-warning",
                },
              },
            });
          });

          $("#alert_demo_3_2").click(function (e) {
            swal("Good job!", "You clicked the button!", {
              icon: "error",
              buttons: {
                confirm: {
                  className: "btn btn-danger",
                },
              },
            });
          });

          $("#alert_demo_3_3").click(function (e) {
            swal("Good job!", "You clicked the button!", {
              icon: "success",
              buttons: {
                confirm: {
                  className: "btn btn-success",
                },
              },
            });
          });

          $("#alert_demo_3_4").click(function (e) {
            swal("Good job!", "You clicked the button!", {
              icon: "info",
              buttons: {
                confirm: {
                  className: "btn btn-info",
                },
              },
            });
          });

          //== Sweetalert Demo 4
          $("#alert_demo_4").click(function (e) {
            swal({
              title: "Good job!",
              text: "You clicked the button!",
              icon: "success",
              buttons: {
                confirm: {
                  text: "Confirm Me",
                  value: true,
                  visible: true,
                  className: "btn btn-success",
                  closeModal: true,
                },
              },
            });
          });

          $("#alert_demo_5").click(function (e) {
            swal({
              title: "Input Something",
              html: '<br><input class="form-control" placeholder="Input Something" id="input-field">',
              content: {
                element: "input",
                attributes: {
                  placeholder: "Input Something",
                  type: "text",
                  id: "input-field",
                  className: "form-control",
                },
              },
              buttons: {
                cancel: {
                  visible: true,
                  className: "btn btn-danger",
                },
                confirm: {
                  className: "btn btn-success",
                },
              },
            }).then(function () {
              swal("", "You entered : " + $("#input-field").val(), "success");
            });
          });

          $("#alert_demo_6").click(function (e) {
            swal("This modal will disappear soon!", {
              buttons: false,
              timer: 3000,
            });
          });

          $("#alert_demo_7").click(function (e) {
            swal({
              title: "Are you sure?",
              text: "You won't be able to revert this!",
              type: "warning",
              buttons: {
                confirm: {
                  text: "Yes, delete it!",
                  className: "btn btn-success",
                },
                cancel: {
                  visible: true,
                  className: "btn btn-danger",
                },
              },
            }).then((Delete) => {
              if (Delete) {
                swal({
                  title: "Deleted!",
                  text: "Your file has been deleted.",
                  type: "success",
                  buttons: {
                    confirm: {
                      className: "btn btn-success",
                    },
                  },
                });
              } else {
                swal.close();
              }
            });
          });

          $("#alert_demo_8").click(function (e) {
            swal({
              title: "Are you sure?",
              text: "You won't be able to revert this!",
              type: "warning",
              buttons: {
                cancel: {
                  visible: true,
                  text: "No, cancel!",
                  className: "btn btn-danger",
                },
                confirm: {
                  text: "Yes, delete it!",
                  className: "btn btn-success",
                },
              },
            }).then((willDelete) => {
              if (willDelete) {
                swal("Poof! Your imaginary file has been deleted!", {
                  icon: "success",
                  buttons: {
                    confirm: {
                      className: "btn btn-success",
                    },
                  },
                });
              } else {
                swal("Your imaginary file is safe!", {
                  buttons: {
                    confirm: {
                      className: "btn btn-success",
                    },
                  },
                });
              }
            });
          });
        };

        return {
          //== Init
          init: function () {
            initDemos();
          },
        };
      })();

      //== Class Initialization
      jQuery(document).ready(function () {
        SweetAlert2Demo.init();
      });
    </script>
@endpush

@endsection
