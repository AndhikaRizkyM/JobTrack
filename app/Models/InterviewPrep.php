<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterviewPrep extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'job_application_id',
        'interview_id',
        'title',
        'interviewer_name',
        'interviewer_role',
        'star_situation',
        'star_task',
        'star_action',
        'star_result',
        'technical_notes',
        'questions_to_ask',
        'checklist_items',
    ];

    protected $casts = [
        'checklist_items' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jobApplication()
    {
        return $this->belongsTo(JobApplication::class);
    }

    public function interview()
    {
        return $this->belongsTo(Interview::class);
    }
}
