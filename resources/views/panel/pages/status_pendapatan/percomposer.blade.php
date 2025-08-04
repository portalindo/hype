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
                    List Status Pendapatan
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
                            <option value="{{ $rowindex['key'] }}" <?= substr(request()->get('tahunbulan'),4,2)==$rowindex['key']?'selected':'' ?>>{{ $rowindex['val'] }}</option>
                            @endforeach
                        </select>
                        <input
                            type="number"
                            name="tahun"
                            class="form-control"
                            value="<?= substr(request()->get('tahunbulan',date('Ym')),0,4)?substr(request()->get('tahunbulan',date('Ym')),0,4):date('Y') ?>"
                            placeholder="Tahun">
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="upload_csv">Terproses</option>
                            <option value="permintaan_wd">Permintaan Withdraw</option>
                            <option value="konfirmasi_wd">Withdraw Terkonfirmasi</option>
                        </select>
                        <input
                            type="text"
                            name="komposisi"
                            class="form-control"
                            value=""
                            placeholder="Cari Komposisi">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-default" id="btn_search">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
            </div>
            <!-- /.card-header -->
            <div class="p-2">

                <div class="row">
                    @if(session()->get('login_panel')['is_admin'] == 1)
                        @if(session()->get('login_panel')['level'] == 'superadmin')
                            <div class="col-md-2">
                                <div class="alert-custom">
                                    <b>Total Gross Royalti</b>
                                    <br> <span id="total_gross_royalti"></span>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="alert-custom">
                                    <b>Management Fee</b>
                                    <br> <span id="management_fee"></span>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="alert-custom">
                                    <b>Gross Royalti</b>
                                    <br> <span id="gross_royalti"></span>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="alert-custom">
                                    <b>PPH23</b>
                                    <br> <span id="pph23"></span>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="alert-custom">
                                    <b>NPPN</b>
                                    <br> <span id="nppn"></span>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="alert-custom">
                                    <b>Total NET Royalti</b>
                                    <br> <span id="total_net_royalti"></span>
                                </div>
                            </div>
                        @else
                            <div class="col-md-3">
                                <div class="alert-custom">
                                    <b>Gross Royalti</b>
                                    <br> <span id="gross_royalti"></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="alert-custom">
                                    <b>PPH23</b>
                                    <br> <span id="pph23"></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="alert-custom">
                                    <b>NPPN</b>
                                    <br> <span id="nppn"></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="alert-custom">
                                    <b>Total NET Royalti</b>
                                    <br> <span id="total_net_royalti"></span>
                                </div>
                            </div>
                        @endif
                    @else
                    <div class="col-md-3">
                        <div class="alert-custom">
                            <b>Gross Royalti</b>
                            <br> <span id="gross_royalti"></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="alert-custom">
                            <b>PPH23</b>
                            <br> <span id="pph23"></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="alert-custom">
                            <b>NPPN</b>
                            <br> <span id="nppn"></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="alert-custom">
                            <b>Total NET Royalti</b>
                            <br> <span id="total_net_royalti"></span>
                        </div>
                    </div>
                    @endif
                    <div class="col-md-12"></div>
                    <div class="col-md-6 mt-2">
                        <div class="row">
                            <div class="col-md-3">
                                <select name="limit" class="form-control mt-2 mb-2" onchange="getData()">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <select name="orderby" class="form-control mt-2 mb-2">
                                    <option value="terbaru">Total Net Royalti Terbesar</option>
                                    <option value="terlama">Total Net Royalti Terendah</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-right mb-2 mt-2 paginate"></div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered" id="table_data">
                        <thead>
                            <tr>
                                <th style="width: 10px">No.</th>
                                <th class="text-left">Composer ID</th>
                                <th class="text-left">Nama Composer</th>
                                <th class="text-left">Periode</th>
                                <th class="text-center">Status</th>
                                @if(session()->get('login_panel')['is_admin'] == 1)
                                    @if(session()->get('login_panel')['level'] == 'superadmin')
                                        <th class="text-right">Total Gross Royalti</th>
                                        <th class="text-center">Management Fee Percent</th>
                                        <th class="text-center">Management Fee</th>
                                    @endif
                                @endif
                                <th class="text-right">Gross Royalti</th>
                                <th class="text-right">PPH23</th>
                                <th class="text-right">NPPN</th>
                                <th class="text-right">Total NET Royalti</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="text-right mb-2 paginate"></div>
            </div>
            <!-- /.card-body -->
            <!-- /.card -->
        </div>
    </div>
