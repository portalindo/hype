<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithDrawRekap extends Model
{
    use HasFactory;

    protected $table = 'withdraw_rekap';

    protected $fillable = [
        'users_id','status','total_gross_royalti', 'management_fee', 'gross_royalti', 'pph23', 'nppn', 'total_net_royalti', 'dokumen_bukti_transfer', 'dokumen_pajak'
    ];

    public function user() {
        return $this->belongsTo('App\Models\User','users_id','id');
    }

    public $timestamps = true;
}
