<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\DataWebsite;
use App\Models\SettingsEmail;

class SettingsEmailController extends Controller
{
    public function index(Request $req)
    {
        $sess_email = session()->get('login_panel')['email'];
        $sess_is_admin = session()->get('login_panel')['is_admin'];
        $datawebsite = DataWebsite::first();
        $object_data = [];
        $object_data['datawebsite'] = $datawebsite;
        $object_data['page_title'] = "Settings Email";
        $data_setting_email = new SettingsEmail;
        $data_setting_email_register = (clone $data_setting_email)->where('apps', 'register');
        $text_register_1 = (clone $data_setting_email_register)->where('param', 'text_register_1')->first();
        $text_register_2 = (clone $data_setting_email_register)->where('param', 'text_register_2')->first();
        $text_register_3 = (clone $data_setting_email_register)->where('param', 'text_register_3')->first();
        $text_register_4 = (clone $data_setting_email_register)->where('param', 'text_register_4')->first();
        $text_register_5 = (clone $data_setting_email_register)->where('param', 'text_register_5')->first();
        $icon_register = (clone $data_setting_email_register)->where('param', 'icon_register')->first();
        $data_register['data'] = [
            'action' => 'edit',
            'icon' => $datawebsite->icon,
            'text_register_1' => $text_register_1,
            'text_register_2' => $text_register_2,
            'text_register_3' => $text_register_3,
            'text_register_4' => $text_register_4,
            'text_register_5' => $text_register_5,
            'icon_register' => $icon_register
        ];
        $object_data['view_register'] = view('emails.registrasi', $data_register);

        $data_setting_email_permintaan_wd = (clone $data_setting_email)->where('apps', 'permintaan_wd');
        $text_permintaan_wd_1 = (clone $data_setting_email_permintaan_wd)->where('param', 'text_permintaan_wd_1')->first();
        $text_permintaan_wd_2 = (clone $data_setting_email_permintaan_wd)->where('param', 'text_permintaan_wd_2')->first();
        $text_permintaan_wd_3 = (clone $data_setting_email_permintaan_wd)->where('param', 'text_permintaan_wd_3')->first();
        $text_permintaan_wd_4 = (clone $data_setting_email_permintaan_wd)->where('param', 'text_permintaan_wd_4')->first();
        $text_permintaan_wd_5 = (clone $data_setting_email_permintaan_wd)->where('param', 'text_permintaan_wd_5')->first();
        $icon_permintaan_wd = (clone $data_setting_email_permintaan_wd)->where('param', 'icon_permintaan_wd')->first();
        $data_permintaan_wd['data'] = [
            'action' => 'edit',
            'icon' => $datawebsite->icon,
            'text_permintaan_wd_1' => $text_permintaan_wd_1,
            'text_permintaan_wd_2' => $text_permintaan_wd_2,
            'text_permintaan_wd_3' => $text_permintaan_wd_3,
            'text_permintaan_wd_4' => $text_permintaan_wd_4,
            'text_permintaan_wd_5' => $text_permintaan_wd_5,
            'icon_permintaan_wd' => $icon_permintaan_wd
        ];
        $object_data['view_permintaan_wd'] = view('emails.permintaan_wd', $data_permintaan_wd);

        return view('panel.pages.settings-email.index', $object_data);
    }

