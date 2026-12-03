@extends('layouts.master')

@section('title')
    Riwayat Transaksi
@endsection

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Riwayat Transaksi</li>
@endsection

@push('scripts')
    <script>
        window.riwayatDataUrl = '{{ route('riwayat.data') }}';
    </script>
    <script src="{{ asset('js/riwayat/index.js') }}"></script>
@endpush

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-striped table-bordered align-middle table-riwayat">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Tanggal</th>
                                <th>Kode Paket</th>
                                <th>Nama</th>
                                <th>Tipe Laundry</th>
                                <th>Berat</th>
                                <th>Total Harga</th>
                                <th>Status Pembayaran</th>
                                <th>Status Paket</th>
                                <th width="15%"><i class="bi bi-gear"></i></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
