<div class="modal fade" id="modalCicilan" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            {{-- Header --}}
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    Input Pembayaran (No Nota {{ $pembelian->no_nota }})
                </h5>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            {{-- Form --}}
            <form action="{{ route('pembelian.cicilan.store', $pembelian->id_pembelian) }}"
                  method="POST">
                @csrf

                <div class="modal-body">

                    {{-- Info --}}
                    <div class="alert alert-info">
                        <strong>Sisa Pembayaran:</strong>
                        Rp {{
                            number_format(
                                $pembelian->details->sum('sub_total')
                                - $pembelian->cicilan->sum('jumlah_bayar'),
                                0, ',', '.'
                            )
                        }}
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Pembayaran</label>
                            <input type="date"
                                   name="tanggal_bayar"
                                   class="form-control"
                                   value="{{ date('Y-m-d') }}"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah Pembayaran</label>
                            <input type="number"
                                   name="jumlah_bayar"
                                   class="form-control"
                                   placeholder="Masukkan jumlah pembayaran"
                                   required>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Keterangan</label>
                            <input type="text"
                                   name="keterangan"
                                   class="form-control"
                                   placeholder="DP / Cicilan / Pelunasan"
                                   required>
                        </div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Pembayaran
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
