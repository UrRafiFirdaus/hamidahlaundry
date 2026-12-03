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
                        <label for="nama_customer" class="col-lg-3 col-form-label">Nama</label>
                        <div class="col-lg-8">
                            <input type="text" name="nama_customer" id="nama_customer" class="form-control" required
                                autofocus>
                            <span class="help-block with-errors"></span>
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <label for="telepon" class="col-lg-3 col-form-label">Nomor Telepon</label>
                        <div class="col-lg-8">
                            <input type="number" name="telepon" id="telepon" class="form-control" required>
                            <span class="help-block with-errors"></span>
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <label for="alamat" class="col-lg-3 col-form-label">Alamat</label>
                        <div class="col-lg-8">
                            <input type="text" name="alamat" id="alamat" class="form-control" required>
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
