<?php

namespace App\Models;

use App\Casts\PgArray;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id',
        'name',
        'short_desc',
        'description',
        'price',
        'original_price',
        'rating',
        'review_count',
        'sold',
        'created_at',
        'badge',
        'image',
        'gallery',
        'tags',
        'features',
        'specs',
        'perfect_for',
        'categories',
        'for_who',
        'occasions',
        'vendor_id',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'original_price' => 'integer',
            'rating' => 'float',
            'review_count' => 'integer',
            'sold' => 'integer',
            'created_at' => 'date',
            'gallery' => PgArray::class,
            'tags' => PgArray::class,
            'features' => PgArray::class,
            'perfect_for' => PgArray::class,
            'categories' => PgArray::class,
            'for_who' => PgArray::class,
            'occasions' => PgArray::class,
            'specs' => 'array',
        ];
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
