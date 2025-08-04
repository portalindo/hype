<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 
use App\Models\DataWebsite;
use App\Models\DocumentContract;
use App\Models\User;
use App\Models\Asset;
use App\Models\Pendapatan;
use App\Models\SettingsPendapatan;
use App\Models\WithdrawHis;
use Illuminate\Support\Facades\Hash;
use DB;
use Mail;
use App\Mail\MailNotify;
use Exception;

class StatusPendapatanController extends Controller
{
    public function index(Request $req){
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $datawebsite = DataWebsite::first();
        $object_data = [];
        $object_data['page_title'] = "Pendapatan Perbulan";
        $object_data['datawebsite'] = $datawebsite; 
        $select_bulan = [
            [
                'key' => '01', 'val' => 'Januari'
            ],[
                'key' => '02', 'val' => 'Februari'
            ],[
                'key' => '03', 'val' => 'Maret'
            ],[
                'key' => '04', 'val' => 'April'
            ],[
                'key' => '05', 'val' => 'Mei'
            ],[
                'key' => '06', 'val' => 'Juni'
            ],[
                'key' => '07', 'val' => 'Juli'
            ],[
                'key' => '08', 'val' => 'Agustus'
            ],[
                'key' => '09', 'val' => 'September'
            ],[
                'key' => '10', 'val' => 'Oktober'
            ],[
                'key' => '11', 'val' => 'November'
            ],[
                'key' => '12', 'val' => 'Desember'
            ]
        ];
        $object_data['select_bulan'] = $select_bulan;

        $action = $req->get('action');

        $tahunbulan = $req->get('tahunbulan',date('Ym'));
        $object_data['page_title'] = "Status Pendapatan";
        $object_data['periode'] = 'Periode '.$this->labelPeriode($tahunbulan);
        return view('panel.pages.status_pendapatan.percomposer',$object_data);
    }

    function labelPeriode($tahunbulan){
        $tahun = substr($tahunbulan,0,4);
        $bulan = substr($tahunbulan,4,2);
        $label_bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        return $label_bulan[(int)$bulan-1].' '.$tahun;
    }

