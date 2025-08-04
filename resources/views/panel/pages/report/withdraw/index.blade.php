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
                        <select name="status" class="form-control">
                            <option value="" data-label="Semua Status">Semua Status</option>
                            <option value="permintaan_wd" data-label="Permintaan Withdraw">Permintaan Withdraw</option>
                            <option value="konfirmasi_wd" data-label="Withdraw Terkonfirmasi">Withdraw Terkonfirmasi</option>
                            <option value="tolak_wd" data-label="Withdraw Ditolak">Withdraw Ditolak</option>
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
                                            <div id="label_status"></div>
                                        </b>
                                    </td>
                                </tr>
                            </table>
                        </center>
                        <table class="table table-bordered mt-2" id="table_data" border="1">
                            <thead>
                                <tr>
                                    <th style="width: 10px">No.</th>
                                    <th class="text-center">Tanggal / Bulan</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Composer ID</th>
                                    <th class="text-center">Nama</th>
                                    <th class="text-center">Email</th>
                                    <th class="text-center">No Rekening</th>
                                    <th class="text-center">Nilai WD</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot></tfoot>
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

        $.each([`[name="bulan_awal"]`,`[name="bulan_akhir"]`,`[name="tahun"]`,`[name="status"]`],function(key,val){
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
            object_data['status'] = $(`[name="status"]`).val();
            var table_data = $('#table_data > tbody');
            table_data.html(`
                <tr>
                    <td colspan="8" class="text-center">
                        <i class="fas fa-spin fa-spinner"></i> Loading...
                    </td>
                </tr>
            `);
            $('#label_status').html($(`[name="status"]`).find(':selected').attr('data-label'));
            $.ajax({
                'url' : `{{ route('panel.report.withdraw.data') }}`,
                'type' : 'GET',
                'data' : object_data,
                'success' : function(result){
                    table_data.html('');
                    var total_net_royalti = 0;
                    $.each(result.data,function(key,val){
                        total_net_royalti += Math.ceil(val['total_net_royalti']);
                        if(val['status'] == 'upload_csv'){
                            var status = `<span class="bg-primary pl-2 pr-2 text-xs pt-1 pb-1 rounded-lg">Terproses</span>`;
                        }else if(val['status'] == 'permintaan_wd'){
                            var status = `<span class="bg-warning pl-2 pr-2 text-xs pt-1 pb-1 rounded-lg">Menunggu Konfirmasi</span>`;
                        }else if(val['status'] == 'tolak_wd'){
                            var status = `<span class="bg-danger pl-2 pr-2 text-xs pt-1 pb-1 rounded-lg">Withdraw Ditolak</span>`;
                        }else{
                            var status = `<span class="bg-success pl-2 pr-2 text-xs pt-1 pb-1 rounded-lg">Telah Terkonfirmasi</span>`;
                        }
                        table_data.append(`
                            <tr>
                                <td style="width: 10px" class="text-center">${key+1}.</td>
                                <td class="text-center">${val['label_periode_at']}</td>
                                <td class="text-center text-nowrap">${status}</td>
                                <td class="text-left">${val['user']['pragita_composer_id']}</td>
                                <td class="text-left">${val['user']['name']}</td>
                                <td class="text-left">${val['user']['email']}</td>
                                <td class="text-left">${val['user']['namabank']} ${val['user']['norek']} A/N ${val['user']['nama_rek']}</td>
                                <td class="text-right">${formatRupiah(val['total_net_royalti'])}</td>
                            </tr>
                        `);
                    });
                    $('#table_data > tfoot').html(`
                        <tr>
                            <th class="text-right" colspan="7">
                                Total
                            </th>
                            <th class="text-right">
                                ${formatRupiah(total_net_royalti)}
                            </th>
                        </tr>
                    `);


                    $('#label_periode').html(`Periode ${result.label_periode}`);
                },
                'error' : function(err){
                    $('#label_status').html('');
                    $('#label_periode').html(``);
                    table_data.html(`
                        <tr>
                            <td colspan="8" class="text-center">
                                Terjadi Kesalahan Server..
                            </td>
                        </tr>
                    `);
                    $('#table_data > tfoot').html('');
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