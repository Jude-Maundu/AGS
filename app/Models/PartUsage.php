<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PartUsage extends Model
{
    protected $fillable = [
        'job_card_id',
        'part_id',
        'quantity',
        'unit_price_at_time',
        'total_price',
        'technician_id',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price_at_time' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function jobCard(): BelongsTo
    {
        return $this->belongsTo(JobCard::class);
    }

    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function invoiceLineItems(): HasMany
    {
        return $this->hasMany(InvoiceLineItem::class);
    }
}
