@extends('layouts.app')

@section('title', 'Catatan Kehadiran Kasir')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">

            <div class="card-header">
                <div class="card-title">Tambah Catatan Kehadiran</div>
            </div>

            <form action="{{ route('catatan_kehadiran.store') }}" method="POST">
                @csrf

                <div class="card-body">
                    <div class="col-12">

                        <div class="form-group">
                            <label for="id_user">Kasir</label>
                            <select
                                name="id_user"
                                id="id_user"
                                class="form-select select2-kasir @error('id_user') is-invalid @enderror"
                                data-placeholder="--Pilih Kasir--"
                                required
                                style="width:100%"
                            >
                                @if(old('id_user'))
                                    {{-- kalau habis validation error, biar selectednya tetap muncul --}}
                                    <option value="{{ old('id_user') }}" selected>Memuat...</option>
                                @endif
                            </select>

                            @error('id_user')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="form-group">
                            <label for="tanggal">Tanggal <span class="text-danger">*</span></label>
                            <input
                                type="date"
                                name="tanggal"
                                id="tanggal"
                                class="form-control @error('tanggal') is-invalid @enderror"
                                value="{{ old('tanggal', \Carbon\Carbon::now()->toDateString()) }}"
                                required
                            >
                            @error('tanggal')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            @php $st = old('status'); @endphp
                            <select
                                name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required
                            >
                                <option value="" disabled {{ $st ? '' : 'selected' }}>--Pilih Status--</option>
                                <option value="izin"   {{ $st==='izin' ? 'selected' : '' }}>Izin</option>
                                <option value="lembur"  {{ $st==='lembur' ? 'selected' : '' }}>Lembur</option>
                            </select>

                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="keterangan">Keterangan</label>
                            <textarea
                                name="keterangan"
                                id="keterangan"
                                rows="4"
                                class="form-control @error('keterangan') is-invalid @enderror"
                                placeholder="Tuliskan keterangan..."
                            >{{ old('keterangan') }}</textarea>

                            @error('keterangan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="card-action">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('catatan_kehadiran.index') }}" class="btn btn-danger">Kembali</a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
@push('script')
<script>
$(document).ready(function () {
    $('.select2-kasir').select2({
        placeholder: $(this).data('placeholder') || '--Pilih Kasir--',
        allowClear: true,
        ajax: {
            url: "{{ route('select2.kasir') }}",
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term || '',
                    page: params.page || 1
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.results,
                    pagination: data.pagination
                };
            },
            cache: true
        }
    });
    const oldId = "{{ old('id_user') }}";
    if (oldId) {
        $.ajax({
            url: "{{ route('select2.kasir') }}",
            dataType: 'json',
            data: { q: '', page: 1 },
            success: function() {
                $.ajax({
                    url: "{{ route('select2.kasir') }}",
                    dataType: 'json',
                    data: { q: oldId, page: 1 },
                    success: function (data) {
                        // kalau hasil kosong, biarin option "Memuat..."
                        if (data.results && data.results.length) {
                            const item = data.results.find(x => String(x.id) === String(oldId));
                            if (item) {
                                const opt = new Option(item.text, item.id, true, true);
                                $('.select2-kasir').append(opt).trigger('change');
                            }
                        }
                    }
                });
            }
        });
    }
});
</script>
@endpush

