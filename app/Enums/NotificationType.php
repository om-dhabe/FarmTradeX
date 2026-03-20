<?php

namespace App\Enums;

enum NotificationType: string
{
    // Order notifications
    case ORDER_PLACED = 'order_placed';
    case PAYMENT_VERIFIED = 'payment_verified';
    case ORDER_SPLIT_COMPLETED = 'order_split_completed';
    case ORDER_SHIPPED = 'order_shipped';
    case ORDER_DELIVERED = 'order_delivered';
    case ORDER_CANCELLED = 'order_cancelled';

    // Trader order notifications
    case TRADER_ORDER_ASSIGNED = 'trader_order_assigned';
    case TRADER_ORDER_SHIPPED = 'trader_order_shipped';
    case TRADER_ORDER_DELIVERED = 'trader_order_delivered';
    case TRADER_ORDER_CANCELLED = 'trader_order_cancelled';

    // Profile notifications
    case TRADER_PROFILE_APPROVED = 'trader_profile_approved';
    case TRADER_PROFILE_REJECTED = 'trader_profile_rejected';

    // Product notifications
    case PRODUCT_APPROVED = 'product_approved';
    case PRODUCT_REJECTED = 'product_rejected';
    case LOW_STOCK_ALERT = 'low_stock_alert';

    // Payment notifications
    case PAYMENT_RELEASED = 'payment_released';
    case REFUND_PROCESSED = 'refund_processed';
    case PAYMENT_FAILED = 'payment_failed';
    case PAYMENT_DUE_REMINDER = 'payment_due_reminder';
    case COMMISSION_STATEMENT = 'commission_statement';

    // Admin alerts
    case ADMIN_NEW_TRADER_REGISTRATION = 'admin_new_trader_registration';
    case ADMIN_NEW_PRODUCT_SUBMISSION = 'admin_new_product_submission';
    case ADMIN_PAYMENT_VERIFICATION_REQUIRED = 'admin_payment_verification_required';
    case ADMIN_ORDER_APPROVAL_REQUIRED = 'admin_order_approval_required';
    case ADMIN_REFUND_REQUEST = 'admin_refund_request';

    /**
     * Check if this notification type is critical (always sent)
     *
     * @return bool
     */
    public function isCritical(): bool
    {
        return in_array($this, [
            self::ORDER_PLACED,
            self::PAYMENT_VERIFIED,
            self::TRADER_ORDER_ASSIGNED,
            self::PAYMENT_RELEASED,
            self::REFUND_PROCESSED,
        ]);
    }

    /**
     * Get default subject line for this notification type
     *
     * @return string
     */
    public function getDefaultSubject(): string
    {
        return match($this) {
            self::ORDER_PLACED => 'Order Confirmation',
            self::PAYMENT_VERIFIED => 'Payment Confirmed',
            self::ORDER_SPLIT_COMPLETED => 'Order Processing Update',
            self::ORDER_SHIPPED => 'Your Order Has Been Shipped',
            self::ORDER_DELIVERED => 'Order Delivered Successfully',
            self::ORDER_CANCELLED => 'Order Cancellation Notice',
            
            self::TRADER_ORDER_ASSIGNED => 'New Order Received',
            self::TRADER_ORDER_SHIPPED => 'Shipment Confirmation',
            self::TRADER_ORDER_DELIVERED => 'Delivery Confirmed',
            self::TRADER_ORDER_CANCELLED => 'Order Cancellation Notice',
            
            self::TRADER_PROFILE_APPROVED => 'Profile Approved - Welcome to FarmTradeX',
            self::TRADER_PROFILE_REJECTED => 'Profile Review Update',
            
            self::PRODUCT_APPROVED => 'Product Listing Approved',
            self::PRODUCT_REJECTED => 'Product Listing Review Required',
            self::LOW_STOCK_ALERT => 'Low Stock Alert',
            
            self::PAYMENT_RELEASED => 'Payment Released',
            self::REFUND_PROCESSED => 'Refund Processed',
            self::PAYMENT_FAILED => 'Payment Failed',
            self::PAYMENT_DUE_REMINDER => 'Payment Due Reminder',
            self::COMMISSION_STATEMENT => 'Commission Statement',
            
            self::ADMIN_NEW_TRADER_REGISTRATION => 'New Trader Registration',
            self::ADMIN_NEW_PRODUCT_SUBMISSION => 'New Product Submission',
            self::ADMIN_PAYMENT_VERIFICATION_REQUIRED => 'Payment Verification Required',
            self::ADMIN_ORDER_APPROVAL_REQUIRED => 'Order Approval Required',
            self::ADMIN_REFUND_REQUEST => 'Refund Request Submitted',
        };
    }