    public function prosesRegister(Request $req)
    {

        $text_register_1 = $req->text_register_1;
        if ($text_register_1) {
            $cekdata1 = SettingsEmail::where('param', 'text_register_1');
            if ($cekdata1->count() > 0) {
                $cekdata1->update([
                    'value' => $text_register_1
                ]);
            } else {
                SettingsEmail::create([
                    'param' => 'text_register_1',
                    'value' => $text_register_1,
                    'type_form' => 'text',
                    'apps' => 'register'
                ]);
            }
        }

        $text_register_2 = $req->text_register_2;
        if ($text_register_2) {
            $cekdata2 = SettingsEmail::where('param', 'text_register_2');
            if ($cekdata2->count() > 0) {
                $cekdata2->update([
                    'value' => $text_register_2
                ]);
            } else {
                SettingsEmail::create([
                    'param' => 'text_register_2',
                    'value' => $text_register_2,
                    'type_form' => 'text',
                    'apps' => 'register'
                ]);
            }
        }

        $text_register_3 = $req->text_register_3;
        if ($text_register_3) {
            $cekdata3 = SettingsEmail::where('param', 'text_register_3');
            if ($cekdata3->count() > 0) {
                $cekdata3->update([
                    'value' => $text_register_3
                ]);
            } else {
                SettingsEmail::create([
                    'param' => 'text_register_3',
                    'value' => $text_register_3,
                    'type_form' => 'text',
                    'apps' => 'register'
                ]);
            }
        }

        $text_register_4 = $req->text_register_4;
        if ($text_register_4) {
            $cekdata4 = SettingsEmail::where('param', 'text_register_4');
            if ($cekdata4->count() > 0) {
                $cekdata4->update([
                    'value' => $text_register_4
                ]);
            } else {
                SettingsEmail::create([
                    'param' => 'text_register_4',
                    'value' => $text_register_4,
                    'type_form' => 'text',
                    'apps' => 'register'
                ]);
            }
        }

        $text_register_5 = $req->text_register_5;
        if ($text_register_5) {
            $cekdata5 = SettingsEmail::where('param', 'text_register_5');
            if ($cekdata5->count() > 0) {
                $cekdata5->update([
                    'value' => $text_register_5
                ]);
            } else {
                SettingsEmail::create([
                    'param' => 'text_register_5',
                    'value' => $text_register_5,
                    'type_form' => 'text',
                    'apps' => 'register'
                ]);
            }
        }

        $save_icon = null;
        try {
            $required_ext = 'jpg,jpeg,png,ico';
            if ($req->hasFile('icon_register')) {
                if (str_contains($required_ext, @$req->icon_register->extension())) {
                    $name_icon = strtolower('icon_register_' . time() . '.' . @$req->icon_register->extension());
                    $validate_icon = $req->validate([
                        'icon' => 'max:500',
                    ]);
                    $req->icon_register->move(public_path('upload/settings_email/register'), $name_icon);
                    $save_icon = '/upload/settings_email/register/' . $name_icon;
                    $cekdataicon = SettingsEmail::where('param', 'icon_register');
                    if ($cekdataicon->count() > 0) {
                        $cekdataicon->update([
                            'value' => $save_icon
                        ]);
                    } else {
                        SettingsEmail::create([
                            'param' => 'icon_register',
                            'value' => $save_icon,
                            'type_form' => 'file',
                            'apps' => 'register'
                        ]);
                    }
                } else {
                    return response()->json([
                        'status' => 500,
                        'messages' => 'Icon Harus format :' . $required_ext
                    ]);
                }
            }
        } catch (\Exception $e_icon) {
            return response()->json([
                'status' => 500,
                'messages' => 'Size Maksimal 500kb'
            ]);
        }

        return response()->json([
            'status' => 200,
            'messages' => 'Save Successfull',
            'save_icon' => @$save_icon
        ]);
    }


