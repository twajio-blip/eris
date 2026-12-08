<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttachmentFile extends Model
{
    protected $table = 'tblattachmentfile';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'FILEID',
        'JOBID',
        'FILE_NAME',
        'FILE_LOCATION',
        'USERATTACHMENTID',
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'JOBID', 'JOBID');
    }
}
