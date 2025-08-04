<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AksesLevel extends Model
{
    use HasFactory;

    protected $table = "akses_level";

    protected $fillable = [
        'users_id',
        'menu',
        'isactive', 'view', 'create', 'update', 'delete'
    ];

    public $timestamps = true;

    public function user() {
        return $this->belongsTo('App\Models\User','users_id','id');
    }

}
