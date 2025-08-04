<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterAksesLevel extends Model
{
    use HasFactory;

    protected $table = "master_akses_level";

    protected $fillable = [
        'menu',
        'isactive', 'view', 'create', 'update', 'delete'
    ];

    public $timestamps = true;
}
