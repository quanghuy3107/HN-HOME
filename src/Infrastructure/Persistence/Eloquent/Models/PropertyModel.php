<?php

namespace Src\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyModel extends Model
{
    protected $table = 'properties';

    protected $fillable = [
        'landlord_id',
        'title',
        'description',
        'price',
        'address',
        'type',
        'status',
        'moderation_status',
    ];

    public function images()
    {
        return $this->hasMany(PropertyImageModel::class, 'property_id');
    }

    public function landlord(): BelongsTo
    {
        return $this->belongsTo(UserModel::class, 'landlord_id');
    }

    // Scopes for filtering
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('moderation_status', 'approved')
                     ->where('status', 'available'); // status 'available' nghĩa là chưa thuê/bán
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if (!$keyword) return $query;
        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhere('description', 'like', "%{$keyword}%");
        });
    }

    public function scopeByAddress(Builder $query, ?string $address): Builder
    {
        if (!$address) return $query;
        return $query->where('address', 'like', "%{$address}%");
    }

    public function scopeByPriceRange(Builder $query, ?float $min, ?float $max): Builder
    {
        if ($min !== null) {
            $query->where('price', '>=', $min);
        }
        if ($max !== null) {
            $query->where('price', '<=', $max);
        }
        return $query;
    }
}
