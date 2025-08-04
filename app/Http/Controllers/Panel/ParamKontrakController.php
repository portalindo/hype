<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 
use App\Models\DataWebsite;
use App\Models\ParamKontrak;

class ParamKontrakController extends Controller
{
    public function index(Request $req){
        $object_data = [];
        $object_data['page_title'] = "Pihak Pertama Kontrak";
        $datawebsite = DataWebsite::first();
        $object_data['datawebsite'] = $datawebsite;
        $dataparamkontrak = ParamKontrak::first();
        $object_data['dataparamkontrak'] = $dataparamkontrak;
        return view('panel.pages.data-paramkontrak.form',$object_data);
    }

    public function update(Request $req){
        $is_admin = session()->get('login_panel')['is_admin'];
        if($is_admin != '1'){
            return response()->json([
                'status' => 500, 'messages' => 'Hanya Dapat Diakses Oleh Admin'
            ]);
        }

        $object_data = [
            'perusahaan' => $req->perusahaan, 'label' => $req->label, 'alamat' => $req->alamat, 'no_hp' => $req->no_hp, 'kode_pos' => $req->kode_pos, 
            'pemilik' => $req->pemilik, 'email' => $req->email
        ];
        $save_image = null;
        try {
            $required_ext = 'jpg,jpeg,png,ico';
            if($req->hasFile('image')) {
                if (str_contains($required_ext, @$req->image->extension())) { 
                    $name_image = strtolower('image_image_'.time().'.'.@$req->image->extension());  
                    $validate_image = $req->validate([
                        'image' => 'max:500',
                    ]);
                    $req->image->move(public_path('upload/param_kontrak/images'), $name_image);
                    $save_image = '/upload/param_kontrak/images/'.$name_image;
                    $object_data['image'] = $save_image;                    
                }else{
                    return response()->json([
                        'status' => 500, 'messages' => 'image Harus format :'.$required_ext
                    ]);
                }
            }
        } catch (\Exception $e_image) {
            return response()->json([
                'status' => 500, 'messages' => 'Size Maksimal 500kb'
            ]);
        }


        $save_template_word = null;
        try {
            $required_ext = 'docx';
            if($req->hasFile('template_word')) {
                if (str_contains($required_ext, @$req->template_word->extension())) { 
                    $name_template_word = strtolower('template_word_template_word_'.time().'.'.@$req->template_word->extension());  
                    $validate_template_word = $req->validate([
                        'template_word' => 'max:500',
                    ]);
                    $req->template_word->move(public_path('upload/param_kontrak/template'), $name_template_word);
                    $save_template_word = '/upload/param_kontrak/template/'.$name_template_word;
                    $object_data['template_word'] = $save_template_word;                    
                }else{
                    return response()->json([
                        'status' => 500, 'messages' => 'template_word Harus format :'.$required_ext
                    ]);
                }
            }
        } catch (\Exception $e_template_word) {
            return response()->json([
                'status' => 500, 'messages' => 'Size Maksimal 500kb'
            ]);
        }

        ParamKontrak::where('id',1)->update($object_data);
        return response()->json([
            'status' => 200, 'messages' => 'Save Successfull', 'save_image' => @$save_image
        ]);
        
    }
}
