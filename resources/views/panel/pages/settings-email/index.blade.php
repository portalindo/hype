@extends('panel.base')
@section('css')
<style>
    .bg-info-1 {}

    .bg-info-2 {}
</style>
@endsection
@section('contents')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">{{ $page_title }} <span id="label_periode"></span></h1>
            </div>
            <!-- /.col -->
            <div class="col-sm-6">
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<!-- /.content-header -->
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('panel.settingsemail.prosesRegister') }}" method="post" id="form_register">
                {{ csrf_field() }}
                <section class="content">
                    <div class="container-fluid">
                        <div class="card card-primary">
                            <div class="card-header">

                                <div class="row">
                                    <div class="col-md-6">
                                        <h3 class="card-title">
                                            <i class="fas fa-solid fa-table"></i> Settings Email Register
                                        </h3>
                                    </div>
                                    <div class="col-md-6 text-right">

                                    </div>
                                </div>

                                <div class="card-tools"></div>
                            </div>
                            <!-- /.card-header -->
                            <div class="p-2">
                                <?= $view_register ?>
                                <center>
                                    <button type="submit" class="btn btn-sm btn-success" style="margin-top: -105px;"><i class="fas fa-save"></i> Simpan</button>
                                </center>
                            </div>
                        </div>
                    </div>
                </section>
            </form>
        </div>
        <div class="col-md-12">
            <form action="{{ route('panel.settingsemail.prosesPermintaanWD') }}" method="post" id="form_permintaan_wd">
                {{ csrf_field() }}
                <section class="content">
                    <div class="container-fluid">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-solid fa-table"></i> Settings Permintaan Withdraw
                                </h3>
                                <div class="card-tools"></div>
                            </div>
                            <!-- /.card-header -->
                            <div class="p-2">
                                <?= $view_permintaan_wd ?>
                                <center>
                                    <button type="submit" class="btn btn-sm btn-success" style="margin-top: -105px;"><i class="fas fa-save"></i> Simpan</button>
                                </center>
                            </div>
                        </div>
                    </div>
                </section>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    $('document').ready(function() {
        $('#text_register_2').summernote();
        $('#text_register_3').summernote();
        $('#text_register_4').summernote();


        $('#text_permintaan_wd_2').summernote();
        $('#text_permintaan_wd_3').summernote();
        $('#text_permintaan_wd_4').summernote();
    });



    $('#form_register').on('submit', function(e) {
        e.preventDefault();
        var btn_submit = $(this).find('button[type="submit"]');
        btn_submit.attr('disabled', 'disabled');
        btn_submit.html(`<i class="fas fa-spin fa-spinner"></i>`);
        var send_form = new FormData(this);
        send_form.append('_method', $(this).attr('method'));
        $.ajax({
            method: 'POST',
            processData: false,
            contentType: false,
            cache: false,
            url: $(this).attr('action'),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: send_form,
            success: function(result) {
                btn_submit.removeAttr('disabled');
                btn_submit.html(`<i class="fas fa-save"></i> Simpan`);
                if (result.save_icon) {
                    $('.icon_register').attr('src', result.save_icon);
                }
                alertToatstr(result.status, result.messages);
            },
            error: function(err) {
                btn_submit.removeAttr('disabled');
                btn_submit.html(`<i class="fas fa-save"></i> Simpan`);
                alertToatstr(500, 'Error Sistem');
            }
        });
    });


    $('#form_permintaan_wd').on('submit', function(e) {
        e.preventDefault();
        var btn_submit = $(this).find('button[type="submit"]');
        btn_submit.attr('disabled', 'disabled');
        btn_submit.html(`<i class="fas fa-spin fa-spinner"></i>`);
        var send_form = new FormData(this);
        send_form.append('_method', $(this).attr('method'));
        $.ajax({
            method: 'POST',
            processData: false,
            contentType: false,
            cache: false,
            url: $(this).attr('action'),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: send_form,
            success: function(result) {
                btn_submit.removeAttr('disabled');
                btn_submit.html(`<i class="fas fa-save"></i> Simpan`);
                if (result.save_icon) {
                    $('.icon_permintaan_wd').attr('src', result.save_icon);
                }
                alertToatstr(result.status, result.messages);
            },
            error: function(err) {
                btn_submit.removeAttr('disabled');
                btn_submit.html(`<i class="fas fa-save"></i> Simpan`);
                alertToatstr(500, 'Error Sistem');
            }
        });
    });
</script>
@endsection