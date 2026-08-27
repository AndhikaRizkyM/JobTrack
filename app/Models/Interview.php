<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_application_id',
        'title',
        'interview_date',
        'interview_type',
        'interviewer',
        'location',
        'meeting_link',
        'notes',
    ];

    protected $casts = [
        'interview_date' => 'datetime',
    ];

    public function jobApplication()
    {
        return $this->belongsTo(JobApplication::class);
    }

    public function getGoogleCalendarUrlAttribute()
    {
        $title = urlencode(($this->jobApplication ? $this->jobApplication->company->name : 'JobTrack') . ' - ' . $this->title);
        $details = urlencode("Wawancara untuk posisi " . ($this->jobApplication ? $this->jobApplication->position : '') . ". Link: " . ($this->meeting_link ?? '-'));
        $location = urlencode($this->meeting_link ?? $this->location ?? 'Online');
        
        $start = $this->interview_date ? $this->interview_date->format('Ymd\THis') : date('Ymd\THis');
        $end = $this->interview_date ? $this->interview_date->copy()->addHour()->format('Ymd\THis') : date('Ymd\THis');

        return "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$title}&dates={$start}/{$end}&details={$details}&location={$location}";
    }

    public function getIcsUrlAttribute()
    {
        return route('interviews.ics', $this->id);
    }
}
