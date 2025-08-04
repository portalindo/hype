<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Asset;

class AuthPanel
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (session()->get("login_panel")) {
            $is_admin = session()->get('login_panel')['is_admin'];
            $datauser = User::where('email', session()->get('login_panel')['email'])->where('isverif', 1)->first();
            $dataaset = Asset::where('users_id', @$datauser->id)->first();


            if (request()->segment(2) == 'users-management') {
                if (@session()->get('login_panel')['level'] != 'superadmin' && @session()->get('login_panel')['level'] != 'admin') {
                    toastr()->error('Hanya Dapat Diakses Oleh Superadmin');
                    return redirect()->route('panel.dashboard');
                }
            }

            if ($is_admin == false) {
                if (request()->segment(2) != 'logout') {
                    if (!$datauser) {
                        toastr()->error('Akun Anda Belum Diverifikasi Email');
                        return redirect()->route('panel.logout');
                    }
                }
                if (request()->segment(2) != 'myprofile' and request()->segment(2) != 'logout' and request()->segment(2) != 'edit-profile' and request()->segment(2) != 'notif' and request()->segment(2) != 'login') {
                    // if(!$datauser->tempat or !$datauser->alamat or !$datauser->alias or !$datauser->telp or !$datauser->telp or !$datauser->nik or !$datauser->dokumen_ktp or !$datauser->npwp or !$datauser->dokumen_npwp or !$datauser->cabang or !$datauser->namabank or !$datauser->norek or !$datauser->nama_rek or !@$dataaset->title or (!@$dataaset->notasi and !@$dataaset->lirik) or !@$dataaset->performer or (!@$dataaset->isrc and !@$dataaset->link_youtube_official and !@$dataaset->link_youtube_others)){
                    //     return redirect()->route('panel.myprofile');
                    // }
                    $dataset_verif = User::where('email', session()->get('login_panel')['email'])->where('isverif', 1)->first();

                    if ($dataset_verif) {
                        if ($dataset_verif->isverifadmin == 1) {

                            if (request()->segment(2) == 'data-website' or request()->segment(2) == 'sliders' or request()->segment(2) == 'articles' or request()->segment(2) == 'videos' or request()->segment(2) == 'settings-pendapatan') {
                                toastr()->error('Hanya Bisa Diakses Oleh Admin');
                                return redirect()->route('panel.dashboard');
                            }

                            if (request()->segment(3) == 'data-website' or request()->segment(3) == 'sliders' or request()->segment(3) == 'articles' or request()->segment(3) == 'videos' or request()->segment(3) == 'settings-pendapatan') {
                                toastr()->error('Hanya Bisa Diakses Oleh Admin');
                                return redirect()->route('panel.dashboard');
                            }
                            return $next($request);
                        } else if ($dataset_verif->isverifadmin == -1) {
                            toastr()->warning('Akun Anda Tidak Terverifikasi');
                            return redirect()->route('panel.myprofile', ['action' => 'reload']);
                        } else {
                            toastr()->warning('Akun Anda Sudah Terverifikasi Email, Sedang Menunggu Verifikasi Oleh Admin');
                            return redirect()->route('panel.myprofile', ['action' => 'reload']);
                        }
                    } else {
                        if ($dataset_verif->isverifadmin !== 1) {
                            toastr()->warning('Selamat! Anda Telah Terdaftar, Untuk Mengaktivasi Akun Anda Klik link aktivasi');
                            return redirect()->route('panel.myprofile', ['action' => 'reload']);
                        }
                    }
                }
            }
            return $next($request);
        }
        return redirect()->route('panel.login');
    }
}
