<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pendapatan;
use Illuminate\Support\Facades\Hash;

class GrabNPPNSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $dataset = Pendapatan::with('user')->get();
        foreach($dataset as $rowindex){
            $gross_royalti = $rowindex->gross_royalti;
            $pph23_percent = $rowindex->pph23_percent;
            $pph23 = $gross_royalti*($rowindex->pph23_percent/100);
            $nppn_percent = $rowindex->nppn_percent;
            $nppn = $gross_royalti*($rowindex->nppn_percent/100);
            $total_net_royalti = $gross_royalti-($pph23+$nppn);

            Pendapatan::where('id',$rowindex->id)->update([
                'nppn_percent' => $nppn_percent,
                'nppn' => $nppn,
                'pph23_percent' => $pph23_percent,
                'pph23' => $pph23,
                'total_net_royalti' => $total_net_royalti
            ]);
        }
    }
}
