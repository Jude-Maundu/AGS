<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Part extends Model
{
    protected $fillable = [
        'part_number',
        'name',
        'description',
        'category_id',
        'supplier_id',
        'manufacturer',
        'unit_price',
        'selling_price',
        'tax_rate',
        'stock_quantity',
        'minimum_stock',
        'maximum_stock',
        'reorder_point',
        'location',
        'compatible_vehicles',
        'is_active',
        'image',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'compatible_vehicles' => 'array',
        'is_active' => 'boolean',
        'stock_quantity' => 'integer',
        'minimum_stock' => 'integer',
        'maximum_stock' => 'integer',
        'reorder_point' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(PartCategory::class, 'category_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function partUsages(): HasMany
    {
        return $this->hasMany(PartUsage::class);
    }

    public function purchaseOrders(): BelongsToMany
    {
        return $this->belongsToMany(PurchaseOrder::class, 'part_purchase_order')
            ->withPivot('quantity', 'unit_price')
            ->withTimestamps();
    }

    public function compatibleVehicles(): BelongsToMany
    {
        return $this->belongsToMany(Vehicle::class, 'part_vehicle');
    }

    public function quoteLineItems(): HasMany
    {
        return $this->hasMany(QuoteLineItem::class);
    }
}
