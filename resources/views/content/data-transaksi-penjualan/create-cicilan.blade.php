<!-- Modal Tambah Cicilan -->
<div class="modal fade" id="modalTambahCicilan" tabindex="-1" aria-labelledby="modalTambahCicilanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('penjualan.cicilan.store', $penjualan->id_penjualan) }}" method="POST" id="formTambahCicilan">      @csrf
                <input type="hidden" name="id_penjualan" value="{{ $penjualan->id_penjualan }}">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTambahCicilanLabel">
                        <i class="fa fa-plus-circle"></i> Tambah Cicilan Pembayaran
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <!-- Info Penjualan -->
                    <div class="alert alert-info mb-3">
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">No Nota</small>
                                <div class="fw-bold">{{ $penjualan->no_nota }}</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Customer</small>
                                <div class="fw-bold">{{ $penjualan->member->nama ?? 'Umum' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Info Sisa Hutang -->
                    <div class="alert alert-warning mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span><i class="fa fa-info-circle"></i> Sisa Hutang:</span>
                            <strong class="fs-5">Rp {{ number_format($sisaHutang, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <!-- Form Input -->
                    <div class="mb-3">
                        <label for="tanggal_bayar" class="form-label">
                            Tanggal Bayar <span class="text-danger">*</span>
                        </label>
                        <input type="date"
                               class="form-control"
                               id="tanggal_bayar"
                               name="tanggal_bayar"
                               value="{{ date('Y-m-d') }}"
                               required>
                        <small class="text-danger error-tanggal_bayar"></small>
                    </div>

                    <div class="mb-3">
                        <label for="jumlah_bayar" class="form-label">
                            Jumlah Bayar <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text"
                                   class="form-control"
                                   id="jumlah_bayar"
                                   name="jumlah_bayar"
                                   placeholder="0"
                                   autocomplete="off"
                                   required>
                        </div>
                        <small class="text-muted">Maksimal: Rp {{ number_format($sisaHutang, 0, ',', '.') }}</small>
                        <small class="text-danger d-block error-jumlah_bayar"></small>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control"
                                  id="keterangan"
                                  name="keterangan"
                                  rows="3"
                                  placeholder="Opsional: Masukkan keterangan pembayaran"></textarea>
                        <small class="text-danger error-keterangan"></small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="fa fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm" id="btnSimpanCicilan">
                        <i class="fa fa-save"></i> Simpan Cicilan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    const sisaHutang = {{ $sisaHutang }};
    const jumlahBayarInput = $('#jumlah_bayar');

    jumlahBayarInput.on('keyup', function() {
        let value = $(this).val().replace(/[^,\d]/g, '');
        $(this).val(formatRupiah(value));
    });

    function formatRupiah(angka) {
        const number_string = angka.toString().replace(/[^,\d]/g, '');
        const split = number_string.split(',');
        const sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        const ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            const separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return rupiah;
    }

    $('#formTambahCicilan').on('submit', function(e) {
        e.preventDefault();

        $('.text-danger').text('');

        const jumlahBayarStr = jumlahBayarInput.val().replace(/\./g, '').replace(/,/g, '.');
        const jumlahBayar = parseFloat(jumlahBayarStr);

        if (isNaN(jumlahBayar) || jumlahBayar <= 0) {
            $('.error-jumlah_bayar').text('Jumlah bayar harus lebih dari 0');
            jumlahBayarInput.focus();
            return false;
        }

        if (jumlahBayar > sisaHutang) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Jumlah bayar melebihi sisa hutang!',
                confirmButtonColor: '#d33'
            });
            return false;
        }

        const form = this;
        const btnSubmit = $('#btnSimpanCicilan');

        btnSubmit.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        form.submit();
    });

    $('#modalTambahCicilan').on('hidden.bs.modal', function() {
        $('#formTambahCicilan')[0].reset();
        $('.text-danger').text('');
        $('#btnSimpanCicilan').prop('disabled', false).html('<i class="fa fa-save"></i> Simpan Cicilan');
    });

});
</script>
