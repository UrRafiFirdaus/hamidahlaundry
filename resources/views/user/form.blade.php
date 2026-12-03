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
                        <label for="name" class="col-lg-4 col-form-label">Nama</label>
                        <div class="col-lg-7">
                            <input type="text" name="name" id="name" class="form-control" required autofocus>
                            <span class="help-block with-errors"></span>
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <label for="username" class="col-lg-4 col-form-label">Username</label>
                        <div class="col-lg-7">
                            <input type="text" name="username" id="username" class="form-control" maxlength="50"
                                pattern="[A-Za-z0-9._-]+" autocapitalize="none" required>
                            <span class="help-block with-errors">Huruf, angka, titik, garis bawah, strip. Tanpa
                                spasi.</span>
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <label for="email" class="col-lg-4 col-form-label">Email</label>
                        <div class="col-lg-7">
                            <input type="email" name="email" id="email" class="form-control" required>
                            <span class="help-block with-errors"></span>
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <label for="level" class="col-lg-4 col-form-label">Level</label>
                        <div class="col-lg-7">
                            <select name="level" id="level" class="form-select" required>
                                <option value="">Pilih Level</option>
                                <option value="1">Admin</option>
                                <option value="2">Kasir</option>
                            </select>
                            <span class="help-block with-errors"></span>
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <label for="password" class="col-lg-4 col-form-label">Password</label>
                        <div class="col-lg-7">
                            <input type="password" name="password" id="password" class="form-control" required
                                minlength="6">
                            <span class="help-block with-errors"></span>
                        </div>
                    </div>
                    <div class="row mb-3 form-group">
                        <label for="password_confirmation" class="col-lg-4 col-form-label">Konfirmasi Password</label>
                        <div class="col-lg-7">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control" required data-match="#password">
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
