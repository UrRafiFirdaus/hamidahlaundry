@extends('layouts.master')

@section('title')
    Daftar Transaksi Aktif
@endsection

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Daftar Paket</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <button onclick="cetakBarcode('{{ route('paketbaru.cetakbarcode') }}')" class="btn btn-info btn-sm">
                        <i class="bi bi-upc-scan"></i> Cetak Barcode
                    </button>
                </div>
                <div class="card-body table-responsive">

                    <form method="POST" class="form-paket">
                        @csrf
                    </form>

                    <table class="table table-striped table-bordered align-middle table-paketbaru">
                        <thead>
                            <tr>
                                <th width="5%">
                                    <input type="checkbox" name="select_all" id="select_all" class="form-check-input">
                                </th>
                                <th width="5%">No</th>
                                <th width="5%">Update Status</th>
                                <th>Kode Transaksi</th>
                                <th>Nama</th>
                                <th>Tipe Laundry</th>
                                <th>Berat</th>
                                <th>Total Harga</th>
                                <th>Status Pembayaran</th>
                                <th>Status Laundry</th>
                                <th width="15%"><i class="bi bi-gear"></i></th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>
        </div>
    </div>
    @includeIf('paket.detail')
    @includeIf('paket.form')
@endsection

@push('scripts')
    <script>
        window.paketbaruDataUrl = '{{ route('paketbaru.data') }}';
        window.basePaketUrl = '{{ url('/paketbaru') }}';
        window.csrfToken = '{{ csrf_token() }}';
    </script>
    <script src="{{ asset('js/paket/index.js') }}"></script>
@endpush
