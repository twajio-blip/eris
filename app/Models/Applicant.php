<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Applicant extends Model
{
    protected $table = 'tblapplicants';
    protected $primaryKey = 'APPLICANTID';
    public $timestamps = false;

    protected $fillable = [
        'FNAME',
        'LNAME',
        'MNAME',
        'ADDRESS',
        'SEX',
        'CIVILSTATUS',
        'BIRTHDATE',
        'BIRTHPLACE',
        'AGE',
        'USERNAME',
        'PASS',
        'EMAILADDRESS',
        'CONTACTNO',
        'DEGREE',
        'APPLICANTPHOTO',
        'NATIONALID',
        'APPLICANTSTATUS',
    ];

    protected $hidden = [
        'PASS',
    ];

    protected $casts = [
        'BIRTHDATE' => 'date',
    ];

    public function registrations(): HasMany
    {
        return $this->hasMany(JobRegistration::class, 'APPLICANTID', 'APPLICANTID');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(AttachmentFile::class, 'USERATTACHMENTID', 'APPLICANTID');
    }
}