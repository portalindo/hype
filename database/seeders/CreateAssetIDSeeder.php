<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Asset;
use App\Models\SettingsPendapatan;
use Illuminate\Support\Facades\Hash;

class CreateAssetIDSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $dataset_users = User::orderBy('id','ASC')->get();
        foreach($dataset_users as $rowindex){
            $hype_id = $rowindex->hype_id;
            $data_asset = Asset::where('users_id',$rowindex->id)->orderBy('id','ASC')->get();
            $no_asset = 1;
            foreach($data_asset as $rowindex_asset){

                $dataset_code = SettingsPendapatan::first();
                if(!$rowindex_asset->code_asset){
                    Asset::where('id',$rowindex_asset->id)->update(['code_asset'=>$dataset_code->code_asset]);
                }

                $asset_id = $no_asset++;
                if(strlen((string) $hype_id) == 1){
                    $w_hype_id = "0".$hype_id;
                }else{
                    $w_hype_id = $hype_id;
                }

                if(strlen($asset_id) == 1){
                    $w_asset_id = "0".$asset_id;
                }else{
                    $w_asset_id = $asset_id;
                }
                // Asset::where('id',$rowindex->id)->update([
                //     'work_id'=>'HYPE'.$w_hype_id.'-'.'ASSET'.$w_asset_id,'asset_id'=>$asset_id
                // ]);
            }
        }
    }
}
