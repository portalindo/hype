<?php

namespace App\Http\Controllers\Panel\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataWebsite;
use App\Models\Pendapatan;
use App\Models\User;
use Carbon\Carbon;
use DB;

class ReportKeuntunganController extends Controller
{
    public function index(Request $req)
    {
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $datawebsite = DataWebsite::first();
        $object_data = [];
        $object_data['page_title'] = "Report Keuntungan Dari Management Fee";
        $object_data['datawebsite'] = $datawebsite;
        $select_bulan = [
            [
                'key' => '01',
                'val' => 'Januari'
            ],
            [
                'key' => '02',
                'val' => 'Februari'
            ],
            [
                'key' => '03',
                'val' => 'Maret'
            ],
            [
                'key' => '04',
                'val' => 'April'
            ],
            [
                'key' => '05',
                'val' => 'Mei'
            ],
            [
                'key' => '06',
                'val' => 'Juni'
            ],
            [
                'key' => '07',
                'val' => 'Juli'
            ],
            [
                'key' => '08',
                'val' => 'Agustus'
            ],
            [
                'key' => '09',
                'val' => 'September'
            ],
            [
                'key' => '10',
                'val' => 'Oktober'
            ],
            [
                'key' => '11',
                'val' => 'November'
            ],
            [
                'key' => '12',
                'val' => 'Desember'
            ]
        ];
        $object_data['select_bulan'] = $select_bulan;

        $action = $req->get('action');

        $tahunbulan = $req->get('tahunbulan', date('Ym'));
        $object_data['periode'] = 'Periode ' . $this->labelPeriode($tahunbulan);
        return view('panel.pages.report.keuntungan.index', $object_data);
    }

    function labelPeriode($tahunbulan)
    {
        $tahun = substr($tahunbulan, 0, 4);
        $bulan = substr($tahunbulan, 4, 2);
        $label_bulan = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];
        return $label_bulan[(int)$bulan - 1];
    }

    function data(Request $req)
    {
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $tahun = $req->get('tahun', date('Y'));
        $bulan_awal = $tahun . $req->get('bulan_awal', date('m'));
        $bulan_akhir = $tahun . $req->get('bulan_akhir', date('m'));
        // DB::statement("SET lc_time_names = 'id_ID'");
        $dataset = new Pendapatan;
        $dataset = $dataset->selectRaw("
            tahunbulan, sum(management_fee) as management_fee
        ");
        $dataset = $dataset->groupBy('tahunbulan');
        $dataset = $dataset->whereBetween('tahunbulan', [$bulan_awal, $bulan_akhir]);
        if ($sess_is_admin != '1') {
            $datauser = User::where('email', $sess_email)->first();
            $users_id = $datauser->id;
            $dataset = $dataset->where('users_id', $users_id);
        }

        $status = $req->get('status');
        if ($status) {
            if ($status == 'konfirmasi_wd') {
                $dataset = $dataset->whereNotIn('status', ['upload_csv', 'permintaan_wd', 'tolak_wd']);
            } else {
                $dataset = $dataset->where('status', $status);
            }
        }

        $dataset = $dataset->get();

        foreach ($dataset as $rowindex) {
            $rowindex['label_periode'] = $this->labelPeriode($rowindex->tahunbulan);
        }

        $object_data = [];
        $object_data['data'] = $dataset;
        if ($bulan_awal == $bulan_akhir) {
            $object_data['label_periode'] = $this->labelPeriode($bulan_awal) . " " . $tahun;
        } else {
            $object_data['label_periode'] = $this->labelPeriode($bulan_awal) . " s/d " . $this->labelPeriode($bulan_akhir) . " " . $tahun;
        }

        return response()->json($object_data);
    }
}
