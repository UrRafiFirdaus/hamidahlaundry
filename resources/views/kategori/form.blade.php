<div class="modal fade" id="modal-form" tabindex="-1" aria-labelledby="modal-form-title" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="" method="post" class="form-horizontal">
            @csrf
            @method('post')

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-form-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3 form-group">
                        <label for="nama_kategori" class="col-lg-3 col-form-label">Kategori Laundry</label>
                        <div class="col-lg-8">
                            <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" required
                                autofocus>
                            <span class="help-block with-errors"></span>
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <label for="berat_minimal" class="col-lg-3 col-form-label">Berat Minimal</label>
                        <div class="col-lg-8">
                            <div class="input-group">
                                <input type="text" name="berat_minimal" id="berat_minimal" class="form-control"
                                    required>
                                <span class="input-group-text">Kg</span>
                            </div>
                            <span class="help-block with-errors"></span>
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <label for="harga" class="col-lg-3 col-form-label">Harga</label>
                        <div class="col-lg-8">
                            <input type="text" name="harga" id="harga" class="form-control" required>
                            <span class="help-block with-errors"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="btn-simpan" class="btn btn-sm btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                    <button type="button" class="btn btn-sm btn-warning" data-bs-dismiss="modal">
                        <i class="bi bi-arrow-left-circle"></i> Batal
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
