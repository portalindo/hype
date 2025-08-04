<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataWebsite;
use App\Models\DocumentContract;
use App\Models\User;
use App\Models\Asset;
use App\Models\Pendapatan;
use App\Models\SettingsPendapatan;
use App\Models\WithDrawDetail;
use App\Models\WithDrawRekap;

use App\Models\Notif;
use Illuminate\Support\Facades\Hash;
use DB;
use Mail;
use App\Mail\MailNotify;
use Exception;
use Carbon\Carbon;

class WithDrawController extends Controller
{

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
        return $label_bulan[(int)$bulan - 1] . ' ' . $tahun;
    }

    public function permintaan(Request $req)
    {
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $object_data = [];
        $object_data['page_title'] = "Permintaan Withdraw";
        $datawebsite = DataWebsite::first();
        $object_data['datawebsite'] = $datawebsite;
        $setting_pendapatan = SettingsPendapatan::first();
        $object_data['setting_pendapatan'] = $setting_pendapatan;
        if (!$sess_is_admin) {
            if (request()->get('action') == 'request') {
                return view('panel.pages.withdraw.permintaan', $object_data);
            }
        }
        return view('panel.pages.withdraw.permintaan_rekap', $object_data);
    }

    public function dataPermintaanRekap(Request $req)
    {
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $get_id = $req->get('get_id');
        $dataset = WithDrawRekap::with('user:id,name,norek,nama_rek,namabank,cabang,code_composer,hype_id');
        if ($sess_is_admin != 1) {
            $dataset = $dataset->whereHas('user', function ($query) use ($sess_email) {
                $query->where('email', $sess_email);
            });
        }
        $dataset = $dataset->select('withdraw_rekap.id', 'withdraw_rekap.status', 'withdraw_rekap.users_id', 'withdraw_rekap.total_net_royalti');
        $dataset = $dataset->orderBy('withdraw_rekap.id', 'desc');
        if ($get_id) {
            $dataset = $dataset->where('withdraw_rekap.id', $get_id);
        }
        if ($sess_is_admin) {
            $dataset = $dataset->whereIn('withdraw_rekap.status', ['permintaan_wd']);
        } else {
            $dataset = $dataset->whereIn('withdraw_rekap.status', ['upload_csv', 'permintaan_wd', 'tolak_wd']);
        }
        $dataset = $dataset->get();
        $sum_total = 0;
        foreach ($dataset as $rowindex) {
            $carbonTime = Carbon::parse($rowindex->created_at)->timezone('Asia/Jakarta');
            $formattedTime = $carbonTime->translatedFormat('l, d F Y | H:i');
            $rowindex['label_date'] = (string)$formattedTime;
            if (strlen($rowindex->user->hype_id) == 1) {
                $rowindex->user->work_id = $rowindex->user->code_composer . '0' . $rowindex->user->hype_id;
            } else {
                $rowindex->user->work_id = $rowindex->user->code_composer . $rowindex->user->hype_id;
            }
            $sum_total += $rowindex->total_net_royalti;
        }
        return response()->json([
            'rekap' => ['total_net_royalti' => $sum_total],
            'data' => $dataset
        ]);
    }

    public function dataPermintaanDetailRekap(Request $req, $withdraw_rekap_id)
    {
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $dataset = WithDrawDetail::with([
            'pendapatan:id,tahunbulan,users_id,pph23,nppn,total_net_royalti',
            'pendapatan.user:id,hype_id,code_composer,name'
        ]);
        $dataset = $dataset->selectRaw('id,pendapatan_id,created_at,updated_at')->where('withdraw_rekap_id', $withdraw_rekap_id)->get();
        $sum_pph23 = 0;
        $sum_nppn = 0;
        $sum_total_net_royalti = 0;
        foreach ($dataset as $rowindex) {
            $sum_pph23 += $rowindex->pendapatan->pph23;
            $sum_nppn += $rowindex->pendapatan->nppn;
            $sum_total_net_royalti += $rowindex->pendapatan->total_net_royalti;
            $rowindex['periode'] = $this->labelPeriode($rowindex->pendapatan->tahunbulan);
            if (strlen($rowindex->pendapatan->user->hype_id) == 1) {
                $work_id = "0" . $rowindex->pendapatan->user->hype_id;
            } else {
                $work_id = $rowindex->pendapatan->user->hype_id;
            }
            $rowindex['pendapatan']['user']['work_id'] = $rowindex->pendapatan->user->code_composer . $work_id;
        }
        return response()->json([
            'rekap' => [
                'pph23' => $sum_pph23,
                'nppn' => $sum_nppn,
                'total_net_royalti' => $sum_total_net_royalti
            ],
            'data' => $dataset
        ]);
    }

    public function dataPermintaan(Request $req)
    {
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $dataset = Pendapatan::with('user:id,name,norek,nama_rek,namabank,cabang,code_composer,hype_id');
        if ($sess_is_admin != 1) {
            $dataset = $dataset->whereHas('user', function ($query) use ($sess_email) {
                $query->where('email', $sess_email);
            });
        }
        $dataset = $dataset->select('pendapatan.id', 'pendapatan.bukti_wd', 'pendapatan.tahunbulan', 'pendapatan.status', 'pendapatan.users_id', 'pendapatan.total_net_royalti');
        $dataset = $dataset->orderBy('pendapatan.tahunbulan', 'desc');
        $dataset = $dataset->orderBy('pendapatan.id', 'desc');
        if ($sess_is_admin) {
            $dataset = $dataset->whereIn('pendapatan.status', ['permintaan_wd']);
        } else {
            $dataset = $dataset->whereIn('pendapatan.status', ['upload_csv', 'permintaan_wd', 'tolak_wd']);
        }
        $dataset = $dataset->get();
        $sum_total = 0;
        foreach ($dataset as $rowindex) {
            $rowindex->periode = $this->labelPeriode($rowindex->tahunbulan);
            if (strlen($rowindex->user->hype_id) == 1) {
                $rowindex->user->work_id = $rowindex->user->code_composer . '0' . $rowindex->user->hype_id;
            } else {
                $rowindex->user->work_id = $rowindex->user->code_composer . $rowindex->user->hype_id;
            }
            $sum_total += $rowindex->total_net_royalti;
        }
        return response()->json([
            'rekap' => ['total_net_royalti' => $sum_total],
            'data' => $dataset
        ]);
    }


    public function dokumenBuktiTransfer(Request $req)
    {
        $object_data = [];
        $object_data['page_title'] = "Dokumen Bukti Transfer";
        $datawebsite = DataWebsite::first();
        $object_data['datawebsite'] = $datawebsite;
        return view('panel.pages.withdraw.dokumen_bukti_transfer_rekap', $object_data);
    }


    public function dataDokumenBuktiTransferRekap(Request $req)
    {
        $get_id = $req->get('get_id');
        $status = $req->get('status');
        $limit = $req->get('limit', 25);
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $dataset = WithDrawRekap::with('user:id,name,norek,nama_rek,namabank,cabang,code_composer,hype_id');
        if ($sess_is_admin != 1) {
            $dataset = $dataset->whereHas('user', function ($query) use ($sess_email) {
                $query->where('email', $sess_email);
            });
        }
        $dataset = $dataset->select('withdraw_rekap.id', 'withdraw_rekap.dokumen_bukti_transfer', 'withdraw_rekap.status', 'withdraw_rekap.users_id', 'withdraw_rekap.total_net_royalti');
        $dataset = $dataset->orderBy('withdraw_rekap.id', 'desc');
        $dataset = $dataset->whereNotIn('withdraw_rekap.status', ['upload_csv', 'permintaan_wd', 'tolak_wd']);
        if ($get_id) {
            $dataset = $dataset->where('withdraw_rekap.id', $get_id);
        }
        if ($status) {
            if ($status == 'belum_upload') {
                $dataset = $dataset->whereNull('withdraw_rekap.dokumen_bukti_transfer');
            } else {
                $dataset = $dataset->whereNotNull('withdraw_rekap.dokumen_bukti_transfer');
            }
        }
        $alldataset = (clone $dataset)->get();
        $sum_total = 0;
        foreach ($alldataset as $rowindex) {
            if (strlen($rowindex->user->hype_id) == 1) {
                $rowindex->user->work_id = $rowindex->user->code_composer . '0' . $rowindex->user->hype_id;
            } else {
                $rowindex->user->work_id = $rowindex->user->code_composer . $rowindex->user->hype_id;
            }
            $sum_total += $rowindex->total_net_royalti;
        }
        $dataset_paginate = (clone $dataset)->paginate($limit);
        foreach ($dataset_paginate as $rowindex) {
            $carbonTime = Carbon::parse($rowindex->created_at)->timezone('Asia/Jakarta');
            $formattedTime = $carbonTime->translatedFormat('l, d F Y | H:i');
            $rowindex['label_date'] = (string)$formattedTime;
            if (strlen($rowindex->user->hype_id) == 1) {
                $rowindex->user->work_id = $rowindex->user->code_composer . '0' . $rowindex->user->hype_id;
            } else {
                $rowindex->user->work_id = $rowindex->user->code_composer . $rowindex->user->hype_id;
            }
        }
        return response()->json([
            'rekap' => ['total_net_royalti' => $sum_total],
            'table' => $dataset_paginate
        ]);
    }

    public function dataDokumenBuktiTransfer(Request $req)
    {
        $get_id = $req->get('get_id');
        $status = $req->get('status');
        $limit = $req->get('limit', 25);
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $dataset = Pendapatan::with('user:id,name,norek,nama_rek,namabank,cabang,code_composer,hype_id');
        if ($sess_is_admin != 1) {
            $dataset = $dataset->whereHas('user', function ($query) use ($sess_email) {
                $query->where('email', $sess_email);
            });
        }
        $dataset = $dataset->select('pendapatan.id', 'pendapatan.bukti_wd', 'pendapatan.tahunbulan', 'pendapatan.status', 'pendapatan.users_id', 'pendapatan.total_net_royalti');
        $dataset = $dataset->orderBy('pendapatan.tahunbulan', 'desc');
        $dataset = $dataset->orderBy('pendapatan.id', 'desc');
        $dataset = $dataset->whereNotIn('pendapatan.status', ['upload_csv', 'permintaan_wd', 'tolak_wd']);
        if ($get_id) {
            $dataset = $dataset->where('pendapatan.id', $get_id);
        } else {
            if ($status == 'belum_upload') {
                $dataset = $dataset->whereNull('pendapatan.bukti_wd');
            } else {
                $dataset = $dataset->whereNotNull('pendapatan.bukti_wd');
            }
        }
        $alldataset = (clone $dataset)->get();
        $sum_total = 0;
        foreach ($alldataset as $rowindex) {
            $rowindex->periode = $this->labelPeriode($rowindex->tahunbulan);
            if (strlen($rowindex->user->hype_id) == 1) {
                $rowindex->user->work_id = $rowindex->user->code_composer . '0' . $rowindex->user->hype_id;
            } else {
                $rowindex->user->work_id = $rowindex->user->code_composer . $rowindex->user->hype_id;
            }
            $sum_total += $rowindex->total_net_royalti;
        }
        $dataset_paginate = (clone $dataset)->paginate($limit);
        foreach ($dataset_paginate as $rowindex) {
            $rowindex->periode = $this->labelPeriode($rowindex->tahunbulan);
            if (strlen($rowindex->user->hype_id) == 1) {
                $rowindex->user->work_id = $rowindex->user->code_composer . '0' . $rowindex->user->hype_id;
            } else {
                $rowindex->user->work_id = $rowindex->user->code_composer . $rowindex->user->hype_id;
            }
        }
        return response()->json([
            'rekap' => ['total_net_royalti' => $sum_total],
            'table' => $dataset_paginate
        ]);
    }

    public function uploadDokumenBuktiTransfer(Request $req, $id)
    {
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        if ($sess_is_admin != 1) {
            return response()->json([
                'status' => 500,
                'messages' => 'Hanya Dapat Diakses Oleh Admin'
            ]);
        }
        $object_data = [
            'status' => 'bukti_transfer'
        ];
        $save_dokumen_bukti_transfer = null;
        try {
            $required_ext = 'jpg,jpeg,png,pdf';
            if ($req->hasFile('dokumen_bukti_transfer')) {
                if (str_contains($required_ext, @$req->dokumen_bukti_transfer->extension())) {
                    $name_dokumen_bukti_transfer = strtolower('c' . time() . '.' . @$req->dokumen_bukti_transfer->extension());
                    $validate_dokumen_bukti_transfer = $req->validate([
                        'dokumen_bukti_transfer' => 'max:1000',
                    ]);
                    $req->dokumen_bukti_transfer->move(public_path('upload/pendapatan/dokumen_bukti_transfer'), $name_dokumen_bukti_transfer);
                    $save_dokumen_bukti_transfer = '/upload/pendapatan/dokumen_bukti_transfer/' . $name_dokumen_bukti_transfer;
                    $object_data['dokumen_bukti_transfer'] = $save_dokumen_bukti_transfer;
                } else {
                    return response()->json([
                        'status' => 500,
                        'messages' => 'Dokumen Bukti Transfer Harus format :' . $required_ext
                    ]);
                }
            }
        } catch (\Exception $e_dokumen_bukti_transfer) {
            return response()->json([
                'status' => 500,
                'messages' => 'Dokumen Bukti Transfer Size Maksimal 1MB'
            ]);
        }
        WithDrawRekap::where('id', $id)->update($object_data);

        $fromuser = User::where('email', $sess_email)->first();
        $touser = WithDrawRekap::where('id', $id)->first();
        Notif::create([
            'from' => $fromuser->id,
            'to' => $touser->users_id,
            'keterangan' => "Anda Telah Menerima Dokumen Bukti Transfer",
            'url' => '/panel/withdraw/dokumen-bukti-transfer/?id=' . $touser->id
        ]);

        return response()->json([
            'status' => 200,
            'messages' => 'Send Successfull'
        ]);
    }

    public function dokumenPajak(Request $req)
    {
        $object_data = [];
        $object_data['page_title'] = "Dokumen Pajak";
        $datawebsite = DataWebsite::first();
        $object_data['datawebsite'] = $datawebsite;
        return view('panel.pages.withdraw.dokumen_pajak_rekap', $object_data);
    }

    public function dataDokumenPajakRekap(Request $req)
    {
        $get_id = $req->get('get_id');
        $status = $req->get('status');
        $limit = $req->get('limit', 25);
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $dataset = WithDrawRekap::with('user:id,name,norek,nama_rek,namabank,cabang,code_composer,hype_id,npwp,isnppn');
        if ($sess_is_admin != 1) {
            $dataset = $dataset->whereHas('user', function ($query) use ($sess_email) {
                $query->where('email', $sess_email);
            });
        }
        $dataset = $dataset->selectRaw("withdraw_rekap.id,
        withdraw_rekap.dokumen_pajak,
        withdraw_rekap.status,
        withdraw_rekap.users_id,
        withdraw_rekap.pph23,
        withdraw_rekap.nppn");
        $dataset = $dataset->orderBy('withdraw_rekap.id', 'desc');
        $dataset = $dataset->whereNotIn('withdraw_rekap.status', ['upload_csv', 'permintaan_wd', 'tolak_wd']);
        if ($get_id) {
            $dataset = $dataset->where('withdraw_rekap.id', $get_id);
        } else {
            if ($status) {
                if ($status == 'belum_upload') {
                    $dataset = $dataset->whereNull('withdraw_rekap.dokumen_pajak');
                } else {
                    $dataset = $dataset->whereNotNull('withdraw_rekap.dokumen_pajak');
                }
            }
        }
        $alldataset = (clone $dataset)->get();
        $sum_pph23 = 0;
        $sum_nppn = 0;
        $sum_total = 0;
        foreach ($alldataset as $rowindex) {
            if (strlen($rowindex->user->hype_id) == 1) {
                $rowindex->user->work_id = $rowindex->user->code_composer . '0' . $rowindex->user->hype_id;
            } else {
                $rowindex->user->work_id = $rowindex->user->code_composer . $rowindex->user->hype_id;
            }
            $sum_pph23 += $rowindex->pph23;
            $sum_nppn += $rowindex->nppn;
            if ($rowindex->pph23 > 0) {
                $sum_total += $rowindex->pph23;
            } else {
                $sum_total += $rowindex->nppn;
            }
        }
        $dataset_paginate = (clone $dataset)->paginate($limit);
        foreach ($dataset_paginate as $rowindex) {
            $carbonTime = Carbon::parse($rowindex->created_at)->timezone('Asia/Jakarta');
            $formattedTime = $carbonTime->translatedFormat('l, d F Y | H:i');
            $rowindex['label_date'] = (string)$formattedTime;
            if (strlen($rowindex->user->hype_id) == 1) {
                $rowindex->user->work_id = $rowindex->user->code_composer . '0' . $rowindex->user->hype_id;
            } else {
                $rowindex->user->work_id = $rowindex->user->code_composer . $rowindex->user->hype_id;
            }
        }
        return response()->json([
            'rekap' => ['pph23' => $sum_pph23, 'nppn' => $sum_nppn, 'total' => $sum_total],
            'table' => $dataset_paginate
        ]);
    }

    public function dataDokumenPajak(Request $req)
    {
        $get_id = $req->get('get_id');
        $status = $req->get('status');
        $limit = $req->get('limit', 25);
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $dataset = Pendapatan::with('user:id,name,norek,nama_rek,namabank,cabang,code_composer,hype_id');
        if ($sess_is_admin != 1) {
            $dataset = $dataset->whereHas('user', function ($query) use ($sess_email) {
                $query->where('email', $sess_email);
            });
        }
        $dataset = $dataset->selectRaw("pendapatan.id,
        pendapatan.dokumen_pph23,
        pendapatan.tahunbulan,
        pendapatan.status,
        pendapatan.users_id,
        pendapatan.pph23_percent, pendapatan.pph23,
        pendapatan.nppn_percent, pendapatan.nppn");
        $dataset = $dataset->orderBy('pendapatan.tahunbulan', 'desc');
        $dataset = $dataset->orderBy('pendapatan.id', 'desc');
        $dataset = $dataset->whereNotIn('pendapatan.status', ['upload_csv', 'permintaan_wd', 'tolak_wd']);
        if ($get_id) {
            $dataset = $dataset->where('pendapatan.id', $get_id);
        }
        if ($status == 'belum_upload') {
            $dataset = $dataset->whereNull('pendapatan.dokumen_pph23');
        } else {
            $dataset = $dataset->whereNotNull('pendapatan.dokumen_pph23');
        }
        $alldataset = (clone $dataset)->get();
        $sum_pph23 = 0;
        $sum_nppn = 0;
        foreach ($alldataset as $rowindex) {
            $rowindex->periode = $this->labelPeriode($rowindex->tahunbulan);
            if (strlen($rowindex->user->hype_id) == 1) {
                $rowindex->user->work_id = $rowindex->user->code_composer . '0' . $rowindex->user->hype_id;
            } else {
                $rowindex->user->work_id = $rowindex->user->code_composer . $rowindex->user->hype_id;
            }
            $sum_pph23 += $rowindex->pph23;
            $sum_nppn += $rowindex->nppn;
        }
        $dataset_paginate = (clone $dataset)->paginate($limit);
        foreach ($dataset_paginate as $rowindex) {
            $rowindex->periode = $this->labelPeriode($rowindex->tahunbulan);
            if (strlen($rowindex->user->hype_id) == 1) {
                $rowindex->user->work_id = $rowindex->user->code_composer . '0' . $rowindex->user->hype_id;
            } else {
                $rowindex->user->work_id = $rowindex->user->code_composer . $rowindex->user->hype_id;
            }
        }
        return response()->json([
            'rekap' => ['pph23' => $sum_pph23, 'nppn' => $sum_nppn],
            'table' => $dataset_paginate
        ]);
    }

    public function uploadDokumenPajak(Request $req, $id)
    {
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        if ($sess_is_admin != 1) {
            return response()->json([
                'status' => 500,
                'messages' => 'Hanya Dapat Diakses Oleh Admin'
            ]);
        }
        $object_data = [
            'status' => 'bukti_transfer'
        ];
        $save_dokumen_pajak = null;
        try {
            $required_ext = 'jpg,jpeg,png,pdf';
            if ($req->hasFile('dokumen_pajak')) {
                if (str_contains($required_ext, @$req->dokumen_pajak->extension())) {
                    $name_dokumen_pajak = strtolower('c' . time() . '.' . @$req->dokumen_pajak->extension());
                    $validate_dokumen_pajak = $req->validate([
                        'dokumen_pajak' => 'max:1000',
                    ]);
                    $req->dokumen_pajak->move(public_path('upload/pendapatan/dokumen_pajak'), $name_dokumen_pajak);
                    $save_dokumen_pajak = '/upload/pendapatan/dokumen_pajak/' . $name_dokumen_pajak;
                    $object_data['dokumen_pajak'] = $save_dokumen_pajak;
                } else {
                    return response()->json([
                        'status' => 500,
                        'messages' => 'Dokumen Bukti Potong Harus format :' . $required_ext
                    ]);
                }
            }
        } catch (\Exception $e_dokumen_pajak) {
            return response()->json([
                'status' => 500,
                'messages' => 'Dokumen Bukti Potong Size Maksimal 1MB'
            ]);
        }
        WithDrawRekap::where('id', $id)->update($object_data);
        $fromuser = User::where('email', $sess_email)->first();
        $touser = WithDrawRekap::where('id', $id)->first();
        Notif::create([
            'from' => $fromuser->id,
            'to' => $touser->users_id,
            'keterangan' => "Anda Telah Menerima Dokumen Bukti Potong",
            'url' => '/panel/withdraw/dokumen-pajak/?id=' . $touser->id
        ]);

        return response()->json([
            'status' => 200,
            'messages' => 'Send Successfull'
        ]);
    }


    public function postPermintaan(Request $req)
    {
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $datawebsite = DataWebsite::first();

        $ids = $req->input('id');
        if (is_array($ids)) {
            $total_net_royalti_cek = 0;
            foreach ($ids as $id_cek) {
                $dataset_cek = Pendapatan::with('user')->where('id', $id_cek)->first();
                $total_net_royalti_cek += @$dataset_cek->total_net_royalti ? @$dataset_cek->total_net_royalti : 0;
            }

            $setting_pendapatan = SettingsPendapatan::first();

            if ($total_net_royalti_cek != 0) {
                if ($total_net_royalti_cek < @$setting_pendapatan->minimal_withdraw) {
                    return response()->json([
                        'status' => 500,
                        'messages' => 'Minimal Withdraw Adalah ' . number_format(@$setting_pendapatan->minimal_withdraw, 0, ',', '.')
                    ]);
                }
            }
        }


        if ($sess_is_admin == 1) {
            $status = $req->status;
            $cekdata = WithDrawRekap::with('user')->whereIn('id', $ids)->where('status', '<>', 'permintaan_wd')->count();
            if ($cekdata > 0) {
                return response()->json([
                    'status' => 500,
                    'messages' => 'Belum Ada yg melakukan Permintaan Withdraw'
                ]);
            }


            if (is_array($ids)) {

                $fromuser = User::where('email', $sess_email)->first();
                foreach ($ids as $id) {

                    $object_data = [];
                    $object_data['req'] = $req;
                    $object_data['id'] = $id;
                    $object_data['datawebsite'] = $datawebsite;
                    $dataset = WithDrawRekap::with('user')->where('id', $id)->first();
                    $dataset_user = User::where('id', $dataset->users_id)->first();
                    $object_data['dataset_user'] = $dataset_user;
                    $object_data['dataset'] = $dataset;
                    if ($status == 'konfirmasi_wd') {
                        $object_data['subject'] = "Konfirmasi Withdraw - " . $datawebsite->title;
                        $object_data['judul'] = "Konfirmasi Withdraw";
                    } else {
                        $object_data['subject'] = "Withdraw Anda Ditolak - " . $datawebsite->title;
                        $object_data['judul'] = "Withdraw Anda Ditolak";
                    }
                    if (strlen($dataset->user->hype_id) == 1) {
                        $work_id = "0" . $dataset->user->hype_id;
                    } else {
                        $work_id = $dataset->user->hype_id;
                    }
                    $work_id = $dataset->user->code_composer . $work_id;
                    if ($status == 'konfirmasi_wd') {
                        $keterangan =  "Permintaan Withdraw Anda Telah Dikonfirmasi, Silahkan Lihat Permintaan Withdraw Dibawah ini : ";
                    } else {
                        $keterangan =  "Permintaan Withdraw Anda Telah Ditolak, Silahkan Lihat Permintaan Withdraw Dibawah ini : ";
                    }
                    $object_data['keterangan'] = $keterangan;
                    $this->sendEmailToComposer($object_data);

                    $touser = User::where('id', $dataset->users_id)->get();
                    foreach ($touser as $rowindex) {
                        if ($status == 'konfirmasi_wd') {
                            Notif::create([
                                'from' => $fromuser->id,
                                'to' => $rowindex->id,
                                'keterangan' => "Permintaan Withdraw Anda Telah Dikonfirmasi",
                                'url' => '/panel/withdraw/dokumen-bukti-transfer/?id=' . $id
                            ]);
                        } else {
                            Notif::create([
                                'from' => $fromuser->id,
                                'to' => $rowindex->id,
                                'keterangan' => "Permintaan Withdraw Anda Telah Ditolak",
                                'url' => '/panel/withdraw/permintaan/?id=' . $id
                            ]);
                        }
                    }

                    WithDrawRekap::where('id', $id)->update([
                        'status' => $status
                    ]);

                    $dataset_detail = WithDrawDetail::where('withdraw_rekap_id', $id)->get();
                    foreach ($dataset_detail as $rowindex_detail) {
                        Pendapatan::where('id', $rowindex_detail->pendapatan_id)->update([
                            'status' => $status
                        ]);
                    }
                }
            } else {
                return response()->json([
                    'status' => 500,
                    'messages' => 'Withdraw Belum Dipilih'
                ]);
            }

            return response()->json([
                'status' => 200,
                'messages' => 'Send Successfull'
            ]);
        } else {
            $ids = $req->input('id');
            $cekdata = Pendapatan::with('user')->whereIn('id', $ids)->where('status', '<>', 'upload_csv')->where('status', '<>', 'tolak_wd')->count();
            if ($cekdata > 0) {
                return response()->json([
                    'status' => 500,
                    'messages' => 'Anda Sudah Melakukan Withdraw Sebelumnya'
                ]);
            }

            if (is_array($ids)) {
                $total_gross_royalti = 0;
                $management_fee = 0;
                $gross_royalti = 0;
                $pph23 = 0;
                $nppn = 0;
                $total_net_royalti = 0;
                foreach ($ids as $id) {
                    $dataset = Pendapatan::with('user')->where('id', $id)->first();
                    $total_gross_royalti += $dataset->total_gross_royalti;
                    $management_fee += $dataset->management_fee;
                    $gross_royalti += $dataset->gross_royalti;
                    $pph23 += $dataset->pph23;
                    $nppn += $dataset->nppn;
                    $total_net_royalti += $dataset->total_net_royalti;
                }

                $dataset_user = User::where('email', $sess_email)->first();
                $datarekap = WithDrawRekap::create([
                    'users_id' => $dataset_user->id,
                    'status' => 'permintaan_wd',
                    'total_gross_royalti' => $total_gross_royalti,
                    'management_fee' => $management_fee,
                    'gross_royalti' => $gross_royalti,
                    'pph23' => $pph23,
                    'nppn' => $nppn,
                    'total_net_royalti' => $total_net_royalti
                ]);

                foreach ($ids as $id) {
                    WithDrawDetail::create([
                        'pendapatan_id' => $id,
                        'withdraw_rekap_id' => $datarekap->id
                    ]);

                    Pendapatan::where('id', $id)->update([
                        'status' => 'permintaan_wd'
                    ]);
                }

                $object_data = [];
                $object_data['req'] = $req;
                $object_data['id'] = $id;
                $object_data['datawebsite'] = $datawebsite;
                $object_data['dataset_user'] = $dataset_user;
                $object_data['subject'] = "Permintaan Withdraw - " . $datawebsite->title;
                $object_data['judul'] = "Permintaan Withdraw";
                $object_data['keterangan'] = 'Permintaan Withdraw Anda Akan Segera Kami Proses, Silahkan Lihat Permintaan Withdraw Dibawah ini : ';
                $this->sendEmailToComposer($object_data);
                if (strlen($dataset_user->hype_id) == 1) {
                    $work_id = "0" . $dataset_user->hype_id;
                } else {
                    $work_id = $dataset_user->hype_id;
                }
                $work_id = $dataset_user->code_composer . $work_id;
                $keterangan =  "Terdapat Permintaan Withdraw Oleh " . $work_id . " - " . $dataset_user->name . ", Silahkan Lihat Permintaan Withdraw Dibawah ini : ";
                $object_data['keterangan'] = $keterangan;
                $this->sendEmailToAdmin($object_data);

                $fromuser = User::where('email', $sess_email)->first();
                $touser = User::whereIn('level', ['superadmin', 'admin'])->get();

                foreach ($touser as $rowindex) {
                    Notif::create([
                        'from' => $fromuser->id,
                        'to' => $rowindex->id,
                        'keterangan' => "Terdapat Permintaan Withdraw Oleh " . $work_id . " - " . $dataset_user->name,
                        'url' => '/panel/withdraw/permintaan/?id=' . $datarekap->id
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 500,
                    'messages' => 'Withdraw Belum Dipilih'
                ]);
            }

            return response()->json([
                'status' => 200,
                'messages' => 'Send Successfull'
            ]);
        }
    }

    function sendEmailToComposer($object_data)
    {
        $req = $object_data['req'];
        $id = $object_data['id'];
        $datawebsite = $object_data['datawebsite'];
        $dataset_user = $object_data['dataset_user'];
        $subject = $object_data['subject'];
        $judul = $object_data['judul'];
        $keterangan = $object_data['keterangan'];
        $data = [
            'action' => 'permintaan_wd',
            'icon' => url($datawebsite->icon),
            'name' => htmlspecialchars($dataset_user->name),
            'footer' => htmlspecialchars($datawebsite->footer),
            'from_mail' => $dataset_user->email,
            'subject' => $subject,
            'judul' => $judul,
            'keterangan' => htmlspecialchars($keterangan)
        ];
        try {
            Mail::to($dataset_user->email)->send(new MailNotify($data));
            // Mail::to('mahmudin222@gmail.com')->send(new MailNotify($data));
        } catch (Exception $th) {
            return response()->json([
                'status' => 500,
                'messages' => 'Email Gagal Terkirim'
            ]);
        }
    }

    function sendEmailToAdmin($object_data)
    {
        $req = $object_data['req'];
        $id = $object_data['id'];
        $datawebsite = $object_data['datawebsite'];
        $dataset_user = $object_data['dataset_user'];
        $subject = $object_data['subject'];
        $judul = $object_data['judul'];
        $keterangan = $object_data['keterangan'];
        $data = [
            'action' => 'permintaan_wd',
            'icon' => url($datawebsite->icon),
            'name' => htmlspecialchars($dataset_user->name),
            'footer' => htmlspecialchars($datawebsite->footer),
            'from_mail' => $dataset_user->email,
            'subject' => $subject,
            'judul' => $judul,
            'keterangan' => htmlspecialchars($keterangan)
        ];
        try {
            Mail::to('hypepublisherid@gmail.com')->send(new MailNotify($data));
        } catch (Exception $th) {
            return response()->json([
                'status' => 500,
                'messages' => 'Email Gagal Terkirim'
            ]);
        }
    }
}
