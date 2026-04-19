<?php

namespace Domain\Property\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Infrastructure\Persistence\Models\User; // Assuming User model location
use Domain\Category\Models\Category;

class Property extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'type',
        'address',
        'lat',
        'lng',
        'area',
        'bedrooms',
        'bathrooms',
        'status',
        'is_featured',
    ];

    /**
     * Relationship: The agent/owner who listed the property.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: The category of the property (Apartment, Villa, etc.).
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relationship: Images associated with the property.
     */
    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class);
    }

    /**
     * Relationship: Appointments scheduled for this property.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Scope: Filter only available properties.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }
}
