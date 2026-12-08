<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErisUser extends Model
{
    protected $table = 'tblusers';
    protected $primaryKey = 'USERID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'USERID',
        'FULLNAME',
        'USERNAME',
        'PASS',
        'ROLE',
        'PICLOCATION',
    ];

    protected $hidden = [
        'PASS',
    ];
}
