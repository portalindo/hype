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
                        <select name="isverif" class="form-control">
                            <option value="" data-label="Semua Status Email">Semua Status Email</option>
                            <option value="1" data-label="Email Terverifikasi">Email Terverifikasi</option>
                            <option value="0" data-label="Email Belum Terverifikasi">Email Belum Terverifikasi</option>
                        </select>
                        <select name="isverifadmin" class="form-control">
                            <option value="" data-label="Semua Status Admin">Semua Status Admin</option>
                            <option value="1" data-label="Terverifikasi Oleh Admin">Terverifikasi Oleh Admin</option>
                            <option value="0" data-label="Belum Terverifikasi Oleh Admin">Belum Terverifikasi Oleh Admin</option>
                        </select>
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
                                    <td colspan="7" class="text-center" style="text-align:center;">
                                        <b>
                                            {{ $page_title }} <span id="label_periode"></span>
                                            <div id="label_isverif"></div>
                                            <div id="label_isverifadmin"></div>
                                        </b>
                                    </td>
                                </tr>
                            </table>
                        </center>
                        <table class="table table-bordered mt-2" id="table_data" border="1">
                            <thead>
                                <tr>
                                    <th style="width: 10px" rowspan="2">No.</th>
                                    <th class="text-center" rowspan="2">Composer ID</th>
                                    <th class="text-center" rowspan="2">Nama</th>
                                    <th class="text-center" rowspan="2">email</th>
                                    <th class="text-center" rowspan="2">Tanggal Register</th>
                                    <th class="text-center" colspan="2">Status</th>
                                </tr>
                                <tr>
                                    <th class="text-center">Email</th>
                                    <th class="text-center">Admin</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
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
            object_data['isverif'] = $(`[name="isverif"]`).val();
            object_data['isverifadmin'] = $(`[name="isverifadmin"]`).val();
            var table_data = $('#table_data > tbody');
            table_data.html(`
                <tr>
                    <td colspan="7" class="text-center">
                        <i class="fas fa-spin fa-spinner"></i> Loading...
                    </td>
                </tr>
            `);
            $('#label_status').html($(`[name="status"]`).find(':selected').attr('data-label'));
            $.ajax({
                'url' : `{{ route('panel.report.register.data') }}`,
                'type' : 'GET',
                'data' : object_data,
                'success' : function(result){
                    if(result.data.length > 0){

                        table_data.html('');
                        $.each(result.data,function(key,val){
                            if(val['isverif'] == '1'){
                                var isverif = `<span class="bg-success pl-2 pr-2 text-xs pt-1 pb-1 rounded-lg">Terverifikasi</span>`;
                            }else{
                                var isverif = `<span class="bg-warning pl-2 pr-2 text-xs pt-1 pb-1 rounded-lg">Belum Terverifikasi</span>`;
                            }
                            if(val['isverifadmin'] == '1'){
                                var isverifadmin = `<span class="bg-success pl-2 pr-2 text-xs pt-1 pb-1 rounded-lg">Terverifikasi</span>`;
                            }else{
                                var isverifadmin = `<span class="bg-warning pl-2 pr-2 text-xs pt-1 pb-1 rounded-lg">Belum Terverifikasi</span>`;
                            }
                            table_data.append(`
                                <tr>
                                    <td style="width: 10px" class="text-center">${key+1}.</td>
                                    <td class="text-left">${val['pragita_composer_id']}</td>
                                    <td class="text-left">${val['name']}</td>
                                    <td class="text-left">${val['email']}</td>
                                    <td class="text-center">${val['label_date']}</td>
                                    <td class="text-center text-nowrap">${isverif}</td>
                                    <td class="text-center text-nowrap">${isverifadmin}</td>
                                </tr>
                            `);
                        });
                    }else{
                        table_data.html(`
                            <tr>
                                <td colspan="7" class="text-center">
                                    -- Data Tidak Ditemukan --
                                </td>
                            </tr>
                        `);
                    }

                    $('#label_isverif').html($(`[name="isverif"]`).find(':selected').attr('data-label'));
                    $('#label_isverifadmin').html($(`[name="isverifadmin"]`).find(':selected').attr('data-label'));

                    $('#label_periode').html(`Periode ${result.label_periode}`);
                },
                'error' : function(err){
                    $('#label_isverif').html('');
                    $('#label_isverifadmin').html('');
                    $('#label_periode').html(``);
                    table_data.html(`
                        <tr>
                            <td colspan="7" class="text-center">
                                Terjadi Kesalahan Server..
                            </td>
                        </tr>
                    `);
                }
            });
        }

        $('#btn_excel').on('click',function(){
            // Ambil elemen tabel
            var table = document.getElementById("cetak_excel");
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