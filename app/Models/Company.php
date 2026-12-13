<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Company extends Authenticatable
{
    protected $table = 'tblcompany';
    protected $primaryKey = 'COMPANYID';

    public $timestamps = false;

    protected $fillable = [
        'COMPANYNAME',
        'COMPANYADDRESS',
        'LOCATIONID',
        'COMPANYCONTACTNO',
        'COMPANYEMAIL',
        'COMPANYPASSWORD',
        'COMPANYMISSION',
        'COMPANYLOGO',
        'COMPANYSTATUS',
    ];

    protected $hidden = [
        'COMPANYPASSWORD',
    ];

    public function getAuthPassword()
    {
        return $this->COMPANYPASSWORD;
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'LOCATIONID', 'LOCATIONID');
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