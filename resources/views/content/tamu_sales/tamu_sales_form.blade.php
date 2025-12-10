<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Diata - Form Tamu Sales</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />

    <link
      rel="icon"
      href="{{ asset('assets/img/kaiadmin/favicon.ico') }}"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["{{ asset('assets/css/fonts.min.css') }}"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
</head>

<body class="bg-light">

    <div class="container py-4">
        <h2 class="mb-3">Form Tamu Sales</h2>
        <p class="text-muted">Silakan isi data kunjungan Anda.</p>

        {{-- FORM --}}
        <form action="{{ route('tamu_sales.form.submit') }}" method="POST" class="card p-3">
            @csrf

            <div class="mb-3">
                <label for="nama_sales" class="form-label">Nama Sales</label>
                <input
                    type="text"
                    name="nama_sales"
                    id="nama_sales"
                    class="form-control @error('nama_sales') is-invalid @enderror"
                    value="{{ old('nama_sales') }}"
                >
                @error('nama_sales')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="perusahaan" class="form-label">Perusahaan</label>
                <input
                    type="text"
                    name="perusahaan"
                    id="perusahaan"
                    class="form-control @error('perusahaan') is-invalid @enderror"
                    value="{{ old('perusahaan') }}"
                >
                @error('perusahaan')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="produk" class="form-label">Produk</label>
                <input
                    type="text"
                    name="produk"
                    id="produk"
                    class="form-control @error('produk') is-invalid @enderror"
                    value="{{ old('produk') }}"
                >
                @error('produk')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="no_hp" class="form-label">No HP</label>
                <input
                    type="text"
                    name="no_hp"
                    id="no_hp"
                    class="form-control @error('no_hp') is-invalid @enderror"
                    value="{{ old('no_hp') }}"
                >
                @error('no_hp')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal Kunjungan</label>
                <input
                    type="date"
                    name="tanggal"
                    id="tanggal"
                    class="form-control @error('tanggal') is-invalid @enderror"
                    value="{{ old('tanggal', date('Y-m-d')) }}"
                >
                @error('tanggal')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-sm px-3">Submit</button>
        </form>
    </div>

    {{-- JS Core --}}
    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>

    <!-- Kaiadmin JS (kalau memang dipakai di layout lain) -->
    <script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>

    <!-- SweetAlert (CDN) -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    {{-- SweetAlert untuk alert sukses --}}
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                swal({
                    title: "Good job!",
                    text: @json(session('success')),
                    icon: "success",
                    buttons: {
                        confirm: {
                            text: "OK",
                            value: true,
                            visible: true,
                            className: "btn btn-success",
                            closeModal: true,
                        },
                    },
                });
            });
        </script>
    @endif

</body>
</html>
