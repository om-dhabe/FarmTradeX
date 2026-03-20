<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'order_status_history';

    protected $fillable = [
        'order_id',
        'old_status',
        'new_status',
        'notes',
        'changed_by',
        'changed_by_type',
    ];

    /**
     * Get the order this history belongs to
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the user who made the change (polymorphic - can be trader or admin)
     */
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'changed_by');
    }

    /**
     * Alias for changedBy relationship (for convenience in views)
     */
    public function trader(): BelongsTo
    {
        return $this->changedBy();
    }

    /**
     * Get formatted status change
     */
    public function getStatusChangeAttribute(): string
    {
        return ($this->old_status ?? 'None') . ' → ' . $this->new_status;
    }

    /**
     * Get actor type label
     */
    public function getActorLabelAttribute(): string
    {
        return match ($this->changed_by_type) {
            'buyer' => 'Buyer',
            'trader' => 'Trader',
            'admin' => 'Admin',
            'system' => 'System',
            default => 'Unknown',
        };
    }

    /**
     * Scope for recent history
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Scope for specific order
     */
    public function scopeForOrder($query, int $orderId)
    {
        return $query->where('order_id', $orderId)->orderBy('created_at', 'desc');
    }
}
