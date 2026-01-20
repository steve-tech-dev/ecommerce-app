<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'address_line1',
        'address_line2',
        'address_line3',
        'items_total',
        'delivery_charge',
        'total_price',
        'status',
    ];

    protected $casts = [
        'items_total' => 'decimal:2',
        'delivery_charge' => 'decimal:2',
        'total_price' => 'decimal:2',
        'status' => OrderStatus::class,
    ];

    /**
     * Get the user that owns the order
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the items in the order
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
