# Design Document: Email Notification System

## Overview

The email notification system provides automated, reliable email communications for critical business events in the Mahamandi marketplace. The design leverages Laravel's built-in notification infrastructure, queue system, and event-driven architecture to deliver emails asynchronously without impacting application performance.

The system follows a layered architecture:
- **Event Layer**: Domain events triggered by business actions
- **Listener Layer**: Event listeners that dispatch notification jobs
- **Notification Layer**: Mailable classes that define email content and structure
- **Queue Layer**: Asynchronous job processing for reliable delivery
- **Audit Layer**: Logging and tracking of all notification activities

This design integrates seamlessly with existing code by using Laravel's observer pattern and event system, avoiding modifications to core business logic.

## Architecture

### High-Level Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                     Application Layer                        │
│  (Controllers, Services, Observers - Existing Code)         │
└────────────────────┬────────────────────────────────────────┘
                     │ Fires Events
                     ▼
┌─────────────────────────────────────────────────────────────┐
│                      Event System                            │
│  OrderPlaced, PaymentVerified, ProductApproved, etc.        │
└────────────────────┬────────────────────────────────────────┘
                     │ Triggers
                     ▼
┌─────────────────────────────────────────────────────────────┐
│                   Event Listeners                            │
│  SendOrderConfirmation, SendPaymentNotification, etc.       │
└────────────────────┬────────────────────────────────────────┘
                     │ Dispatches
                     ▼
┌─────────────────────────────────────────────────────────────┐
│                  Notification Jobs                           │
│  (Queued for asynchronous processing)                       │
└────────────────────┬────────────────────────────────────────┘
                     │ Executes
                     ▼
┌─────────────────────────────────────────────────────────────┐
│                   Mailable Classes                           │
│  OrderConfirmationMail, PaymentVerifiedMail, etc.          │
└────────────────────┬────────────────────────────────────────┘
                     │ Sends via
                     ▼
┌─────────────────────────────────────────────────────────────┐
│                   Mail Driver (SMTP)                         │
│  (Configured in config/mail.php)                            │
└────────────────────┬────────────────────────────────────────┘
                     │ Logs to
                     ▼
┌─────────────────────────────────────────────────────────────┐
│              Notification Audit Log                          │
│  (Database table for tracking and troubleshooting)          │
└─────────────────────────────────────────────────────────────┘
```

### Component Interaction Flow

**Example: Order Placed Notification**

1. Buyer completes checkout → `CheckoutController` creates Order
2. Order model fires `OrderPlaced` event (via Observer or explicit dispatch)
3. `SendOrderConfirmationListener` receives event
4. Listener dispatches `SendOrderConfirmationJob` to queue
5. Queue worker picks up job and executes
6. Job creates `OrderConfirmationMail` mailable
7. Mailable renders Blade template with order data
8. Mail is sent via configured SMTP driver
9. Audit log entry is created with send status
10. If failure occurs, job is retried (up to 3 times)

### Integration Points with Existing System

The notification system integrates at these points:

1. **Model Observers** (existing): `OrderObserver`, `TraderOrderObserver`, `ProductObserver`, `TraderObserver`
   - Add event dispatching after key state changes
   - No modification to existing cache clearing logic

2. **Controllers** (existing): `CheckoutController`, `Admin/PaymentController`, etc.
   - Add event dispatching after successful operations
   - Minimal code additions (1-2 lines per action)

3. **Queue System** (existing): Already configured with database driver
   - Reuse existing queue configuration
   - No infrastructure changes needed

4. **Mail Configuration** (existing): Already configured in `config/mail.php`
   - Use existing SMTP settings
   - No additional mail server setup required

## Components and Interfaces

### 1. Events

Events represent significant business occurrences that should trigger notifications.

**Event Structure:**
```php
namespace App\Events;

