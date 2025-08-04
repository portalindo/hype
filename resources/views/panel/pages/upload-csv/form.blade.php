@extends('panel.base')
@section('css')
    <style>
        .drop-container {
            position: relative;
            display: flex;
            gap: 10px;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 200px;
            padding: 20px;
            border-radius: 10px;
            border: 2px dashed #555;
            color: #444;
            cursor: auto;
            transition: background .2s ease-in-out, border .2s ease-in-out;
        }

        .drop-container:hover,
        .drop-container.drag-active {
            background: #eee;
            border-color: #111;
        }

        .drop-container:hover .drop-title,
        .drop-container.drag-active .drop-title {
            color: #222;
        }

        .drop-title {
            color: #444;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            transition: color .2s ease-in-out;
        }

        input[type=file] {
            width: 350px;
            max-width: 100%;
            color: #444;
            padding: 5px;
            background: #fff;
            border-radius: 10px;
            border: 1px solid #555;
        }

        input[type=file]::file-selector-button {
            margin-right: 20px;
            border: none;
            background: #084cdf;
            padding: 10px 20px;
            border-radius: 10px;
            color: #fff;
            cursor: pointer;
            transition: background .2s ease-in-out;
        }

        input[type=file]::file-selector-button:hover {
            background: #0d45a5;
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
<form method="post" action="{{ route('panel.uploadCSVPendapatanComposer.postData') }}" entype="multipart/form-data" id="form_upload_dokumen_pph23">
    {{ csrf_field() }}
    <div class="row">
        <div class="col-md-12">
            <section class="content">
                <div class="container-fluid">
                    <a href="{{ route('panel.pendapatan') }}?tahunbulan={{ $tahunbulan }}" class="btn btn-info btn-md mb-2">
                        <i class="nav-icon fas fa-money-check-alt"></i> Pendapatan perbulan
                    </a>
                    <div class="card card-primary">

                        <div class="alert alert-info">
                            <b><i class="fas fa-exclamation-triangle"></i> Silahkan Download Terlebih Dahulu Format CSV yang Telah Disediakan</b>
                            <a href="/upload/csv/REVENUE_REPORT_sampel.csv" class="btn btn-xs btn-danger float-right"><i class="fas fa-download"></i> Download</a>
                        </div>
                        <div class="card-header">
                            <div class="card-title">
                                <div class="input-group input-group-sm" style="width: 100%;">
                                    <select name="bulan" class="form-control">
                                        @foreach($select_bulan as $rowindex)
                                            <option value="{{ $rowindex['key'] }}" <?= $rowindex['key']==substr(request()->get('tahunbulan',date('Ym')),4,2)?'selected':'' ?>>{{ $rowindex['val'] }}</option>
                                        @endforeach
                                    </select>
                                    <input
                                        type="number"
                                        name="tahun"
                                        class="form-control"
                                        value="<?= date('Y') ?>"
                                        placeholder="Tahun">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-default" id="btn_search">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body" id="show_form_upload">
                            
                        </div>
                    </div>
                    <div id="show_btn_action"></div>
                </div>
            </section>
        </div>
        <div class="col-md-12 mt-4">
            <section class="content">
                <div class="container-fluid">
                    
                    <div class="card card-primary">
                        <div class="card-header">
                            <div class="card-title">
                                Riwayat Terakhir Upload <span class="label_periode"></span>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered" id="list_table">
                                <thead>
                                    <tr>
                                        <th class="text-center">
                                            No.
                                        </th>
                                        <th class="text-center">
                                            File CSV
                                        </th>
                                        <th class="text-center" style="width:50px;">
                                            Status
                                        </th>
                                        <th class="text-center">
                                            Deskripsi
                                        </th>
                                        <th class="text-center">
                                            Updated At
                                        </th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</form>
<!-- /.content -->
@endsection
@section('js')
    <script>

        $.each([`[name="bulan"]`,`[name="tahun"]`],function(key,val){
            $(val).on('change',function(){
                getListData();
            });
        });

        getListData();
        function getListData(){
            var show_btn_action = $('#show_btn_action');
            show_btn_action.html('');
            var list_table = $('#list_table > tbody');
            list_table.html(`
                <tr>
                <td class="text-center" colspan="5"><b><i class="fas fa-spin fa-spinner"></i> Loading...</b></td>
                </tr>
            `);
            $('#show_form_upload').html(`<b><i class="fas fa-spin fa-spinner"></i> Loading...</b>`);
            var tahunbulan = $('[name="tahun"]').val()+$('[name="bulan"]').val();
            $.ajax({
                'url' : `{{ route('panel.uploadCSVPendapatanComposer.riwayatTerakhirUpload') }}`,
                'type' : 'GET',
                'data' : {
                    'tahunbulan' : tahunbulan
                },
                'success' : function(result){
                    $('.label_periode').html(`Periode ${result.label_periode}`);
                    list_table.html('');
                    $.each(result.data,function(key,val){
                        var no = key+1;
                        var file_csv = ``;
                        var label_date = '';
                        if(no == 1){
                            var file_csv = `
                                <td class="text-center" rowspan="${result.data.length}" style="vertical-align:middle;cursor:pointer"
                                 onclick="window.open('${val['filename']}')"><i class="fas fa-download"></i> Download CSV</td>
                            `;
                            var label_date = `
                                <td class="text-center" rowspan="${result.data.length}" style="vertical-align:middle;">
                                    ${val['label_date']}
                                </td>
                            `;
                        }
                        list_table.append(`
                            <tr>
                                <td class="text-center">${no}</td>
                                ${file_csv}
                                <td class="text-center">
                                    <span class="${val['status']=='gagal'?'bg-danger':'bg-success'} pl-4 pr-4 pt-1 pb-1 rounded-lg">
                                        ${val['status']}
                                    </span>
                                </td>
                                <td class="text-left">
                                    ${val['description']}
                                </td>
                                ${label_date}
                            </tr>
                        `)
                    });

                    if(result.data.length == 0){
                        show_btn_action.html(`<button type="submit" class="btn btn-info btn-md mt-1"><i class="fas fa-upload"></i> Upload</button>`);
                        $('#show_form_upload').html(`
                            <label for="images" class="drop-container" id="dropcontainer">
                            <span class="drop-title">Drop files CSV here</span>
                            or
                            <input type="file" id="images" name="dokumen_csv" accept=".csv" required disabled>
                            </label>
                        `);
                        $('[name="dokumen_csv"]').removeAttr('disabled');
                        $('.drop-container').attr('style','cursor:pointer;');
                    }else{
                        if(result.error_log > 0){
                            show_btn_action.html(`
                                <button type="button" class="btn btn-info btn-md mt-1"
                                    onclick="hapusCSV($(this))">
                                    <i class="fas fa-eraser"></i> Terdapat ${result.error_log} Baris yang bermasalah, Silahkan Klik Tombol ini Lalu Upload Kembali ?
                                </button>
                            `);
                            $('#show_form_upload').html(`
                                <div class="">
                                    <b>CSV Anda Sudah Terupload, Terdapat ${result.error_log} Baris yang bermasalah</b>
                                </div>
                            `);
                        }else{
                            $('#show_form_upload').html(`
                                <div class="">
                                    <b>CSV Anda Sudah Terupload, Dengan Benar.</b>
                                </div>
                            `);
                        }
                        $('[name="dokumen_csv"]').attr('disabled','disabled');
                        $('.drop-container').attr('style','cursor:auto;');
                    }
                }
            });
        }
        $('#form_upload_dokumen_pph23').on('submit',function(e){
            e.preventDefault();
            
            if($('[name="dokumen_csv"]').val() !== undefined){
                var btn_submit = $(this).find('button[type="submit"]');
                btn_submit.attr('disabled','disabled');
                btn_submit.html(`<i class="fas fa-spin fa-spinner"></i>`);
                var send_form = new FormData(this);
                send_form.append('_method', $(this).attr('method'));
                send_form.append('tahunbulan', $('[name="tahun"]').val()+$('[name="bulan"]').val());
                $.ajax({
                    method:'POST',
                    processData: false,
                    contentType: false,
                    cache: false,
                    url: $(this).attr('action').replaceAll('-1',$(this).attr('data-id')),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: send_form,
                    success:function(result){
                        btn_submit.removeAttr('disabled');
                        btn_submit.html(`<i class="fas fa-save"></i> Simpan`);
                        alertToatstr(result.status,result.messages);
                        getListData();
                        if(result.status == 200){
                            // $('#form_upload_dokumen_pph23').trigger('reset');
                        }
                    },
                    error:function(err){
                        btn_submit.removeAttr('disabled');
                        btn_submit.html(`<i class="fas fa-save"></i> Simpan`);
                        alertToatstr(500,'Error Sistem');
                        getListData();
                    }
                });
                
            }
        });

        function hapusCSV(self){
            var konfirm = confirm('Apakah Anda Yakin ?');
            if(konfirm == true){
                var tahunbulan = $('[name="tahun"]').val()+$('[name="bulan"]').val();
                self.attr('disabled','disabled');
                $.ajax({
                    'url' : `{{ route('panel.uploadCSVPendapatanComposer.hapusPendapatanCSV') }}`,
                    'type' : 'POST',
                    'data' : {
                        '_method' : 'delete',
                        '_token' : `{{ csrf_token() }}`,
                        'tahunbulan' : tahunbulan
                    },
                    'success' : function(result){
                        alertToatstr(result.status,result.messages);
                        self.removeAttr('disabled');
                        getListData();
                    },
                    'error' : function(err){
                        alertToatstr(500,'Error Sistem');
                        self.removeAttr('disabled');
                    }
                })
            }
        }
        
    </script>
@endsection