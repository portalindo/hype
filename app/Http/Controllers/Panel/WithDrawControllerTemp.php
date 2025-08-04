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
use App\Models\Notif;
use Illuminate\Support\Facades\Hash;
use DB;
use Mail;
use App\Mail\MailNotify;
use Exception;
use Carbon\Carbon;

class WithDrawController extends Controller
{

    function labelPeriode($tahunbulan){
        $tahun = substr($tahunbulan,0,4);
        $bulan = substr($tahunbulan,4,2);
        $label_bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        return $label_bulan[(int)$bulan-1].' '.$tahun;
    }

    public function permintaan(Request $req){
        $object_data = [];
        $object_data['page_title'] = "Permintaan Withdraw";
        $datawebsite = DataWebsite::first();
        $object_data['datawebsite'] = $datawebsite;
        return view('panel.pages.withdraw.permintaan',$object_data);
    }

    public function dataPermintaan(Request $req){
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $dataset = Pendapatan::with('user:id,name,norek,nama_rek,namabank,cabang,code_composer,hype_id');
        if($sess_is_admin != 1){
            $dataset = $dataset->whereHas('user',function($query) use ($sess_email){
                $query->where('email',$sess_email);
            });
        }
        $dataset = $dataset->select('pendapatan.id','pendapatan.bukti_wd','pendapatan.tahunbulan','pendapatan.status','pendapatan.users_id','pendapatan.total_net_royalti');
        $dataset = $dataset->orderBy('pendapatan.tahunbulan','desc');
        $dataset = $dataset->orderBy('pendapatan.id','desc');
        if($sess_is_admin){
            $dataset = $dataset->whereIn('pendapatan.status',['permintaan_wd']);
        }else{
            $dataset = $dataset->whereIn('pendapatan.status',['upload_csv','permintaan_wd','tolak_wd']);
        }
        $dataset = $dataset->get();
        $sum_total = 0;
        foreach($dataset as $rowindex){
            $rowindex->periode = $this->labelPeriode($rowindex->tahunbulan);
            if(strlen($rowindex->user->hype_id) == 1){
                $rowindex->user->work_id = $rowindex->user->code_composer.'0'.$rowindex->user->hype_id;
            }else{
                $rowindex->user->work_id = $rowindex->user->code_composer.$rowindex->user->hype_id;
            }
            $sum_total += $rowindex->total_net_royalti;
        }
        return response()->json([
            'rekap' => ['total_net_royalti'=>$sum_total],
            'data' => $dataset
        ]);
    }


    public function dokumenBuktiTransfer(Request $req){
        $object_data = [];
        $object_data['page_title'] = "Dokumen Bukti Transfer";
        $datawebsite = DataWebsite::first();
        $object_data['datawebsite'] = $datawebsite;
        return view('panel.pages.withdraw.dokumen_bukti_transfer',$object_data);
    }

    
    public function dataDokumenBuktiTransfer(Request $req){
        $get_id = $req->get('get_id');
        $status = $req->get('status');
        $limit = $req->get('limit',25);
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $dataset = Pendapatan::with('user:id,name,norek,nama_rek,namabank,cabang,code_composer,hype_id');
        if($sess_is_admin != 1){
            $dataset = $dataset->whereHas('user',function($query) use ($sess_email){
                $query->where('email',$sess_email);
            });
        }
        $dataset = $dataset->select('pendapatan.id','pendapatan.bukti_wd','pendapatan.tahunbulan','pendapatan.status','pendapatan.users_id','pendapatan.total_net_royalti');
        $dataset = $dataset->orderBy('pendapatan.tahunbulan','desc');
        $dataset = $dataset->orderBy('pendapatan.id','desc');
        $dataset = $dataset->whereNotIn('pendapatan.status',['upload_csv','permintaan_wd','tolak_wd']);
        if($get_id){
            $dataset = $dataset->where('pendapatan.id',$get_id);
        }
        if($status == 'belum_upload'){
            $dataset = $dataset->whereNull('pendapatan.bukti_wd');
        }else{
            $dataset = $dataset->whereNotNull('pendapatan.bukti_wd');
        }
        $alldataset = (clone $dataset)->get();
        $sum_total = 0;
        foreach($alldataset as $rowindex){
            $rowindex->periode = $this->labelPeriode($rowindex->tahunbulan);
            if(strlen($rowindex->user->hype_id) == 1){
                $rowindex->user->work_id = $rowindex->user->code_composer.'0'.$rowindex->user->hype_id;
            }else{
                $rowindex->user->work_id = $rowindex->user->code_composer.$rowindex->user->hype_id;
            }
            $sum_total += $rowindex->total_net_royalti;
        }
        $dataset_paginate = (clone $dataset)->paginate($limit);
        foreach($dataset_paginate as $rowindex){
            $rowindex->periode = $this->labelPeriode($rowindex->tahunbulan);
            if(strlen($rowindex->user->hype_id) == 1){
                $rowindex->user->work_id = $rowindex->user->code_composer.'0'.$rowindex->user->hype_id;
            }else{
                $rowindex->user->work_id = $rowindex->user->code_composer.$rowindex->user->hype_id;
            }
        }
        return response()->json([
            'rekap' => ['total_net_royalti'=>$sum_total],
            'table' => $dataset_paginate
        ]);
    }

