<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'country', 'region', 'excerpt', 'description',
        'image_url', 'tag', 'is_featured', 'sort_order', 'latitude', 'longitude',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function tourPackages(): HasMany
    {
        return $this->hasMany(TourPackage::class);
    }
}
