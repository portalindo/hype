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
use App\Models\UploadCSVLogs;
use Illuminate\Support\Facades\Hash;
use DB;
use Mail;
use App\Mail\MailNotify;
use Exception;
use Carbon\Carbon;

class UploadCSVController extends Controller
{

    function labelPeriode($tahunbulan){
        $tahun = substr($tahunbulan,0,4);
        $bulan = substr($tahunbulan,4,2);
        $label_bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        return $label_bulan[(int)$bulan-1].' '.$tahun;
    }

    public function index(Request $req){
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        if($sess_is_admin != 1){
            toastr()->error('Hanya Bisa Diakses Oleh Admin');
            return redirect()->route('panel.dashboard');
        }
        $datawebsite = DataWebsite::first();
        $object_data = [];
        $object_data['page_title'] = "Import Pendapatan Composer";
        $object_data['datawebsite'] = $datawebsite;
        $tahunbulan = $req->get('tahunbulan',date('Ym'));
        $object_data['tahunbulan'] = $tahunbulan;
        $object_data['periode'] = 'Periode '.$this->labelPeriode($tahunbulan);
        $select_bulan = [
            [
                'key' => '01', 'val' => 'Januari'
            ],[
                'key' => '02', 'val' => 'Februari'
            ],[
                'key' => '03', 'val' => 'Maret'
            ],[
                'key' => '04', 'val' => 'April'
            ],[
                'key' => '05', 'val' => 'Mei'
            ],[
                'key' => '06', 'val' => 'Juni'
            ],[
                'key' => '07', 'val' => 'Juli'
            ],[
                'key' => '08', 'val' => 'Agustus'
            ],[
                'key' => '09', 'val' => 'September'
            ],[
                'key' => '10', 'val' => 'Oktober'
            ],[
                'key' => '11', 'val' => 'November'
            ],[
                'key' => '12', 'val' => 'Desember'
            ]
        ];
        $object_data['select_bulan'] = $select_bulan;
        return view('panel.pages.upload-csv.form',$object_data);
    }

