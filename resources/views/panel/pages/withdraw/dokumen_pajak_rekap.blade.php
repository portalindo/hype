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
                    List {{ $page_title }}
                </h3>
                <div class="card-tools">
                    <select name="status">
                        <option value="">Pilih Semua</option>
                        <option value="belum_upload">Belum Upload {{ $page_title }}</option>
                        <option value="sudah_upload">Sudah Upload {{ $page_title }}</option>
                    </select>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="p-2">
                <div class="row mt-2 mb-2">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-3">
                                <select name="limit" class="form-control" onchange="getData()">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                            <div class="col-md-9" id="show_btn_refresh"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-right mb-2 mt-2 paginate"></div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered" id="list_table">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                @if(session()->get('login_panel')['is_admin'])
                                    <th class="text-center">
                                        Upload Bukti Potong
                                    </th>
                                @endif
                                <th class="text-center">
                                    Download Bukti Potong
                                </th>
                                <th class="text-center">Status</th>
                                @if(session()->get('login_panel')['is_admin'])
                                <th class="text-center">Hype ID</th>
                                <th class="text-center">Nama Composer</th>
                                @endif
                                <th class="text-center">NO NPWP</th>
                                <th class="text-center">PPH23/NPPN</th>
                                <th class="text-center">Tanggal WD</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot></tfoot>
                    </table>
                </div>
                <div class="text-right mb-2 paginate"></div>
            </div>
            <!-- /.card-body -->
            <!-- /.card -->
        </div>
    </div>
</section>

