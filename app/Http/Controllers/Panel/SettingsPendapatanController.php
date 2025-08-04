<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 
use App\Models\DataWebsite;
use App\Models\User;
use App\Models\Pendapatan;
use App\Models\SettingsPendapatan;
use DB;

class SettingsPendapatanController extends Controller
{

    public function withdraw(Request $req){
        $datawebsite = DataWebsite::first();
        $object_data = [];
        $object_data['page_title'] = "Setting Withdraw";
        $object_data['datawebsite'] = $datawebsite;
        $dataset = SettingsPendapatan::first();
        $object_data['dataset'] = $dataset;
        return view('panel.pages.settings-pendapatan.withdraw',$object_data);
    }

    public function updateWithDraw(Request $req){
        $is_admin = session()->get('login_panel')['is_admin'];
        if($is_admin != 1){
            return response()->json([
                'status' => 500, 'messages' => 'Hanya Dapat Diakses Oleh Admin'
            ]);
        }

        $object_data = [
            'minimal_withdraw' => str_replace('.','',$req->minimal_withdraw)
        ];

        $dataset = SettingsPendapatan::whereNotNull('id');
        if($dataset->count() > 0){
            SettingsPendapatan::whereNotNull('id')->update($object_data);
        }else{
            SettingsPendapatan::create($object_data);
        }


        return response()->json([
            'status' => 200, 'messages' => 'Save Successfull'
        ]);
        
    }

    public function percentDefault(Request $req){
        $datawebsite = DataWebsite::first();
        $object_data = [];
        $object_data['page_title'] = "Setting Percent Default Pendapatan";
        $object_data['datawebsite'] = $datawebsite;
        $dataset = SettingsPendapatan::first();
        $object_data['dataset'] = $dataset;
        return view('panel.pages.settings-pendapatan.percent_default',$object_data);
    }

    public function updatePercentDefault(Request $req){
        $is_admin = session()->get('login_panel')['is_admin'];
        if($is_admin != 1){
            return response()->json([
                'status' => 500, 'messages' => 'Hanya Dapat Diakses Oleh Admin'
            ]);
        }

        $object_data = [
            'management_fee_percent' => $req->management_fee_percent,
            'pph23_percent' => $req->pph23_percent,
            // 'npwp_percent' => $req->npwp_percent,
            'nppn_percent' => $req->nppn_percent
        ];

        $dataset = SettingsPendapatan::whereNotNull('id');
        if($dataset->count() > 0){
            SettingsPendapatan::whereNotNull('id')->update($object_data);
        }else{
            SettingsPendapatan::create($object_data);
        }

        // update percent keseluruhan
        User::where('is_admin',false)->update($object_data);
        Pendapatan::where('status','upload_csv')->update($object_data);

        $dataset_pendapatan = Pendapatan::where('status','upload_csv')->get();
        
        foreach($dataset_pendapatan as $rowindex){
            $total_gross_royalti = $rowindex->total_gross_royalti;
            $management_fee_percent = $rowindex->management_fee_percent/100;
            $management_fee = $total_gross_royalti*$management_fee_percent;
            $gross_royalti = $total_gross_royalti-$management_fee;
            $pph23_percent = $rowindex->pph23_percent/100;
            $pph23 = $gross_royalti*$pph23_percent;
            $nppn_percent = $rowindex->nppn_percent/100;
            $nppn = $gross_royalti*$nppn_percent;
            $total_net_royalti = $gross_royalti-($pph23+$nppn);
            Pendapatan::where('id',$rowindex->id)->update([
                'management_fee' => $management_fee,
                'gross_royalti' => $gross_royalti,
                'pph23' => $pph23,
                'nppn' => $nppn,
                'total_net_royalti' => $total_net_royalti
            ]);
        }

        return response()->json([
            'status' => 200, 'messages' => 'Save Successfull'
        ]);
        
    }

    public function percentComposer(Request $req){
        $datawebsite = DataWebsite::first();
        $object_data = [];
        $object_data['page_title'] = "Setting Percent Composer Pendapatan";
        $object_data['datawebsite'] = $datawebsite;
        $dataset = SettingsPendapatan::first();
        $object_data['dataset'] = $dataset;
        return view('panel.pages.settings-pendapatan.percent_composer',$object_data);
    }