</section>
<form action="{{ route('panel.statuspendapatan.konfirmasiWD',-1) }}" method="put" enctype="multipart/form-data" id="form_data">
    {{ csrf_field() }}
    <!-- Modal -->
    <div class="modal fade" id="modal_status" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel"><i class="fas fa-check-circle"></i> Status Pendapatan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <label for="">
                            <b>Composer ID</b>
                        </label>
                        <input type="text" name="work_id" readonly class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="">
                            <b>Nama Composer</b>
                        </label>
                        <input type="text" name="name" readonly class="form-control">
                    </div>
                    <div class="col-md-12 mt-2">
                        <label for="">
                            <b>Total NET Royalti</b>
                        </label>
                        <input type="text" name="total_net_royalti" readonly class="form-control">
                    </div>
                    <div class="col-md-12 mt-2">
                        <label for="">
                            <b>Status</b>
                        </label>
                        <select name="status" class="form-control">
                            <?php if(session()->get('login_panel')['is_admin'] == 1){ ?>
                                <option value="konfirmasi_wd">Konfirmasi WD</option>
                                <option value="upload_csv">Tolak Permintaan WD</option>
                            <?php }else{ ?>
                                <option value="konfirmasi_wd">Permintaan WD</option>
                            <?php } ?>
                        </select>
                    </div>
                    <?php if(session()->get('login_panel')['is_admin'] == 1){ ?>
                    <div class="col-md-12 mt-2">
                        <label for="">
                            <b>Upload Bukti Transfer</b>
                        </label>
                        <input type="file" name="bukti_wd" class="form-control" placeholder="Upload Bukti Transfer" accept="image/*,.pdf">
                    </div>
                    <div class="col-md-12 mt-2">
                        <label for="">
                            <b>Upload Pajak</b>
                        </label>
                        <input type="file" name="dokumen_pph23" class="form-control" placeholder="Upload Pajak" accept="image/*,.pdf">
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger mr-auto" data-dismiss="modal"><i class="ion-close-circled"></i> Close</button>
                <button type="submit" class="btn btn-success"><i class="ion-android-send"></i> Kirim</button>
            </div>
            </div>
        </div>
    </div>
</form>
<!-- /.content -->
@endsection
@section('js')
    <script>

        var is_admin = `{{ session()->get('login_panel')['is_admin'] }}`;
        var sess_level = `{{ session()->get('login_panel')['level'] }}`;

        $('.remove_spasi').on('input', function(){
            var remove_spasi = $(this).val().replace(/[^A-Z0-9-/]/ig, "");
            $(this).val(remove_spasi);
        });

        $('.select2').select2({
            'width' : '100%'
        });

        $('.select2bs4').select2({
            theme: 'bootstrap4'
        });

        $('#btn_modal').on('click',function(){
            $('#exampleModalLabel').html(`<i class="fas fa-plus"></i> Add Data`);
            $('#form_modal').modal('show');
            $('#form_data').trigger('reset');
            $('#form_data').attr('method','POST');
            $('#form_data').attr('action',`{{ route('panel.document-contract.postData') }}`);
            $('[name="document"]').attr('required','required');
            $('[name="users_id"]').trigger('change');
        });

        function updateStatus(self){
            $('#modal_status').modal(`show`);
            $(`[name="work_id"]`).val(self.attr('data-work_id'));
            $(`[name="name"]`).val(self.attr('data-name'));
            $(`[name="total_net_royalti"]`).val(self.attr('data-total_net_royalti'));
            $('#form_data').attr('action',$('#form_data').attr('action').replace(-1,self.attr('data-id')));
            $('#form_data').attr('data-page',self.attr('data-page'));
        }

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
                    btn_submit.html(`<i class="ion-android-send"></i> Kirim`);
                    if(result.status == '200'){
                        $('#modal_status').modal('hide');
                        getData($('#form_data').attr('data-page'));
                    }
                    alertToatstr(result.status,result.messages);
                },
                error:function(err){
                    btn_submit.removeAttr('disabled');
                    btn_submit.html(`<i class="ion-android-send"></i> Kirim`);
                    alertToatstr(500,'Error Sistem');
                }
            });
        });

        $('document').ready(function(){
            $('#summernote').summernote();
        });

        $.each(['[name="orderby"]',`[name="bulan_awal"]`,`[name="bulan_akhir"]`,`[name="tahun"]`,`[name="komposisi"]`,`[name="status"]`],function(key,val){
            $(val).on('change',function(){
                getData();
            });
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
                'url' : `{{ route('panel.statuspendapatan.data') }}`,
                'type' : 'GET',
                'data' : {
                    'limit' : $(`select[name="limit"]`).val(),  'page' : page, 
                    'bulan_awal' : $('[name="bulan_awal"]').val(), 
                    'bulan_akhir' : $('[name="bulan_akhir"]').val(), 
                    'tahun' : $('[name="tahun"]').val(), 
                    'status' : $(`select[name="status"]`).val(),
                    'orderby' : $('[name="orderby"]').val(), 
                    'komposisi' : $('[name="komposisi"]').val()
                },
                'success' : function(result){
                    $('#label_periode').html(result.label_periode);
                    var rekap = result.rekap;
                    if(result.table.data.length == 0){
                        table_data.html(`
                            <tr>
                                <td style="width: 10px" class="text-center" colspan="18">Data Tidak Ditemukan</td>
                            </tr>
                        `);
                        $('#total_gross_royalti').html(0);
                        $('#management_fee').html(0);
                        $('#gross_royalti').html(0);
                        $('#pph23').html(0);
                        $('#npwp').html(0);
                        $('#nppn').html(0);
                        $('#total_net_royalti').html(0);
                    }else{
                        table_data.html('');
                        $('#total_gross_royalti').html(formatRupiah(rekap.total_gross_royalti));
                        $('#management_fee').html(formatRupiah(rekap.management_fee));
                        $('#gross_royalti').html(formatRupiah(rekap.gross_royalti));
                        $('#pph23').html(formatRupiah(rekap.pph23));
                        $('#npwp').html(formatRupiah(rekap.npwp));
                        $('#nppn').html(formatRupiah(rekap.nppn));
                        $('#total_net_royalti').html(formatRupiah(rekap.total_net_royalti));
                        $.each(result.table.data,function(key,val){
                            if(is_admin == 1){
                                if(val['status'] == null){
                                    var label_status = `-`;
                                }else{
                                    if(val['status'] != 'upload_csv'){
                                        var label_status = `<span class="color-blue rounded  cursor-pointer text-xs"
                                            onclick="updateStatus($(this))"
                                            data-page="${page}"
                                            data-id="${val['id']}"
                                            data-work_id="${val['work_id']}"
                                            data-name="${val['name']}"
                                            data-total_net_royalti="${val['total_net_royalti']?formatRupiah(val['total_net_royalti']):0}"><i class="fas fa-edit"></i> ${val['status_label']}</span>`;
                                    }else{
                                        var label_status = `<span class="color-blue rounded  text-xs">${val['status_label']}</span>`;
                                    }
                                }
                            }else{
                                if(val['status'] == null){
                                    var label_status = `-`;
                                }else{
                                    if(val['status'] == 'upload_csv'){
                                        var label_status = `<span class="color-blue rounded  text-xs cursor-pointer"
                                            updateStatus($(this))
                                            data-page="${page}"
                                            data-id="${val['id']}"
                                            data-work_id="${val['work_id']}"
                                            data-name="${val['name']}"
                                            data-total_net_royalti="${val['total_net_royalti']?formatRupiah(val['total_net_royalti']):0}"><i class="fas fa-edit"></i> ${val['status_label']}</span>`;
                                    }else{
                                        var label_status = `<span class="color-blue rounded  text-xs">${val['status_label']}</span>`;
                                    }
                                }
                            }

                            if(val['dokumen_pph23']){
                                var btn_dokumen_pph23 = `<a href="${val['dokumen_pph23']}" target="_blank" class="btn btn-info btn-xs"><i class="fas fa-file-download"></i></a>`;
                            }else{
                                var btn_dokumen_pph23 = "-";
                            }

                            if(val['bukti_wd']){
                                var btn_bukti_wd = `<a href="${val['bukti_wd']}" target="_blank" class="btn btn-info btn-xs"><i class="fas fa-file-download"></i></a>`;
                            }else{
                                var btn_bukti_wd = "-";
                            }

                            if(val['status'] == 'upload_csv'){
                                var status = `<span class="bg-primary pl-2 pr-2 text-xs pt-1 pb-1 rounded-lg">Terproses</span>`;
                            }else if(val['status'] == 'permintaan_wd'){
                                var status = `<span class="bg-warning pl-2 pr-2 text-xs pt-1 pb-1 rounded-lg">Menunggu Konfirmasi</span>`;
                            }else if(val['status'] == 'konfirmasi_wd'){
                                var status = `<span class="bg-success pl-2 pr-2 text-xs pt-1 pb-1 rounded-lg">Telah Terkonfirmasi</span>`;
                            }else if(val['status'] == 'tolak_wd'){
                                var status = `<span class="bg-danger pl-2 pr-2 text-xs pt-1 pb-1 rounded-lg">Withdraw Ditolak</span>`;
                            }else{
                                var status = `<span class="bg-success pl-2 pr-2 text-xs pt-1 pb-1 rounded-lg">Withdraw Success</span>`;
                            }

                            var show_column = ``;
                            if(is_admin == 1){
                                if(sess_level == 'superadmin'){
                                    var show_column = `
                                        <td class="text-right">${val['total_gross_royalti']?formatRupiah(val['total_gross_royalti']):'-'}</td>
                                        <td class="text-center">
                                            <span ${is_admin==1?`style="display:none;"`:val['management_fee_percent']!=null?`style="display:none;"`:``}>${val['management_fee_percent']?val['management_fee_percent']:0}%</span>
                                            <div class="input-group input-group-sm" style="width: 200px;${is_admin!=1?`display:none;"`:val['management_fee_percent']==null?`display:none;"`:``}">
                                                <input
                                                    type="number"
                                                    name="management_fee_percent_${val['id']}"
                                                    data-name="management_fee_percent"
                                                    class="form-control float-right" oninput="onchangePercent($(this))" 
                                                    data-id="${val['id']}" value="${val['management_fee_percent']}" maxlength="30">
                                                <div class="input-group-append">
                                                    <button type="submit" class="btn btn-success" onclick="updatePercent($(this))" data-id="${val['id']}"
                                                        data-page="${page}"
                                                        data-name="management_fee_percent" id="management_fee_percent_${val['id']}"
                                                        disabled>
                                                        <i class="fas fa-save"></i> Simpan
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-right" >${val['management_fee']?formatRupiah(val['management_fee']):'-'}</td>
                                    `;
                                }
                            }
                            

                            table_data.append(`
                                <tr>
                                    <td style="width: 10px" class="text-center">${key+1}.</td>
                                    <td class="text-center">
                                        ${val['work_id']}
                                    </td>
                                    <td class="text-center">
                                        ${val['name']}
                                    </td>
                                    <td class="text-center">
                                        ${val['periode']}
                                    </td>
                                    <td class="text-center text-nowrap">
                                        ${status}
                                    </td>
                                    ${show_column}
                                    
                                    <td class="text-right">${val['gross_royalti']?formatRupiah(val['gross_royalti']):'-'}</td>
                                    
                                    <td class="text-right">
                                        ${val['pph23']?formatRupiah(val['pph23']):'-'} 
                                        <span style="font-size:12px;">${val['pph23_percent']!='0'?`(${formatRupiah(val['pph23_percent'])}%)`:''}</span>
                                    </td>
                                    <td class="text-right">
                                        ${val['nppn']?formatRupiah(val['nppn']):'-'} 
                                        <span style="font-size:12px;">${val['nppn_percent']!='0'?`(${formatRupiah(val['nppn_percent'])}%)`:''}</span>
                                    </td>
                                    <td class="text-right">${val['total_net_royalti']?formatRupiah(val['total_net_royalti']):'-'}</td>
                                </tr>
                            `);
                        });
                    }

                    var result = result.table;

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
                    $('#label_periode').html('Terjadi Kesalahan Sistem');
                    $('.paginate').html('');
                    $('#total_gross_royalti').html(0);
                    $('#management_fee').html(0);
                    $('#gross_royalti').html(0);
                    $('#pph23').html(0);
                    $('#npwp').html(0);
                    $('#nppn').html(0);
                    $('#total_net_royalti').html(0);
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
                'url' : `{{ route('panel.pendapatan.updatePercent',-1) }}`.replace(-1,self.attr('data-id')),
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
                        getData(self.attr('data-page'));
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

        

        function updatePragitaComposerID(self){
            self.attr('disabled','disabled');
            self.html(`<i class="fas fa-spin fa-spinner"></i> Loading..`);
            $.ajax({
                'url' : `{{ route('panel.users.updatePragitaComposerID',-1) }}`.replace(-1,self.attr('data-id')),
                'type' : 'POST', 
                'data' : {
                    '_token' : `{{ csrf_token() }}`,
                    'pragita_composer_id' : $(`[name="pragita_composer_id_${self.attr('data-id')}"]`).val()
                },
                'success' : function(result){
                    self.removeAttr('disabled');
                    self.html(`<i class="fas fa-save"></i> Simpan`);
                    alertToatstr(result.status,result.messages);
                },
                'error':function(err){
                    self.removeAttr('disabled');
                    self.html(`<i class="fas fa-save"></i> Simpan`);
                    alertToatstr(500,'Error Sistem');
                }
            })
        }

        function deleteData(self){
            var konfirm = confirm('Hapus Data ?');
            if(konfirm == true){
                self.attr('disabled','disabled');
                self.html(`<i class="fas fa-spin fa-spinner"></i>`);
                $.ajax({
                    'url' : `{{ route('panel.users.deleteData',-1) }}`.replace(-1,self.attr('data-id')),
                    'type' : 'post',
                    'data' : {
                        '_method' : 'delete',
                        '_token' : "{{ csrf_token() }}"
                    },
                    'success' : function(result){
                        self.removeAttr('disabled');
                        self.html(``);
                        getData(1);
                        alertToatstr(result.status,result.messages);
                    },
                    'error':function(err){
                        self.removeAttr('disabled');
                        self.html(``);
                        alertToatstr(500,'Error Sistem');
                    }
                })
            }
        }

        function verifikasi(self){
            $('#modal_verif').modal('show');
            $('[name="name"]').val(self.attr('data-name'));
            $('[name="alias"]').val(self.attr('data-alias'));
            $('[name="isverif"]').val(self.attr('data-isverif'));
            $('[name="isverifadmin"]').val(self.attr('data-isverifadmin'));
            $('[name="keterangan"]').val(self.attr('data-keterangan'));
            $('#form_verifikasi').attr('data-id',self.attr('data-id'));
            $('#form_verifikasi').attr('data-page',self.attr('data-page'));
        }

        $('#form_verifikasi').on('submit',function(e){
            e.preventDefault();
            var btn_submit = $(this).find('button[type="submit"]');
            btn_submit.attr('disabled','disabled');
            btn_submit.html(`<i class="fas fa-spin fa-spinner"></i>`);
            var send_form = new FormData(this);
            send_form.append('_method', $(this).attr('method'));
            send_form.append('id', $(this).attr('data-id'));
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
                    btn_submit.html(`<i class="ion-android-send"></i> Kirim`);
                    alertToatstr(result.status,result.messages);
                    if(result.status == 200){
                        $('#modal_verif').modal('hide');
                        getData($(this).attr('data-page'));
                    }
                },
                error:function(err){
                    btn_submit.removeAttr('disabled');
                    btn_submit.html(`<i class="ion-android-send"></i> Kirim`);
                    alertToatstr(500,'Error Sistem');
                }
            });
        });
    </script>
@endsection