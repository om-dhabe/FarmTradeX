<?php

namespace Database\Seeders;

use App\Models\PaymentGateway;
use Illuminate\Database\Seeder;

class PaymentGatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Razorpay Test/Sandbox
        $razorpayTest = PaymentGateway::create([
            'name' => 'Razorpay (Test)',
            'code' => PaymentGateway::RAZORPAY,
            'description' => 'Razorpay Payment Gateway - Test/Sandbox Mode for development and testing',
            'environment' => PaymentGateway::ENV_SANDBOX,
            'is_active' => true,
            'is_default' => true,
            'supports_upi' => true,
            'supports_netbanking' => true,
            'supports_cards' => true,
            'supports_wallets' => true,
            'transaction_fee_percentage' => 2.0, // 2% Razorpay fee
            'transaction_fee_flat' => 0,
            'display_order' => 1,
        ]);

        // Set encrypted credentials from config
        if (config('services.razorpay.key_id')) {
            $razorpayTest->setEncryptedApiKey(config('services.razorpay.key_id'));
        }
        if (config('services.razorpay.key_secret')) {
            $razorpayTest->setEncryptedApiSecret(config('services.razorpay.key_secret'));
        }
        if (config('services.razorpay.webhook_secret')) {
            $razorpayTest->setEncryptedWebhookSecret(config('services.razorpay.webhook_secret'));
        }
        $razorpayTest->save();

        // Razorpay Production (disabled by default)
        PaymentGateway::create([
            'name' => 'Razorpay (Production)',
            'code' => PaymentGateway::RAZORPAY,
            'description' => 'Razorpay Payment Gateway - Production Mode for live transactions',
            'environment' => PaymentGateway::ENV_PRODUCTION,
            'is_active' => false,
            'is_default' => false,
            'supports_upi' => true,
            'supports_netbanking' => true,
            'supports_cards' => true,
            'supports_wallets' => true,
            'transaction_fee_percentage' => 2.0,
            'transaction_fee_flat' => 0,
            'display_order' => 2,
        ]);

        // Stripe (optional - disabled)
        PaymentGateway::create([
            'name' => 'Stripe',
            'code' => PaymentGateway::STRIPE,
            'description' => 'Stripe Payment Gateway - International payments',
            'environment' => PaymentGateway::ENV_SANDBOX,
            'is_active' => false,
            'is_default' => false,
            'supports_upi' => false,
            'supports_netbanking' => false,
            'supports_cards' => true,
            'supports_wallets' => true,
            'transaction_fee_percentage' => 2.9,
            'transaction_fee_flat' => 30, // ₹30 flat fee
            'display_order' => 3,
        ]);

        // PayU (optional - disabled)
        PaymentGateway::create([
            'name' => 'PayU',
            'code' => PaymentGateway::PAYU,
            'description' => 'PayU Payment Gateway - India focused gateway',
            'environment' => PaymentGateway::ENV_SANDBOX,
            'is_active' => false,
            'is_default' => false,
            'supports_upi' => true,
            'supports_netbanking' => true,
            'supports_cards' => true,
            'supports_wallets' => true,
            'transaction_fee_percentage' => 2.0,
            'transaction_fee_flat' => 0,
            'display_order' => 4,
        ]);

        $this->command->info('Payment gateways seeded successfully!');
        $this->command->info('Default gateway: Razorpay (Test)');
    }
}