class OrderPlaced
{
    public function __construct(
        public Order $order,
        public User $buyer
    ) {}
}
```

**Key Events:**

| Event Name | Triggered When | Data Payload |
|------------|---------------|--------------|
| `OrderPlaced` | Buyer completes checkout | Order, Buyer |
| `PaymentVerified` | Admin confirms payment | Order, Buyer, PaymentReceipt |
| `OrderSplitCompleted` | Order split into trader orders | Order, TraderOrders[] |
| `TraderOrderAssigned` | Trader order created for seller | TraderOrder, Trader |
| `OrderShipped` | Seller marks order as shipped | TraderOrder, Trader, ShippingDetails |
| `OrderDelivered` | All trader orders delivered | Order, Buyer |
| `OrderCancelled` | Order is cancelled | Order, Reason, CancelledBy |
| `TraderProfileApproved` | Admin approves trader profile | Trader, Admin |
| `TraderProfileRejected` | Admin rejects trader profile | Trader, Reason, Admin |
| `ProductApproved` | Admin approves product listing | Product, Trader |
| `ProductRejected` | Admin rejects product listing | Product, Reason, Trader |
| `PaymentReleased` | Payment sent to seller | SupplierPaymentRecord, Trader |
| `RefundProcessed` | Refund issued to buyer | Refund, Order, Buyer |
| `LowStockAlert` | Product inventory below threshold | Product, Trader, CurrentStock |

### 2. Event Listeners

Listeners respond to events and dispatch notification jobs to the queue.

**Listener Structure:**
```php
namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Jobs\SendOrderConfirmationJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendOrderConfirmationListener implements ShouldQueue
{
    public function handle(OrderPlaced $event): void
    {
        SendOrderConfirmationJob::dispatch($event->order, $event->buyer);
    }
}
```

**Listener Characteristics:**
- Implement `ShouldQueue` for asynchronous execution
- Minimal logic - just dispatch notification job
- No direct email sending (delegated to jobs)
- Fail gracefully - don't block event propagation

### 3. Notification Jobs

Jobs handle the actual email sending with retry logic and error handling.

**Job Structure:**
```php
namespace App\Jobs;

