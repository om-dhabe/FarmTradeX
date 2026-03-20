# Implementation Plan: Email Notification System

- [x] 1. Set up database schema and base models


  - Create migration for notification_preferences table with user_id, user_type, notification_type, channel, enabled, digest_mode columns
  - Create migration for notification_logs table with type, recipient_email, recipient_id, recipient_type, related_model_type, related_model_id, status, error_message, attempts, sent_at columns
  - Create NotificationPreference model with relationships and helper methods (shouldSend, isCritical)
  - Create NotificationLog model with relationships, scopes (failed, sent, forRecipient), and morphTo relationship
  - Create NotificationType enum with all notification types and helper methods (isCritical, getDefaultSubject)
  - _Requirements: 6.1, 6.2, 6.3, 9.1, 9.3, 10.3_

- [ ]* 1.1 Write property test for notification preference filtering
  - **Property 6: User preference filtering**
  - **Validates: Requirements 7.2, 7.3**

- [ ]* 1.2 Write property test for critical notification override
  - **Property 7: Critical notification override**
  - **Validates: Requirements 7.5**

- [x] 2. Create base email infrastructure


  - Create base mailable class with Mahamandi branding (logo, colors, header/footer)
  - Create master email layout Blade template (resources/views/emails/layouts/master.blade.php)
  - Create email components for common elements (header, footer, button, table)
  - Add currency formatting helper function for rupee symbol and 2 decimal places
  - Configure email from address and name in config/mail.php if not already set
  - _Requirements: 8.1, 8.2, 8.3, 8.5, 10.2, 10.5_

- [ ]* 2.1 Write property test for email template completeness
  - **Property 9: Email template completeness**
  - **Validates: Requirements 8.1, 8.3**

- [ ]* 2.2 Write property test for currency formatting
  - **Property 10: Currency formatting consistency**
  - **Validates: Requirements 8.5**

- [x] 3. Implement order lifecycle notifications for buyers


  - Create OrderPlaced event with Order and User properties
  - Create PaymentVerified event with Order, User, and PaymentReceipt properties
  - Create OrderSplitCompleted event with Order and TraderOrders array
  - Create OrderShipped event with TraderOrder and shipping details
  - Create OrderDelivered event with Order and User
  - Create event listeners for each event that dispatch notification jobs
  - Register events and listeners in EventServiceProvider
  - _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 10.1_

- [x] 4. Create order notification mailables and jobs



  - Create OrderConfirmationMail mailable with order details, items table, amounts, payment instructions
  - Create PaymentVerifiedMail mailable with payment details, transaction info, next steps
  - Create OrderSplitMail mailable with list of trader orders and tracking information
  - Create OrderShippedMail mailable with tracking details and expected delivery date
  - Create OrderDeliveredMail mailable with delivery confirmation and feedback request
  - Create SendOrderConfirmationJob with retry logic, audit logging, and preference checking
  - Create SendPaymentVerifiedJob with retry logic, audit logging, and preference checking
  - Create SendOrderSplitJob with retry logic, audit logging, and preference checking
  - Create SendOrderShippedJob with retry logic, audit logging, and preference checking
  - Create SendOrderDeliveredJob with retry logic, audit logging, and preference checking
  - Configure 3 retries with exponential backoff (60s, 300s, 900s) on all jobs
  - Implement failed() method on all jobs to mark as permanently_failed in audit log
  - _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 6.1, 6.2, 6.3, 9.1_

- [ ]* 4.1 Write property test for notification dispatch completeness
  - **Property 1: Notification dispatch completeness**
  - **Validates: Requirements 1.1, 1.2, 1.3, 1.4, 1.5**

- [ ]* 4.2 Write property test for asynchronous processing
  - **Property 2: Asynchronous processing**
  - **Validates: Requirements 6.1**

- [ ]* 4.3 Write property test for retry logic
  - **Property 3: Retry with exponential backoff**
  - **Validates: Requirements 6.2**

- [ ]* 4.4 Write property test for audit logging
  - **Property 5: Audit log creation**
  - **Validates: Requirements 9.1, 9.3**

