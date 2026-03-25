<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class HeavyOrder extends Model
{
    protected $fillable = [
        'order_number',
        'order_type',
        'weight',
        'volume',
        'product_type',
        'city',
        'ordering_date',
        'delivery_date',
        'payment_status',
        'image',
        'note',
        'purchase_price',
        'sale_price',
        'customer_phone',
        'status',
    ];

    protected $casts = [
        'ordering_date'  => 'datetime',
        'delivery_date'  => 'datetime',
        'purchase_price' => 'decimal:2',
        'sale_price'     => 'decimal:2',
    ];

    protected static function booted()
    {
        static::saving(function (HeavyOrder $order) {
            if (isset($order->purchase_price) && isset($order->sale_price)) {
                $order->profit = $order->sale_price - $order->purchase_price;
            }
        });
    }

    public static function generateNextNumber()
    {
        $last = static::orderBy('id', 'desc')->first();
        if (!$last || !$last->order_number) return 'ELA-001';

        $next = intval(Str::after($last->order_number, 'ELA-')) + 1;
        return sprintf('ELA-%03d', $next);
    }
}
