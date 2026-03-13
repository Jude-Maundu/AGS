<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobCard extends Model
{
    protected $fillable = [
        'job_number',
        'appointment_id',
        'vehicle_id',
        'technician_id',
        'work_bay_id',
        'service_advisor_id',
        'customer_complaint',
        'technician_notes',
        'internal_notes',
        'diagnosis',
        'start_time',
        'end_time',
        'total_hours',
        'status',
        'quality_check_by',
        'quality_check_time',
        'quality_check_notes',
        'quality_check_status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'quality_check_time' => 'datetime',
        'total_hours' => 'decimal:2',
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function workBay(): BelongsTo
    {
        return $this->belongsTo(WorkBay::class);
    }

    public function serviceAdvisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'service_advisor_id');
    }

    public function qualityChecker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'quality_check_by');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function partUsages(): HasMany
    {
        return $this->hasMany(PartUsage::class);
    }

    public function timeLogs(): HasMany
    {
        return $this->hasMany(TimeLog::class);
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class);
    }

    public function invoiceLineItems(): HasMany
    {
        return $this->hasMany(InvoiceLineItem::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function serviceHistory(): HasMany
    {
        return $this->hasMany(ServiceHistory::class);
    }

    public function workBayUsages(): HasMany
    {
        return $this->hasMany(WorkBay::class, 'current_job_card_id');
    }
}
