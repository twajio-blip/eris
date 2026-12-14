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
        'FATHER_NAME',
        'MOTHER_NAME',
        'ADDRESS',
        'PERMANENT_ADDRESS',
        'SEX',
        'CIVILSTATUS',
        'RELIGION',
        'BLOOD_GROUP',
        'NATIONALITY',
        'BIRTHDATE',
        'BIRTHPLACE',
        'AGE',
        'USERNAME',
        'PASS',
        'EMAILADDRESS',
        'CONTACTNO',
        'EMERGENCY_CONTACT_NAME',
        'EMERGENCY_CONTACT_NO',
        'DEGREE',
        'EDUCATION_HISTORY',
        'SKILLS',
        'EXPERIENCE_SUMMARY',
        'PORTFOLIO_URL',
        'APPLICANTPHOTO',
        'NATIONALID',
        'APPLICANTSTATUS',
    ];

    protected $hidden = [
        'PASS',
    ];

    protected $casts = [
        'BIRTHDATE' => 'date',
        'EDUCATION_HISTORY' => 'array',
    ];

    /**
     * Compute profile completion percentage and missing items by step.
     *
     * @return array{percentage: int, completed: int, total: int, missing: array<int, array{label: string, step: int}>}
     */
    public function profileStrength(): array
    {
        $educationList = is_array($this->EDUCATION_HISTORY) ? $this->EDUCATION_HISTORY : [];
        $hasEducation = collect($educationList)->contains(
            fn ($item) => is_array($item) && filled($item['level'] ?? null) && filled($item['institution'] ?? null)
        );

        $checks = [
            ['label' => 'Profile Photo', 'step' => 1, 'filled' => filled($this->APPLICANTPHOTO)],
            ['label' => 'Full Name', 'step' => 1, 'filled' => filled($this->FNAME) && filled($this->LNAME)],
            ['label' => "Father's Name", 'step' => 1, 'filled' => filled($this->FATHER_NAME)],
            ['label' => "Mother's Name", 'step' => 1, 'filled' => filled($this->MOTHER_NAME)],
            ['label' => 'Religion', 'step' => 1, 'filled' => filled($this->RELIGION)],
            ['label' => 'Nationality', 'step' => 1, 'filled' => filled($this->NATIONALITY)],
            ['label' => 'Birthplace', 'step' => 1, 'filled' => filled($this->BIRTHPLACE)],
            ['label' => 'National ID', 'step' => 1, 'filled' => filled($this->NATIONALID)],
            ['label' => 'Present Address', 'step' => 2, 'filled' => filled($this->ADDRESS)],
            ['label' => 'Permanent Address', 'step' => 2, 'filled' => filled($this->PERMANENT_ADDRESS)],
            ['label' => 'Emergency Contact', 'step' => 2, 'filled' => filled($this->EMERGENCY_CONTACT_NAME) && filled($this->EMERGENCY_CONTACT_NO)],
            ['label' => 'Full Education Info', 'step' => 3, 'filled' => $hasEducation],
            ['label' => 'Skills', 'step' => 4, 'filled' => filled($this->SKILLS)],
            ['label' => 'Experience Summary', 'step' => 4, 'filled' => filled($this->EXPERIENCE_SUMMARY)],
        ];

        $total = count($checks);
        $completed = collect($checks)->where('filled', true)->count();
        $missing = collect($checks)
            ->where('filled', false)
            ->map(fn ($item) => ['label' => $item['label'], 'step' => $item['step']])
            ->values()
            ->all();

        return [
            'percentage' => $total > 0 ? (int) round(($completed / $total) * 100) : 0,
            'completed' => $completed,
            'total' => $total,
            'missing' => $missing,
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(JobRegistration::class, 'APPLICANTID', 'APPLICANTID');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(AttachmentFile::class, 'USERATTACHMENTID', 'APPLICANTID');
    }
}
