<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\SettingsPendapatan;
use Illuminate\Support\Facades\Hash;

class SettingsPendapatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $dataset_users = User::where('is_admin','<>',1)->get();
        foreach($dataset_users as $rowindex){
            if($rowindex->is_admin != 1){
                $settings_pendapatan = SettingsPendapatan::whereNotNull('id')->first();
                $object_update = [];
                if(!$rowindex->management_fee_percent){
                    $object_update['management_fee_percent'] = $settings_pendapatan->management_fee_percent;
                }
                if(!$rowindex->pph23_percent){
                    $object_update['pph23_percent'] = $settings_pendapatan->pph23_percent;
                }
                if(!$rowindex->nppn_percent){
                    $object_update['nppn_percent'] = $settings_pendapatan->nppn_percent;
                }
                User::where('email',$rowindex->email)->update($object_update);
            }
        }
    }
}
