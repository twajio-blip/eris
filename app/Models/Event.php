<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'tblevent';
    protected $primaryKey = 'EVENTID';
    public $timestamps = false;

    protected $fillable = [
        'TITLE',
        'CATEGORY',
        'SUMMARY',
        'DESCRIPTION',
        'IMAGE_PATH',
        'LOCATION',
        'IS_FREE',
        'FEE',
        'CONTACT',
        'EVENT_DATE',
        'END_DATE',
        'STATUS',
        'CREATED_AT',
    ];

    protected function casts(): array
    {
        return [
            'IS_FREE'    => 'boolean',
            'FEE'        => 'integer',
            'EVENT_DATE' => 'datetime',
            'END_DATE'   => 'datetime',
            'CREATED_AT' => 'datetime',
        ];
    }
}