    public function uploadDokumenBuktiTransfer(Request $req, $id){
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        if($sess_is_admin != 1){
            return response()->json([
                'status' => 500, 'messages' => 'Hanya Dapat Diakses Oleh Admin'
            ]);
        }
        $object_data = [
            'status'=>'bukti_transfer'
        ];
        $save_bukti_wd = null;
        try {
            $required_ext = 'jpg,jpeg,png,pdf';
            if($req->hasFile('bukti_wd')) {
                if (str_contains($required_ext, @$req->bukti_wd->extension())) { 
                    $name_bukti_wd = strtolower('c'.time().'.'.@$req->bukti_wd->extension());  
                    $validate_bukti_wd = $req->validate([
                        'bukti_wd' => 'max:1000',
                    ]);
                    $req->bukti_wd->move(public_path('upload/pendapatan/bukti_wd'), $name_bukti_wd);
                    $save_bukti_wd = '/upload/pendapatan/bukti_wd/'.$name_bukti_wd;
                    $object_data['bukti_wd'] = $save_bukti_wd;                    
                }else{
                    return response()->json([
                        'status' => 500, 'messages' => 'Dokumen Bukti Transfer Harus format :'.$required_ext
                    ]);
                }
            }
        } catch (\Exception $e_bukti_wd) {
            return response()->json([
                'status' => 500, 'messages' => 'Dokumen Bukti Transfer Size Maksimal 1MB'
            ]);
        }
        Pendapatan::where('id',$id)->update($object_data);

        $fromuser = User::where('email',$sess_email)->first();
        $touser = Pendapatan::where('id',$id)->first();
        Notif::create([
            'from' => $fromuser->id,
            'to' => $touser->users_id,
            'keterangan' => "Anda Telah Menerima Dokumen Bukti Transfer - Periode ".$this->labelPeriode($touser->tahunbulan),
            'url' => '/panel/withdraw/dokumen-bukti-transfer/?id='.$touser->id
        ]);

        return response()->json([
            'status' => 200, 'messages' => 'Send Successfull'
        ]);

    }

    public function dokumenPajak(Request $req){
        $object_data = [];
        $object_data['page_title'] = "Dokumen Pajak";
        $datawebsite = DataWebsite::first();
        $object_data['datawebsite'] = $datawebsite;
        return view('panel.pages.withdraw.dokumen_pajak',$object_data);
    }