    public function data(Request $req){

        $limit = $req->get('limit',10);

        $komposisi = $req->get('komposisi');

        $tahun = $req->get('tahun',date('Y'));
        $bulan_awal = $tahun.$req->get('bulan_awal',date('m'));
        $bulan_akhir = $tahun.$req->get('bulan_akhir',date('m'));

        $status = $req->get('status','permintaan_wd');
        $search = $req->get('search');
        
        $dataset = DB::table('users')->join('pendapatan',function($query) use ($status,$bulan_awal,$bulan_akhir){
            $query->on('pendapatan.users_id','users.id');
            if($status){
                if($status == 'konfirmasi_wd'){
                    $query->whereNotIn('pendapatan.status',['upload_csv','permintaan_wd']);
                }else{
                    $query->where('pendapatan.status',$status);
                }
            }
            $query->whereBetween('pendapatan.tahunbulan',[$bulan_awal,$bulan_akhir]);
        });
        
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        if($sess_is_admin != 1){
            $datauser = User::where('email',$sess_email)->first();
            $users_id = $datauser->id;
            $dataset = $dataset->where('users.id',$users_id);
        }

        $dataset = $dataset->where('is_admin','<>',1);
        $dataset = $dataset->where('isverif',1);
        $dataset = $dataset->where('isverifadmin',1);

        if($komposisi){
            $dataset = $dataset->where(function($query) use ($komposisi){
                $query->orwhere(DB::raw("concat('HYPE',upper(users.id))"),'LIKE','%'.$komposisi.'%');
                $query->orwhere(DB::raw("upper(users.name)"),'LIKE','%'.$komposisi.'%');
            });
        }

        $dataset = $dataset->selectRaw("
            pendapatan.tahunbulan as tahunbulan, users.id as users_id, users.hype_id, users.code_composer, pendapatan.status, pendapatan.id, users.name, 
            pendapatan.dokumen_pph23, pendapatan.bukti_wd,
            ifnull(pendapatan.total_gross_royalti,0) as total_gross_royalti, 
            ifnull(pendapatan.management_fee_percent,null) as management_fee_percent, 
            ifnull(pendapatan.management_fee,0) as management_fee, 
            ifnull(pendapatan.gross_royalti,0) as gross_royalti,  
            ifnull(pendapatan.pph23_percent,null) as pph23_percent,  
            ifnull(pendapatan.pph23,0) as pph23, 
            ifnull(pendapatan.nppn_percent,null) as nppn_percent, 
            ifnull(pendapatan.nppn,0) as nppn, 
            ifnull(pendapatan.total_net_royalti,0) as total_net_royalti
        ");

        if ($req->get('orderby') == 'terlama') {
            $dataset = $dataset->orderBy('total_net_royalti', 'ASC');
        }
        
        if ($req->get('orderby') == 'terbaru') {
            $dataset = $dataset->orderBy('total_net_royalti', 'DESC');
        }

        $dataset = $dataset->paginate($limit);

        foreach($dataset as $rowindex){
            $rowindex->periode = $this->labelPeriode($rowindex->tahunbulan);
            if(strlen($rowindex->hype_id) == 1){
                $rowindex->work_id = $rowindex->code_composer.'0'.$rowindex->hype_id;
            }else{
                $rowindex->work_id = $rowindex->code_composer.$rowindex->hype_id;
            }
            if(@$rowindex->status){
                $rowindex->status_label = strtoupper(str_replace('_',' ',$rowindex->status));
            }
        }

        $rekap = Pendapatan::whereBetween('tahunbulan',[$bulan_awal,$bulan_akhir]);
        if(@$users_id){
            $rekap = $rekap->where('users_id',@$users_id);
        }

        $rekap = $rekap->join('users',function($query) use ($status,$bulan_awal,$bulan_akhir){
            $query->on('pendapatan.users_id','users.id');
            if($status){
                if($status == 'konfirmasi_wd'){
                    $query->whereNotIn('pendapatan.status',['upload_csv','permintaan_wd']);
                }else{
                    $query->where('pendapatan.status',$status);
                }
            }
            $query->whereBetween('pendapatan.tahunbulan',[$bulan_awal,$bulan_akhir]);
        });

        if($komposisi){
            $rekap = $rekap->where(function($query) use ($komposisi){
                $query->orwhere(DB::raw("concat('HYPE',upper(users.id))"),'LIKE','%'.$komposisi.'%');
                $query->orwhere(DB::raw("upper(users.name)"),'LIKE','%'.$komposisi.'%');
            });
        }

        $object_data = [
            'rekap' => [
                'total_gross_royalti' => $rekap->sum('pendapatan.total_gross_royalti'),
                'management_fee' => $rekap->sum('pendapatan.management_fee'),
                'gross_royalti' => $rekap->sum('gross_royalti'),
                'pph23' => $rekap->sum('pendapatan.pph23'),
                'npwp' => $rekap->sum('pendapatan.npwp'),
                'nppn' => $rekap->sum('pendapatan.nppn'),
                'total_net_royalti' => $rekap->sum('pendapatan.total_net_royalti')
            ],
            'table' => $dataset
        ];

        return response()->json($object_data);

    }

    public function requestWD(Request $req){
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        if($sess_is_admin == 1){
            return response()->json([
                'status' => 500,  'messages' => 'Hanya Bisa Diakses Oleh Composer'
            ]); 
        }     
        $tahunbulan = $req->tahunbulan;
        $users_id = $req->users_id;
        $cekdata = Pendapatan::where('users_id',$users_id)->where('tahunbulan',$tahunbulan)->first();
        $dataset = Pendapatan::where('status','upload_csv')->where('users_id',$users_id)->where('tahunbulan',$tahunbulan);
        $vdataset = $dataset->first();
        if(!@$vdataset){
            return response()->json([
                'status' => 500,  'messages' => 'Pendapatan Sudah Pada Tahap '.strtoupper(str_replace('_',' ',$cekdata->status))
            ]); 
        }
        $dataset->update([
            'status'=>'permintaan_wd'
        ]);
        WithdrawHis::create([
            'pendapatan_id' => $vdataset->id,
            'status'=>'permintaan_wd'
        ]);
        return response()->json([
            'status' => 200,  'messages' => 'Save is Successfull'
        ]); 
    }


    public function konfirmasiWD(Request $req, $id){
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        if($sess_is_admin != 1){
            return response()->json([
                'status' => 500,  'messages' => 'Hanya Bisa Diakses Oleh Admin'
            ]); 
        }   
        $cekdata = Pendapatan::where('id',$id)->first();
        $dataset = Pendapatan::where('status','<>','upload_csv')->where('id',$id);
        $vdataset = $dataset->first();
        if(!@$vdataset){
            return response()->json([
                'status' => 500,  'messages' => 'Pendapatan Sudah Pada Tahap '.strtoupper(str_replace('_',' ',$cekdata->status))
            ]); 
        }

        $object_data = [
            'status'=>$req->status
        ];

        $save_dokumen_pph23 = null;
        try {
            $required_ext = 'jpg,jpeg,png,pdf';
            if($req->hasFile('dokumen_pph23')) {
                if (str_contains($required_ext, @$req->dokumen_pph23->extension())) { 
                    $name_dokumen_pph23 = strtolower('c'.time().'.'.@$req->dokumen_pph23->extension());  
                    $validate_dokumen_pph23 = $req->validate([
                        'dokumen_pph23' => 'max:1000',
                    ]);
                    $req->dokumen_pph23->move(public_path('upload/pendapatan/dokumen_pph23'), $name_dokumen_pph23);
                    $save_dokumen_pph23 = '/upload/pendapatan/dokumen_pph23/'.$name_dokumen_pph23;
                    $object_data['dokumen_pph23'] = $save_dokumen_pph23;                    
                }else{
                    return response()->json([
                        'status' => 500, 'messages' => 'Dokumen Pajak Harus format :'.$required_ext
                    ]);
                }
            }
        } catch (\Exception $e_dokumen_pph23) {
            return response()->json([
                'status' => 500, 'messages' => 'Dokumen Pajak Size Maksimal 1MB'
            ]);
        }


        $save_bukti_wd = null;
        try {
            $required_ext = 'jpg,jpeg,png,pdf';
            if($req->hasFile('bukti_wd')) {
                if (str_contains($required_ext, @$req->bukti_wd->extension())) { 
                    $name_bukti_wd = strtolower('c'.time().'.'.@$req->bukti_wd->extension());  
                    $validate_bukti_wd = $req->validate([
                        'bukti_wd' => 'max:1000',
                    ]);
                    $req->bukti_wd->move(public_path('upload/pendapatan/bukti_wd'), $name_bukti_wd);
                    $save_bukti_wd = '/upload/pendapatan/bukti_wd/'.$name_bukti_wd;
                    $object_data['bukti_wd'] = $save_bukti_wd;                    
                }else{
                    return response()->json([
                        'status' => 500, 'messages' => 'Bukti Transfer Harus format :'.$required_ext
                    ]);
                }
            }
        } catch (\Exception $e_bukti_wd) {
            return response()->json([
                'status' => 500, 'messages' => 'Bukti Transfer Size Maksimal 1MB'
            ]);
        }

        $dataset->update($object_data);
        return response()->json([
            'status' => 200,  'messages' => 'Save is Successfull'
        ]); 
    }

}
