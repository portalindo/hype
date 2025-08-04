@extends('panel.base')
@section('css')
    <style>
        #table_data thead tr  th{
            vertical-align:middle;
            padding:10px;
        }

        #table_data tbody tr td{
            vertical-align:top !important;
            padding:10px;
        }
    </style>
@endsection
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
<section class="content">
    <div class="container-fluid">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <b>List Table Composer</b>
                </h3>

                <div class="card-tools">
                    <div class="input-group input-group-sm" style="width: 100%;">
                        <input
                            type="text"
                            name="table_search"
                            class="form-control float-right"
                            placeholder="Search">

                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default" id="btn_search">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- /.card-header -->
                <div class="p-2 table-responsive">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-3">
                                    <select name="limit" class="form-control mt-2 mb-2" onchange="getData()">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="orderby" class="form-control mt-2 mb-2">
                                        <option value="terbaru">Urutan Terbaru</option>
                                        <option value="terlama">Urutan Terlama</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-right mb-2 mt-2 paginate"></div>
                        </div>
                    </div>
                    <table class="table table-bordered" id="table_data">
                        <thead>
                            <tr>
                                <th style="width: 10px">No.</th>
                                <th style="width:10%;">Composer ID</th>
                                <th>Nama Composer</th>
                                <th>Management Fee Percent</th>
                                <th>PPH23 Percent</th>
                                <th>NPPN Percent</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    <div class="text-right mb-2 paginate"></div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
