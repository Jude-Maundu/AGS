<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'user_id',
        'driver_license',
        'id_number',
        'emergency_contact',
        'preferred_contact_method',
        'newsletter_subscribed',
    ];

    protected $casts = [
        'newsletter_subscribed' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'owner_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'customer_id');
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class, 'customer_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'customer_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'customer_id');
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class, 'customer_id');
    }

    /**
     * Accessor for customer name (from user)
     */
    public function getFirstNameAttribute()
    {
        return $this->user?->name ?? 'N/A';
    }

    public function getLastNameAttribute()
    {
        return ''; // Using single name from User->name
    }

    /**
     * Accessor for customer email (from user)
     */
    public function getEmailAttribute()
    {
        return $this->user?->email ?? 'N/A';
    }

    /**
     * Accessor for customer phone (from user)
     */
    public function getPhoneAttribute()
    {
        return $this->user?->phone ?? 'N/A';
    }

    /**
     * Accessor for customer type
     */
    public function getCustomerTypeAttribute()
    {
        return 'individual'; // default type
    }
}
