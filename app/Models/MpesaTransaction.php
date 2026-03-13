<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MpesaTransaction extends Model
{
    protected $fillable = [
        'invoice_id',
        'user_id',
        'phone_number',
        'amount',
        'checkout_request_id',
        'request_id',
        'status',
        'mpesa_code',
        'result_description',
        'result_code',
        'api_response',
        'expires_at',
        'completed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'api_response' => 'json',
        'expires_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if transaction has expired
     */
    public function hasExpired(): bool
    {
        return $this->status === 'pending' && $this->expires_at && now()->isAfter($this->expires_at);
    }

    /**
     * Mark transaction as completed
     */
    public function markAsCompleted(string $mpesaCode, ?array $response = null): void
    {
        $this->update([
            'status' => 'completed',
            'mpesa_code' => $mpesaCode,
            'completed_at' => now(),
            'api_response' => $response,
        ]);
    }

    /**
     * Mark transaction as failed
     */
    public function markAsFailed(string $description, int $code = null, ?array $response = null): void
    {
        $this->update([
            'status' => 'failed',
            'result_description' => $description,
            'result_code' => $code,
            'completed_at' => now(),
            'api_response' => $response,
        ]);
    }
}
