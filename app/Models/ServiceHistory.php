<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceHistory extends Model
{
    protected $fillable = [
        'vehicle_id',
        'job_card_id',
        'service_date',
        'mileage_at_service',
        'service_type',
        'description',
        'technician_id',
        'cost',
        'next_service_due',
        'next_service_mileage',
        'notes',
    ];

    protected $casts = [
        'service_date' => 'date',
        'mileage_at_service' => 'decimal:2',
        'cost' => 'decimal:2',
        'next_service_due' => 'date',
        'next_service_mileage' => 'decimal:2',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function jobCard(): BelongsTo
    {
        return $this->belongsTo(JobCard::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
}
