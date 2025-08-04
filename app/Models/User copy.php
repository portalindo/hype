<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'hype_id',
        'code_composer',
        'composer_id',
        'name',
        'email',
        'management_fee_percent', 'pph23_percent', 'nppn_percent',
        'email_verified_at',
        'timestamp',
        'password',
        'avatar',
        'remember_token',
        'is_admin', 'level',
        'document',
        'longtext',
        'keyverif',
        'longtext',
        'status',
        'isverif',
        'nama_lengkap',
        'alias',
        'ipi_number',
        'nik',
        'dokumen_ktp',
        'norek',
        'alamat',
        'telp',
        'isnppn',
        'npwp',
        'dokumen_npwp',
        'nama_rek',
        'keyforgotpassword',
        'pragita_composer_id',
        'no_kontrak',
        'hari',
        'tanggal',
        'tempat',
        'bulan',
        'tahun',
        'namabank',
        'cabang',
        'pemilik',
        'tujuan',
        'isverifadmin', 'keterangan', 'document_copy_contract'
    ];

}
