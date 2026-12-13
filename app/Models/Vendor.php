<?php

namespace App\Models;

use App\Casts\PgArray;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id',
        'name',
        'tagline',
        'city',
        'story',
        'since',
        'image',
        'specialties',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'specialties' => PgArray::class,
            'sort_order' => 'integer',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
