<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobRegistration extends Model
{
    protected $table = 'tbljobregistration';
    protected $primaryKey = 'REGISTRATIONID';
    public $timestamps = false;

    protected $fillable = [
        'COMPANYID',
        'JOBID',
        'APPLICANTID',
        'APPLICANT',
        'REGISTRATIONDATE',
        'REMARKS',
        'FILEID',
        'PENDINGAPPLICATION',
        'HVIEW',
        'DATETIMEAPPROVED',
    ];

    protected $casts = [
        'REGISTRATIONDATE' => 'date',
        'DATETIMEAPPROVED' => 'datetime',
        'PENDINGAPPLICATION' => 'boolean',
        'HVIEW' => 'boolean',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'COMPANYID', 'COMPANYID');
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'JOBID', 'JOBID');
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class, 'APPLICANTID', 'APPLICANTID');
    }

    public function attachment(): BelongsTo
    {
        return $this->belongsTo(AttachmentFile::class, 'FILEID', 'FILEID');
    }

    public function latestAttachment(): BelongsTo
    {
        return $this->belongsTo(AttachmentFile::class, 'APPLICANTID', 'USERATTACHMENTID')
            ->orderByDesc('ID');
    }
}