@extends('layouts.master')

@section('title')
    Settings
@endsection

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Settings</li>
@endsection

@push('scripts')
    <script>
        window.settingShowUrl = '{{ route('setting.show') }}';
        window.baseUrl = "{{ url('/') }}";
    </script>
    <script src="{{ asset('js/setting/index.js') }}"></script>
@endpush

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <form action="{{ route('setting.update') }}" method="post" class="form-setting" data-toggle="validator"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="alert alert-info alert-notif">
                            <i class="bi bi-check-circle me-1"></i> Perubahan berhasil disimpan
                        </div>
                        <div class="row mb-3 form-group">
                            <label for="nama_perusahaan" class="col-lg-2 col-form-label">Nama Perusahaan</label>
                            <div class="col-lg-6">
                                <input type="text" name="nama_perusahaan" class="form-control" id="nama_perusahaan"
                                    required autofocus>
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>
                        <div class="row mb-3 form-group">
                            <label for="telepon" class="col-lg-2 col-form-label">Telepon</label>
                            <div class="col-lg-6">
                                <input type="text" name="telepon" class="form-control" id="telepon" required>
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>
                        <div class="row mb-3 form-group">
                            <label for="email" class="col-lg-2 col-form-label">Email Perusahaan</label>
                            <div class="col-lg-6">
                                <input type="email" name="email" class="form-control" id="email" required>
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>
                        <div class="row mb-3 form-group">
                            <label for="alamat" class="col-lg-2 col-form-label">Alamat</label>
                            <div class="col-lg-6">
                                <textarea name="alamat" class="form-control" id="alamat" rows="3" required></textarea>
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>
                        <div class="row mb-3 form-group">
                            <label for="path_logo" class="col-lg-2 col-form-label">Logo Perusahaan</label>
                            <div class="col-lg-4">
                                <input type="file" name="path_logo" class="form-control" id="path_logo"
                                    onchange="preview('.tampil-logo', this.files[0])">
                                <span class="help-block with-errors"></span>
                                <div class="tampil-logo mt-3"></div>
                            </div>
                        </div>
                        <div class="row mb-3 form-group">
                            <label for="tipe_nota" class="col-lg-2 col-form-label">Tipe Nota</label>
                            <div class="col-lg-3">
                                <select name="tipe_nota" class="form-select" id="tipe_nota" required>
                                    <option value="1">Nota Kecil</option>
                                    <option value="2">Nota Besar</option>
                                </select>
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button class="btn btn-sm btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
