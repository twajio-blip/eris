<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $table = 'tblcompany';
    protected $primaryKey = 'COMPANYID';
    public $timestamps = false;

    protected $fillable = [
        'COMPANYNAME',
        'COMPANYADDRESS',
        'COMPANYCONTACTNO',
        'COMPANYSTATUS',
        'COMPANYMISSION',
    ];

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class, 'COMPANYID', 'COMPANYID');
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'COMPANYID', 'COMPANYID');
    }
}
