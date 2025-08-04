<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataWebsite;
use App\Models\Asset;
use App\Models\Slider;
use App\Models\User;
use App\Models\Pendapatan;
use App\Models\WithDrawRekap;

class DashboardController extends Controller
{
    public function index(Request $req){
        $object_data = [];
        $is_admin = session()->get('login_panel')['is_admin'];
        $dataslider = Slider::orderBy('id','DESC')->get();
        $dataasset = new Asset; 
        $tahunbulan = date('Ym');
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
        $datapendapatan = Pendapatan::where('tahunbulan',$tahunbulan);
        if(!$is_admin){
            $datauser = User::where('email',session()->get('login_panel')['email'])->first();
            $dataasset = $dataasset->where('users_id',$datauser->id);
            $datapendapatan = $datapendapatan->where('users_id',$datauser->id);
            $object_data['total_pendapatan'] = number_format($datapendapatan->sum('total_net_royalti'),2,',','.');
        }else{
            $object_data['total_pendapatan'] = number_format($datapendapatan->sum('gross_royalti'),2,',','.');
        }
        $datawebsite = DataWebsite::first();
        $object_data['total_asset'] = $dataasset->count();
        $object_data['periode'] = 'Periode '.$this->labelPeriode($tahunbulan);
        $object_data['dataslider'] = $dataslider;
        $object_data['page_title'] = 'Dashboard';
        $object_data['datawebsite'] = $datawebsite;
        return view('panel.pages.dashboard.index',$object_data);
    }

    function labelPeriode($tahunbulan){
        $tahun = substr($tahunbulan,0,4);
        $bulan = substr($tahunbulan,4,2);
        $label_bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        return $label_bulan[(int)$bulan-1].' '.$tahun;
    }

    function chartBar(Request $req){
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $status = $req->get('status');
        $tahun = $req->get('tahun',date('Y'));
        $list_bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        $object_data = [];
        $object_data['tahun'] = $tahun;
        $object_data['list_bulan'] = $list_bulan;

        $dataset_user = User::where('email',$sess_email)->first();

        $list_pendapatan = [];
        foreach($list_bulan as $key => $rowindex){
            $key = $key+1;
            if(strlen($key) == 1){
                $key = "0".$key;
            }
            $tahunbulan = $tahun.$key;
            $dataset_pendapatan = Pendapatan::where('tahunbulan',$tahunbulan);
            if($sess_is_admin != '1'){
                $dataset_pendapatan = $dataset_pendapatan->where('users_id',$dataset_user->id);
            }
            if($status){
                if($status == 'konfirmasi_wd'){
                    $dataset_pendapatan = $dataset_pendapatan->whereNotIn('status',['upload_csv','permintaan_wd','tolak_wd']);
                }else{
                    $dataset_pendapatan = $dataset_pendapatan->where('status',$status);
                }
            }
            $dataset_pendapatan = $dataset_pendapatan->sum('total_net_royalti');
            $dataset_pendapatan = $dataset_pendapatan?ceil($dataset_pendapatan):0;
            $list_pendapatan[] = $dataset_pendapatan;
        }
        $object_data['pendapatan'] = $list_pendapatan;

        $list_withdraw = [];
        foreach($list_bulan as $key => $rowindex){
            $key = $key+1;
            $dataset_wd = WithDrawRekap::whereMonth('created_at',$key)->whereYear('created_at',$tahun);
            if($sess_is_admin != '1'){
                $dataset_wd = $dataset_wd->where('users_id',$dataset_user->id);
            }
            if($status){
                if($status == 'konfirmasi_wd'){
                    $dataset_wd = $dataset_wd->whereNotIn('status',['upload_csv','permintaan_wd','tolak_wd']);
                }else{
                    $dataset_wd = $dataset_wd->where('status',$status);
                }
            }
            $dataset_wd = $dataset_wd->sum('total_net_royalti');
            $dataset_wd = $dataset_wd?ceil($dataset_wd):0;
            $list_withdraw[] = $dataset_wd;
        }
        $object_data['withdraw'] = $list_withdraw;

        return response()->json($object_data);
    }

}
