<div class="modal fade" id="modal-form" tabindex="-1" aria-labelledby="modal-form-title" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('laporan.index') }}" method="get" data-toggle="validator" class="form-horizontal">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-form-title">Periode Laporan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3 form-group">
                        <label for="tanggal_awal" class="col-lg-3 col-form-label">Tanggal Awal</label>
                        <div class="col-lg-8">
                            <input type="text" name="tanggal_awal" id="tanggal_awal" class="form-control datepicker"
                                required autofocus autocomplete="off" value="{{ request('tanggal_awal') }}">
                            <span class="help-block with-errors"></span>
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <label for="tanggal_akhir" class="col-lg-3 col-form-label">Tanggal Akhir</label>
                        <div class="col-lg-8">
                            <input type="text" name="tanggal_akhir" id="tanggal_akhir"
                                class="form-control datepicker" required autocomplete="off"
                                value="{{ request('tanggal_akhir') ?? date('Y-m-d') }}">
                            <span class="help-block with-errors"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-primary"><i class="bi bi-save"></i> Simpan</button>
                    <button type="button" class="btn btn-sm btn-warning" data-bs-dismiss="modal">
                        <i class="bi bi-arrow-left-circle"></i> Batal
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
