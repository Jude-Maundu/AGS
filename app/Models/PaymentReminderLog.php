<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentReminderLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'payment_reminder_id',
        'action',
        'details',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Get the payment reminder
     */
    public function reminder(): BelongsTo
    {
        return $this->belongsTo(PaymentReminder::class, 'payment_reminder_id');
    }
}
