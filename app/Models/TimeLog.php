<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeLog extends Model
{
    protected $fillable = [
        'job_card_id',
        'task_id',
        'technician_id',
        'start_time',
        'end_time',
        'duration_minutes',
        'break_time',
        'billable_hours',
        'rate_per_hour',
        'total_cost',
        'notes',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'duration_minutes' => 'integer',
        'break_time' => 'integer',
        'billable_hours' => 'decimal:2',
        'rate_per_hour' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    public function jobCard(): BelongsTo
    {
        return $this->belongsTo(JobCard::class);
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
}
