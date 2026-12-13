<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'tbllocation';
    protected $primaryKey = 'LOCATIONID';
    public $timestamps = false;

    protected $fillable = [
        'LOCATION',
        'STATUS',
    ];
}