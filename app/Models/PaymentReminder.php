<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentReminder extends Model
{
    protected $fillable = [
        'invoice_id',
        'customer_id',
        'sent_by',
        'notification_type',
        'status',
        'phone',
        'email',
        'message',
        'sent_at',
        'read_at',
        'failure_reason',
        'retry_count',
        'last_retry_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'read_at' => 'datetime',
        'last_retry_at' => 'datetime',
    ];

    /**
     * Get the invoice associated with the reminder
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Get the customer associated with the reminder
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the user who sent the reminder
     */
    public function sentBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    /**
     * Get the reminder logs
     */
    public function logs(): HasMany
    {
        return $this->hasMany(PaymentReminderLog::class);
    }

    /**
     * Mark reminder as read
     */
    public function markAsRead(): void
    {
        $this->update(['read_at' => now()]);
        $this->logs()->create([
            'action' => 'read',
            'details' => 'Customer viewed payment reminder',
        ]);
    }

    /**
     * Mark reminder as failed
     */
    public function markAsFailed(string $reason): void
    {
        $this->update([
            'status' => 'failed',
            'failure_reason' => $reason,
        ]);
        $this->logs()->create([
            'action' => 'failed',
            'details' => $reason,
        ]);
    }

    /**
     * Mark reminder as sent
     */
    public function markAsSent(): void
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);
        $this->logs()->create([
            'action' => 'sent',
            'details' => 'Payment reminder sent successfully',
        ]);
    }

    /**
     * Check if reminder is overdue for retry
     */
    public function isOverdueForRetry(int $hoursInterval = 24): bool
    {
        return $this->status === 'failed' && 
               (!$this->last_retry_at || $this->last_retry_at->addHours($hoursInterval) < now());
    }
}
