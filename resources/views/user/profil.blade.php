@extends('layouts.master')

@section('title')
    Edit Profil
@endsection

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Edit Profil</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <form action="{{ route('user.update_profil') }}" method="post" class="form-profil" data-toggle="validator"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="alert alert-info alert-notif">
                            <i class="bi bi-check-circle me-1"></i> Perubahan berhasil disimpan
                        </div>
                        <div class="row mb-3 form-group">
                            <label for="name" class="col-lg-2 col-form-label">Nama</label>
                            <div class="col-lg-6">
                                <input type="text" name="name" class="form-control" id="name" required autofocus
                                    value="{{ $profil->name }}">
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>
                        <div class="row mb-3 form-group">
                            <label for="foto" class="col-lg-2 col-form-label">Profil</label>
                            <div class="col-lg-4">
                                <input type="file" name="foto" class="form-control" id="foto"
                                    onchange="preview('.tampil-foto', this.files[0])">
                                <span class="help-block with-errors"></span>
                                <div class="tampil-foto mt-3">
                                    <img src="{{ url($profil->foto ?? '/') }}" width="200" class="img-thumbnail">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3 form-group">
                            <label for="old_password" class="col-lg-2 col-form-label">Password Lama</label>
                            <div class="col-lg-6">
                                <input type="password" name="old_password" id="old_password" class="form-control"
                                    minlength="6">
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>
                        <div class="row mb-3 form-group">
                            <label for="password" class="col-lg-2 col-form-label">Password</label>
                            <div class="col-lg-6">
                                <input type="password" name="password" id="password" class="form-control" minlength="6">
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>
                        <div class="row mb-3 form-group">
                            <label for="password_confirmation" class="col-lg-2 col-form-label">Konfirmasi Password</label>
                            <div class="col-lg-6">
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control" data-match="#password">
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

@push('scripts')
    <script>
        $(function() {
            $('#old_password').on('keyup', function() {
                if ($(this).val() != "") $('#password, #password_confirmation').attr('required', true);
                else $('#password, #password_confirmation').attr('required', false);
            });

            $('.form-profil').validator().on('submit', function(e) {
                if (!e.preventDefault()) {
                    $.ajax({
                            url: $('.form-profil').attr('action'),
                            type: $('.form-profil').attr('method'),
                            data: new FormData($('.form-profil')[0]),
                            async: false,
                            processData: false,
                            contentType: false
                        })
                        .done(response => {
                            $('[name=name]').val(response.name);
                            $('.tampil-foto').html(
                                `<img src="{{ url('/') }}${response.foto}" width="200" class="img-thumbnail">`
                            );
                            $('.img-profil').attr('src', `{{ url('/') }}/${response.foto}`);

                            $('.alert-notif').fadeIn();
                            setTimeout(() => {
                                $('.alert-notif').fadeOut();
                            }, 3000);
                        })
                        .fail(errors => {
                            if (errors.status == 422) {
                                alert(errors.responseJSON);
                            } else {
                                alert('Tidak dapat menyimpan data');
                            }
                            return;
                        });
                }
            });
        });
    </script>
@endpush
