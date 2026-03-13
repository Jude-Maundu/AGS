<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Vehicle extends Model
{
    protected $fillable = [
        'registration_number',
        'make',
        'model',
        'year',
        'vin',
        'engine_number',
        'mileage',
        'fuel_type',
        'transmission',
        'color',
        'owner_id',
        'notes',
    ];

    protected $casts = [
        'mileage' => 'decimal:2',
        'year' => 'integer',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function customer(): HasOneThrough
    {
        return $this->hasOneThrough(Customer::class, User::class, 'id', 'user_id', 'owner_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function jobCards(): HasMany
    {
        return $this->hasMany(JobCard::class);
    }

    public function serviceHistories(): HasMany
    {
        return $this->hasMany(ServiceHistory::class);
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    public function compatibleParts(): BelongsToMany
    {
        return $this->belongsToMany(Part::class, 'part_vehicle');
    }

    public function workBays(): HasMany
    {
        return $this->hasMany(WorkBay::class, 'current_vehicle_id');
    }
}
