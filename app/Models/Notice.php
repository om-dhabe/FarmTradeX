<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'content',
        'type',
        'priority',
        'trader_id',
        'buyer_id',
        'is_active',
        'published_at',
        'expires_at',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Get the trader (for individual notices)
     */
    public function trader(): BelongsTo
    {
        return $this->belongsTo(Trader::class);
    }

    /**
     * Get the buyer (for individual notices)
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    /**
     * Get the admin who created the notice
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'created_by');
    }

    /**
     * Get all read records for this notice
     */
    public function reads(): HasMany
    {
        return $this->hasMany(NoticeRead::class);
    }

    /**
     * Scope for active notices
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Scope for general notices
     */
    public function scopeGeneral($query)
    {
        return $query->where('type', 'general');
    }

    /**
     * Scope for individual notices
     */
    public function scopeIndividual($query)
    {
        return $query->where('type', 'individual');
    }

    /**
     * Scope for high priority notices
     */
    public function scopeHighPriority($query)
    {
        return $query->where('priority', 'high');
    }

    /**
     * Scope for published notices
     */
    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Check if notice is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Check if notice has been read by a trader
     */
    public function hasBeenReadBy(int $traderId): bool
    {
        return $this->reads()->where('trader_id', $traderId)->exists();
    }

    /**
     * Check if notice has been read by a buyer
     */
    public function hasBeenReadByBuyer(int $buyerId): bool
    {
        return $this->reads()->where('buyer_id', $buyerId)->exists();
    }

    /**
     * Mark as read by a trader
     */
    public function markAsReadBy(int $traderId): void
    {
        NoticeRead::firstOrCreate([
            'notice_id' => $this->id,
            'trader_id' => $traderId,
        ], [
            'read_at' => now(),
        ]);
    }

    /**
     * Mark as read by a buyer
     */
    public function markAsReadByBuyer(int $buyerId): void
    {
        NoticeRead::firstOrCreate([
            'notice_id' => $this->id,
            'buyer_id' => $buyerId,
        ], [
            'read_at' => now(),
        ]);
    }
}
