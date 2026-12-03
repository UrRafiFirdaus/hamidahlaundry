<div class="modal fade" id="modal-customer" tabindex="-1" aria-labelledby="modal-customer-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content cust-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-customer-title"><i class="bi bi-person-vcard me-1"></i> Pilih Customer
                    Lama</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="cust-search">
                    <i class="bi bi-search"></i>
                    <input type="text" id="cari-customer" class="form-control" autocomplete="off"
                        placeholder="Cari berdasarkan nama, alamat, atau no telepon...">
                    <button type="button" id="cari-customer-clear" class="cust-search-clear" title="Hapus pencarian"
                        style="display:none;"><i class="bi bi-x-circle-fill"></i></button>
                </div>
                <div class="cust-count"><span id="cust-count-text"></span></div>

                <div class="table-responsive cust-table-wrap">
                    <table class="table table-hover align-middle table-customer">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="12%"></th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Telepon</th>
                                <th>Alamat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customer as $key => $item)
                                <tr class="cust-row" data-id="{{ $item->id_customer }}"
                                    data-kode="{{ $item->kode_customer }}" data-nama="{{ $item->nama_customer }}"
                                    data-telepon="{{ $item->telepon }}" data-alamat="{{ $item->alamat }}"
                                    data-search="{{ strtolower($item->kode_customer . ' ' . $item->nama_customer . ' ' . $item->telepon . ' ' . $item->alamat) }}">
                                    <td class="cust-no">{{ $key + 1 }}</td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm btn-pilih-customer">
                                            <i class="bi bi-check-circle"></i> Pilih
                                        </button>
                                    </td>
                                    <td><span class="badge text-bg-success">{{ $item->kode_customer }}</span></td>
                                    <td class="cust-nama"><strong>{{ $item->nama_customer }}</strong></td>
                                    <td class="cust-telepon">{{ $item->telepon ?: '-' }}</td>
                                    <td class="cust-alamat">{{ $item->alamat ?: '-' }}</td>
                                </tr>
                            @endforeach
                            <tr id="cust-empty" style="display:none;">
                                <td colspan="6" class="text-center text-secondary py-4">
                                    <i class="bi bi-person-x fs-2"></i><br>
                                    <span id="cust-empty-text">Customer tidak ditemukan.</span><br>
                                    <button type="button" class="btn btn-success btn-sm mt-3" id="btn-jadi-baru">
                                        <i class="bi bi-person-plus"></i> Input sebagai customer baru
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
