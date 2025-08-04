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
<form action="{{ route('panel.withdraw.postPermintaan') }}" method="post" enctype="multipart/form-data" id="form_data">
{{ csrf_field() }}
<section class="content">
    <div class="container-fluid">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    List Permintaan Withdraw
                </h3>
                <div class="card-tools">
                </div>
            </div>
            <!-- /.card-header -->
            <div class="p-2">
                <div class="row">
                    <div class="col-md-6">
                        @if(!session()->get('login_panel')['is_admin'])
                            <button type="submit" class="btn btn-sm btn-info mt-2 mb-2">
                                <i class="fas fa-file-invoice"></i> Request Withdraw
                            </button>
                        @else
                            <button type="button" class="btn btn-sm btn-info mt-2 mb-2" id="btn_konfirmasi">
                                <i class="fas fa-file-invoice"></i> Konfirmasi / Tolak Withdraw
                            </button>
                        @endif
                    </div>
                    <div class="col-md-6 text-right">
                        <b><i>Note : Minimal Withdraw <span id="sparator">{{ $setting_pendapatan->minimal_withdraw }}</span></i></b>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered" id="list_table">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                <th class="text-center">
                                    Pilih Withdraw
                                </th>
                                <th class="text-center">Status</th>
                                @if(session()->get('login_panel')['is_admin'])
                                <th class="text-center">Hype ID</th>
                                <th class="text-center">Nama Composer</th>
                                @endif
                                <th class="text-center">Periode</th>
                                <th class="text-center">Transfer Kerekening</th>
                                <th class="text-center">Nominal WD</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot></tfoot>
                    </table>
                </div>
            </div>
            <!-- /.card-body -->
            <!-- /.card -->
        </div>
    </div>
</section>
    @if(session()->get('login_panel')['is_admin'])
    <!-- Modal -->
    <div class="modal fade" id="modal_status" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel"><i class="fas fa-check-circle"></i> Konfirmasi Withdraw</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mt-2">
                            <label for="">
                                <b>Pilih Status</b>
                            </label>
                            <select name="status" class="form-control" required>
                                <option value="">Konfirmasi / Tolak Withdraw</option>
                                <option value="konfirmasi_wd">Konfirmasi Withdraw</option>
                                <option value="tolak_wd">Tolak Withdraw</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger mr-auto" data-dismiss="modal"><i class="ion-close-circled"></i> Close</button>
                    <button type="submit" class="btn btn-success"><i class="ion-android-send"></i> Kirim</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</form>
@endsection
@section('js')
    <script>

        var get_check = "{{ request()->get('check') }}";

        $('#sparator').html(formatRupiah($('#sparator').html()));

        listTable();
        function listTable(){
            var list_table = $(`#list_table > tbody`);
            var foot_table = $(`#list_table > tfoot`);
            list_table.html(`
                <tr>
                    <td class="text-center" colspan="8">
                        <i class="fas fa-spin fa-spinner"></i> Loading...
                    </td>
                </tr>
            `);
            $.ajax({
                'url' : `{{ route('panel.withdraw.dataPermintaan') }}`,
                'type' : 'GET',
                'success' : function(result){
                    list_table.html('');
                    $.each(result.data,function(key,val){
                        if(sess_is_admin == 1){
                            var input_checkbox = '-';
                            if(val['status'] == 'permintaan_wd'){
                                var input_checkbox = `<input type="checkbox" ${get_check=='all'?`checked="checked"`:''} name="id[]" id="checkbox_${val['id']}" value="${val['id']}" onclick="checkStatus($(this))" data-id="${val['id']}" style="cursor:pointer;">`;
                            }
                        }else{
                            var input_checkbox = '-';
                            if(val['status'] == 'upload_csv' || val['status'] == 'tolak_wd'){
                                var input_checkbox = `<input type="checkbox" name="id[]" ${get_check=='all'?`checked="checked"`:''} id="checkbox_${val['id']}" value="${val['id']}" onclick="checkStatus($(this))" data-id="${val['id']}" style="cursor:pointer;">`;
                            }
                        }

                        if(val['status'] == 'upload_csv'){
                            var status = `<span class="bg-primary pl-3 pr-3 pt-1 pb-1 rounded-lg">Terproses</span>`;
                        }else if(val['status'] == 'permintaan_wd'){
                            var status = `<span class="bg-warning pl-3 pr-3 pt-1 pb-1 rounded-lg">Menunggu Konfirmasi</span>`;
                        }else if(val['status'] == 'konfirmasi_wd'){
                            var status = `<span class="bg-success pl-3 pr-3 pt-1 pb-1 rounded-lg">Telah Terkonfirmasi</span>`;
                        }else if(val['status'] == 'tolak_wd'){
                            var status = `<span class="bg-danger pl-3 pr-3 pt-1 pb-1 rounded-lg">Withdraw Ditolak</span>`;
                        }else{
                            var status = `<span class="bg-success pl-3 pr-3 pt-1 pb-1 rounded-lg">Withdraw Success</span>`;
                        }

                        list_table.append(`
                            <tr>
                                <td class="text-center">${key+1}</td>
                                <td class="text-center"
                                    onclick="checkStatus($(this))" data-id="${val['id']}"
                                    style="cursor:pointer;">
                                    ${input_checkbox}
                                </td>
                                <td class="text-center text-nowrap">${status}</td>
                                <td class="text-left" ${sess_is_admin!=1?`style="display:none;"`:``}>${val['user']['work_id']}</td>
                                <td class="text-left" ${sess_is_admin!=1?`style="display:none;"`:``}>${val['user']['name']}</td>
                                <td class="text-left">${val['periode']}</td>
                                <td class="text-center">${val['user']['namabank']} ${val['user']['norek']} A/N ${val['user']['nama_rek']}</td>
                                <td class="text-right">${formatRupiah(val['total_net_royalti'])}</td>
                            </tr>
                        `);
                    });
                    foot_table.html(`
                        <tr>
                            <th colspan="${sess_is_admin==1?`7`:`5`}" class="text-right">Total</th>
                            <th class="text-right">${formatRupiah(result.rekap.total_net_royalti)}</th>
                        </tr>
                    `);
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
                                    listTable();
                                    $('#modal_status').modal('hide');
                                    setTimeout(() => {
                                        location=`{{ route('panel.withdraw.permintaan') }}`;
                                    }, 1000);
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