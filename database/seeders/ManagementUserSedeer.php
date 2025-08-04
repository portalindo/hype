<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterAksesLevel;

class ManagementUserSedeer extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $list_data = [
            '/panel/asset/',
            '/panel/users/',
            '/panel/withdraw/permintaan/',
            '/panel/withdraw/dokumen-bukti-transfer/',
            '/panel/withdraw/dokumen-pajak/',
            '/panel/report/withdraw/',
            '/panel/report/pajak/',
            '/panel/report/register/',
            '/panel/report/asset/',
            '/panel/users-management/',
            '/panel/data-param-kontrak/',
            '/panel/settings-code/',
            '/panel/settings-pendapatan/withdraw/',
            '/panel/settings-pendapatan/percent-default/',
            '/panel/settings-pendapatan/percent-composer/',
            '/panel/upload-csv-pendapatan-composer/',
            '/panel/data-website/',
            '/panel/sliders/',
            '/panel/articles/',
            '/panel/videos/'
        ];
    }
}