- [ ]* 4.5 Write property test for notification content accuracy
  - **Property 11: Notification content accuracy**
  - **Validates: Requirements 1.1, 1.2, 1.3, 1.4, 1.5**

- [x] 5. Integrate order notifications with existing code



  - Add OrderPlaced event dispatch in CheckoutController after order creation
  - Add PaymentVerified event dispatch in Admin/PaymentController after payment verification
  - Add OrderSplitCompleted event dispatch in Order model's splitToTraders() method
  - Add OrderShipped event dispatch in TraderOrderObserver when fulfillment_status changes to 'shipped'
  - Add OrderDelivered event dispatch in TraderOrderObserver when all trader orders are delivered
  - _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 10.1_

- [ ] 6. Checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.

- [x] 7. Implement seller order fulfillment notifications


  - Create TraderOrderAssigned event with TraderOrder and Trader properties
  - Create TraderOrderShipped event with TraderOrder, Trader, and shipping details
  - Create TraderOrderDelivered event with TraderOrder and Trader
  - Create TraderOrderCancelled event with TraderOrder, Trader, and cancellation reason
  - Create PaymentReleased event with SupplierPaymentRecord and Trader
  - Create event listeners for each event that dispatch notification jobs
  - Register events and listeners in EventServiceProvider
  - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5, 10.1_

- [x] 8. Create seller notification mailables and jobs


  - Create TraderOrderAssignedMail with order details, buyer info, fulfillment deadline
  - Create TraderOrderShippedMail with shipping confirmation and tracking info
  - Create TraderOrderDeliveredMail with delivery confirmation
  - Create TraderOrderCancelledMail with cancellation reason and required actions
  - Create PaymentReleasedMail with payment amount, commission breakdown, transaction reference
  - Create SendTraderOrderAssignedJob with retry logic, audit logging, preference checking
  - Create SendTraderOrderShippedJob with retry logic, audit logging, preference checking
  - Create SendTraderOrderDeliveredJob with retry logic, audit logging, preference checking
  - Create SendTraderOrderCancelledJob with retry logic, audit logging, preference checking
  - Create SendPaymentReleasedJob with retry logic, audit logging, preference checking
  - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5, 6.1, 6.2, 6.3, 9.1_

- [ ]* 8.1 Write property test for seller notification dispatch
  - **Property 1: Notification dispatch completeness**
  - **Validates: Requirements 2.1, 2.2, 2.3, 2.4, 2.5**

- [ ]* 8.2 Write property test for seller notification content
  - **Property 11: Notification content accuracy**
  - **Validates: Requirements 2.1, 2.2, 2.3, 2.4, 2.5**

- [x] 9. Integrate seller notifications with existing code



  - Add TraderOrderAssigned event dispatch in Order model's splitToTraders() method after creating trader orders
  - Add TraderOrderShipped event dispatch in Trader/ShippingController after marking order as shipped
  - Add TraderOrderDelivered event dispatch in Trader/OrderController after delivery confirmation
  - Add TraderOrderCancelled event dispatch in Order model's updateStatus() method when status is 'cancelled'
  - Add PaymentReleased event dispatch in Admin/PaymentController after releasing payment to seller
  - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5, 10.1_

- [x] 10. Implement profile and product management notifications


  - Create TraderProfileApproved event with Trader and Admin properties
  - Create TraderProfileRejected event with Trader, rejection reason, and Admin properties
  - Create ProductApproved event with Product and Trader properties
  - Create ProductRejected event with Product, rejection reason, and Trader properties
  - Create LowStockAlert event with Product, Trader, and current stock level
  - Create event listeners for each event that dispatch notification jobs
  - Register events and listeners in EventServiceProvider
  - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5, 10.1_

