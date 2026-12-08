<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    protected $table = 'tblfeedback';
    protected $primaryKey = 'FEEDBACKID';
    public $timestamps = false;

    protected $fillable = [
        'APPLICANTID',
        'REGISTRATIONID',
        'FEEDBACK',
    ];

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class, 'APPLICANTID', 'APPLICANTID');
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(JobRegistration::class, 'REGISTRATIONID', 'REGISTRATIONID');
    }
}
