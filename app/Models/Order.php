<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'status',
        'notes',

        // Data pembayaran
        'payment_method',
        'payment_status',
        'payment_proof',
        'payment_verified_at',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'payment_verified_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    // Relasi ke User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke OrderItem
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}