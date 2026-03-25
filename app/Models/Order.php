<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'ordering_date',
        'delivery_date',    // added delivery_date
        'payment_status',
        'image',
        'note',
        'purchase_price',
        'sale_price',
        'profit',
        'city',
        'customer_phone',
        'status',
    ];

    /**
     * Casts for dates and decimals.
     */
    protected $casts = [
        'ordering_date'   => 'datetime',
        'delivery_date'   => 'datetime', // cast delivery_date to datetime
        'purchase_price'  => 'decimal:2',
        'sale_price'      => 'decimal:2',
        'profit'          => 'decimal:2',
    ];

    /**
     * Automatically calculate profit whenever saving.
     */
    protected static function booted()
    {
        static::saving(function (Order $order) {
            $purchase = $order->purchase_price ?? 0;
            $sale = $order->sale_price ?? 0;
            $order->profit = $sale - $purchase;
        });
    }

    /**
     * Generate the next order number.
     * If $start is provided (e.g. 'E-238'), use it;
     * otherwise increment the last record.
     */
    public static function generateNextNumber($start = null)
    {
        if ($start) {
            return $start;
        }

        $last = static::orderBy('id', 'desc')->first();
        if (! $last) {
            return 'E-001';
        }

        // assumes format "E-123"
        $next = intval(Str::after($last->order_number, 'E-')) + 1;
        return sprintf('E-%03d', $next);
    }
}
