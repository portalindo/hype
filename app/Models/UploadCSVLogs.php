<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UploadCSVLogs extends Model
{
    use HasFactory;

    protected $table = "upload_csv_logs";

    protected $fillable = [
        'id', 'tahunbulan', 'status', 'filename', 'description'
    ];

    public $timestamps = true;

    
}