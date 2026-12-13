<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    public const STATUSES = [
        'placed',
        'packed',
        'shipped',
        'delivered',
        'cancelled',
    ];

    protected $fillable = [
        'id',
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'address2',
        'city',
        'state',
        'pin',
        'country',
        'notes',
        'shipping_method',
        'payment_method',
        'billing_same',
        'billing',
        'subtotal',
        'shipping',
        'total',
        'status',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'billing_same' => 'boolean',
            'billing' => 'array',
            'subtotal' => 'integer',
            'shipping' => 'integer',
            'total' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
