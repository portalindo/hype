@extends('panel.base')
@section('contents')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">{{ $page_title }}</h1>
            </div>
            <!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="/panel/dashboard">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">{{ $page_title }}</li>
                </ol>
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<!-- Main content -->
<form action="{{ route('panel.paramkontrak.update') }}" method="post" enctype="multipart/form-data" id="form_data">
    {{ csrf_field() }}
    <div class="row">
        <div class="col-md-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">
                                Logo
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <center>
                                    <img src="{{ $dataparamkontrak->image }}" class="img-circle elevation-2 img-circle-custom mt-2" accept="image/*" id="image">
                                </center>
                                <input name="image"
                                    type="file"
                                    class="form-control"
                                    placeholder="Input Logo" maxlength="255">
                                <span>
                                    <b>Type File Image Ukuran 500Kb</b>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-md-9">
            <section class="content">
                <div class="container-fluid">
                    <div class="card card-info">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <h3 class="card-title">
                                        Form Data
                                    </h3>
                                </div>
                                <div class="col-md-12"></div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                @if($dataparamkontrak->template_word)
                                <a href="{{ $dataparamkontrak->template_word }}" target="_blank" class="btn btn-primary btn-sm">
                                    <i class="fas fa-download"></i>
                                    Download Template Word
                                </a>
                                @else
                                <label for="exampleInputEmail1">Template Word</label>
                                @endif
                                <input
                                    name="template_word"
                                    type="file"
                                    class="form-control mt-2"
                                    placeholder="Input Template Word" accept=".docx" />
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Pemilik</label>
                                <input
                                    name="pemilik"
                                    type="text"
                                    class="form-control"
                                    placeholder="Input Pemilik" value="{{ $dataparamkontrak->pemilik }}" required>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Perusahaan</label>
                                <input
                                    name="perusahaan"
                                    type="text"
                                    class="form-control"
                                    placeholder="Input Perusahaan" value="{{ $dataparamkontrak->perusahaan }}" required>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Label</label>
                                <input
                                    name="label"
                                    type="text"
                                    class="form-control"
                                    placeholder="Input Label" value="{{ $dataparamkontrak->label }}" required>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Nomor HP</label>
                                <input
                                    name="no_hp"
                                    type="text"
                                    class="form-control"
                                    placeholder="Input Nomor HP" value="{{ $dataparamkontrak->no_hp }}" required>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Alamat</label>
                                <input
                                    name="alamat"
                                    type="text"
                                    class="form-control"
                                    placeholder="Input Alamat" value="{{ $dataparamkontrak->alamat }}" required>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Kode Pos</label>
                                <input
                                    name="kode_pos"
                                    type="text"
                                    class="form-control"
                                    placeholder="Input Kode Pos" value="{{ $dataparamkontrak->kode_pos }}" required>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Email</label>
                                <input
                                    name="email"
                                    type="text"
                                    class="form-control"
                                    placeholder="Input Email" value="{{ $dataparamkontrak->email }}" required>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-success btn-md"><i class="fas fa-save"></i> Simpan</button>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
    </div>
</form>
<!-- /.content -->
@endsection
@section('js')
<script>
    $('document').ready(function() {
        $('#summernote').summernote();
        $('#term_condition').summernote();
    });

    $('#form_data').on('submit', function(e) {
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
                if (result.save_image) {
                    $('#image').attr('src', result.save_image);
                }
                alertToatstr(result.status, result.messages);
                if (result.status == 200) {
                    setTimeout(() => {
                        location = '';
                    }, 1000);
                }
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