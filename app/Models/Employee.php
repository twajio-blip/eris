<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $table = 'tblemployees';
    protected $primaryKey = 'INCID';
    public $timestamps = false;

    protected $fillable = [
        'EMPLOYEEID',
        'FNAME',
        'LNAME',
        'MNAME',
        'ADDRESS',
        'BIRTHDATE',
        'BIRTHPLACE',
        'AGE',
        'SEX',
        'CIVILSTATUS',
        'TELNO',
        'EMP_EMAILADDRESS',
        'CELLNO',
        'POSITION',
        'WORKSTATS',
        'EMPPHOTO',
        'EMPUSERNAME',
        'EMPPASSWORD',
        'DATEHIRED',
        'COMPANYID',
    ];

    protected $hidden = [
        'EMPPASSWORD',
    ];

    protected $casts = [
        'BIRTHDATE' => 'date',
        'DATEHIRED' => 'date',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'COMPANYID', 'COMPANYID');
    }
}
