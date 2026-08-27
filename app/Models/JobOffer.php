<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOffer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'job_application_id',
        'company_name',
        'position',
        'base_salary',
        'allowances',
        'work_system',
        'location',
        'health_benefit',
        'other_benefits',
        'rating_score',
        'status',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jobApplication()
    {
        return $this->belongsTo(JobApplication::class);
    }

    public function getTotalGrossAttribute()
    {
        return $this->base_salary + $this->allowances;
    }
}
