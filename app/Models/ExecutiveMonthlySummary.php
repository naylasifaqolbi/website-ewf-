<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExecutiveMonthlySummary extends Model
{
    protected $table = 'executive_monthly_summaries';

    protected $fillable = [
        'year',
        'month',
        'total_applications',
        'internship_applications',
        'job_applications',
        'pending_applications',
        'in_selection_applications',
        'accepted_applications',
        'rejected_applications',
        'completed_applications',
        'total_vacancies',
        'open_vacancies',
        'closed_vacancies',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'month' => 'integer',
            'total_applications' => 'integer',
            'internship_applications' => 'integer',
            'job_applications' => 'integer',
            'pending_applications' => 'integer',
            'in_selection_applications' => 'integer',
            'accepted_applications' => 'integer',
            'rejected_applications' => 'integer',
            'completed_applications' => 'integer',
            'total_vacancies' => 'integer',
            'open_vacancies' => 'integer',
            'closed_vacancies' => 'integer',
            'processed_at' => 'datetime',
        ];
    }
}
