<?php

namespace App\Services\Payment;

use App\Models\PaymentGateway;
use App\Models\PaymentTransaction;
use App\Models\ProvisionalPO;
use Exception;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;

class RazorpayGatewayService
{
    protected Api $api;
    protected PaymentGateway $gateway;

    public function __construct()
    {
        $this->gateway = PaymentGateway::findByCode(PaymentGateway::RAZORPAY);

        if (!$this->gateway) {
            throw new Exception('Razorpay gateway not configured');
        }

        $keyId = $this->gateway->getDecryptedApiKey();
        $keySecret = $this->gateway->getDecryptedApiSecret();

        if (!$keyId || !$keySecret) {
            throw new Exception('Razorpay credentials not set');
        }

        $this->api = new Api($keyId, $keySecret);
    }

    /**
     * Create a Razorpay order for payment
     *
     * @param ProvisionalPo $provisionalPo
     * @param float $amount
     * @return array
     */
    public function createOrder(ProvisionalPo $provisionalPo, float $amount): array
    {
        try {
            // Create payment transaction record
            $transaction = $this->createTransactionRecord($provisionalPo, $amount);

            // Create Razorpay order
            $orderData = [
                'receipt' => $transaction->transaction_id,
                'amount' => $amount * 100, // Convert to paise
                'currency' => 'INR',
                'notes' => [
                    'provisional_po_id' => $provisionalPo->id,
                    'po_number' => $provisionalPo->po_number,
                    'buyer_id' => $provisionalPo->buyer_id,
                    'transaction_id' => $transaction->transaction_id,
                ]
            ];

            $razorpayOrder = $this->api->order->create($orderData);

            // Update transaction with Razorpay order ID
            $transaction->gateway_order_id = $razorpayOrder['id'];
            $transaction->gateway_request = $orderData;
            $transaction->gateway_response = $razorpayOrder->toArray();
            $transaction->status = PaymentTransaction::STATUS_INITIATED;
            $transaction->initiated_at = now();
            $transaction->save();

            Log::info('Razorpay order created', [
                'transaction_id' => $transaction->transaction_id,
                'razorpay_order_id' => $razorpayOrder['id'],
                'amount' => $amount
            ]);

            return [
                'success' => true,
                'transaction' => $transaction,
                'razorpay_order' => $razorpayOrder,
                'key_id' => $this->gateway->getDecryptedApiKey(),
            ];
        } catch (Exception $e) {
            Log::error('Razorpay order creation failed', [
                'error' => $e->getMessage(),
                'po_id' => $provisionalPo->id
            ]);

            if (isset($transaction)) {
                $transaction->markAsFailed('ORDER_CREATION_FAILED', $e->getMessage());
            }

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Verify payment after callback
     *
     * @param string $razorpayOrderId
     * @param string $razorpayPaymentId
     * @param string $razorpaySignature
     * @return array
     */
    public function verifyPayment(string $razorpayOrderId, string $razorpayPaymentId, string $razorpaySignature): array
    {
        try {
            // Find transaction by Razorpay order ID
            $transaction = PaymentTransaction::where('gateway_order_id', $razorpayOrderId)->firstOrFail();

            // Verify signature
            $attributes = [
                'razorpay_order_id' => $razorpayOrderId,
                'razorpay_payment_id' => $razorpayPaymentId,
                'razorpay_signature' => $razorpaySignature
            ];

            $this->api->utility->verifyPaymentSignature($attributes);

            // Fetch payment details from Razorpay
            $payment = $this->api->payment->fetch($razorpayPaymentId);

            // Update transaction
            $transaction->gateway_payment_id = $razorpayPaymentId;
            $transaction->gateway_transaction_id = $payment['id'];
            $transaction->payment_method = $payment['method'];
            $transaction->payment_method_details = [
                'bank' => $payment['bank'] ?? null,
                'wallet' => $payment['wallet'] ?? null,
                'vpa' => $payment['vpa'] ?? null,
                'card_id' => $payment['card_id'] ?? null,
                'email' => $payment['email'] ?? null,
                'contact' => $payment['contact'] ?? null,
            ];
            $transaction->gateway_response = array_merge(
                $transaction->gateway_response ?? [],
                ['payment' => $payment->toArray()]
            );

            // Calculate gateway fee
            $fee = $this->gateway->calculateFee($transaction->amount);
            $transaction->gateway_fee = $fee;
            $transaction->net_amount = $transaction->amount - $fee;

            $transaction->markAsSuccessful();

            Log::info('Razorpay payment verified', [
                'transaction_id' => $transaction->transaction_id,
                'razorpay_payment_id' => $razorpayPaymentId,
                'amount' => $transaction->amount
            ]);

            return [
                'success' => true,
                'transaction' => $transaction,
                'payment' => $payment
            ];
        } catch (Exception $e) {
            Log::error('Razorpay payment verification failed', [
                'error' => $e->getMessage(),
                'razorpay_order_id' => $razorpayOrderId,
                'razorpay_payment_id' => $razorpayPaymentId
            ]);

            if (isset($transaction)) {
                $transaction->markAsFailed('VERIFICATION_FAILED', $e->getMessage());
            }

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Process refund
     *
     * @param PaymentTransaction $transaction
     * @param float $amount
     * @param string $reason
     * @return array
     */
    public function processRefund(PaymentTransaction $transaction, float $amount, string $reason = 'Customer Request'): array
    {
        try {
            if (!$transaction->isSuccessful()) {
                throw new Exception('Cannot refund a non-successful transaction');
            }

            if (!$transaction->gateway_payment_id) {
                throw new Exception('No Razorpay payment ID found');
            }

            // Create refund in Razorpay
            $refundData = [
                'amount' => $amount * 100, // Convert to paise
                'notes' => [
                    'reason' => $reason,
                    'transaction_id' => $transaction->transaction_id
                ]
            ];

            $razorpayRefund = $this->api->payment->fetch($transaction->gateway_payment_id)->refund($refundData);

            // Update transaction status
            if ($amount >= $transaction->amount) {
                $transaction->status = PaymentTransaction::STATUS_REFUNDED;
            } else {
                $transaction->status = PaymentTransaction::STATUS_PARTIALLY_REFUNDED;
            }

            $transaction->gateway_response = array_merge(
                $transaction->gateway_response ?? [],
                ['refund' => $razorpayRefund->toArray()]
            );
            $transaction->save();

            Log::info('Razorpay refund processed', [
                'transaction_id' => $transaction->transaction_id,
                'razorpay_refund_id' => $razorpayRefund['id'],
                'amount' => $amount
            ]);

            return [
                'success' => true,
                'refund' => $razorpayRefund,
                'refund_id' => $razorpayRefund['id']
            ];
        } catch (Exception $e) {
            Log::error('Razorpay refund failed', [
                'error' => $e->getMessage(),
                'transaction_id' => $transaction->transaction_id,
                'amount' => $amount
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Verify webhook signature
     *
     * @param string $webhookBody
     * @param string $webhookSignature
     * @return bool
     */
    public function verifyWebhookSignature(string $webhookBody, string $webhookSignature): bool
    {
        try {
            $webhookSecret = $this->gateway->getDecryptedWebhookSecret();

            if (!$webhookSecret) {
                throw new Exception('Webhook secret not configured');
            }

            $expectedSignature = hash_hmac('sha256', $webhookBody, $webhookSecret);

            return hash_equals($expectedSignature, $webhookSignature);
        } catch (Exception $e) {
            Log::error('Webhook signature verification failed', [
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Handle webhook event
     *
     * @param array $payload
     * @return array
     */
    public function handleWebhook(array $payload): array
    {
        try {
            $event = $payload['event'];
            $paymentEntity = $payload['payload']['payment']['entity'] ?? null;

            if (!$paymentEntity) {
                throw new Exception('Invalid webhook payload');
            }

            $orderId = $paymentEntity['order_id'] ?? null;

            if (!$orderId) {
                throw new Exception('No order ID in webhook payload');
            }

            $transaction = PaymentTransaction::where('gateway_order_id', $orderId)->first();

            if (!$transaction) {
                Log::warning('Transaction not found for webhook', ['order_id' => $orderId]);
                return ['success' => false, 'error' => 'Transaction not found'];
            }

            // Handle different events
            switch ($event) {
                case 'payment.captured':
                    $this->handlePaymentCaptured($transaction, $paymentEntity);
                    break;

                case 'payment.failed':
                    $this->handlePaymentFailed($transaction, $paymentEntity);
                    break;

                case 'refund.processed':
                case 'refund.created':
                    $this->handleRefundProcessed($transaction, $payload['payload']['refund']['entity']);
                    break;

                default:
                    Log::info('Unhandled webhook event', ['event' => $event]);
            }

            return ['success' => true];
        } catch (Exception $e) {
            Log::error('Webhook handling failed', [
                'error' => $e->getMessage(),
                'payload' => $payload
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Handle payment captured webhook
     */
    protected function handlePaymentCaptured(PaymentTransaction $transaction, array $paymentEntity): void
    {
        if (!$transaction->isSuccessful()) {
            $transaction->gateway_payment_id = $paymentEntity['id'];
            $transaction->gateway_transaction_id = $paymentEntity['id'];
            $transaction->payment_method = $paymentEntity['method'];
            $transaction->gateway_response = array_merge(
                $transaction->gateway_response ?? [],
                ['webhook_payment' => $paymentEntity]
            );

            $fee = $this->gateway->calculateFee($transaction->amount);
            $transaction->gateway_fee = $fee;
            $transaction->net_amount = $transaction->amount - $fee;

            $transaction->markAsSuccessful();

            Log::info('Payment captured via webhook', [
                'transaction_id' => $transaction->transaction_id,
                'razorpay_payment_id' => $paymentEntity['id']
            ]);
        }
    }

    /**
     * Handle payment failed webhook
     */
    protected function handlePaymentFailed(PaymentTransaction $transaction, array $paymentEntity): void
    {
        if ($transaction->isPending()) {
            $errorCode = $paymentEntity['error_code'] ?? 'UNKNOWN';
            $errorDescription = $paymentEntity['error_description'] ?? 'Payment failed';

            $transaction->markAsFailed($errorCode, $errorDescription, ['webhook_payment' => $paymentEntity]);

            Log::info('Payment failed via webhook', [
                'transaction_id' => $transaction->transaction_id,
                'error' => $errorDescription
            ]);
        }
    }

    /**
     * Handle refund processed webhook
     */
    protected function handleRefundProcessed(PaymentTransaction $transaction, array $refundEntity): void
    {
        $transaction->gateway_response = array_merge(
            $transaction->gateway_response ?? [],
            ['webhook_refund' => $refundEntity]
        );
        $transaction->save();

        Log::info('Refund processed via webhook', [
            'transaction_id' => $transaction->transaction_id,
            'refund_id' => $refundEntity['id']
        ]);
    }

    /**
     * Create initial transaction record
     */
    protected function createTransactionRecord(ProvisionalPo $provisionalPo, float $amount): PaymentTransaction
    {
        return PaymentTransaction::create([
            'provisional_po_id' => $provisionalPo->id,
            'buyer_id' => $provisionalPo->buyer_id,
            'payment_gateway_id' => $this->gateway->id,
            'gateway_code' => PaymentGateway::RAZORPAY,
            'transaction_id' => PaymentTransaction::generateTransactionId(),
            'amount' => $amount,
            'currency' => 'INR',
            'status' => PaymentTransaction::STATUS_INITIATED,
            'customer_name' => $provisionalPo->buyer->name ?? null,
            'customer_email' => $provisionalPo->buyer->email ?? null,
            'customer_phone' => $provisionalPo->buyer->mobile ?? null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Get gateway details for frontend
     */
    public function getGatewayDetails(): array
    {
        return [
            'name' => $this->gateway->name,
            'code' => $this->gateway->code,
            'key_id' => $this->gateway->getDecryptedApiKey(),
            'supports_upi' => $this->gateway->supports_upi,
            'supports_netbanking' => $this->gateway->supports_netbanking,
            'supports_cards' => $this->gateway->supports_cards,
            'supports_wallets' => $this->gateway->supports_wallets,
        ];
    }
}
