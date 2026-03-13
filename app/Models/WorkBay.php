<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkBay extends Model
{
    protected $fillable = [
        'name',
        'bay_number',
        'type',
        'capacity',
        'is_active',
        'current_vehicle_id',
        'current_job_card_id',
        'notes',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'capacity' => 'integer',
        'bay_number' => 'integer',
    ];

    public function currentVehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'current_vehicle_id');
    }

    public function currentJobCard(): BelongsTo
    {
        return $this->belongsTo(JobCard::class, 'current_job_card_id');
    }

    public function jobCards(): HasMany
    {
        return $this->hasMany(JobCard::class);
    }
}
