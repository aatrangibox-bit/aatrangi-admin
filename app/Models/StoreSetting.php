<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $primaryKey = 'key';

    protected $fillable = [
        'key',
        'value',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    public static function meta(): array
    {
        $fallback = [
            'announcement' => '✦ FREE SHIPPING ON ORDERS ABOVE ₹999 ✦',
            'freeShippingAt' => 999,
            'shippingFee' => 79,
            'tagline' => 'Stay Weird. Stay Aatrangi.',
            'inrPerSgd' => 62,
        ];

        $row = static::query()->find('meta');

        return array_merge($fallback, $row?->value ?? []);
    }
}