    public function prosesPermintaanWD(Request $req)
    {

        $text_permintaan_wd_1 = $req->text_permintaan_wd_1;
        if ($text_permintaan_wd_1) {
            $cekdata1 = SettingsEmail::where('param', 'text_permintaan_wd_1');
            if ($cekdata1->count() > 0) {
                $cekdata1->update([
                    'value' => $text_permintaan_wd_1
                ]);
            } else {
                SettingsEmail::create([
                    'param' => 'text_permintaan_wd_1',
                    'value' => $text_permintaan_wd_1,
                    'type_form' => 'text',
                    'apps' => 'permintaan_wd'
                ]);
            }
        }

        $text_permintaan_wd_2 = $req->text_permintaan_wd_2;
        if ($text_permintaan_wd_2) {
            $cekdata2 = SettingsEmail::where('param', 'text_permintaan_wd_2');
            if ($cekdata2->count() > 0) {
                $cekdata2->update([
                    'value' => $text_permintaan_wd_2
                ]);
            } else {
                SettingsEmail::create([
                    'param' => 'text_permintaan_wd_2',
                    'value' => $text_permintaan_wd_2,
                    'type_form' => 'text',
                    'apps' => 'permintaan_wd'
                ]);
            }
        }

        $text_permintaan_wd_3 = $req->text_permintaan_wd_3;
        if ($text_permintaan_wd_3) {
            $cekdata3 = SettingsEmail::where('param', 'text_permintaan_wd_3');
            if ($cekdata3->count() > 0) {
                $cekdata3->update([
                    'value' => $text_permintaan_wd_3
                ]);
            } else {
                SettingsEmail::create([
                    'param' => 'text_permintaan_wd_3',
                    'value' => $text_permintaan_wd_3,
                    'type_form' => 'text',
                    'apps' => 'permintaan_wd'
                ]);
            }
        }

        $text_permintaan_wd_4 = $req->text_permintaan_wd_4;
        if ($text_permintaan_wd_4) {
            $cekdata4 = SettingsEmail::where('param', 'text_permintaan_wd_4');
            if ($cekdata4->count() > 0) {
                $cekdata4->update([
                    'value' => $text_permintaan_wd_4
                ]);
            } else {
                SettingsEmail::create([
                    'param' => 'text_permintaan_wd_4',
                    'value' => $text_permintaan_wd_4,
                    'type_form' => 'text',
                    'apps' => 'permintaan_wd'
                ]);
            }
        }

        $text_permintaan_wd_5 = $req->text_permintaan_wd_5;
        if ($text_permintaan_wd_5) {
            $cekdata5 = SettingsEmail::where('param', 'text_permintaan_wd_5');
            if ($cekdata5->count() > 0) {
                $cekdata5->update([
                    'value' => $text_permintaan_wd_5
                ]);
            } else {
                SettingsEmail::create([
                    'param' => 'text_permintaan_wd_5',
                    'value' => $text_permintaan_wd_5,
                    'type_form' => 'text',
                    'apps' => 'permintaan_wd'
                ]);
            }
        }

        $save_icon = null;
        try {
            $required_ext = 'jpg,jpeg,png,ico';
            if ($req->hasFile('icon_permintaan_wd')) {
                if (str_contains($required_ext, @$req->icon_permintaan_wd->extension())) {
                    $name_icon = strtolower('icon_permintaan_wd_' . time() . '.' . @$req->icon_permintaan_wd->extension());
                    $validate_icon = $req->validate([
                        'icon' => 'max:500',
                    ]);
                    $req->icon_permintaan_wd->move(public_path('upload/settings_email/permintaan_wd'), $name_icon);
                    $save_icon = '/upload/settings_email/permintaan_wd/' . $name_icon;
                    $cekdataicon = SettingsEmail::where('param', 'icon_permintaan_wd');
                    if ($cekdataicon->count() > 0) {
                        $cekdataicon->update([
                            'value' => $save_icon
                        ]);
                    } else {
                        SettingsEmail::create([
                            'param' => 'icon_permintaan_wd',
                            'value' => $save_icon,
                            'type_form' => 'file',
                            'apps' => 'permintaan_wd'
                        ]);
                    }
                } else {
                    return response()->json([
                        'status' => 500,
                        'messages' => 'Icon Harus format :' . $required_ext
                    ]);
                }
            }
        } catch (\Exception $e_icon) {
            return response()->json([
                'status' => 500,
                'messages' => 'Size Maksimal 500kb'
            ]);
        }

        return response()->json([
            'status' => 200,
            'messages' => 'Save Successfull',
            'save_icon' => @$save_icon
        ]);
    }
}