use App\Mail\OrderConfirmationMail;
use App\Models\NotificationLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [60, 300, 900]; // 1min, 5min, 15min

    public function __construct(
        public Order $order,
        public User $buyer
    ) {}

    public function handle(): void
    {
        try {
            Mail::to($this->buyer->email)
                ->send(new OrderConfirmationMail($this->order));

            NotificationLog::create([
                'type' => 'order_confirmation',
                'recipient_email' => $this->buyer->email,
                'recipient_id' => $this->buyer->id,
                'recipient_type' => 'buyer',
                'related_model_type' => 'Order',
                'related_model_id' => $this->order->id,
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            NotificationLog::create([
                'type' => 'order_confirmation',
                'recipient_email' => $this->buyer->email,
                'recipient_id' => $this->buyer->id,
                'recipient_type' => 'buyer',
                'related_model_type' => 'Order',
                'related_model_id' => $this->order->id,
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'attempts' => $this->attempts(),
            ]);

            throw $e; // Re-throw for queue retry
        }
    }

    public function failed(\Throwable $exception): void
    {
        NotificationLog::where([
            'type' => 'order_confirmation',
            'related_model_id' => $this->order->id,
            'status' => 'failed',
        ])->latest()->first()?->update([
            'status' => 'permanently_failed',
            'error_message' => $exception->getMessage(),
        ]);
    }
}
```

**Job Characteristics:**
- 3 retry attempts with exponential backoff
- Audit logging for success and failure
- Graceful failure handling
- Serializable models for queue storage

### 4. Mailable Classes

Mailables define email content, structure, and rendering logic.

**Mailable Structure:**
```php
namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Order Confirmation - ' . $this->order->order_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.confirmation',
            with: [
                'order' => $this->order,
                'items' => $this->order->items()->with('product')->get(),
                'buyer' => $this->order->buyer,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
```

**Mailable Characteristics:**
- Clean separation of data and presentation
- Reusable Blade templates
- Support for attachments (invoices, receipts)
- Responsive HTML email design

### 5. Notification Preferences

Users can manage which notifications they receive.

**NotificationPreference Model:**
```php
namespace App\Models;

class NotificationPreference extends Model
{
    protected $fillable = [
        'user_id',
        'user_type', // 'buyer', 'trader', 'admin'
        'notification_type',
        'channel', // 'email', 'sms', 'push'
        'enabled',
        'digest_mode', // 'immediate', 'daily', 'weekly'
    ];

    protected $casts = [
        'enabled' => 'boolean',
    ];

    // Check if user wants this notification
    public static function shouldSend(
        int $userId,
        string $userType,
        string $notificationType
    ): bool {
        $preference = static::where([
            'user_id' => $userId,
            'user_type' => $userType,
            'notification_type' => $notificationType,
            'channel' => 'email',
        ])->first();

        // Default to enabled if no preference set
        return $preference ? $preference->enabled : true;
    }

    // Critical notifications always sent
    public static function isCritical(string $notificationType): bool
    {
        return in_array($notificationType, [
            'order_placed',
            'payment_verified',
            'trader_order_assigned',
            'payment_released',
            'refund_processed',
        ]);
    }
}
```

### 6. Notification Audit Log

Track all notification attempts for troubleshooting and reporting.

**NotificationLog Model:**
```php
namespace App\Models;

class NotificationLog extends Model
{
    protected $fillable = [
        'type',
        'recipient_email',
        'recipient_id',
        'recipient_type',
        'related_model_type',
        'related_model_id',
        'status', // 'queued', 'sent', 'failed', 'permanently_failed'
        'error_message',
        'attempts',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    // Relationships
    public function relatedModel()
    {
        return $this->morphTo('related_model', 'related_model_type', 'related_model_id');
    }

    // Scopes
    public function scopeFailed($query)
    {
        return $query->whereIn('status', ['failed', 'permanently_failed']);
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeForRecipient($query, int $recipientId, string $recipientType)
    {
        return $query->where([
            'recipient_id' => $recipientId,
            'recipient_type' => $recipientType,
        ]);
    }
}
```

## Data Models

### Database Schema

**notification_preferences table:**
```sql
CREATE TABLE notification_preferences (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    user_type VARCHAR(50) NOT NULL, -- 'buyer', 'trader', 'admin'
    notification_type VARCHAR(100) NOT NULL,
    channel VARCHAR(50) NOT NULL DEFAULT 'email',
    enabled BOOLEAN NOT NULL DEFAULT TRUE,
    digest_mode VARCHAR(50) DEFAULT 'immediate',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY unique_preference (user_id, user_type, notification_type, channel),
    INDEX idx_user (user_id, user_type)
);
```

**notification_logs table:**
```sql
CREATE TABLE notification_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(100) NOT NULL,
    recipient_email VARCHAR(255) NOT NULL,
    recipient_id BIGINT UNSIGNED,
    recipient_type VARCHAR(50), -- 'buyer', 'trader', 'admin'
    related_model_type VARCHAR(100),
    related_model_id BIGINT UNSIGNED,
    status VARCHAR(50) NOT NULL, -- 'queued', 'sent', 'failed', 'permanently_failed'
    error_message TEXT NULL,
    attempts INT DEFAULT 0,
    sent_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_recipient (recipient_id, recipient_type),
    INDEX idx_status (status),
    INDEX idx_type (type),
    INDEX idx_related (related_model_type, related_model_id),
    INDEX idx_sent_at (sent_at)
);
```

### Notification Type Registry

Centralized registry of all notification types:

```php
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

    public function getDefaultSubject(): string
    {
        return match($this) {
            self::ORDER_PLACED => 'Order Confirmation',
            self::PAYMENT_VERIFIED => 'Payment Confirmed',
            self::TRADER_ORDER_ASSIGNED => 'New Order Received',
            self::ORDER_SHIPPED => 'Your Order Has Been Shipped',
            self::ORDER_DELIVERED => 'Order Delivered Successfully',
            // ... more cases
        };
    }
}
```

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*


### Property Reflection

After analyzing all acceptance criteria, several properties can be consolidated to reduce redundancy:

**Consolidations:**
- Properties 1.1-1.5 (buyer order notifications) share the same underlying mechanism - they all verify that notifications are queued when specific order events occur
- Properties 2.1-2.5 (seller notifications) similarly test the same notification dispatch pattern
- Properties 3.1-3.5 (profile/product notifications) follow the same pattern
- Properties 4.1-4.5 (admin alerts) follow the same pattern
- Properties 8.1, 8.2, 8.3, 8.5 (email formatting) can be combined into a comprehensive template validation property

**Unique Properties to Test:**
1. Event-to-notification dispatch (covers all notification triggers)
2. Notification queueing (covers async processing)
3. Retry logic with exponential backoff
4. Audit logging for all notifications
5. User preference filtering (except critical notifications)
6. Critical notification override
7. Email template completeness (branding, formatting, CTAs, currency)
8. Notification content accuracy (correct data in emails)

### Correctness Properties

**Property 1: Notification dispatch completeness**
*For any* system event that should trigger a notification, when that event is fired, then a corresponding notification job should be queued with the correct recipient and event data.
**Validates: Requirements 1.1, 1.2, 1.3, 1.4, 1.5, 2.1, 2.2, 2.3, 2.4, 2.5, 3.1, 3.2, 3.3, 3.4, 3.5, 4.1, 4.2, 4.3, 4.4, 4.5, 5.1, 5.2, 5.3, 5.4, 5.5**

**Property 2: Asynchronous processing**
*For any* notification trigger, the notification job should be queued for asynchronous processing rather than sent synchronously, ensuring user requests are not blocked.
**Validates: Requirements 6.1**

**Property 3: Retry with exponential backoff**
*For any* notification job that fails to send, the system should retry up to 3 times with exponential backoff intervals (1min, 5min, 15min).
**Validates: Requirements 6.2**

**Property 4: Permanent failure logging**
*For any* notification that fails after all retry attempts, the system should create an audit log entry with status 'permanently_failed' and complete error details.
**Validates: Requirements 6.3**

**Property 5: Audit log creation**
*For any* notification sent (successful or failed), the system should create an audit log entry containing recipient email, notification type, timestamp, delivery status, and related model information.
**Validates: Requirements 9.1, 9.3**

**Property 6: User preference filtering**
*For any* non-critical notification, if the recipient has disabled that notification type in their preferences, then the notification should not be sent.
**Validates: Requirements 7.2, 7.3**

**Property 7: Critical notification override**
*For any* critical notification (order_placed, payment_verified, trader_order_assigned, payment_released, refund_processed), the notification should be sent regardless of user preference settings.
**Validates: Requirements 7.5**

**Property 8: Digest mode batching**
*For any* user with digest mode enabled, non-urgent notifications should be batched and sent as a single daily summary email rather than individual emails.
**Validates: Requirements 7.4**

**Property 9: Email template completeness**
*For any* email sent by the system, the rendered HTML should include the Mahamandi logo, consistent branding colors, header/footer, and if the email requires action, a prominent CTA button with a valid URL.
**Validates: Requirements 8.1, 8.3**

**Property 10: Currency formatting consistency**
*For any* email containing monetary amounts, all currency values should be formatted with the rupee symbol (₹) and exactly 2 decimal places.
**Validates: Requirements 8.5**

**Property 11: Notification content accuracy**
*For any* notification sent, the email content should contain all required data fields specified for that notification type (e.g., order confirmation must include order number, items, amounts, payment instructions).
**Validates: Requirements 1.1, 1.2, 1.3, 1.4, 1.5, 2.1, 2.2, 2.3, 2.4, 2.5, 3.1, 3.2, 3.3, 3.4, 4.1, 4.2, 4.3, 4.4, 4.5, 5.1, 5.2, 5.3, 5.4, 5.5**

**Property 12: Resend functionality**
*For any* notification in the audit log, an admin should be able to trigger a resend, which should create a new notification job with the same parameters.
**Validates: Requirements 9.4**

**Property 13: Delivery statistics accuracy**
*For any* set of notification logs, the calculated statistics (success rate, failure rate, average delivery time) should accurately reflect the log data.
**Validates: Requirements 9.5**

## Error Handling

### Error Scenarios and Handling

| Error Scenario | Handling Strategy | User Impact |
|----------------|-------------------|-------------|
| SMTP connection failure | Retry with exponential backoff (3 attempts) | Delayed delivery, logged for admin review |
| Invalid recipient email | Log error, mark as permanently failed, notify admin | No email sent, admin can correct and resend |
| Template rendering error | Log error with stack trace, mark as failed | No email sent, developer notified |
| Queue worker down | Jobs accumulate in queue, processed when worker restarts | Delayed delivery, no data loss |
| Database connection failure during logging | Retry logging, fallback to file logging if DB unavailable | Email may send without audit log |
| Event listener exception | Log exception, don't block event propagation | Notification not sent, other listeners continue |
| Mailable serialization error | Log error, mark job as failed | No email sent, developer notified |
| Attachment file not found | Send email without attachment, log warning | Email sent with missing attachment |
| Rate limit exceeded (SMTP) | Implement throttling, queue for later | Delayed delivery |
| User preference fetch failure | Default to sending notification (fail-safe) | Notification sent despite potential preference |

### Error Recovery Mechanisms

**Automatic Recovery:**
- Failed jobs automatically retry with exponential backoff
- Queue workers automatically restart on failure (via supervisor)
- Database connection pooling handles transient connection issues

**Manual Recovery:**
- Admin dashboard shows failed notifications
- Admin can manually resend any notification
- Admin can bulk resend failed notifications for a date range
- Developer can replay events from audit log

### Monitoring and Alerting

**Metrics to Monitor:**
- Notification queue depth (alert if > 1000)
- Failed notification rate (alert if > 5%)
- Average delivery time (alert if > 5 minutes)
- Permanently failed notifications (alert if > 10 per hour)
- Queue worker status (alert if down)

**Alert Channels:**
- Email to admin team
- Slack webhook (if configured)
- Log file for automated monitoring tools

## Testing Strategy

### Unit Testing

Unit tests will verify individual components in isolation:

**Mailable Tests:**
- Test each mailable class renders correctly with sample data
- Verify subject lines are generated correctly
- Verify all required data is passed to views
- Test attachment logic

**Job Tests:**
- Test job dispatching with correct parameters
- Test retry logic and backoff intervals
- Test audit logging on success and failure
- Test failed() method behavior

**Model Tests:**
- Test NotificationPreference::shouldSend() logic
- Test NotificationPreference::isCritical() classification
- Test NotificationLog scopes and relationships
- Test NotificationType enum methods

**Event/Listener Tests:**
- Test event dispatching from observers
- Test listener receives event and dispatches job
- Test listener handles exceptions gracefully

### Property-Based Testing

Property-based tests will verify universal properties across many inputs using a PHP property testing library (e.g., Eris or Pest with Faker):

**Test Framework:** Pest PHP with Faker for data generation

**Property Tests:**

1. **Notification Dispatch Property** (Property 1)
   - Generate random events (order placed, payment verified, etc.)
   - Verify notification job is queued for each event
   - Verify job contains correct recipient and data

2. **Async Processing Property** (Property 2)
   - Generate random notification triggers
   - Verify jobs are queued, not executed synchronously
   - Verify user request completes before email sends

3. **Retry Logic Property** (Property 3)
   - Generate random email failures
   - Verify exactly 3 retry attempts occur
   - Verify backoff intervals are correct (60s, 300s, 900s)

4. **Audit Logging Property** (Property 5)
   - Generate random notifications (success and failure)
   - Verify audit log entry exists for each
   - Verify log contains all required fields

5. **Preference Filtering Property** (Property 6)
   - Generate random users with random preference settings
   - Generate random non-critical notifications
   - Verify notifications respect user preferences

6. **Critical Override Property** (Property 7)
   - Generate random users with all notifications disabled
   - Generate random critical notifications
   - Verify critical notifications are sent regardless

7. **Currency Formatting Property** (Property 10)
   - Generate random monetary amounts (including edge cases: 0, negative, very large)
   - Verify all amounts formatted as ₹X.XX

8. **Content Accuracy Property** (Property 11)
   - Generate random notifications of each type
   - Verify rendered email contains all required data fields
   - Verify data matches source model

### Integration Testing

Integration tests will verify end-to-end flows:

**Test Scenarios:**
- Place order → verify buyer receives confirmation email
- Admin verifies payment → verify buyer receives payment confirmation
- Split order → verify buyer receives split notification with all trader orders
- Seller ships order → verify buyer and seller receive shipment notifications
- Complete delivery → verify buyer receives completion email
- Trader registers → verify admin receives alert
- Admin approves trader → verify trader receives approval email
- Product submitted → verify admin receives alert
- Admin approves product → verify seller receives approval email
- Payment released → verify seller receives payment notification

**Test Environment:**
- Use Mailtrap or similar for email capture
- Use in-memory queue driver for fast execution
- Use SQLite database for isolation

### Manual Testing Checklist

Before deployment, manually verify:

- [ ] All email templates render correctly in Gmail, Outlook, Apple Mail
- [ ] All emails render correctly on mobile devices
- [ ] All CTA buttons are clickable and link to correct pages
- [ ] All monetary amounts display with rupee symbol
- [ ] All images (logo) load correctly
- [ ] Unsubscribe links work (if implemented)
- [ ] Email deliverability (not marked as spam)
- [ ] Queue worker processes jobs correctly
- [ ] Failed jobs retry as expected
- [ ] Admin dashboard shows notification logs correctly
- [ ] Resend functionality works
- [ ] User preference settings save and apply correctly

## Implementation Phases

### Phase 1: Foundation (Week 1)
- Create database migrations for notification_preferences and notification_logs
- Create NotificationPreference and NotificationLog models
- Create NotificationType enum
- Set up base mailable class with branding
- Create email layout template with header/footer

### Phase 2: Core Notifications (Week 2-3)
- Implement order lifecycle events and listeners
- Create order-related mailables (confirmation, payment verified, split, shipped, delivered)
- Implement trader order events and listeners
- Create trader order mailables (assigned, shipped, delivered, cancelled)
- Add audit logging to all notification jobs

### Phase 3: Profile & Product Notifications (Week 4)
- Implement profile approval/rejection events
- Create profile-related mailables
- Implement product approval/rejection events
- Create product-related mailables
- Implement low stock alert logic

### Phase 4: Admin Alerts (Week 5)
- Implement admin alert events
- Create admin alert mailables
- Set up admin notification dashboard
- Implement notification log viewing and filtering

### Phase 5: Payment Notifications (Week 6)
- Implement payment-related events
- Create payment mailables (receipt, failure, refund, commission, reminder)
- Integrate with existing payment flow

### Phase 6: User Preferences (Week 7)
- Create notification preference UI
- Implement preference checking in jobs
- Implement digest mode batching
- Create daily digest email template

### Phase 7: Testing & Polish (Week 8)
- Write comprehensive unit tests
- Write property-based tests
- Write integration tests
- Manual testing across email clients
- Performance testing
- Documentation

## Performance Considerations

### Scalability

**Current Load Estimates:**
- 100 orders per day = 500 notifications per day (5 per order)
- 50 trader registrations per day = 50 admin alerts
- 200 product submissions per day = 200 admin alerts
- **Total: ~750 notifications per day**

**Queue Processing:**
- Database queue driver can handle 1000+ jobs/hour
- Each notification job takes ~1-2 seconds
- Current load requires ~15 minutes of processing per day
- Plenty of headroom for growth

**Optimization Strategies:**
- Use queue priorities (critical notifications first)
- Batch non-urgent notifications in digest mode
- Cache email templates for faster rendering
- Use database indexes on notification_logs for fast queries
- Consider Redis queue driver if load exceeds 10,000 notifications/day

### Resource Usage

**Database:**
- notification_logs table will grow ~750 rows/day = ~275,000 rows/year
- Implement log rotation (archive logs older than 1 year)
- Add indexes on frequently queried columns

**Email Sending:**
- SMTP rate limits typically 100-500 emails/hour
- Current load well within limits
- Monitor bounce rate and adjust sending patterns if needed

**Queue Workers:**
- Start with 1 queue worker
- Scale to 2-3 workers if queue depth consistently > 100
- Monitor worker memory usage (restart daily to prevent leaks)

## Security Considerations

### Email Security

**Prevent Email Spoofing:**
- Configure SPF, DKIM, and DMARC records for sending domain
- Use authenticated SMTP connection
- Verify sender email matches configured MAIL_FROM_ADDRESS

**Prevent Information Disclosure:**
- Don't include sensitive data (passwords, full credit card numbers) in emails
- Use secure links with tokens for sensitive actions
- Expire action links after reasonable time period

**Prevent Spam:**
- Implement rate limiting on notification triggers
- Validate email addresses before sending
- Provide unsubscribe mechanism
- Monitor bounce rates and remove invalid addresses

### Data Privacy

**GDPR Compliance:**
- Allow users to export their notification history
- Allow users to delete their notification history
- Respect user preference to opt out of non-critical notifications
- Include privacy policy link in email footer

**PII Handling:**
- Encrypt sensitive data in notification_logs table
- Implement data retention policy (delete logs after 1 year)
- Restrict admin access to notification logs (audit who views what)

## Deployment Strategy

### Pre-Deployment Checklist

- [ ] All migrations tested on staging database
- [ ] All tests passing (unit, property, integration)
- [ ] Email templates tested in multiple clients
- [ ] Queue worker configured and tested
- [ ] SMTP credentials configured in production .env
- [ ] SPF/DKIM/DMARC records configured
- [ ] Monitoring and alerting configured
- [ ] Rollback plan documented

### Deployment Steps

1. **Deploy Code:**
   - Deploy application code with new notification system
   - Don't enable notifications yet (use feature flag)

2. **Run Migrations:**
   - Run database migrations to create new tables
   - Verify migrations successful

3. **Seed Default Preferences:**
   - Create default notification preferences for existing users
   - All notifications enabled by default

4. **Test in Production:**
   - Enable notifications for admin users only
   - Verify emails send correctly
   - Check audit logs

5. **Gradual Rollout:**
   - Enable for 10% of users
   - Monitor for 24 hours
   - Enable for 50% of users
   - Monitor for 24 hours
   - Enable for 100% of users

6. **Monitor:**
   - Watch queue depth
   - Watch failed notification rate
   - Watch email bounce rate
   - Watch user feedback

### Rollback Plan

If critical issues occur:

1. **Disable Notifications:**
   - Set feature flag to disable all notifications
   - Existing queued jobs will still process

2. **Stop Queue Worker:**
   - Stop queue worker to prevent processing
   - Jobs remain in queue for later processing

3. **Investigate:**
   - Review error logs
   - Review failed notification logs
   - Identify root cause

4. **Fix and Redeploy:**
   - Fix issue in code
   - Deploy fix
   - Re-enable notifications
   - Restart queue worker

## Maintenance and Operations

### Daily Operations

**Queue Monitoring:**
- Check queue depth (should be < 100)
- Check failed job count (should be < 10)
- Restart queue worker if memory usage high

**Email Deliverability:**
- Check bounce rate (should be < 2%)
- Check spam complaint rate (should be < 0.1%)
- Remove invalid email addresses

**Audit Log Review:**
- Review permanently failed notifications
- Investigate patterns in failures
- Resend failed notifications if appropriate

### Weekly Operations

**Performance Review:**
- Review average delivery time
- Review notification volume trends
- Adjust queue worker count if needed

**User Feedback:**
- Review user complaints about notifications
- Adjust notification frequency if needed
- Improve email content based on feedback

### Monthly Operations

**Database Maintenance:**
- Archive old notification logs (> 90 days)
- Optimize notification_logs table
- Review and adjust indexes

**Template Updates:**
- Review email templates for improvements
- Update branding if needed
- A/B test subject lines for better open rates

**Security Review:**
- Review access logs for notification dashboard
- Update email authentication records if needed
- Review and update privacy policy

## Future Enhancements

### Phase 2 Features (Post-MVP)

**SMS Notifications:**
- Add SMS channel for critical notifications
- Integrate with SMS gateway (Twilio, AWS SNS)
- Add phone number verification

**Push Notifications:**
- Add web push notifications
- Add mobile app push notifications
- Implement notification center in UI

**Advanced Preferences:**
- Notification frequency controls (immediate, hourly, daily)
- Quiet hours (don't send between 10 PM - 8 AM)
- Channel preferences per notification type

**Analytics:**
- Email open rate tracking
- Click-through rate tracking
- Conversion tracking (email → action)
- A/B testing framework for subject lines

**Internationalization:**
- Multi-language email templates
- Locale-based formatting (currency, dates)
- Timezone-aware sending

**Advanced Features:**
- Notification templates editable by admin (no code deploy)
- Scheduled notifications (send at specific time)
- Recurring notifications (weekly reports)
- Notification workflows (if X then send Y)
