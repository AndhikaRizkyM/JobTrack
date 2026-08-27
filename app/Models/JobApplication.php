<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'company_id',
        'position',
        'source',
        'job_url',
        'job_type',
        'work_type',
        'salary_range',
        'cv_version',
        'cover_letter',
        'applied_date',
        'deadline',
        'status',
        'priority',
        'notes',
    ];

    protected $casts = [
        'applied_date' => 'date',
        'deadline' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function timelines(): HasMany
    {
        return $this->hasMany(ApplicationTimeline::class)->orderBy('date', 'desc');
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class)->orderBy('interview_date', 'asc');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    public function interviewPreps(): HasMany
    {
        return $this->hasMany(InterviewPrep::class);
    }

    public function jobOffers(): HasMany
    {
        return $this->hasMany(JobOffer::class);
    }
}