    public function postData(Request $req)
    {

        $sess_email = session()->get('login_panel')['email'];    
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $sess_level = session()->get('login_panel')['level'];
        if($sess_is_admin != 1){
            return response()->json([
                'status' => 500,  'messages' => 'Hanya Bisa Diakses Oleh Admin'
            ]); 
        }

        $tahunbulan = $req->tahunbulan;
        
        $cekdata = Pendapatan::where('tahunbulan',$tahunbulan)->where('status','<>','upload_csv')->count();
        if($cekdata > 0){
            return response()->json([
                'status' => 500,  'messages' => 'Pendapatan Sudah Tersedia, Pada Periode '.$this->labelPeriode($tahunbulan)
            ]);
        }

        $timenow = date('YmdHis');

        $filename = "";
        $file_upload = $req->file('dokumen_csv');
        $file_ext = $file_upload->getClientOriginalExtension();
        $change_name_file = $tahunbulan."__".$timenow.".".$file_ext;
        $destinationPath = 'upload/csv/data';
        $file_upload->move($destinationPath, $change_name_file);
        $filename = $destinationPath.'/'.$change_name_file;
        UploadCSVLogs::where('tahunbulan',$tahunbulan)->delete();
        
        try{

        
            // $path = $req->file('dokumen_csv')->store('uploads');

            // Baca isi file
            $csvData = [];
            // if (($handle = fopen($filename, 'r')) !== false) {
            //     while (($data = fgetcsv($handle, 1000, ',')) !== false) {
            //         $csvData[] = $data;
            //     }
            // }

            if (($handle = fopen($filename, 'r')) !== false) {
                // Ambil baris pertama sebagai header
                if (($headers = fgetcsv($handle, 1000, ',')) !== false) {
                    // Hilangkan karakter BOM dari setiap header
                    $headers = array_map(function($header) {
                        return preg_replace('/^\x{FEFF}/u', '', $header); // Menghapus BOM
                    }, $headers);
            
                    // Proses data berikutnya sebagai isi CSV
                    while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                        $csvData[] = array_combine($headers, $data); // Kombinasikan header dengan isi
                    }
                }
                fclose($handle);
            }

            $filename = "/".$filename;

            $error_key = 0;
            
            $json = [];
            for($key=0;$key<=count($csvData)-1;$key++){

                $getcolumn = $csvData[$key];
                $output_composer_id = @$getcolumn['pgt_composer_id']?@$getcolumn['pgt_composer_id']:@$getcolumn['composer_id'];

                // return response([
                //     'pgt_composer_id' => $output_composer_id,
                //     'data' => $getcolumn,
                //     'status' => 200,
                //     'messages' => 'oke'
                // ]);

                $total_gross_royalti = (double)@$getcolumn['total_net_royalti'];
                $dataset_composer = User::where('pragita_composer_id','LIKE','%'.$output_composer_id.'%')->whereNotNull('pragita_composer_id')->first();
                
                $dataset_pendapatan = Pendapatan::where('pragita_composer_id','LIKE','%'.$output_composer_id.'%')->where('tahunbulan',$tahunbulan);
                $dataset_pendapatan_belum_wd = (clone $dataset_pendapatan)->where('status','upload_csv');
                $dataset_pendapatan_sudah_wd = (clone $dataset_pendapatan)->where('status','<>','upload_csv');

                if(@$dataset_composer->management_fee_percent){
                    $management_fee_percent = $dataset_composer->management_fee_percent;
                }else{
                    $management_fee_percent = 0;
                }

                $management_fee = $total_gross_royalti*($management_fee_percent/100);
                $gross_royalti = $total_gross_royalti-$management_fee;
        

                if(@$dataset_composer->pph23_percent){
                    $pph23_percent = $dataset_composer->pph23_percent;
                }else{
                    $pph23_percent = 0;
                }

                $pph23 = $gross_royalti*($pph23_percent/100);

                if(@$dataset_composer->nppn_percent){
                    $nppn_percent = $dataset_composer->nppn_percent;
                }else{
                    $nppn_percent = 0;
                }
                
                $nppn = $gross_royalti*($nppn_percent/100);
                $total_net_royalti = $gross_royalti-($pph23+$nppn);

                $no = $key+1;
                
                if(!$output_composer_id){
                    $status = 'gagal';
                    $error_key += 1;
                    $description  = 'kolom composer_id Tidak Ditemukan';
                }else{
                    if($dataset_pendapatan_sudah_wd->count() > 0){
                        $status = 'gagal';
                        $error_key += 1;
                        $description = "Composer ID : ".$output_composer_id." Sudah Melakukan WD Pada Periode ".$this->labelPeriode($tahunbulan)." Pada Baris Ke ".$no;
                    }else if(!$dataset_composer){
                        $status = 'gagal';
                        $error_key += 1;
                        $description  = "Composer ID : ".$output_composer_id." Tidak Ditemukan Pada Baris Ke ".$no;
                    }else{
                        $status = 'success';
                        $description = "Composer ID : ".$output_composer_id."  Berhasil Tersimpan Pada Baris Ke ".$no;
                    }
                }
                
                UploadCSVLogs::create([
                    'tahunbulan' => $tahunbulan,
                    'status' => $status,
                    'filename' => $filename,
                    'description' => $description
                ]); 

                if(!$output_composer_id){
                    return response()->json([
                        'status' => 500,  'messages' => $description
                    ]);    
                }

                if($status != 'gagal'){
                    // if($dataset_pendapatan_belum_wd->count() > 0){
                    //     $dataset_pendapatan_belum_wd->update([
                    //         'tahunbulan' => $tahunbulan,
                    //         'pragita_composer_id' => $output_composer_id,
                    //         'total_gross_royalti' => $total_gross_royalti,
                    //         'management_fee_percent' => $management_fee_percent,
                    //         'management_fee' => $management_fee,
                    //         'gross_royalti' => $gross_royalti,
                    //         'pph23_percent' => $pph23_percent,
                    //         'pph23' => $pph23,
                    //         'nppn_percent' => $nppn_percent,
                    //         'nppn' => $nppn,
                    //         'total_net_royalti' => $total_net_royalti,
                    //         'filename' => $filename,
                    //         'description' => $description
                    //     ]);
                    // }else{
                    //     Pendapatan::create([
                    //         'users_id' => $dataset_composer->id,
                    //         'tahunbulan' => $tahunbulan,
                    //         'pragita_composer_id' => $output_composer_id,
                    //         'total_gross_royalti' => $total_gross_royalti,
                    //         'management_fee_percent' => $management_fee_percent,
                    //         'management_fee' => $management_fee,
                    //         'gross_royalti' => $gross_royalti,
                    //         'pph23_percent' => $pph23_percent,
                    //         'pph23' => $pph23,
                    //         'nppn_percent' => $nppn_percent,
                    //         'nppn' => $nppn,
                    //         'total_net_royalti' => $total_net_royalti,
                    //         'filename' => $filename,
                    //         'description' => $description
                    //     ]);
                    // }
                    Pendapatan::create([
                        'users_id' => $dataset_composer->id,
                        'tahunbulan' => $tahunbulan,
                        'pragita_composer_id' => $output_composer_id,
                        'total_gross_royalti' => $total_gross_royalti,
                        'management_fee_percent' => $management_fee_percent,
                        'management_fee' => $management_fee,
                        'gross_royalti' => $gross_royalti,
                        'pph23_percent' => $pph23_percent,
                        'pph23' => $pph23,
                        'nppn_percent' => $nppn_percent,
                        'nppn' => $nppn,
                        'total_net_royalti' => $total_net_royalti,
                        'filename' => $filename,
                        'description' => $description
                    ]);
                }

            }

            if($error_key > 0){
                return response()->json([
                    'status' => 500,  'messages' => 'Terdapat '.$error_key.' Baris yang bermasalah'
                ]); 
            }

            return response()->json([
                'status' => 200,  'messages' => 'Save Successfull'
            ]); 

        } catch (Exception $e) {

            UploadCSVLogs::create([
                'tahunbulan' => $tahunbulan,
                'status' => 'gagal',
                'filename' => $filename,
                'description' => 'Terjadi Kesalahan Pada Internal Server / Pastikan Format CSV Sesuai'
            ]); 

            return response()->json([
                'status' => 500,  'messages' => 'Terjadi Kesalahan Pada Internal Server / Pastikan Format CSV Sesuai'
            ]); 

        }
    }


    public function riwayatTerakhirUpload(Request $req)
    {
        $tahunbulan = $req->get('tahunbulan',date('Ym'));
        $dataset = UploadCSVLogs::where('tahunbulan',$tahunbulan)->whereExists(function ($query) {
            $query->select(DB::raw(1))
                  ->from('pendapatan')
                  ->whereColumn('upload_csv_logs.tahunbulan', 'pendapatan.tahunbulan');
        })->orderBy('id')->get();
        $error_log = 0;
        foreach($dataset as $rowindex){
            if($rowindex->status == 'gagal'){
                $error_log += 1;
            }
            $rowindex['periode'] = $this->labelPeriode($rowindex->tahunbulan);
            $carbonTime = Carbon::parse($rowindex->created_at)->timezone('Asia/Jakarta');
            $formattedTime = $carbonTime->translatedFormat('l, d F Y | H:i');
            $rowindex['label_date'] = (string)$formattedTime;
        }
        return response()->json([
            'label_periode' => $this->labelPeriode($tahunbulan),
            'data' => $dataset, 'error_log' => $error_log
        ]);
    }

    public function hapusPendapatanCSV(Request $req){
        $tahunbulan = $req->tahunbulan;
        UploadCSVLogs::where('tahunbulan',$tahunbulan)->delete();
        $dataset_pendapatan = Pendapatan::where('tahunbulan',$tahunbulan);
        $dataset_pendapatan_belum_wd = (clone $dataset_pendapatan)->where('status','upload_csv');
        $dataset_pendapatan_belum_wd->delete();
        return response()->json([
            'status' => 200,  'messages' => 'Delete Successfull'
        ]); 
    }
    
}