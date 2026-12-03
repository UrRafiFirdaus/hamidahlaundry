@extends('layouts.master')

@section('title')
    Customer
@endsection

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Customer</li>
@endsection

@push('scripts')
    <script>
        window.customerDataUrl = "{{ route('customer.data') }}";
    </script>
    <script src="{{ asset('js/customer/index.js') }}"></script>
@endpush

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <button onclick="addForm('{{ route('customer.store') }}')" class="btn btn-success btn-sm">
                        <i class="bi bi-plus-circle"></i> Tambah
                    </button>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Kode Customer</th>
                                <th>Nama</th>
                                <th>Telepon</th>
                                <th>Alamat</th>
                                <th width="15%"><i class="bi bi-gear"></i></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @includeIf('customer.form')
@endsection
