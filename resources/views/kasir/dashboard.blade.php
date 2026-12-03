@extends('layouts.master')

@section('title')
    Dashboard
@endsection

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <h1>Selamat Datang</h1>
                    <h2>Anda login sebagai KASIR</h2>
                    <br>
                    <a href="{{ route('transaksi.baru') }}" class="btn btn-success btn-lg">
                        <i class="bi bi-cash-coin"></i> Transaksi Baru
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
