<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    protected $table = 'tbljob';
    protected $primaryKey = 'JOBID';
    public $timestamps = false;

    protected $fillable = [
        'COMPANYID',
        'CATEGORY',
        'OCCUPATIONTITLE',
        'REQ_NO_EMPLOYEES',
        'SALARIES',
        'DURATION_EMPLOYEMENT',
        'QUALIFICATION_WORKEXPERIENCE',
        'JOBDESCRIPTION',
        'PREFEREDSEX',
        'SECTOR_VACANCY',
        'JOBSTATUS',
        'DATEPOSTED',
    ];

    protected $casts = [
        'DATEPOSTED' => 'datetime',
        'SALARIES' => 'float',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'COMPANYID', 'COMPANYID');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(JobRegistration::class, 'JOBID', 'JOBID');
    }
}
