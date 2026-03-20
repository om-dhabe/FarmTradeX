<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderPaymentSummary extends Model
{
    protected $fillable = [
        'order_id',
        'order_total',
        'total_received',
        'balance_due',
        'receipt_count',
        'receivable_status',
        'total_commission',
        'total_payable',
    ];

    protected $casts = [
        'order_total' => 'decimal:2',
        'total_received' => 'decimal:2',
        'balance_due' => 'decimal:2',
        'total_commission' => 'decimal:2',
        'total_payable' => 'decimal:2',
    ];

    /**
     * Get the order this summary belongs to
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
