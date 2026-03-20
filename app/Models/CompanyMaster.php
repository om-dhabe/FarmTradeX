<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyMaster extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'company_master';

    protected $fillable = [
        // Basic Info
        'company_name',
        'company_legal_name',
        'company_type',
        'established_year',

        // Address
        'registered_address',
        'city',
        'state',
        'pincode',
        'country',
        'corporate_office_address',

        // Contact
        'phone',
        'mobile',
        'email',
        'website',
        'support_email',
        'toll_free',

        // Registration
        'pan_number',
        'gst_number',
        'cin_number',
        'tan_number',
        'msme_number',
        'fssai_license',
        'import_export_code',

        // Bank Details
        'bank_name',
        'account_number',
        'account_holder_name',
        'ifsc_code',
        'branch_name',
        'branch_address',
        'upi_id',
        'payment_qr_code',

        // Branding
        'logo',
        'favicon',
        'header_image',
        'footer_text',
        'company_tagline',
        'brand_colors',
        'watermark',

        // Settings
        'currency',
        'timezone',
        'date_format',
        'time_format',
        'financial_year_start',
    ];

    protected $casts = [
        'brand_colors' => 'array',
        'established_year' => 'integer',
        'financial_year_start' => 'integer',
    ];

    /**
     * Company type constants
     */
    public const TYPE_PVT_LTD = 'pvt_ltd';
    public const TYPE_LLP = 'llp';
    public const TYPE_PARTNERSHIP = 'partnership';
    public const TYPE_PROPRIETORSHIP = 'proprietorship';
    public const TYPE_OTHER = 'other';

    /**
     * Get the singleton company instance
     * Creates default record if none exists
     */
    public static function getInstance(): self
    {
        $company = static::first();

        if (!$company) {
            $company = static::create([
                'company_name' => config('app.name', 'FarmTradeX'),
                'company_legal_name' => config('app.name', 'FarmTradeX'),
                'company_type' => self::TYPE_PVT_LTD,
                'country' => 'India',
                'currency' => 'INR',
                'timezone' => 'Asia/Kolkata',
                'date_format' => 'd-m-Y',
                'time_format' => 'h:i A',
                'financial_year_start' => 4,
            ]);
        }

        return $company;
    }

    /**
     * Get company type label
     */
    public function getCompanyTypeLabelAttribute(): string
    {
        return match ($this->company_type) {
            self::TYPE_PVT_LTD => 'Private Limited',
            self::TYPE_LLP => 'Limited Liability Partnership',
            self::TYPE_PARTNERSHIP => 'Partnership',
            self::TYPE_PROPRIETORSHIP => 'Proprietorship',
            self::TYPE_OTHER => 'Other',
            default => 'Unknown',
        };
    }

    /**
     * Get logo URL
     */
    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo) {
            return null;
        }

        return asset('storage/' . $this->logo);
    }

    /**
     * Get favicon URL
     */
    public function getFaviconUrlAttribute(): ?string
    {
        if (!$this->favicon) {
            return null;
        }

        return asset('storage/' . $this->favicon);
    }

    /**
     * Get header image URL
     */
    public function getHeaderImageUrlAttribute(): ?string
    {
        if (!$this->header_image) {
            return null;
        }

        return asset('storage/' . $this->header_image);
    }

    /**
     * Get watermark URL
     */
    public function getWatermarkUrlAttribute(): ?string
    {
        if (!$this->watermark) {
            return null;
        }

        return asset('storage/' . $this->watermark);
    }

    /**
     * Get QR code URL
     */
    public function getQrCodeUrlAttribute(): ?string
    {
        if (!$this->payment_qr_code) {
            return null;
        }

        return asset('storage/' . $this->payment_qr_code);
    }

    /**
     * Get full address (registered)
     */
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->registered_address,
            $this->city,
            $this->state,
            $this->pincode,
            $this->country,
        ]);

        return implode(', ', $parts);
    }

    /**
     * Get bank details formatted
     */
    public function getFormattedBankDetailsAttribute(): string
    {
        if (!$this->bank_name || !$this->account_number) {
            return 'Bank details not configured';
        }

        $details = [];
        $details[] = "Bank: {$this->bank_name}";

        if ($this->account_holder_name) {
            $details[] = "Account Holder: {$this->account_holder_name}";
        }

        $details[] = "Account Number: {$this->account_number}";

        if ($this->ifsc_code) {
            $details[] = "IFSC Code: {$this->ifsc_code}";
        }

        if ($this->branch_name) {
            $details[] = "Branch: {$this->branch_name}";
        }

        if ($this->upi_id) {
            $details[] = "UPI ID: {$this->upi_id}";
        }

        return implode("\n", $details);
    }

    /**
     * Check if bank details are configured
     */
    public function hasBankDetails(): bool
    {
        return !empty($this->bank_name) && !empty($this->account_number) && !empty($this->ifsc_code);
    }

    /**
     * Check if branding is configured
     */
    public function hasBranding(): bool
    {
        return !empty($this->logo);
    }

    /**
     * Get primary brand color
     */
    public function getPrimaryColorAttribute(): ?string
    {
        return $this->brand_colors['primary'] ?? null;
    }

    /**
     * Get secondary brand color
     */
    public function getSecondaryColorAttribute(): ?string
    {
        return $this->brand_colors['secondary'] ?? null;
    }

    /**
     * Get accent brand color
     */
    public function getAccentColorAttribute(): ?string
    {
        return $this->brand_colors['accent'] ?? null;
    }
}
