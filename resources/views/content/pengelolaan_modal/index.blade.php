@extends('layouts.app')

@section('title', 'Pengelolaan Modal')

@section('content')
<div class="container-fluid">
    <h1>Pengelolaan Modal</h1>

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

    {{-- BUTTON TAMBAH --}}
    {{-- <div class="mb-3">
        <a href="{{ route('pengelolaan_modal.create') }}" class="btn btn-primary">
            <i class="fa fa-plus"></i> Tambah Data
        </a>
    </div> --}}

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="card-title mb-3">Data Modal</div>
                <div class="">
                    <a href="{{ route('pengelolaan_modal.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Tambah Data
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            {{-- <th>#</th> --}}
                            <th>Kode Modal</th>
                            <th>Kasir</th>
                            <th>Jumlah Modal</th>
                            <th>Tanggal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kelolaModal as $index => $modal)
                            <tr>
                                {{-- <th scope="row">{{ $kelolaModal->firstItem() + $index }}</th> --}}
                                <td>{{ $modal->kode_modal }}</td>
                                <td>{{ $modal->user->name }}</td>
                                <td>{{ $modal->jumlah_modal }}</td>
                                <td>{{ $modal->tanggal }}</td>
                                {{-- <td>
                                    <a href="{{ route('pengelolaan_modal.show', $modal->id_modal) }}"
                                       class="btn btn-info btn-icon btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('pengelolaan_modal.edit', $modal->id_modal) }}"
                                       class="btn btn-warning btn-icon btn-sm">
                                        <i class="fa fa-pen"></i>
                                    </a>

                                    <form action="{{ route('pengelolaan_modal.destroy', $modal->id_modal) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-icon btn-sm">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td> --}}
                                <td>
                                    <a href="{{ route('pengelolaan_modal.show', $modal->id_modal) }}"
                                        class="btn btn-info btn-sm"
                                        title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('pengelolaan_modal.edit', $modal->id_modal) }}"
                                        class="btn btn-warning btn-sm"
                                        title="Edit">
                                        <i class="fa fa-pen"></i>
                                    </a>

                                    <form action="{{ route('pengelolaan_modal.destroy', $modal->id_modal) }}"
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
                                <td colspan="7" class="text-center">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{-- {{ $kelolaModal->links() }} --}}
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
