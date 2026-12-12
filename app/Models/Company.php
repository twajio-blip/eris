<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Company extends Authenticatable
{
    protected $table = 'tblcompany';
    protected $primaryKey = 'COMPANYID';

    public $timestamps = false;

    protected $fillable = [
        'COMPANYNAME',
        'COMPANYADDRESS',
        'COMPANYCONTACTNO',
        'COMPANYEMAIL',
        'COMPANYPASSWORD',
        'COMPANYMISSION',
        'COMPANYSTATUS',
    ];

    protected $hidden = [
        'COMPANYPASSWORD',
    ];

    public function getAuthPassword()
    {
        return $this->COMPANYPASSWORD;
    }

    public function jobs()
    {
        return $this->hasMany(Job::class, 'COMPANYID', 'COMPANYID');
    }

    public function scopeActive($query)
    {
        return $query->where('COMPANYSTATUS', 'active');
    }
}