</section>
<!-- /.content -->
@endsection
@section('js')
    <script>

        $('document').ready(function(){
            $('#summernote').summernote();
            $('#term_condition').summernote();
            mask('management_fee_percent',3);
            mask('pph23_percent',3);
            mask('npwp_percent',3);
            mask('nppn_percent',3);
        });

        $('.percent').on('input',function(){
            if(parseInt($(this).val()) > 100){
                $(this).val('100');
            }
        });

        $('#form_data').on('submit',function(e){
            e.preventDefault();
            var btn_submit = $(this).find('button[type="submit"]');
            btn_submit.attr('disabled','disabled');
            btn_submit.html(`<i class="fas fa-spin fa-spinner"></i>`);
            var send_form = new FormData(this);
            send_form.append('_method', $(this).attr('method'));
            $.ajax({
                method:'POST',
                processData: false,
                contentType: false,
                cache: false,
                url: $(this).attr('action'),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: send_form,
                success:function(result){
                    btn_submit.removeAttr('disabled');
                    btn_submit.html(`<i class="fas fa-save"></i> Simpan`);
                    if(result.save_icon){
                        $('#icon').attr('src',result.save_icon);
                    }
                    alertToatstr(result.status,result.messages);
                },
                error:function(err){
                    btn_submit.removeAttr('disabled');
                    btn_submit.html(`<i class="fas fa-save"></i> Simpan`);
                    alertToatstr(500,'Error Sistem');
                }
            });
        });


        $(`[name="table_search"]`).on('change',function(){
            getData();
        });
        $(`[name="users_search"]`).on('change',function(){
            getData();
        });

        $('[name="orderby"]').on('change',function(){
            getData();
        });


        getData();

        function getData(page=1){
            $('.paginate').html('');
            var table_data = $('#table_data > tbody');
            table_data.html(`
                <tr>
                <td style="width: 10px" class="text-center" colspan="18"><i class="fas fa-spin fa-spinner"></i> Loading</td>
                </tr>
            `);
            $.ajax({
                'url' : `{{ route('panel.settings_pendapatan.percentComposer.data') }}`,
                'type' : 'GET',
                'data' : {
                    'limit' : $(`select[name="limit"]`).val(),  'page' : page, 
                    'search' : $('[name="table_search"]').val(), 
                    'users_search' : $('[name="users_search"]').val(), 
                    'orderby' : $('[name="orderby"]').val()
                },
                'success' : function(result){
                    if(result.data.length == 0){
                        table_data.html(`
                        <tr>
                            <td style="width: 10px" class="text-center" colspan="18">Data Tidak Ditemukan</td>
                        </tr>
                        `);
                    }else{
                        table_data.html('');
                        $.each(result.data,function(key,val){
                            table_data.append(`
                                <tr>
                                    <td style="width: 10px" class="text-center">${key+1}.</td>
                                    <td>${val['work_id']?val['work_id']:'-'}</td>
                                    <td>${val['name']?val['name']:'-'}</td>

                                    <td style="white-space:nowrap;">
                                        <div class="input-group input-group-sm" style="width: 200px;">
                                            <input
                                                type="number"
                                                name="management_fee_percent_${val['id']}"
                                                data-name="management_fee_percent"
                                                class="form-control float-right" oninput="onchangePercent($(this))" 
                                                data-id="${val['id']}" value="${val['management_fee_percent']}" maxlength="30">
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-success" onclick="updatePercent($(this))" data-id="${val['id']}"
                                                    data-name="management_fee_percent" id="management_fee_percent_${val['id']}"
                                                    disabled>
                                                    <i class="fas fa-save"></i> Simpan
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        <div class="input-group input-group-sm" style="width: 200px;">
                                            <input
                                                type="number"
                                                name="pph23_percent_${val['id']}"
                                                data-name="pph23_percent"
                                                class="form-control float-right" oninput="onchangePercent($(this))" 
                                                data-id="${val['id']}" value="${val['pph23_percent']}" maxlength="30">
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-success" onclick="updatePercent($(this))" data-id="${val['id']}"
                                                    data-name="pph23_percent" id="pph23_percent_${val['id']}"
                                                    disabled>
                                                    <i class="fas fa-save"></i> Simpan
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        <div class="input-group input-group-sm" style="width: 200px;">
                                            <input
                                                type="number"
                                                name="nppn_percent_${val['id']}"
                                                data-name="nppn_percent"
                                                class="form-control float-right" oninput="onchangePercent($(this))" 
                                                data-id="${val['id']}"
                                                value="${val['nppn_percent']}" maxlength="30">
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-success" onclick="updatePercent($(this))" data-id="${val['id']}"
                                                    data-name="nppn_percent" id="nppn_percent_${val['id']}"
                                                    disabled>
                                                    <i class="fas fa-save"></i> Simpan
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    
                                </tr>
                            `);
                        });
                    }

                    var total_page = parseInt(result.total)/parseInt(result.per_page);
                    var total_page = Math.ceil(total_page);

                    $('.paginate').html(`
                        <button class="btn btn-info btn-sm" onclick="getData(${parseInt(result.current_page)-1})" ${result.last_page_url==null?'disabled':''}>
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        ${result.current_page}/${total_page} | Total Rows ${result.total}
                        <button class="btn btn-info btn-sm" onclick="getData(${parseInt(result.current_page)+1})" ${result.next_page_url==null?'disabled':''}>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    `);
                }, 'error' : function(err){
                    $('.paginate').html('');
                    table_data.html(`
                        <tr>
                            <td style="width: 10px" class="text-center" colspan="18">Terjadi Kesalahan Sistem...</td>
                        </tr>
                    `);
                }
            });
        }


        function onchangePercent(self){
            if(parseInt(self.val()) > 100){
                self.val('100');
            }
            $(`#${self.attr('data-name')}_${self.attr('data-id')}`).removeAttr('disabled');
        }


        function updatePercent(self){
            self.attr('disabled','disabled');
            self.html(`<i class="fas fa-spin fa-spinner"></i> Loading..`);
            var management_fee_percent = $(`[name="management_fee_percent_${self.attr('data-id')}"]`).val();
            var pph23_percent = $(`[name="pph23_percent_${self.attr('data-id')}"]`).val();
            var nppn_percent = $(`[name="nppn_percent_${self.attr('data-id')}"]`).val();
            $.ajax({
                'url' : `{{ route('panel.settings_pendapatan.percentComposer.update',-1) }}`.replace(-1,self.attr('data-id')),
                'type' : 'POST', 
                'data' : {
                    '_token' : `{{ csrf_token() }}`,
                    '_method' : 'put',
                    'management_fee_percent' : management_fee_percent,
                    'pph23_percent' : pph23_percent,
                    'nppn_percent' : nppn_percent
                },
                'success' : function(result){
                    self.removeAttr('disabled');
                    self.html(`<i class="fas fa-save"></i> Simpan`);
                    alertToatstr(result.status,result.messages);
                    if(result.status == 200){
                        // getData(self.attr('data-page'));
                    }
                    $(`#${self.attr('data-name')}_${self.attr('data-id')}`).attr('disabled','disabled');
                },
                'error':function(err){
                    self.removeAttr('disabled');
                    self.html(`<i class="fas fa-save"></i> Simpan`);
                    alertToatstr(500,'Error Sistem');
                }
            })
        }
    </script>
@endsection