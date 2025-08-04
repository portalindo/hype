<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperUsers extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $dataset = User::where('email','hypepublisherid@gmail.com')->count();
        if($dataset == 0){
            User::create([
                'name' => 'admin', 'email' => 'hypepublisherid@gmail.com', 'password' => Hash::make('p@ssw0rd'), 'avatar' => '/dist/img/avatar5.png', 'is_admin' => true,
                'level' => 'superadmin',
                'keyverif' => '-', 'status' => 1, 'isverif' => 1, 'document' => '-',  'keyforgotpassword' => '-'

            ]);
        }
        User::where('email','hypepublisherid@gmail.com')->update([
            'level' =>  'superadmin',
            'name' => 'Super Admin'
        ]);
    }
}
