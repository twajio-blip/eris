<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'tblcategory';
    protected $primaryKey = 'CATEGORYID';
    public $timestamps = false;

    protected $fillable = [
        'CATEGORY',
    ];
}
