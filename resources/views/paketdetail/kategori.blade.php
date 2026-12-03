<div class="modal fade" id="modal-kategori" tabindex="-1" aria-labelledby="modal-kategori-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-kategori-title"><i class="bi bi-boxes me-1"></i> Pilih Tipe Laundry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle table-kategori">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="12%"><i class="bi bi-gear"></i></th>
                                <th>Kategori Laundry</th>
                                <th>Harga</th>
                                <th>Berat Minimal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kategori as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        {{-- Format onclick dipertahankan karena dipakai JS untuk memulihkan pilihan saat validasi gagal --}}
                                        <button type="button" class="btn btn-primary btn-sm"
                                            onclick="pilihKategori('{{ $item->id_kategori }}', '{{ addslashes($item->nama_kategori) }}', '{{ $item->berat_minimal }}', '{{ $item->harga }}' )">
                                            <i class="bi bi-check-circle"></i> Pilih
                                        </button>
                                    </td>
                                    <td>{{ $item->nama_kategori }}</td>
                                    <td>Rp. {{ format_uang($item->harga) }}</td>
                                    <td>{{ $item->berat_minimal }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
