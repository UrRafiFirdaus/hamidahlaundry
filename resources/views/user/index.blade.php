@extends('layouts.master')

@section('title')
    Daftar User
@endsection

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Daftar User</li>
@endsection

@push('scripts')
    <script>
        window.userDataUrl = '{{ route('user.data') }}';
    </script>
    <script src="{{ asset('js/user/index.js') }}"></script>
@endpush

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <button onclick="addForm('{{ route('user.store') }}')" class="btn btn-success btn-sm">
                        <i class="bi bi-plus-circle"></i> Tambah
                    </button>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Level</th>
                                <th width="15%"><i class="bi bi-gear"></i></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @includeIf('user.form')
@endsection
