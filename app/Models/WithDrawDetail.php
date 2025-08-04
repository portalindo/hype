<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithDrawDetail extends Model
{
    use HasFactory;

    protected $table = 'withdraw_detail';

    protected $fillable = [
        'pendapatan_id','withdraw_rekap_id'
    ];

    public function pendapatan() {
        return $this->belongsTo('App\Models\Pendapatan','pendapatan_id','id');
    }

    public function rekap() {
        return $this->belongsTo('App\Models\WithDrawRekap','withdraw_rekap_id','id');
    }

    public $timestamps = true;
}
