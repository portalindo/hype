<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParamKontrak extends Model
{
    use HasFactory;

    protected $table = "param_kontrak";

    protected $fillable = [
        'perusahaan','label','image','alamat','no_hp','kode_pos','pemilik','email', 'template_word'
    ];

    public $timestamps = true;
}
