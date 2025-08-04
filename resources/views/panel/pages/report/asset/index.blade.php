@extends('panel.base')
@section('css')
    <style>
        .overflowheight{
            height: 500px; /* Sesuaikan dengan tinggi layar */
            overflow-y: scroll; /* Tampilkan scrollbar vertikal jika konten melebihi */
        }
        .img-circle-custom{
            height: 50px;
            width: 50px;
        }
        td{
            vertical-align:middle !important;
        }
        th{
            white-space:nowrap;
        }
        .cursor-pointer{
            cursor: pointer;
        }

        #table_data thead tr  th{
            vertical-align:middle !important;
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
                    <i class="fas fa-solid fa-table"></i> List {{ $page_title }}
                </h3>

                <div class="card-tools">
                    <div class="input-group input-group-sm" style="width: 100%;">
                        <select name="bulan_awal" class="form-control">
                            @foreach($select_bulan as $rowindex)
                            <option value="{{ $rowindex['key'] }}" <?= substr(request()->get('tahunbulan'),4,2)==$rowindex['key']?'selected':'' ?>>{{ $rowindex['val'] }}</option>
                            @endforeach
                        </select>
                        <select name="bulan_akhir" class="form-control">
                            @foreach($select_bulan as $rowindex)
                            <option value="{{ $rowindex['key'] }}" <?= $rowindex['key']=='12'?'selected':'' ?>>{{ $rowindex['val'] }}</option>
                            @endforeach
                        </select>
                        <input
                            type="number"
                            name="tahun"
                            class="form-control"
                            value="<?= substr(request()->get('tahunbulan',date('Ym')),0,4)?substr(request()->get('tahunbulan',date('Ym')),0,4):date('Y') ?>"
                            placeholder="Tahun">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-default" id="btn_excel">
                                <i class="fas fa-regular fa-file-excel"></i> Cetak Excel
                            </button>
                        </div>
                    </div>
                </div>
                
            </div>
            <!-- /.card-header -->
            <div class="p-2">
                <div class="table-responsive">
                    <div id="cetak_excel">
                        <center>
                            <table>
                                <tr>
                                    <td colspan="16" class="text-center" style="text-align:center;">
                                        <b>
                                            {{ $page_title }} <span id="label_periode"></span>
                                        </b>
                                    </td>
                                </tr>
                            </table>
                        </center>
                        <table class="table table-bordered mt-2" id="table_data" border="1">
                            <thead>
                                <tr>
                                    <th style="width: 10px">No.</th>
                                    <th class="text-center">Composer ID</th>
                                    <th class="text-center">Nama</th>
                                    <th class="text-center">email</th>
                                    <th class="text-center">Alias</th>
                                    <th class="text-center">Tanggal Input</th>
                                    <th class="text-center">Work ID</th>
                                    <th class="text-center">New / Rev</th>
                                    <th class="text-center">Original / Version</th>
                                    <th class="text-center">Title Asset</th>
                                    <th class="text-center only_export" style="display:none;">ISWC</th>
                                    <th class="text-center only_export" style="display:none;">IPI Number</th>
                                    <th class="text-center">Performer</th>
                                    <th class="text-center only_export" style="display:none;">ISRC</th>
                                    <th class="text-center">Link Youtube</th>
                                    <th class="text-center only_export" style="display:none;">Link Youtube Other</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div id="excel_preview" style="display:none;"></div>
                </div>
            </div>
            <!-- /.card-body -->
            <!-- /.card -->
        </div>
    </div>
