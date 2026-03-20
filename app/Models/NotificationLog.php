<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class NotificationLog extends Model
{
    protected $fillable = [
        'type',
        'recipient_email',
        'recipient_id',
        'recipient_type',
        'related_model_type',
        'related_model_id',
        'status',
        'error_message',
        'attempts',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    /**
     * Get the related model (polymorphic relationship)
     *
     * @return MorphTo
     */
    public function relatedModel(): MorphTo
    {
        return $this->morphTo('related_model', 'related_model_type', 'related_model_id');
    }

    /**
     * Scope to get failed notifications
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFailed($query)
    {
        return $query->whereIn('status', ['failed', 'permanently_failed']);
    }

    /**
     * Scope to get sent notifications
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    /**
     * Scope to get notifications for a specific recipient
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $recipientId
     * @param string $recipientType
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForRecipient($query, int $recipientId, string $recipientType)
    {
        return $query->where([
            'recipient_id' => $recipientId,
            'recipient_type' => $recipientType,
        ]);
    }

    /**
     * Scope to get notifications by type
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to get notifications within date range
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $startDate
     * @param string $endDate
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDateRange($query, string $startDate, string $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }
}
