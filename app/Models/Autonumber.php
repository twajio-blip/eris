<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autonumber extends Model
{
    protected $table = 'tblautonumbers';
    protected $primaryKey = 'AUTOID';
    public $timestamps = false;

    protected $fillable = [
        'AUTOSTART',
        'AUTOEND',
        'AUTOINC',
        'AUTOKEY',
    ];
}
