@extends('layouts.master')

@section('title')
    Kategori Layanan Laundry
@endsection

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Kategori Laundry</li>
@endsection

@push('scripts')
    <script>
        window.kategoriDataUrl = "{{ route('kategori.data') }}"
    </script>
    <script src="{{ asset('js/kategori/index.js') }}"></script>
@endpush

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <button onclick="addForm('{{ route('kategori.store') }}')" class="btn btn-success btn-sm">
                        <i class="bi bi-plus-circle"></i> Tambah
                    </button>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Kategori Layanan Laundry</th>
                                <th>Berat Minimal</th>
                                <th>Harga</th>
                                <th width="15%"><i class="bi bi-gear"></i></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @includeIf('kategori.form')
@endsection