    /**
     * Get user-friendly label for this notification type
     *
     * @return string
     */
    public function getLabel(): string
    {
        return match($this) {
            self::ORDER_PLACED => 'Order Placed',
            self::PAYMENT_VERIFIED => 'Payment Verified',
            self::ORDER_SPLIT_COMPLETED => 'Order Split Completed',
            self::ORDER_SHIPPED => 'Order Shipped',
            self::ORDER_DELIVERED => 'Order Delivered',
            self::ORDER_CANCELLED => 'Order Cancelled',
            
            self::TRADER_ORDER_ASSIGNED => 'New Order Assigned',
            self::TRADER_ORDER_SHIPPED => 'Order Shipped',
            self::TRADER_ORDER_DELIVERED => 'Order Delivered',
            self::TRADER_ORDER_CANCELLED => 'Order Cancelled',
            
            self::TRADER_PROFILE_APPROVED => 'Profile Approved',
            self::TRADER_PROFILE_REJECTED => 'Profile Rejected',
            
            self::PRODUCT_APPROVED => 'Product Approved',
            self::PRODUCT_REJECTED => 'Product Rejected',
            self::LOW_STOCK_ALERT => 'Low Stock Alert',
            
            self::PAYMENT_RELEASED => 'Payment Released',
            self::REFUND_PROCESSED => 'Refund Processed',
            self::PAYMENT_FAILED => 'Payment Failed',
            self::PAYMENT_DUE_REMINDER => 'Payment Due Reminder',
            self::COMMISSION_STATEMENT => 'Commission Statement',
            
            self::ADMIN_NEW_TRADER_REGISTRATION => 'New Trader Registration',
            self::ADMIN_NEW_PRODUCT_SUBMISSION => 'New Product Submission',
            self::ADMIN_PAYMENT_VERIFICATION_REQUIRED => 'Payment Verification Required',
            self::ADMIN_ORDER_APPROVAL_REQUIRED => 'Order Approval Required',
            self::ADMIN_REFUND_REQUEST => 'Refund Request',
        };
    }

    /**
     * Get category for grouping in UI
     *
     * @return string
     */
    public function getCategory(): string
    {
        return match($this) {
            self::ORDER_PLACED,
            self::PAYMENT_VERIFIED,
            self::ORDER_SPLIT_COMPLETED,
            self::ORDER_SHIPPED,
            self::ORDER_DELIVERED,
            self::ORDER_CANCELLED => 'Orders',
            
            self::TRADER_ORDER_ASSIGNED,
            self::TRADER_ORDER_SHIPPED,
            self::TRADER_ORDER_DELIVERED,
            self::TRADER_ORDER_CANCELLED => 'Seller Orders',
            
            self::TRADER_PROFILE_APPROVED,
            self::TRADER_PROFILE_REJECTED => 'Profile',
            
            self::PRODUCT_APPROVED,
            self::PRODUCT_REJECTED,
            self::LOW_STOCK_ALERT => 'Products',
            
            self::PAYMENT_RELEASED,
            self::REFUND_PROCESSED,
            self::PAYMENT_FAILED,
            self::PAYMENT_DUE_REMINDER,
            self::COMMISSION_STATEMENT => 'Payments',
            
            self::ADMIN_NEW_TRADER_REGISTRATION,
            self::ADMIN_NEW_PRODUCT_SUBMISSION,
            self::ADMIN_PAYMENT_VERIFICATION_REQUIRED,
            self::ADMIN_ORDER_APPROVAL_REQUIRED,
            self::ADMIN_REFUND_REQUEST => 'Admin Alerts',
        };
    }
}
