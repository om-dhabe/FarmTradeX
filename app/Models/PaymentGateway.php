<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentGateway extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
        'api_key',
        'api_secret',
        'webhook_secret',
        'additional_config',
        'environment',
        'is_active',
        'is_default',
        'supports_upi',
        'supports_netbanking',
        'supports_cards',
        'supports_wallets',
        'transaction_fee_percentage',
        'transaction_fee_flat',
        'display_order',
    ];

    protected $casts = [
        'additional_config' => 'array',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'supports_upi' => 'boolean',
        'supports_netbanking' => 'boolean',
        'supports_cards' => 'boolean',
        'supports_wallets' => 'boolean',
        'transaction_fee_percentage' => 'decimal:2',
        'transaction_fee_flat' => 'decimal:2',
    ];

    // Gateway codes
    public const RAZORPAY = 'razorpay';
    public const STRIPE = 'stripe';
    public const PAYU = 'payu';
    public const CCAVENUE = 'ccavenue';
    public const PAYPAL = 'paypal';

    // Environments
    public const ENV_SANDBOX = 'sandbox';
    public const ENV_PRODUCTION = 'production';

    /**
     * Get payment transactions for this gateway
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    /**
     * Calculate total gateway fee for an amount
     */
    public function calculateFee(float $amount): float
    {
        $percentageFee = ($amount * $this->transaction_fee_percentage) / 100;
        return round($percentageFee + $this->transaction_fee_flat, 2);
    }

    /**
     * Calculate net amount after gateway fee
     */
    public function calculateNetAmount(float $amount): float
    {
        return round($amount - $this->calculateFee($amount), 2);
    }

    /**
     * Get decrypted API key
     */
    public function getDecryptedApiKey(): ?string
    {
        if (!$this->api_key) {
            return null;
        }
        return decrypt($this->api_key);
    }

    /**
     * Get decrypted API secret
     */
    public function getDecryptedApiSecret(): ?string
    {
        if (!$this->api_secret) {
            return null;
        }
        return decrypt($this->api_secret);
    }

    /**
     * Get decrypted webhook secret
     */
    public function getDecryptedWebhookSecret(): ?string
    {
        if (!$this->webhook_secret) {
            return null;
        }
        return decrypt($this->webhook_secret);
    }

    /**
     * Set encrypted API key
     */
    public function setEncryptedApiKey(string $key): void
    {
        $this->api_key = encrypt($key);
    }

    /**
     * Set encrypted API secret
     */
    public function setEncryptedApiSecret(string $secret): void
    {
        $this->api_secret = encrypt($secret);
    }

    /**
     * Set encrypted webhook secret
     */
    public function setEncryptedWebhookSecret(string $secret): void
    {
        $this->webhook_secret = encrypt($secret);
    }

    /**
     * Check if gateway is in production
     */
    public function isProduction(): bool
    {
        return $this->environment === self::ENV_PRODUCTION;
    }

    /**
     * Check if gateway is in sandbox
     */
    public function isSandbox(): bool
    {
        return $this->environment === self::ENV_SANDBOX;
    }

    /**
     * Get the default active gateway
     */
    public static function getDefault(): ?self
    {
        return static::where('is_active', true)
            ->where('is_default', true)
            ->first();
    }

    /**
     * Get all active gateways ordered by display order
     */
    public static function getActive()
    {
        return static::where('is_active', true)
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Scope for active gateways
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for production gateways
     */
    public function scopeProduction($query)
    {
        return $query->where('environment', self::ENV_PRODUCTION);
    }

    /**
     * Scope for sandbox gateways
     */
    public function scopeSandbox($query)
    {
        return $query->where('environment', self::ENV_SANDBOX);
    }

    /**
     * Get gateway instance based on code
     */
    public static function findByCode(string $code): ?self
    {
        return static::where('code', $code)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get supported payment methods as array
     */
    public function getSupportedMethods(): array
    {
        $methods = [];
        if ($this->supports_upi) {
            $methods[] = 'upi';
        }
        if ($this->supports_netbanking) {
            $methods[] = 'netbanking';
        }
        if ($this->supports_cards) {
            $methods[] = 'cards';
        }
        if ($this->supports_wallets) {
            $methods[] = 'wallets';
        }
        return $methods;
    }
}
