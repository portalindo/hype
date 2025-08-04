<?php

namespace App\Http\Controllers\Panel\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataWebsite;
use App\Models\WithDrawRekap;
use App\Models\User;
use Carbon\Carbon;
use DB;

class ReportWithDrawController extends Controller
{

    public function __construct(){
        $this->middleware(function ($request, $next) {
            if(session()->get('login_panel')['is_admin'] == 1){
                if(session()->get('login_panel')['level'] != 'superadmin'){
                    toastr()->error('Hanya Dapat Diakses Oleh Super Admin');
                    return redirect()->route('panel.dashboard');
                }
            }
            return $next($request);
        });
    }

    public function index(Request $req){
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $datawebsite = DataWebsite::first();
        $object_data = [];
        $object_data['page_title'] = "Report Withdraw";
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
        $object_data['periode'] = 'Periode '.$this->labelPeriode($tahunbulan);
        return view('panel.pages.report.withdraw.index',$object_data);
    }

    function labelPeriode($tahunbulan){
        $tahun = substr($tahunbulan,0,4);
        $bulan = substr($tahunbulan,4,2);
        $label_bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        return $label_bulan[(int)$bulan-1];
    }

    function data(Request $req){
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $bulan_awal = $req->get('bulan_awal',date('m'));
        $bulan_akhir = $req->get('bulan_akhir',date('m'));
        $tahun = $req->get('tahun',date('Y'));
        $dataset = WithDrawRekap::with('user:id,pragita_composer_id,name,email,norek,nama_rek,namabank')->whereBetween(DB::raw('MONTH(created_at)'), [(integer)$bulan_awal, (integer)$bulan_akhir])->whereYear('created_at',$tahun)->orderBy('id','desc');
        if($sess_is_admin != '1'){
            $datauser = User::where('email',$sess_email)->first();
            $users_id = $datauser->id;
            $dataset = $dataset->where('users_id',$users_id);
        }

        $status = $req->get('status');
        if($status){
            if($status == 'konfirmasi_wd'){
                $dataset = $dataset->whereNotIn('status',['upload_csv','permintaan_wd','tolak_wd']);
            }else{
                $dataset = $dataset->where('status',$status);
            }
        }

        $dataset = $dataset->get();

        foreach($dataset as $rowindex){
            $carbonTime = Carbon::parse($rowindex->created_at)->timezone('Asia/Jakarta');
            $formattedTime = $carbonTime->translatedFormat('d / F');
            $rowindex['label_periode_at'] = (string)$formattedTime;
        }

        $object_data = [];
        $object_data['data'] = $dataset;
        if($bulan_awal == $bulan_akhir){
            $object_data['label_periode'] = $this->labelPeriode($tahun.$bulan_awal)." ".$tahun;
        }else{
            $object_data['label_periode'] = $this->labelPeriode($tahun.$bulan_awal)." s/d ".$this->labelPeriode($tahun.$bulan_akhir)." ".$tahun;
        }

        return response()->json($object_data);
    }
}
