<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\SettingsPendapatan;
use Illuminate\Support\Facades\Hash;

class CreateHypeIDSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $dataset_users = User::orderBy('id','ASC')->get();
        $no = 1;
        foreach($dataset_users as $rowindex){
            $hype_id = $no++;
            $dataset_code = SettingsPendapatan::first();
            if(!$rowindex->code_composer){
                User::where('id',$rowindex->id)->update(['code_composer'=>$dataset_code->code_composer]);
            }
            if(!$rowindex->hype_id){
                // User::where('id',$rowindex->id)->update(['hype_id'=>$hype_id]);
            }
        }
    }
}
