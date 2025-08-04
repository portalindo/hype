<?php

namespace App\Http\Controllers\Panel;

use Illuminate\Support\Facades\Hash;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataWebsite;
use App\Models\User;


class UsersManagementController extends Controller
{

    public function index(Request $req)
    {
        $datawebsite = DataWebsite::first();
        $object_data = [];
        $object_data['page_title'] = "Users Management";
        $object_data['datawebsite'] = $datawebsite;
        return view('panel.pages.users_management.index', $object_data);
    }

    public function postData(Request $req)
    {

        $email = $req->email;

        $cekemail = User::where('email', $email)->count();
        if ($cekemail > 0) {
            return response()->json([
                'status' => 500,
                'messages' => 'Email Sudah Tersedia.'
            ]);
        }

        $password = $req->password;
        $ulangi_password = $req->ulangi_password;
        if ($password != $ulangi_password) {
            return response()->json([
                'status' => 500,
                'messages' => 'Password Tidak Valid.'
            ]);
        }

        $object_data = [
            'name' => $req->name,
            'email' => $req->email,
            'password' => Hash::make($ulangi_password),
            'is_admin' => true,
            'level' => $req->level,
            'keyverif' => '-',
            'status' => 1,
            'isverif' => 1,
            'document' => '-',
            'keyforgotpassword' => '-'
        ];

        $save_avatar = null;

        try {
            $required_ext = 'jpg,jpeg,png';
            if ($req->hasFile('avatar')) {
                if (str_contains($required_ext, @$req->avatar->extension())) {
                    $name_avatar = strtolower('avatar_' . time() . '.' . @$req->avatar->extension());
                    $validate_avatar = $req->validate([
                        'avatar' => 'max:500',
                    ]);
                    $req->avatar->move(public_path('upload/users'), $name_avatar);
                    $save_avatar = '/upload/users/' . $name_avatar;
                    $object_data['avatar'] = $save_avatar;
                } else {
                    return response()->json([
                        'status' => 500,
                        'messages' => 'avatar Harus format :' . $required_ext
                    ]);
                }
            } else {
                $save_avatar = '/assets/panel/dist/img/avatar.png';
                $object_data['avatar'] = $save_avatar;
            }
        } catch (\Exception $e_avatar) {
            return response()->json([
                'status' => 500,
                'messages' => 'Size Maksimal 500kb'
            ]);
        }

        User::create($object_data);
        return response()->json([
            'status' => 200,
            'messages' => 'Save Successfull',
            'save_avatar' => @$save_avatar
        ]);
    }

    public function data(Request $req)
    {

        $search = $req->get('search');

        $dataset = User::select('id', 'email', 'name', 'avatar', 'level')->where([
            'is_admin' => true
        ]);

        if (session()->get('login_panel')['level'] == 'admin') {
            $dataset = $dataset->whereIn('level', ['admin']);
        } else if (session()->get('login_panel')['level'] == 'superadmin') {
            $dataset = $dataset->whereIn('level', ['superadmin', 'admin']);
        } else {
            $dataset = $dataset->whereIn('level', ['null']);
        }

        if ($search) {
            $dataset = $dataset->where(function ($query) use ($search) {
                $query->orWhere('email', 'LIKE', '%' . $search . '%')
                    ->orWhere('name', 'LIKE', '%' . $search . '%');
            });
        }

        $dataset = $dataset->orderBy('id', 'DESC');

        $dataset = $dataset->paginate(25);

        return response()->json($dataset);
    }

    public function getContent(Request $req, $id)
    {
        $dataset = Article::where('id', $id)->first();
        return response()->json($dataset);
    }

    public function editData(Request $req, $id)
    {

        $email = $req->email;

        $cekemail = User::where('email', $email)->where('id', '<>', $id)->count();
        if ($cekemail > 0) {
            return response()->json([
                'status' => 500,
                'messages' => 'Email Sudah Tersedia.'
            ]);
        }

        $password = $req->password;
        if ($password) {
            $ulangi_password = @$req->ulangi_password;
            if ($password != $ulangi_password) {
                return response()->json([
                    'status' => 500,
                    'messages' => 'Password Tidak Valid.'
                ]);
            }
        }

        $object_data = [
            'name' => $req->name,
            'email' => $req->email,
            'is_admin' => true,
            'level' => $req->level,
            'keyverif' => '-',
            'status' => 1,
            'isverif' => 1,
            'document' => '-',
            'keyforgotpassword' => '-'
        ];

        if (@$ulangi_password) {
            $object_data['password'] = Hash::make($ulangi_password);
        }
        $save_avatar = null;
        try {
            $required_ext = 'jpg,jpeg,png';
            if ($req->hasFile('avatar')) {
                if (str_contains($required_ext, @$req->avatar->extension())) {
                    $name_avatar = strtolower('avatar_' . time() . '.' . @$req->avatar->extension());
                    $validate_avatar = $req->validate([
                        'avatar' => 'max:500',
                    ]);
                    $req->avatar->move(public_path('upload/users'), $name_avatar);
                    $save_avatar = '/upload/users/' . $name_avatar;
                    $object_data['avatar'] = $save_avatar;
                } else {
                    return response()->json([
                        'status' => 500,
                        'messages' => 'avatar Harus format :' . $required_ext
                    ]);
                }
            }
        } catch (\Exception $e_avatar) {
            return response()->json([
                'status' => 500,
                'messages' => 'Size Maksimal 500kb'
            ]);
        }

        User::where('id', $id)->update($object_data);
        return response()->json([
            'status' => 200,
            'messages' => 'Save Successfull',
            'save_avatar' => @$save_avatar
        ]);
    }

    public function deleteData(Request $req, $id)
    {
        $cekemail = User::where('email', 'hypepublisherid@gmail.com')->where('id', $id)->count();
        if ($cekemail > 0) {
            $object_data = [];
            $object_data['status'] = 500;
            $object_data['messages'] = "Cannot Delete Primary Superuser";
        } else {
            $sess_email = session()->get('login_panel')['email'];
            $cekemail_login = User::where('email', $sess_email)->where('id', $id)->count();
            if ($cekemail_login > 0) {
                $object_data = [];
                $object_data['status'] = 500;
                $object_data['messages'] = "Cannot Delete Users Login Active";
            } else {
                User::where('id', $id)->delete();
                $object_data = [];
                $object_data['status'] = 200;
                $object_data['messages'] = "Delete Successfull";
            }
        }

        return response()->json($object_data);
    }
}
