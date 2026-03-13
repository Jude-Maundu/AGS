<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PartCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
        'parent_category_id',
    ];

    public function parts(): HasMany
    {
        return $this->hasMany(Part::class, 'category_id');
    }

    public function parentCategory(): BelongsTo
    {
        return $this->belongsTo(PartCategory::class, 'parent_category_id');
    }

    public function childCategories(): HasMany
    {
        return $this->hasMany(PartCategory::class, 'parent_category_id');
    }
}
