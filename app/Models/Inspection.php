<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inspection extends Model
{
    protected $fillable = [
        'job_card_id',
        'inspector_id',
        'inspection_type',
        'exterior_condition',
        'interior_condition',
        'tires_condition',
        'fluids_level',
        'lights_check',
        'brakes_check',
        'photos',
        'customer_present',
        'customer_signature',
        'inspector_signature',
        'notes',
    ];

    protected $casts = [
        'exterior_condition' => 'array',
        'interior_condition' => 'array',
        'tires_condition' => 'array',
        'fluids_level' => 'array',
        'lights_check' => 'array',
        'brakes_check' => 'array',
        'photos' => 'array',
        'customer_present' => 'boolean',
    ];

    public function jobCard(): BelongsTo
    {
        return $this->belongsTo(JobCard::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }
}