- [x] 11. Create profile and product notification mailables and jobs


  - Create TraderProfileApprovedMail with approval message, login credentials, next steps
  - Create TraderProfileRejectedMail with rejection reason and resubmission instructions
  - Create ProductApprovedMail with product details and visibility status
  - Create ProductRejectedMail with rejection reason and required corrections
  - Create LowStockAlertMail with product details, current stock, restock instructions
  - Create SendTraderProfileApprovedJob with retry logic, audit logging
  - Create SendTraderProfileRejectedJob with retry logic, audit logging
  - Create SendProductApprovedJob with retry logic, audit logging, preference checking
  - Create SendProductRejectedJob with retry logic, audit logging, preference checking
  - Create SendLowStockAlertJob with retry logic, audit logging, preference checking
  - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5, 6.1, 6.2, 6.3, 9.1_

- [ ]* 11.1 Write property test for profile/product notification dispatch
  - **Property 1: Notification dispatch completeness**
  - **Validates: Requirements 3.1, 3.2, 3.3, 3.4, 3.5**

- [ ]* 11.2 Write property test for profile/product notification content
  - **Property 11: Notification content accuracy**
  - **Validates: Requirements 3.1, 3.2, 3.3, 3.4, 3.5**

- [x] 12. Integrate profile and product notifications with existing code



  - Add TraderProfileApproved event dispatch in TraderObserver when status changes to 'approved'
  - Add TraderProfileRejected event dispatch in TraderObserver when status changes to 'rejected'
  - Add ProductApproved event dispatch in ProductObserver when status changes to 'approved'
  - Add ProductRejected event dispatch in ProductObserver when status changes to 'rejected'
  - Add LowStockAlert event dispatch in ProductInventory model when stock falls below threshold
  - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5, 10.1_

- [ ] 13. Checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.

- [x] 14. Implement admin alert notifications


  - Create AdminNewTraderRegistration event with Trader properties
  - Create AdminNewProductSubmission event with Product and Trader properties
  - Create AdminPaymentVerificationRequired event with Order and PaymentReceipt properties
  - Create AdminOrderApprovalRequired event with Order properties
  - Create AdminRefundRequest event with Refund and Order properties
  - Create event listeners for each event that dispatch notification jobs
  - Register events and listeners in EventServiceProvider
  - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5, 10.1_

- [x] 15. Create admin alert mailables and jobs



  - Create AdminNewTraderRegistrationMail with trader details and approval link
  - Create AdminNewProductSubmissionMail with product details and approval link
  - Create AdminPaymentVerificationRequiredMail with receipt details and verification link
  - Create AdminOrderApprovalRequiredMail with order details and approval actions
  - Create AdminRefundRequestMail with refund details and approval link
  - Create SendAdminNewTraderRegistrationJob with retry logic, audit logging
  - Create SendAdminNewProductSubmissionJob with retry logic, audit logging
  - Create SendAdminPaymentVerificationRequiredJob with retry logic, audit logging
  - Create SendAdminOrderApprovalRequiredJob with retry logic, audit logging
  - Create SendAdminRefundRequestJob with retry logic, audit logging
  - Get admin email addresses from config or AdminUser model
  - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5, 6.1, 6.2, 6.3, 9.1_

- [ ]* 15.1 Write property test for admin alert dispatch
  - **Property 1: Notification dispatch completeness**
  - **Validates: Requirements 4.1, 4.2, 4.3, 4.4, 4.5**

- [ ]* 15.2 Write property test for admin alert content
  - **Property 11: Notification content accuracy**
  - **Validates: Requirements 4.1, 4.2, 4.3, 4.4, 4.5**

- [ ] 16. Integrate admin alert notifications with existing code


  - Add AdminNewTraderRegistration event dispatch in RegisteredUserController after trader registration
  - Add AdminNewProductSubmission event dispatch in Trader/TraderProductController after product submission
  - Add AdminPaymentVerificationRequired event dispatch in CheckoutController after payment receipt upload
  - Add AdminOrderApprovalRequired event dispatch in CheckoutController after order creation
  - Add AdminRefundRequest event dispatch in Refund model after refund request creation
  - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5, 10.1_

- [ ] 17. Implement payment and financial notifications
  - Create PaymentReceiptIssued event with Order, User, and transaction details
  - Create PaymentFailed event with Order, User, and failure reason
  - Create RefundProcessed event with Refund, Order, and User properties
  - Create CommissionDeducted event with SupplierPaymentRecord and Trader properties
  - Create PaymentDueReminder event with SupplierPaymentRecord and Trader properties
  - Create event listeners for each event that dispatch notification jobs
  - Register events and listeners in EventServiceProvider
  - _Requirements: 5.1, 5.2, 5.3, 5.4, 5.5, 10.1_