    public function dataPercentComposer(Request $req){
        $limit = $req->get('limit',10);

        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $search = $req->get('search');

        $dataset = User::selectRaw('id,hype_id,code_composer,name,email,management_fee_percent,pph23_percent,nppn_percent')->where('is_admin','<>',1);

        if($search){
            $dataset = $dataset->where(function($query) use ($search){
                $query->orWhere('name','LIKE','%'.$search.'%')
                            ->orWhere('email','LIKE','%'.$search.'%')
                            ->orWhere('alias','LIKE','%'.$search.'%')
                            ->orWhere('nik','LIKE','%'.$search.'%')
                            ->orWhere('npwp','LIKE','%'.$search.'%')
                            ->orWhere('telp','LIKE','%'.$search.'%')
                            ->orWhere('norek','LIKE','%'.$search.'%')
                            ->orWhere('nama_rek','LIKE','%'.$search.'%')
                            ->orWhere(DB::raw("CONCAT('HYPE',id)"),'LIKE','%'.$search.'%');
            });
        }

        $orderby = $req->get('orderby');

        if($orderby == 'terbaru'){
            $dataset = $dataset->orderBy('id','DESC');
        }else{
            $dataset = $dataset->orderBy('id','ASC');
        }
        
        $dataset = $dataset->paginate($limit);

        foreach($dataset as $rowindex){
            if(strlen($rowindex->hype_id) == 1){
                $work_id = "0".$rowindex->hype_id;
            }else{
                $work_id = $rowindex->hype_id;
            }
            $rowindex['work_id'] = $rowindex->code_composer.$work_id;
        }

        return response()->json($dataset);
    }


    function updatePercentComposer(Request $req, $id){      
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        if($sess_is_admin != 1){
            return response()->json([
                'status' => 500,  'messages' => 'Hanya Bisa Diakses Oleh Admin'
            ]); 
        }

        $dataset = User::where('id',$id);
        $object_data = [];
        
        $management_fee_percent = $req->management_fee_percent;
        if($management_fee_percent){
            $object_data['management_fee_percent'] = $management_fee_percent;
        }
        if($management_fee_percent == '0'){
            $object_data['management_fee_percent'] = $management_fee_percent;
        }

        $pph23_percent = $req->pph23_percent;
        if($pph23_percent){
            $object_data['pph23_percent'] = $pph23_percent;
        }
        if($pph23_percent == '0'){
            $object_data['pph23_percent'] = $pph23_percent;
        }
        
        $nppn_percent = $req->nppn_percent;
        if($nppn_percent){
            $object_data['nppn_percent'] = $nppn_percent;
        }
        if($nppn_percent=='0'){
            $object_data['nppn_percent'] = $nppn_percent;
        }

        $dataset = $dataset->update($object_data);

        Pendapatan::where('status','upload_csv')->where('users_id',$id)->update($object_data);
        $dataset_pendapatan = Pendapatan::where('status','upload_csv')->where('users_id',$id)->get();
        foreach($dataset_pendapatan as $rowindex){
            $total_gross_royalti = $rowindex->total_gross_royalti;
            $management_fee_percent = $rowindex->management_fee_percent/100;
            $management_fee = $total_gross_royalti*$management_fee_percent;
            $gross_royalti = $total_gross_royalti-$management_fee;
            $pph23_percent = $rowindex->pph23_percent/100;
            $pph23 = $gross_royalti*$pph23_percent;
            $nppn_percent = $rowindex->nppn_percent/100;
            $nppn = $gross_royalti*$nppn_percent;
            $total_net_royalti = $gross_royalti-($pph23+$nppn);
            Pendapatan::where('id',$rowindex->id)->update([
                'management_fee' => $management_fee,
                'gross_royalti' => $gross_royalti,
                'pph23' => $pph23,
                'nppn' => $nppn,
                'total_net_royalti' => $total_net_royalti
            ]);
        }

        return response()->json([
            'status' => 200,  'messages' => 'Save Successfull'
        ]); 

    }
}
