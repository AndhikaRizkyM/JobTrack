<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationTimeline extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_application_id',
        'date',
        'title',
        'description',
        'source',
        'attachment_path',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function jobApplication(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class);
    }
}
