<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 
use App\Models\DataWebsite;
use App\Models\DocumentContract;
use App\Models\User;
use App\Models\Asset;
use App\Models\Pendapatan;
use App\Models\Notif;
use App\Models\SettingsPendapatan;
use Illuminate\Support\Facades\Hash;
use DB;
use Mail;
use App\Mail\MailNotify;
use Exception;
use Carbon\Carbon;

class NotifController extends Controller
{
    public function data(Request $req){
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $dataset = Notif::with('from:id,hype_id,code_composer,name,email')->with('to:id,hype_id,code_composer,name,email')->where('isread',0);
        $dataset = $dataset->whereHas('to',function($query) use ($sess_email){
            $query->where('email',$sess_email);
        });
        $dataset = $dataset->orderBy('id','desc')->get();
        foreach($dataset as $rowindex){
            $carbonTime = Carbon::parse($rowindex->created_at)->timezone('Asia/Jakarta');
            $formattedTime = $carbonTime->translatedFormat('l, d F Y | H:i');
            $rowindex['label_date'] = (string)$formattedTime;
        }
        return response()->json([
            'count' => count($dataset),
            'data' => $dataset
        ]);
    }

    public function cleanData(Request $req, $id){
        Notif::where('id',$id)->update([
            'isread' => 1
        ]);
        return response()->json([
            'status' => 200, 'messages' => 'Clean Successfull'
        ]);
    }

    public function cleanAll(Request $req){
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $datauser = User::where('email',$sess_email)->first();
        Notif::where('to',$datauser->id)->update([
            'isread' => 1
        ]);
        return response()->json([
            'status' => 200, 'messages' => 'Clean Successfull'
        ]);
    }
}