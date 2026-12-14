<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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
        'LOCATION',
        'IS_NEGOTIABLE',
        'EXPERIENCE',
        'AGE_MIN',
        'AGE_MAX',
        'DURATION_EMPLOYEMENT',
        'QUALIFICATION_WORKEXPERIENCE',
        'JOBDESCRIPTION',
        'PREFEREDSEX',
        'SECTOR_VACANCY',
        'JOBSTATUS',
        'ALLOW_PORTAL_APPLY',
        'APPLY_URL',
        'APPLY_EMAIL',
        'DATEPOSTED',
        'STARTTIME',
        'DEADLINE',
    ];

    protected $casts = [
        'DATEPOSTED' => 'datetime',
        'STARTTIME' => 'datetime',
        'DEADLINE' => 'datetime',
        'SALARIES' => 'float',
        'IS_NEGOTIABLE' => 'boolean',
        'ALLOW_PORTAL_APPLY' => 'boolean',
        'AGE_MIN' => 'integer',
        'AGE_MAX' => 'integer',
    ];

    public function allowsPortalApply(): bool
    {
        return $this->ALLOW_PORTAL_APPLY ?? true;
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'COMPANYID', 'COMPANYID');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(JobRegistration::class, 'JOBID', 'JOBID');
    }

    public function isScheduled(): bool
    {
        return $this->STARTTIME !== null && $this->STARTTIME->isFuture();
    }

    public function isExpired(): bool
    {
        return $this->DEADLINE !== null && $this->DEADLINE->isPast();
    }

    public function isVisibleOnPortal(): bool
    {
        return ($this->JOBSTATUS ?? 'active') === 'active'
            && ! $this->isScheduled()
            && ! $this->isExpired()
            && ($this->company === null || $this->company->COMPANYSTATUS === 'active');
    }

    public function scopeVisibleOnPortal(Builder $query): Builder
    {
        return $query
            ->where('JOBSTATUS', 'active')
            ->whereHas('company', fn (Builder $c) => $c->where('COMPANYSTATUS', 'active'))
            ->where(function (Builder $q) {
                $q->whereNull('STARTTIME')
                    ->orWhere('STARTTIME', '<=', now());
            })
            ->where(function (Builder $q) {
                $q->whereNull('DEADLINE')
                    ->orWhere('DEADLINE', '>=', now());
            });
    }
}