    public function dataDokumenPajak(Request $req){
        $get_id = $req->get('get_id');
        $status = $req->get('status');
        $limit = $req->get('limit',25);
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $dataset = Pendapatan::with('user:id,name,norek,nama_rek,namabank,cabang,code_composer,hype_id');
        if($sess_is_admin != 1){
            $dataset = $dataset->whereHas('user',function($query) use ($sess_email){
                $query->where('email',$sess_email);
            });
        }
        $dataset = $dataset->selectRaw("pendapatan.id,
        pendapatan.dokumen_pph23,
        pendapatan.tahunbulan,
        pendapatan.status,
        pendapatan.users_id,
        pendapatan.pph23_percent, pendapatan.pph23,
        pendapatan.nppn_percent, pendapatan.nppn");
        $dataset = $dataset->orderBy('pendapatan.tahunbulan','desc');
        $dataset = $dataset->orderBy('pendapatan.id','desc');
        $dataset = $dataset->whereNotIn('pendapatan.status',['upload_csv','permintaan_wd','tolak_wd']);
        if($get_id){
            $dataset = $dataset->where('pendapatan.id',$get_id);
        }
        if($status == 'belum_upload'){
            $dataset = $dataset->whereNull('pendapatan.dokumen_pph23');
        }else{
            $dataset = $dataset->whereNotNull('pendapatan.dokumen_pph23');
        }
        $alldataset = (clone $dataset)->get();
        $sum_pph23 = 0;
        $sum_nppn = 0;
        foreach($alldataset as $rowindex){
            $rowindex->periode = $this->labelPeriode($rowindex->tahunbulan);
            if(strlen($rowindex->user->hype_id) == 1){
                $rowindex->user->work_id = $rowindex->user->code_composer.'0'.$rowindex->user->hype_id;
            }else{
                $rowindex->user->work_id = $rowindex->user->code_composer.$rowindex->user->hype_id;
            }
            $sum_pph23 += $rowindex->pph23;
            $sum_nppn += $rowindex->nppn;
        }
        $dataset_paginate = (clone $dataset)->paginate($limit);
        foreach($dataset_paginate as $rowindex){
            $rowindex->periode = $this->labelPeriode($rowindex->tahunbulan);
            if(strlen($rowindex->user->hype_id) == 1){
                $rowindex->user->work_id = $rowindex->user->code_composer.'0'.$rowindex->user->hype_id;
            }else{
                $rowindex->user->work_id = $rowindex->user->code_composer.$rowindex->user->hype_id;
            }
        }
        return response()->json([
            'rekap' => ['pph23'=>$sum_pph23,'nppn'=>$sum_nppn],
            'table' => $dataset_paginate
        ]);
    }

    public function uploadDokumenPajak(Request $req, $id){
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        if($sess_is_admin != 1){
            return response()->json([
                'status' => 500, 'messages' => 'Hanya Dapat Diakses Oleh Admin'
            ]);
        }
        $object_data = [
            'status'=>'bukti_transfer'
        ];
        $save_dokumen_pph23 = null;
        try {
            $required_ext = 'jpg,jpeg,png,pdf';
            if($req->hasFile('dokumen_pph23')) {
                if (str_contains($required_ext, @$req->dokumen_pph23->extension())) { 
                    $name_dokumen_pph23 = strtolower('c'.time().'.'.@$req->dokumen_pph23->extension());  
                    $validate_dokumen_pph23 = $req->validate([
                        'dokumen_pph23' => 'max:1000',
                    ]);
                    $req->dokumen_pph23->move(public_path('upload/pendapatan/dokumen_pph23'), $name_dokumen_pph23);
                    $save_dokumen_pph23 = '/upload/pendapatan/dokumen_pph23/'.$name_dokumen_pph23;
                    $object_data['dokumen_pph23'] = $save_dokumen_pph23;                    
                }else{
                    return response()->json([
                        'status' => 500, 'messages' => 'Dokumen Pajak Harus format :'.$required_ext
                    ]);
                }
            }
        } catch (\Exception $e_dokumen_pph23) {
            return response()->json([
                'status' => 500, 'messages' => 'Dokumen Pajak Size Maksimal 1MB'
            ]);
        }
        Pendapatan::where('id',$id)->update($object_data);
        $fromuser = User::where('email',$sess_email)->first();
        $touser = Pendapatan::where('id',$id)->first();
        Notif::create([
            'from' => $fromuser->id,
            'to' => $touser->users_id,
            'keterangan' => "Anda Telah Menerima Dokumen Bukti Potong - Periode ".$this->labelPeriode($touser->tahunbulan),
            'url' => '/panel/withdraw/dokumen-pajak/?id='.$touser->id
        ]);

        return response()->json([
            'status' => 200, 'messages' => 'Send Successfull'
        ]);

    }


    public function postPermintaan(Request $req){
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $datawebsite = DataWebsite::first();
        if($sess_is_admin == 1){
            $ids = $req->input('id');
            $status = $req->status;
            $cekdata = Pendapatan::with('user')->whereIn('id',$ids)->where('status','<>','permintaan_wd')->count();
            if($cekdata > 0){
                return response()->json([
                    'status' => 500, 'messages' => 'Belum Ada yg melakukan Permintaan Withdraw'
                ]);
            }
            if (is_array($ids)) {
                $fromuser = User::where('email',$sess_email)->first();
                foreach ($ids as $id) {
                    $object_data = [];
                    $object_data['req'] = $req;
                    $object_data['id'] = $id;
                    $object_data['datawebsite'] = $datawebsite;
                    $dataset = Pendapatan::with('user')->where('id',$id)->first();
                    $object_data['dataset'] = $dataset;
                    if($status == 'konfirmasi_wd'){
                        $object_data['subject'] = "Konfirmasi Withdraw Periode ".$this->labelPeriode($dataset->tahunbulan)." - ".$datawebsite->title;
                        $object_data['judul'] = "Konfirmasi Withdraw Periode ".$this->labelPeriode($dataset->tahunbulan);
                    }else{
                        $object_data['subject'] = "Withdraw Anda Ditolak Periode ".$this->labelPeriode($dataset->tahunbulan)." - ".$datawebsite->title;
                        $object_data['judul'] = "Withdraw Anda Ditolak Periode ".$this->labelPeriode($dataset->tahunbulan);
                    }
                    if(strlen($dataset->user->hype_id) == 1){
                        $work_id = "0".$dataset->user->hype_id;
                    }else{
                        $work_id = $dataset->user->hype_id;
                    }
                    $work_id = $dataset->user->code_composer.$work_id;
                    if($status == 'konfirmasi_wd'){
                        $keterangan =  "Permintaan Withdraw Anda Telah Dikonfirmasi, Silahkan Lihat Permintaan Withdraw Dibawah ini : ";
                    }else{
                        $keterangan =  "Permintaan Withdraw Anda Telah Ditolak, Silahkan Lihat Permintaan Withdraw Dibawah ini : ";
                    }
                    $object_data['keterangan'] = $keterangan;
                    $this->sendEmailToComposer($object_data);
                    Pendapatan::where('id',$id)->update([
                        'status' => $status
                    ]);
                    $touser = User::where('id',$dataset->users_id)->get();
                    foreach($touser as $rowindex){
                        Notif::create([
                            'from' => $fromuser->id,
                            'to' => $rowindex->id,
                            'keterangan' => "Permintaan Withdraw Anda Telah Ditolak - Periode ".$this->labelPeriode($dataset->tahunbulan),
                            'url' => '/panel/withdraw/permintaan/'
                        ]);
                    }
                }
            }else{
                return response()->json([
                    'status' => 500, 'messages' => 'Withdraw Belum Dipilih'
                ]);
            }
            
            return response()->json([
                'status' => 200, 'messages' => 'Send Successfull'
            ]);
            
        }else{
            $ids = $req->input('id');
            $cekdata = Pendapatan::with('user')->whereIn('id',$ids)->where('status','<>','upload_csv')->where('status','<>','tolak_wd')->count();
            if($cekdata > 0){
                return response()->json([
                    'status' => 500, 'messages' => 'Anda Sudah Melakukan Withdraw Sebelumnya'
                ]);
            }
            if (is_array($ids)) {
                $total_gross_royalti = 0;
                $management_fee = 0;
                $gross_royalti = 0;
                $gross_royalti = 0;
                foreach ($ids as $id) {
                    $object_data = [];
                    $object_data['req'] = $req;
                    $object_data['id'] = $id;
                    $object_data['datawebsite'] = $datawebsite;
                    $dataset = Pendapatan::with('user')->where('id',$id)->first();
                    $object_data['dataset'] = $dataset;
                    $object_data['subject'] = "Permintaan Withdraw Periode ".$this->labelPeriode($dataset->tahunbulan)." - ".$datawebsite->title;
                    $object_data['judul'] = "Permintaan Withdraw Periode ".$this->labelPeriode($dataset->tahunbulan);
                    $object_data['keterangan'] = 'Permintaan Withdraw Anda Akan Segera Kami Proses, Silahkan Lihat Permintaan Withdraw Dibawah ini : ';
                    $this->sendEmailToComposer($object_data);
                    if(strlen($dataset->user->hype_id) == 1){
                        $work_id = "0".$dataset->user->hype_id;
                    }else{
                        $work_id = $dataset->user->hype_id;
                    }
                    $work_id = $dataset->user->code_composer.$work_id;
                    $keterangan =  "Terdapat Permintaan Withdraw Oleh ".$work_id." - ".$dataset->user->name.", Silahkan Lihat Permintaan Withdraw Dibawah ini : ";
                    $object_data['keterangan'] = $keterangan;
                    $this->sendEmailToAdmin($object_data);
                    Pendapatan::where('id',$id)->update([
                        'status' => 'permintaan_wd'
                    ]);
                }
                $fromuser = User::where('email',$sess_email)->first();
                $touser = User::whereIn('level',['superadmin','admin'])->get();
                foreach($touser as $rowindex){
                    Notif::create([
                        'from' => $fromuser->id,
                        'to' => $rowindex->id,
                        'keterangan' => "Terdapat Permintaan Withdraw Oleh ".$work_id." - ".$dataset->user->name." - Periode ".$this->labelPeriode($dataset->tahunbulan),
                        'url' => '/panel/withdraw/permintaan/'
                    ]);
                }
            }else{
                return response()->json([
                    'status' => 500, 'messages' => 'Withdraw Belum Dipilih'
                ]);
            }
            
            return response()->json([
                'status' => 200, 'messages' => 'Send Successfull'
            ]);
        }
    }

    function sendEmailToComposer($object_data){
        $req = $object_data['req'];
        $id = $object_data['id'];
        $datawebsite = $object_data['datawebsite'];
        $dataset = $object_data['dataset'];
        $subject = $object_data['subject'];
        $judul = $object_data['judul'];
        $keterangan = $object_data['keterangan'];
        $data = [
            'action' => 'permintaan_wd', 'icon' => url($datawebsite->icon), 
            'name' => htmlspecialchars($dataset->user->name), 
            'footer' => htmlspecialchars($datawebsite->footer),
            'from_mail' => $dataset->user->email,
            'subject' => $subject,
            'judul' => $judul,
            'keterangan' => htmlspecialchars($keterangan)
        ];
        try {
            // Mail::to($dataset->user->email)->send(new MailNotify($data));
            Mail::to('mahmudin222@gmail.com')->send(new MailNotify($data));
        } catch (Exception $th) {
            return response()->json([
                'status' => 500, 'messages' => 'Email Gagal Terkirim'
            ]);
        }
    }

    function sendEmailToAdmin($object_data){
        $req = $object_data['req'];
        $id = $object_data['id'];
        $datawebsite = $object_data['datawebsite'];
        $dataset = $object_data['dataset'];
        $subject = $object_data['subject'];
        $judul = $object_data['judul'];
        $keterangan = $object_data['keterangan'];
        $data = [
            'action' => 'permintaan_wd', 'icon' => url($datawebsite->icon), 
            'name' => htmlspecialchars($dataset->user->name), 
            'footer' => htmlspecialchars($datawebsite->footer),
            'from_mail' => $dataset->user->email,
            'subject' => $subject,
            'judul' => $judul,
            'keterangan' => htmlspecialchars($keterangan)
        ];
        try {
            Mail::to('hypepublisherid@gmail.com')->send(new MailNotify($data));
        } catch (Exception $th) {
            return response()->json([
                'status' => 500, 'messages' => 'Email Gagal Terkirim'
            ]);
        }
    }

    
}
