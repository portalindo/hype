<?php

namespace App\Http\Controllers\Panel\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataWebsite;
use App\Models\Pendapatan;
use App\Models\User;
use App\Models\Asset;
use Carbon\Carbon;
use DB;

class ReportAssetController extends Controller
{
    public function index(Request $req){
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $datawebsite = DataWebsite::first();
        $object_data = [];
        $object_data['page_title'] = "Report Asset";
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
        return view('panel.pages.report.asset.index',$object_data);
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
        $tahun = $req->get('tahun',date('Y'));
        $bulan_awal = $req->get('bulan_awal',date('m'));
        $bulan_akhir = $req->get('bulan_akhir',date('m'));
        $dataset = New User;
        $dataset = $dataset->selectRaw("
            id,pragita_composer_id, name, email, alias, isverif, isverifadmin, created_at
        ");
        $dataset = $dataset->orderBy('created_at','desc');
        $dataset = $dataset->whereNotIn('is_admin',[1]);
        $dataset = $dataset->whereExists(function ($query) use ($bulan_awal,$bulan_akhir,$tahun) {
            $query->select(DB::raw(1))
                  ->from('assets')
                  ->whereColumn('users.id', 'assets.users_id')
                  ->whereBetween(DB::raw('MONTH(assets.created_at)'), [(integer)$bulan_awal, (integer)$bulan_akhir])->whereYear('created_at',$tahun);
        });
        if($sess_is_admin != '1'){
            $dataset = $dataset->where('email',$sess_email);
        }

        $isverif = (string)$req->get('isverif');
        if($isverif != ''){
            $dataset = $dataset->where('isverif',$isverif);
        }

        $isverifadmin = (string)$req->get('isverifadmin');
        if($isverifadmin != ''){
            $dataset = $dataset->where('isverifadmin',$isverifadmin);
        }

        $dataset = $dataset->get();

        foreach($dataset as $rowindex){
            $rowindex['pragita_composer_id'] = $rowindex->pragita_composer_id?$rowindex->pragita_composer_id:'-';
            $rowindex['alias'] = $rowindex->alias?$rowindex->alias:'-';
            $carbonTime = Carbon::parse($rowindex->created_at)->timezone('Asia/Jakarta');
            $formattedTime = $carbonTime->translatedFormat('l, d F Y | H:i');
            $rowindex['label_date'] = (string)$formattedTime;
            $dataset_asset = Asset::where('users_id',$rowindex->id)->orderBy('id','desc');
            $dataset_asset = $dataset_asset->whereBetween(DB::raw('MONTH(created_at)'), [(integer)$bulan_awal, (integer)$bulan_akhir])->whereYear('created_at',$tahun);
            $dataset_asset = $dataset_asset->get();
            foreach($dataset_asset as $rowindex_asset){
                
                $rowindex_asset['link_youtube_official'] = $rowindex_asset->link_youtube_official?$rowindex_asset->link_youtube_official:'-';
                $rowindex_asset['link_youtube_others'] = $rowindex_asset->link_youtube_others?$rowindex_asset->link_youtube_others:'-';
                $rowindex_asset['iswc'] = $rowindex_asset->iswc?$rowindex_asset->iswc:'-';
                $rowindex_asset['isrc'] = $rowindex_asset->isrc?$rowindex_asset->isrc:'-';
                $rowindex_asset['new_rev'] = $rowindex_asset->new_rev?$rowindex_asset->new_rev:'-';
                $rowindex_asset['ori_ver'] = $rowindex_asset->ori_ver?$rowindex_asset->ori_ver:'-';
                $carbonTime = Carbon::parse($rowindex_asset->created_at)->timezone('Asia/Jakarta');
                $formattedTime = $carbonTime->translatedFormat('l, d F Y | H:i');
                $rowindex_asset['label_date'] = (string)$formattedTime;
            }
            $rowindex['asset'] = $dataset_asset;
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
