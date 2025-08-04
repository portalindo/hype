<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 
use App\Models\DataWebsite;
use App\Models\User;
use App\Models\Pendapatan;
use App\Models\SettingsPendapatan;
use DB;

class SettingsCodeController extends Controller
{
    public function index(Request $req){
        $datawebsite = DataWebsite::first();
        $object_data = [];
        $object_data['page_title'] = "Setting Code Composer dan Code Aset";
        $object_data['datawebsite'] = $datawebsite;
        $dataset = SettingsPendapatan::first();
        $object_data['dataset'] = $dataset;
        return view('panel.pages.settings-code.code',$object_data);
    }

    public function update(Request $req){
        $is_admin = session()->get('login_panel')['is_admin'];
        if($is_admin != 1){
            return response()->json([
                'status' => 500, 'messages' => 'Hanya Dapat Diakses Oleh Admin'
            ]);
        }

        $object_data = [
            'code_composer' => $req->code_composer,
            'code_asset' => $req->code_asset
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
}
