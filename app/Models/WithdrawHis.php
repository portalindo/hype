<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawHis extends Model
{
    use HasFactory;

    protected $table = "withdraw_his";

    protected $fillable = [
        'pendapatan_id', 'status'
    ];

    public $timestamps = true;

    public function pendapatan() {
        return $this->belongsTo('App\Models\Pendapatan','pendapatan_id','id');
    }
}
