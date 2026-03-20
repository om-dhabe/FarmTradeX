<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportAuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_user_id',
        'report_type',
        'action',
        'export_format',
        'filters',
        'record_count',
        'ip_address',
        'user_agent',
        'accessed_at',
    ];

    protected $casts = [
        'filters' => 'array',
        'accessed_at' => 'datetime',
    ];

    /**
     * Relationship with AdminUser
     */
    public function adminUser()
    {
        return $this->belongsTo(AdminUser::class);
    }

    /**
     * Scope for recent logs
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('accessed_at', '>=', now()->subDays($days));
    }

    /**
     * Scope for specific report type
     */
    public function scopeForReport($query, string $reportType)
    {
        return $query->where('report_type', $reportType);
    }

    /**
     * Scope for specific action
     */
    public function scopeForAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope for specific admin user
     */
    public function scopeByAdmin($query, int $adminUserId)
    {
        return $query->where('admin_user_id', $adminUserId);
    }

    /**
     * Get formatted action label
     */
    public function getActionLabelAttribute(): string
    {
        return match($this->action) {
            'view' => 'Viewed',
            'export' => 'Exported',
            'generate' => 'Generated',
            default => ucfirst($this->action),
        };
    }

    /**
     * Get formatted report type label
     */
    public function getReportTypeLabelAttribute(): string
    {
        return ucwords(str_replace(['_', '-'], ' ', $this->report_type));
    }
}