- [ ] 18. Create payment notification mailables and jobs
  - Create PaymentReceiptMail with transaction details and invoice attachment
  - Create PaymentFailedMail with failure reason and retry instructions
  - Create RefundProcessedMail with refund amount and processing timeline
  - Create CommissionStatementMail with commission calculation breakdown
  - Create PaymentDueReminderMail with amount due and payment deadline
  - Create SendPaymentReceiptJob with retry logic, audit logging, preference checking
  - Create SendPaymentFailedJob with retry logic, audit logging
  - Create SendRefundProcessedJob with retry logic, audit logging
  - Create SendCommissionStatementJob with retry logic, audit logging, preference checking
  - Create SendPaymentDueReminderJob with retry logic, audit logging, preference checking
  - _Requirements: 5.1, 5.2, 5.3, 5.4, 5.5, 6.1, 6.2, 6.3, 9.1_

- [ ]* 18.1 Write property test for payment notification dispatch
  - **Property 1: Notification dispatch completeness**
  - **Validates: Requirements 5.1, 5.2, 5.3, 5.4, 5.5**

- [ ]* 18.2 Write property test for payment notification content
  - **Property 11: Notification content accuracy**
  - **Validates: Requirements 5.1, 5.2, 5.3, 5.4, 5.5**

- [x] 19. Integrate payment notifications with existing code
  - Add PaymentReceiptIssued event dispatch in Admin/PaymentController after payment verification
  - Add PaymentFailed event dispatch in Admin/PaymentController when payment is rejected
  - Add RefundProcessed event dispatch in Admin/RefundController after refund processing
  - Add CommissionDeducted event dispatch in SupplierPaymentRecord model when payment is calculated
  - Add PaymentDueReminder event dispatch in scheduled command that checks for due payments
  - _Requirements: 5.1, 5.2, 5.3, 5.4, 5.5, 10.1_

- [ ] 20. Checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 21. Implement notification preference management
  - Create NotificationPreferenceController with index, update methods
  - Create notification preference view (resources/views/preferences/notifications.blade.php)
  - Display all notification types grouped by category (orders, products, payments, etc.)
  - Add enable/disable toggles for each notification type
  - Add digest mode selector (immediate, daily, weekly)
  - Add save functionality that updates NotificationPreference records
  - Add routes for preference management in web.php
  - _Requirements: 7.1, 7.2, 7.3, 7.4_

- [ ]* 21.1 Write property test for preference persistence
  - **Property 6: User preference filtering**
  - **Validates: Requirements 7.2, 7.3**

- [ ]* 21.2 Write property test for digest mode batching
  - **Property 8: Digest mode batching**
  - **Validates: Requirements 7.4**

- [ ] 22. Implement digest mode functionality
  - Create scheduled command (SendDailyDigestCommand) that runs daily
  - Query notification_logs for users with digest_mode='daily' and status='queued'
  - Group queued notifications by user
  - Create DailyDigestMail mailable with summary of all notifications
  - Send digest email and mark individual notifications as 'sent_in_digest'
  - Register command in Kernel.php to run daily at 8 AM
  - _Requirements: 7.4_

- [ ] 23. Create admin notification dashboard
  - Create NotificationLogController with index, show, resend methods
  - Create notification log index view (resources/views/admin/notifications/index.blade.php)
  - Display searchable, filterable list of all notification logs
  - Add filters for status, type, recipient, date range
  - Add pagination for large result sets
  - Create notification log detail view (resources/views/admin/notifications/show.blade.php)
  - Display complete notification details including email content, delivery attempts, errors
  - Add resend button that dispatches notification job again
  - Add routes for notification log management in web.php
  - _Requirements: 9.2, 9.3, 9.4_

- [ ]* 23.1 Write property test for resend functionality
  - **Property 12: Resend functionality**
  - **Validates: Requirements 9.4**

