<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingsEmail extends Model
{
    use HasFactory;

    protected $table = "settings_email";

    protected $fillable = [
        'param', 'value', 'type_form', 'apps'
    ];

    public $timestamps = true;
}
