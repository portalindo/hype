<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParamKontrak;

class CreateParamKontrakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $cekdata = ParamKontrak::whereNotNull('id');
        if($cekdata->count() > 0){
            $cekdata->update([
                'perusahaan' => 'PT SWARA SELARAS SEJAHTERA',
                'label' => 'Hype Music Publisher',
                'image' => '',
                'alamat' => 'Jalan Karang Tengah Raya No. 12A, Kecamatan Cilandak, Lebak Bulus, Jakarta Selatan',
                'no_hp' => '085218481818',
                'kode_pos' => '12440',
                'pemilik' => 'YOGA PRATAMA S.kom',
                'email' => 'hypemusicenterprise@gmail.com'
            ]);
        }else{
            ParamKontrak::create([
                'perusahaan' => 'PT SWARA SELARAS SEJAHTERA',
                'label' => 'Hype Music Publisher',
                'image' => '',
                'alamat' => 'Jalan Karang Tengah Raya No. 12A, Kecamatan Cilandak, Lebak Bulus, Jakarta Selatan',
                'no_hp' => '085218481818',
                'kode_pos' => '12440',
                'pemilik' => 'YOGA PRATAMA S.kom',
                'email' => 'hypemusicenterprise@gmail.com'
            ]);
        }
    }
}
