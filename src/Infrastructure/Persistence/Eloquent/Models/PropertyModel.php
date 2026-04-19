<?php

namespace Src\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;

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
    ];

    public function images()
    {
        return $this->hasMany(PropertyImageModel::class, 'property_id');
    }
}
