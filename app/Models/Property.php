<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'country_id',
        'city_id',
        'address',
        'latitude',
        'longitude',
        'price',
        'currency',
        'bedrooms',
        'bathrooms',
        'area_m2',
        'status',
        'highlight',
        'description',
        'video_url',
        'financing_link_us',
        'published_at',
    ];

    protected $casts = [
        'highlight' => 'boolean',
        'published_at' => 'datetime',
        'price' => 'decimal:2',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'area_m2' => 'decimal:2',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeHighlighted($query)
    {
        return $query->where('highlight', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }
}

