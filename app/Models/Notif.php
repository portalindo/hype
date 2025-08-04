<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notif extends Model
{
    use HasFactory;

    protected $table = "notif";

    protected $fillable = [
        'from', 'to',
        'keterangan', 'url', 'isread'
    ];

    public $timestamps = true;

    public function from() {
        return $this->belongsTo('App\Models\User','from','id');
    }

    public function to() {
        return $this->belongsTo('App\Models\User','to','id');
    }
}
