<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'invoice_id',
        'customer_id',
        'amount',
        'payment_method',
        'transaction_id',
        'reference_number',
        'status',
        'payment_date',
        'reference',  // M-Pesa receipt code (was mpesa_code)
        'card_last_four',
        'bank_name',
        'cheque_number',
        'notes',
        'received_by',
        'recorded_by',
        'checkout_request_id',
        'merchant_request_id',
        'mpesa_phone',
        'paid_at',
        'initiated_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Support legacy mpesa_code attribute, mapping to reference column
     */
    public function getMpesaCodeAttribute()
    {
        return $this->attributes['reference'] ?? null;
    }

    public function setMpesaCodeAttribute($value)
    {
        $this->attributes['reference'] = $value;
    }
}
