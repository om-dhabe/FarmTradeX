<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavedReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'report_name',
        'report_type',
        'configuration',
        'is_public',
        'schedule',
    ];

    protected $casts = [
        'configuration' => 'array',
        'is_public' => 'boolean',
    ];

    /**
     * Get the user that owns the saved report
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get public reports
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope to get reports for a specific user
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('user_id', $userId)
              ->orWhere('is_public', true);
        });
    }

    /**
     * Scope to get reports by type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('report_type', $type);
    }
}