</section>
<!-- /.content -->
@endsection
@section('js')
    <script>

        $.each([`[name="bulan_awal"]`,`[name="bulan_akhir"]`,`[name="tahun"]`,`[name="isverif"]`,`[name="isverifadmin"]`],function(key,val){
            $(val).on('change',function(){
                getData();
            });
        });

        getData();

        function getData(){
            var object_data = {};
            object_data['tahun'] = $(`[name="tahun"]`).val();
            object_data['bulan_awal'] = $(`[name="bulan_awal"]`).val();
            object_data['bulan_akhir'] = $(`[name="bulan_akhir"]`).val();
            var table_data = $('#table_data > tbody');
            table_data.html(`
                <tr>
                    <td colspan="16" class="text-center">
                        <i class="fas fa-spin fa-spinner"></i> Loading...
                    </td>
                </tr>
            `);
            $('#label_status').html($(`[name="status"]`).find(':selected').attr('data-label'));
            $.ajax({
                'url' : `{{ route('panel.report.asset.data') }}`,
                'type' : 'GET',
                'data' : object_data,
                'success' : function(result){
                    if(result.data.length > 0){

                        table_data.html('');
                        $.each(result.data,function(key_user,val_user){
                            var key_user = key_user+1;
                            $.each(val_user['asset'],function(key_asset,val_asset){
                                var key_asset = key_asset+1;
                                if(key_asset == 1){
                                    table_data.append(`
                                        <tr>
                                            <td style="width: 10px" class="text-center">${key_user}.</td>
                                            <td class="text-left text-nowrap">${val_user['pragita_composer_id']}</td>
                                            <td class="text-left text-nowrap">${val_user['name']}</td>
                                            <td class="text-left text-nowrap">${val_user['email']}</td>
                                            <td class="text-left text-nowrap">${val_user['alias']}</td>
                                            <td class="text-left text-nowrap">${val_asset['label_date']}</td>
                                            <td class="text-left text-nowrap">${val_asset['work_id']}</td>
                                            <td class="text-left text-nowrap">${val_asset['new_rev']}</td>
                                            <td class="text-left text-nowrap">${val_asset['ori_ver']}</td>
                                            <td class="text-left text-nowrap">${val_asset['title']}</td>
                                            <td class="text-left text-nowrap only_export" style="display:none;">${val_asset['iswc']}</td>
                                            <td class="text-left text-nowrap only_export" style="display:none;"></td>
                                            <td class="text-left text-nowrap">${val_asset['performer']}</td>
                                            <td class="text-left text-nowrap only_export" style="display:none;">${val_asset['isrc']}</td>
                                            <td class="text-left text-nowrap">${val_asset['link_youtube_official']!='-'?`<a href="${val_asset['link_youtube_official']}" target="_blank">${val_asset['link_youtube_official']}</a>`:val_asset['link_youtube_official']}</td>
                                            <td class="text-left text-nowrap only_export" style="display:none;">${val_asset['link_youtube_others']!='-'?`<a href="${val_asset['link_youtube_others']}" target="_blank">${val_asset['link_youtube_others']}</a>`:val_asset['link_youtube_others']}</td>
                                        </tr>
                                    `);

                                    for($i=1;$i<=3;$i++){
                                        table_data.append(`
                                            <tr class="only_export" style="display:none;">
                                                <td style="width: 10px" class="text-center"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left text-nowrap"></td>
                                                <td class="text-left text-nowrap"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left only_export" style="display:none;"></td>
                                                <td class="text-left only_export" style="display:none;"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left only_export" style="display:none;"></td>
                                                <td class="text-left text-nowrap"></td>
                                                <td class="text-left text-nowrap only_export" style="display:none;"></td>
                                            </tr>
                                        `);
                                    }
                                }else{

                                    
                                    table_data.append(`
                                        <tr>
                                            <td style="width: 10px" class="text-center"></td>
                                            <td class="text-left"></td>
                                            <td class="text-left"></td>
                                            <td class="text-left"></td>
                                            <td class="text-left"></td>
                                            <td class="text-left text-nowrap">${val_asset['label_date']}</td>
                                            <td class="text-left text-nowrap">${val_asset['work_id']}</td>
                                            <td class="text-left text-nowrap">${val_asset['new_rev']}</td>
                                            <td class="text-left text-nowrap">${val_asset['ori_ver']}</td>
                                            <td class="text-left text-nowrap">${val_asset['title']}</td>
                                            <td class="text-left text-nowrap only_export" style="display:none;">${val_asset['iswc']}</td>
                                            <td class="text-left text-nowrap only_export" style="display:none;"></td>
                                            <td class="text-left text-nowrap">${val_asset['performer']}</td>
                                            <td class="text-left text-nowrap only_export" style="display:none;">${val_asset['isrc']}</td>
                                            <td class="text-left text-nowrap">${val_asset['link_youtube_official']!='-'?`<a href="${val_asset['link_youtube_official']}" target="_blank">${val_asset['link_youtube_official']}</a>`:val_asset['link_youtube_official']}</td>
                                            <td class="text-left text-nowrap only_export" style="display:none;">${val_asset['link_youtube_others']!='-'?`<a href="${val_asset['link_youtube_others']}" target="_blank">${val_asset['link_youtube_others']}</a>`:val_asset['link_youtube_others']}</td>
                                        </tr>
                                    `);

                                    for($i=1;$i<=3;$i++){
                                        table_data.append(`
                                            <tr class="only_export" style="display:none;">
                                                <td style="width: 10px" class="text-center"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left text-nowrap"></td>
                                                <td class="text-left text-nowrap"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left only_export" style="display:none;"></td>
                                                <td class="text-left only_export" style="display:none;"></td>
                                                <td class="text-left"></td>
                                                <td class="text-left only_export" style="display:none;"></td>
                                                <td class="text-left text-nowrap"></td>
                                                <td class="text-left text-nowrap only_export" style="display:none;"></td>
                                            </tr>
                                        `);
                                    }
                                }
                            });
                        });
                    }else{
                        table_data.html(`
                            <tr>
                                <td colspan="16" class="text-center">
                                    -- Data Tidak Ditemukan --
                                </td>
                            </tr>
                        `);
                    }

                    $('#label_periode').html(`Periode ${result.label_periode}`);
                },
                'error' : function(err){
                    $('#label_periode').html(``);
                    table_data.html(`
                        <tr>
                            <td colspan="16" class="text-center">
                                Terjadi Kesalahan Server..
                            </td>
                        </tr>
                    `);
                }
            });
        }

        $('#btn_excel').on('click',function(){
            // Ambil elemen tabel
            $('#excel_preview').html($('#cetak_excel').html());
            $('#excel_preview').find('.only_export').show();
            var table = document.getElementById("excel_preview");
            var html = table.outerHTML;
            

            // Format untuk file Excel
            var blob = new Blob(["\ufeff" + html], {
            type: "application/vnd.ms-excel",
            });

            // Buat elemen tautan untuk mengunduh file
            var link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = "{{ $page_title }}.xls";

            // Klik otomatis tautan
            link.click();
        });

    </script>
@endsection