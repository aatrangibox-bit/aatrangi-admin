<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'name',
        'city',
        'stars',
        'text',
        'featured',
    ];

    protected function casts(): array
    {
        return [
            'stars' => 'integer',
            'featured' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
