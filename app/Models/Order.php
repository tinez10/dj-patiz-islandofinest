<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'order_number',
    'product_id',
    'product_name',
    'product_price',
    'size',
    'color',
    'quantity',
    'subtotal',
    'delivery_zone_id',
    'delivery_zone_name',
    'delivery_address',
    'delivery_fee',
    'total',
    'customer_name',
    'customer_phone',
    'customer_email',
    'mpesa_phone',
    'mpesa_checkout_request_id',
    'mpesa_merchant_request_id',
    'mpesa_receipt',
    'mpesa_result_code',
    'mpesa_result_desc',
    'status',
    'notes',
    'paid_at',
])]
class Order extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'product_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'quantity' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public static function generateNumber(): string
    {
        do {
            $number = 'IF-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (self::query()->where('order_number', $number)->exists());

        return $number;
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<DeliveryZone, $this>
     */
    public function deliveryZone(): BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}
