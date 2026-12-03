<div class="modal fade" id="modal-form" tabindex="-1" aria-labelledby="modal-form-title" aria-hidden="true">
    <div class="modal-dialog modal-lg">

        <form action="" method="post" class="form-horizontal">
            @csrf
            @method('put')

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="modal-form-title">Edit Paket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    <div class="row mb-3 form-group">
                        <label for="berat_total" class="col-lg-3 col-form-label">Berat Laundry</label>
                        <div class="col-lg-8">
                            <input type="text" name="berat_total" id="berat_total" class="form-control">
                        </div>
                    </div>

                    <div class="row mb-3 form-group">
                        <label for="tipe_pengambilan" class="col-lg-3 col-form-label">Tipe Pengambilan</label>
                        <div class="col-lg-8">
                            <select name="tipe_pengambilan" id="tipe_pengambilan" class="form-select">
                                <option value="ambil ditempat">Ambil ditempat</option>
                                <option value="diantar">Diantar</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3 form-group">
                        <label for="status_pembayaran" class="col-lg-3 col-form-label">Status Pembayaran</label>
                        <div class="col-lg-8">
                            <select name="status_pembayaran" id="status_pembayaran" class="form-select">
                                <option value="belum dibayar">Belum Dibayar</option>
                                <option value="sudah dibayar">Sudah Dibayar</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3 form-group">
                        <label for="telepon" class="col-lg-3 col-form-label">Telepon</label>
                        <div class="col-lg-8">
                            <input type="text" name="telepon" id="telepon" class="form-control">
                        </div>
                    </div>

                    <div class="row mb-3 form-group">
                        <label for="alamat" class="col-lg-3 col-form-label">Alamat</label>
                        <div class="col-lg-8">
                            <textarea name="alamat" id="alamat" rows="3" class="form-control"></textarea>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                    <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Batal</button>
                </div>

            </div>

        </form>

    </div>
</div>