<!-- Modal -->
<div class="modal fade" id="modal_detail" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel"><i class="fas fa-check-circle"></i> Detail Withdraw</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="list_table_detail">
                        <thead>
                            <tr>
                                <th class="text-center">
                                    No.
                                </th>
                                @if(session()->get('login_panel')['is_admin'])
                                <th class="text-center">Work ID</th>
                                <th class="text-center">Nama Composer</th>
                                @endif
                                <th class="text-center">Periode</th>
                                <th class="text-center">PPH23</th>
                                <th class="text-center">NPPN</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot></tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
    <script>
        getData();
        $.each([`[name="status"]`,`[name="limit"]`],function(key,val){
            $(val).on('change',function(){
                getData();
            });
        });
        function getData(page=1){
            var get_id = `{{ request()->get('id') }}`;
            if(get_id){
                $('#show_btn_refresh').html(`<a href="{{ route('panel.withdraw.dokumenPajak') }}" class="btn btn-success btn-md"><i class="fa-solid fa-rotate-right"></i> Refresh Table</a>`);
            }else{
                $('#show_btn_refresh').html('');
            }
            var list_table = $(`#list_table > tbody`);
            var foot_table = $(`#list_table > tfoot`);
            list_table.html(`
                <tr>
                    <td class="text-center" colspan="10">
                        <i class="fas fa-spin fa-spinner"></i> Loading...
                    </td>
                </tr>
            `);
            $.ajax({
                'url' : `{{ route('panel.withdraw.dataDokumenPajakRekap') }}`,
                'type' : 'GET',
                'data' : {
                    'get_id' : get_id,
                    'page' : page,
                    'status' : $(`[name="status"]`).val(),
                    'limit' : $(`[name="limit"]`).val()
                },
                'success' : function(result){
                    list_table.html('');
                    $.each(result.table.data,function(key,val){
                        if(sess_is_admin == 1){
                            var input_checkbox = '-';
                            if(val['status'] == 'permintaan_wd'){
                                var input_checkbox = `<input type="checkbox" name="id[]" id="checkbox_${val['id']}" value="${val['id']}" onclick="checkStatus($(this))" data-id="${val['id']}" style="cursor:pointer;">`;
                            }
                        }else{
                            var input_checkbox = '-';
                            if(val['status'] == 'upload_csv' || val['status'] == 'tolak_wd'){
                                var input_checkbox = `<input type="checkbox" name="id[]" id="checkbox_${val['id']}" value="${val['id']}" onclick="checkStatus($(this))" data-id="${val['id']}" style="cursor:pointer;">`;
                            }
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

                        if(val['dokumen_pajak']){
                            var btn_dokumen_pajak = `<a href="${val['dokumen_pajak']}" target="_blank" class="btn btn-info btn-xs" title="Download Bukti Potong"><i class="fas fa-file-download"></i></a>`;
                        }else{
                            var btn_dokumen_pajak = "-";
                        }

                        list_table.append(`
                            <tr>
                                <td class="text-center" style="cursor:pointer;" onclick="detailTable($(this))" data-id="${val['id']}">${key+1}</td>
                                <td class="text-center" ${sess_is_admin==1?`style="display:block;"`:`style="display:none;"`}>
                                    <div class="input-group input-group-sm">
                                        <input
                                            type="file"
                                            accept="image/*,.pdf"
                                            onchange="inputFile($(this))"
                                            name="dokumen_pajak_${val['id']}"
                                            class="form-control float-right" maxlength="30" data-id="${val['id']}">
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-success" 
                                                id="btn_upload_${val['id']}"
                                                onclick="uploadDokumen($(this))" 
                                                data-page="${page}"
                                                data-id="${val['id']}"
                                                    disabled>
                                                    <i class="fas fa-save"></i> Simpan
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    ${btn_dokumen_pajak}
                                </td>
                                <td class="text-center text-nowrap" style="cursor:pointer;" onclick="detailTable($(this))" data-id="${val['id']}">${status}</td>
                                <td class="text-left" ${sess_is_admin!=1?`style="display:none;cursor:pointer;"`:`style="cursor:pointer;"`} onclick="detailTable($(this))" data-id="${val['id']}">${val['user']['work_id']}</td>
                                <td class="text-left" ${sess_is_admin!=1?`style="display:none;cursor:pointer;"`:`style="cursor:pointer;"`} onclick="detailTable($(this))" data-id="${val['id']}">${val['user']['name']}</td>
                                <td class="text-left" style="cursor:pointer;" onclick="detailTable($(this))" data-id="${val['id']}">${val['user']['npwp']}</td>
                                <td class="text-right" style="cursor:pointer;" onclick="detailTable($(this))" data-id="${val['id']}">${val['pph23']>0?formatRupiah(val['pph23']):formatRupiah(val['nppn'])}</td>
                                <td class="text-left" style="cursor:pointer;" onclick="detailTable($(this))" data-id="${val['id']}">${val['label_date']}</td>
                            </tr>
                        `);
                    });
                    foot_table.html(`
                        <tr>
                            <th colspan="${sess_is_admin==1?`7`:`4`}" class="text-right">Total</th>
                            <th class="text-right">${formatRupiah(result.rekap.total)}</th>
                            <th></th>
                        </tr>
                    `);
                    var result = result.table;
                    var total_page = parseInt(result.total)/parseInt(result.per_page);
                    var total_page = Math.ceil(total_page);

                    $('.paginate').html(`
                        <button type="button" class="btn btn-info btn-sm" onclick="getData(${parseInt(result.current_page)-1})" ${result.last_page_url==null?'disabled':''}>
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        ${result.current_page}/${total_page} | Total Rows ${result.total}
                        <button type="button" class="btn btn-info btn-sm" onclick="getData(${parseInt(result.current_page)+1})" ${result.next_page_url==null?'disabled':''}>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    `);
                }
            }); 
        }

        function detailTable(self){
            $('#modal_detail').modal('show');
            var list_table = $(`#list_table_detail > tbody`);
            var foot_table = $(`#list_table_detail > tfoot`);
            list_table.html(`
                <tr>
                    <td class="text-center" colspan="8">
                        <i class="fas fa-spin fa-spinner"></i> Loading...
                    </td>
                </tr>
            `);
            $.ajax({
                'url' : `{{ route('panel.withdraw.dataPermintaanDetailRekap',-1) }}`.replace(-1,self.attr('data-id')),
                'type' : 'GET',
                'success' : function(result){
                    list_table.html('');
                    $.each(result.data,function(key,val){
                        list_table.append(`
                            <tr>
                                <td class="text-center">${key+1}</td>
                                <td class="text-left" ${sess_is_admin!=1?`style="display:none;"`:``}>${val['pendapatan']['user']['work_id']}</td>
                                <td class="text-left" ${sess_is_admin!=1?`style="display:none;"`:``}>${val['pendapatan']['user']['name']}</td>
                                <td class="text-left">${val['periode']}</td>
                                <td class="text-right">${formatRupiah(val['pendapatan']['pph23'])}</td>
                                <td class="text-right">${formatRupiah(val['pendapatan']['nppn'])}</td>
                            </tr>
                        `);
                    });
                    foot_table.html(`
                        <tr>
                            <th colspan="${sess_is_admin==1?`4`:`2`}" class="text-right">Total</th>
                            <th class="text-right">${formatRupiah(result.rekap.pph23)}</th>
                            <th class="text-right">${formatRupiah(result.rekap.nppn)}</th>
                        </tr>
                    `);
                }
            }); 
        }

        function inputFile(self){
            var fileData = $(`[name="dokumen_pajak_${self.attr('data-id')}"]`)[0].files[0];
            if (!fileData) {
                $(`#btn_upload_${self.attr('data-id')}`).attr('disabled','disabled');
            }else{
                $(`#btn_upload_${self.attr('data-id')}`).removeAttr('disabled');
            }
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        function uploadDokumen(self){
            var fileData = $(`[name="dokumen_pajak_${self.attr('data-id')}"]`)[0].files[0];
            if (!fileData) {
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Pilih File Terlebih Dahulu!',
                    confirmButtonColor: '#8D0880',
                    icon: 'error',
                    confirmButtonText: 'Oke'
                });
                return;
            }

            var btn_ = $(`#btn_upload_${self.attr('data-id')}`);
            btn_.attr('disabled','disabled');
            btn_.html(`<i class="fas fa-spin fa-spinner"></i> Loading...`);

            // Buat FormData untuk mengirim file
            var formData = new FormData();
            formData.append('dokumen_pajak', fileData);
            formData.append('_method', 'PUT');

            // Kirim file via AJAX
            $.ajax({
                url: `{{ route('panel.withdraw.uploadDokumenPajak',-1) }}`.replace(-1,self.attr('data-id')),
                type: 'POST',
                data: formData,
                processData: false, // Jangan proses data
                contentType: false, // Jangan set content-type
                success: function (response) {
                    if(response.status == 200){
                        $('#show_btn_refresh').html(`<button class="btn btn-success btn-md" onclick="getData(${self.attr('data-page')})"><i class="fa-solid fa-rotate-right"></i> Refresh Table</button>`);
                    }
                    alertToatstr(response.status,response.messages);
                    btn_.html(`<i class="fas fa-save"></i> Simpan`);
                    btn_.removeAttr('disabled');
                },
                error: function (xhr) {
                    alertToatstr(500,'Error Sistem');
                    btn_.html(`<i class="fas fa-save"></i> Simpan`);
                    btn_.removeAttr('disabled');
                }
            });
        }

        function checkStatus(self){
            var checked = $(`[id="checkbox_${self.attr('data-id')}"]`);
            if (checked.is(':checked')) {
                checked.prop('checked', false);
            }else{
                checked.prop('checked', true);
            }
        }

        $('#form_data').on('submit',function(e){
            e.preventDefault();
            var numberOfChecked = $('input:checkbox:checked').length;
            if(numberOfChecked == 0){
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Pilih Withdraw Terlebih Dahulu',
                    confirmButtonColor: '#8D0880',
                    icon: 'error',
                    confirmButtonText: 'Oke'
                });
            }else{
                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: "btn btn-success ml-2",
                        cancelButton: "btn btn-danger"
                    },
                    buttonsStyling: false
                });
                swalWithBootstrapButtons.fire({
                    title: "Are you sure?",
                    text: "Apakah Anda Yakin Ingin Melakukan Withdraw ?",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Kirim",
                    cancelButtonText: "Batal",
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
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
                                if(sess_is_admin == 1){
                                    btn_submit.html(`<i class="ion-android-send"></i> Kirim`);
                                }else{
                                    btn_submit.html(`<i class="fas fa-file-invoice"></i> Request Withdraw`);
                                }
                                if(result.save_icon){
                                    $('#icon').attr('src',result.save_icon);
                                }
                                if(result.status == '200'){
                                    getData();
                                    $('#modal_status').modal('hide');
                                }
                                alertToatstr(result.status,result.messages);
                            },
                            error:function(err){
                                btn_submit.removeAttr('disabled');
                                if(sess_is_admin == 1){
                                    btn_submit.html(`<i class="ion-android-send"></i> Kirim`);
                                }else{
                                    btn_submit.html(`<i class="fas fa-file-invoice"></i> Request Withdraw`);
                                }
                                alertToatstr(500,'Error Sistem');
                            }
                        });
                    } else if (
                        result.dismiss === Swal.DismissReason.cancel
                    ) {
                        // swalWithBootstrapButtons.fire({
                        //     title: "Cancelled",
                        //     text: "Your imaginary file is safe :)",
                        //     icon: "error"
                        // });
                    }
                });
            }
        });


        $('#btn_konfirmasi').on('click',function(){

            $('#modal_status').modal('show');
        });
    </script>
@endsection