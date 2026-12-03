@extends('layouts.master')

@section('title')
    Transaksi Selesai
@endsection

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Transaksi Selesai</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Data Transaksi telah selesai.
                    </div>

                    @if (isset($paket) && $paket)
                        @if ($paket->status_pembayaran === 'sudah dibayar')
                            <div class="alert alert-info">
                                <i class="bi bi-cash-coin me-1"></i>
                                Paket <strong>{{ $paket->kode_paket }}</strong> —
                                pembayaran
                                <strong>{{ \App\Services\MidtransService::label($paket->tipe_pembayaran) }}</strong>
                                sudah diterima.
                            </div>
                        @elseif (\App\Services\MidtransService::perluMidtrans($paket->tipe_pembayaran))
                            <div class="alert alert-warning">
                                <i class="bi bi-clock me-1"></i>
                                Paket <strong>{{ $paket->kode_paket }}</strong> menunggu pembayaran
                                <strong>Non Tunai</strong>
                                sebesar <strong>Rp. {{ format_uang($paket->total_harga) }}</strong>.
                                <br>
                                Customer membayar lewat menu <em>Cek Status Laundry</em> di beranda
                                dengan memasukkan kode paket, lalu menekan tombol <strong>Bayar</strong>.
                                <br><br>
                                <a href="{{ route('status.cek', ['kode_paket' => $paket->kode_paket]) }}" target="_blank"
                                    class="btn btn-success">
                                    <i class="bi bi-credit-card"></i> Buka Halaman Pembayaran
                                </a>
                            </div>
                        @endif
                    @endif
                </div>
                <div class="card-footer">
                    <button class="btn btn-warning" onclick="#">Cetak Ulang Nota</button>
                    <button class="btn btn-warning" onclick="#">Cetak Struk</button>
                    <a href="{{ route('daftarpaket.index') }}" class="btn btn-info">Daftar Paket</a>
                    <a href="{{ route('transaksi.baru') }}" class="btn btn-primary">Transaksi Baru</a>
                </div>
            </div>
        </div>
    </div>
@endsection