- [ ] 24. Implement notification statistics and reporting
  - Create NotificationStatsController with index method
  - Create notification stats view (resources/views/admin/notifications/stats.blade.php)
  - Calculate and display success rate (sent / total)
  - Calculate and display failure rate (failed / total)
  - Calculate and display average delivery time (sent_at - created_at)
  - Display charts for notification volume over time
  - Display charts for notification types distribution
  - Display charts for failure reasons distribution
  - Add date range filter for statistics
  - Add export functionality for statistics (CSV, PDF)
  - _Requirements: 9.5_

- [ ]* 24.1 Write property test for statistics accuracy
  - **Property 13: Delivery statistics accuracy**
  - **Validates: Requirements 9.5**

- [ ] 25. Implement permanent failure logging
  - Update all notification jobs to implement failed() method
  - In failed() method, update notification log status to 'permanently_failed'
  - Log complete error message and stack trace
  - Create scheduled command (AlertPermanentFailuresCommand) that runs hourly
  - Query notification_logs for permanently_failed status in last hour
  - If count > 10, send alert email to admin team
  - Register command in Kernel.php
  - _Requirements: 6.3_

- [ ]* 25.1 Write property test for permanent failure logging
  - **Property 4: Permanent failure logging**
  - **Validates: Requirements 6.3**

- [ ] 26. Add notification preference seeding for existing users
  - Create seeder (NotificationPreferenceSeeder) that creates default preferences
  - For each existing User (buyer), create NotificationPreference records for all notification types
  - For each existing Trader, create NotificationPreference records for all notification types
  - For each existing AdminUser, create NotificationPreference records for all notification types
  - Set all preferences to enabled=true by default
  - Set digest_mode='immediate' by default
  - Run seeder as part of deployment
  - _Requirements: 7.1, 7.2, 7.3_

- [ ] 27. Create email template documentation
  - Document all available notification types in README
  - Document email template structure and components
  - Document how to add new notification types
  - Document how to customize email templates
  - Document how to test emails locally (Mailtrap, MailHog)
  - Document how to monitor email deliverability
  - _Requirements: 10.5_

- [ ] 28. Final checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 29. Configure queue worker for production
  - Update supervisor configuration to run queue worker
  - Configure queue worker to process 'default' queue
  - Set queue worker to restart on failure
  - Set queue worker memory limit (512MB)
  - Set queue worker timeout (60 seconds)
  - Configure queue worker to run 3 concurrent processes
  - Test queue worker processes jobs correctly
  - _Requirements: 6.1, 10.4_

- [ ] 30. Configure email monitoring and alerting
  - Set up monitoring for queue depth (alert if > 1000)
  - Set up monitoring for failed notification rate (alert if > 5%)
  - Set up monitoring for average delivery time (alert if > 5 minutes)
  - Set up monitoring for permanently failed notifications (alert if > 10 per hour)
  - Set up monitoring for queue worker status (alert if down)
  - Configure alert destinations (email to admin team, Slack webhook if available)
  - Document monitoring setup in README
  - _Requirements: 6.2, 6.3_

- [ ] 31. Perform end-to-end testing
  - Test complete order flow: place order → payment → split → ship → deliver
  - Verify buyer receives all expected emails at each stage
  - Verify seller receives all expected emails at each stage
  - Verify admin receives all expected alerts
  - Test notification preferences: disable notification → verify not sent
  - Test critical notification override: disable all → verify critical still sent
  - Test digest mode: enable digest → verify notifications batched
  - Test resend functionality: resend failed notification → verify sent
  - Test email rendering in Gmail, Outlook, Apple Mail
  - Test email rendering on mobile devices
  - Test all CTA buttons link to correct pages
  - _Requirements: All_

- [ ] 32. Create deployment documentation
  - Document pre-deployment checklist
  - Document deployment steps (code deploy, migrations, seeding, testing, rollout)
  - Document rollback plan
  - Document post-deployment monitoring
  - Document common issues and troubleshooting
  - Document maintenance procedures (daily, weekly, monthly)
  - _Requirements: All_
