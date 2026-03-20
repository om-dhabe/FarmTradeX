<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [WebsiteController::class, 'index'])->name('home');
Route::get('/about', [WebsiteController::class, 'about'])->name('about');
Route::get('/contact', [WebsiteController::class, 'contact'])->name('contact');
// Form submission routes
Route::post('/contact', [WebsiteController::class, 'contactSubmit'])->name('contact.submit');
Route::post('/career/apply', [WebsiteController::class, 'careerApply'])->name('career.apply');
Route::post('/import-export/inquiry', [WebsiteController::class, 'importExportInquiry'])->name('import-export.inquiry');
Route::post('/national-distributorship/apply', [WebsiteController::class, 'nationalDistributorshipApply'])->name('national-distributorship.apply');
Route::post('/help-center/ticket', [WebsiteController::class, 'helpCenterTicket'])->name('help-center.ticket');

Route::get('/categories', [WebsiteController::class, 'categories'])->name('categories.index');
Route::get('/categories/{category}', [WebsiteController::class, 'categoryProducts'])->name('categories.show');

Route::get('/products', [WebsiteController::class, 'products'])->name('products.index');
Route::get('/products/search', [WebsiteController::class, 'searchProducts'])->name('products.search');
Route::get('/products/{id}/{slug?}', [WebsiteController::class, 'productDetails'])->name('products.show');


// Cart Routes
Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('/api/cart/add', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::put('/api/cart/update/{itemId}', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('/api/cart/remove/{itemId}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::delete('/api/cart/clear', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
Route::get('/api/cart/count', [App\Http\Controllers\CartController::class, 'count'])->name('cart.count');
Route::get('/api/cart/validate', [App\Http\Controllers\CartController::class, 'validateStock'])->name('cart.validate');
Route::get('/api/cart/mini', [App\Http\Controllers\CartController::class, 'miniCart'])->name('cart.mini');
Route::get('/api/cart/detailed-calculations', [App\Http\Controllers\CartController::class, 'getDetailedCalculations'])->name('cart.detailed-calculations');

// Checkout Routes (Protected - Trader Authentication Required)
Route::middleware('auth:trader')->prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [App\Http\Controllers\CheckoutController::class, 'index'])->name('index');
    Route::get('/address/{id}', [App\Http\Controllers\CheckoutController::class, 'getAddress'])->name('address.get');
    Route::post('/save-address', [App\Http\Controllers\CheckoutController::class, 'saveAddress'])->name('save-address');
    Route::post('/review', [App\Http\Controllers\CheckoutController::class, 'review'])->name('review');
    Route::post('/create-provisional-po', [App\Http\Controllers\CheckoutController::class, 'createProvisionalPO'])->name('create-provisional-po');
    Route::get('/provisional-po/{id}', [App\Http\Controllers\CheckoutController::class, 'showProvisionalPO'])->name('provisional-po');
    Route::get('/provisional-po/{id}/payment-request', [App\Http\Controllers\CheckoutController::class, 'showPaymentRequest'])->name('provisional-po.payment-request');
    Route::post('/provisional-po/{id}/submit-payment', [App\Http\Controllers\CheckoutController::class, 'submitPaymentProof'])->name('provisional-po.submit-payment');
    Route::get('/provisional-po/{id}/download', [App\Http\Controllers\CheckoutController::class, 'downloadProvisionalPO'])->name('provisional-po.download');
    Route::get('/provisional-po/{id}/view-pdf', [App\Http\Controllers\CheckoutController::class, 'viewProvisionalPOPdf'])->name('provisional-po.view-pdf');
    Route::post('/provisional-po/{id}/payment', [App\Http\Controllers\CheckoutController::class, 'processPayment'])->name('payment');
    Route::post('/provisional-po/{id}/cancel', [App\Http\Controllers\CheckoutController::class, 'cancelProvisionalPO'])->name('provisional-po.cancel');
    Route::get('/success/{orderId}', [App\Http\Controllers\CheckoutController::class, 'success'])->name('success');
});

// Payment Routes (Protected - Buyer/Trader Authentication Required)
Route::middleware('auth:trader')->prefix('payment')->name('payment.')->group(function () {
    // Buyer Payment History
    Route::get('/history', [App\Http\Controllers\PaymentController::class, 'index'])->name('index');

    // Online Payment Flow (Razorpay)
    Route::get('/initiate/{provisionalPo}', [App\Http\Controllers\PaymentController::class, 'initiate'])->name('initiate');
    Route::get('/callback', [App\Http\Controllers\PaymentController::class, 'callback'])->name('callback');
    Route::get('/success/{order}', [App\Http\Controllers\PaymentController::class, 'success'])->name('success');
    Route::get('/failed/{transaction}', [App\Http\Controllers\PaymentController::class, 'failed'])->name('failed');

    // Offline Payment Flow
    Route::get('/offline/{provisionalPo}', [App\Http\Controllers\PaymentController::class, 'showOfflinePaymentForm'])->name('offline');
    Route::post('/offline/{provisionalPo}', [App\Http\Controllers\PaymentController::class, 'uploadOfflinePayment'])->name('offline.upload');

    // Receipt Download
    Route::get('/receipt/{receipt}', [App\Http\Controllers\PaymentController::class, 'downloadReceipt'])->name('receipt');
});

// Payment Webhook (Public - No Auth Required)
Route::post('/api/payment/razorpay/webhook', [App\Http\Controllers\PaymentController::class, 'webhook'])->name('payment.webhook');

// Static Pages
Route::get('/terms-and-conditions', [WebsiteController::class, 'termsAndConditions'])->name('terms.conditions');
Route::get('/privacy-policy', [WebsiteController::class, 'privacyPolicy'])->name('privacy.policy');
Route::get('/disclaimer', [WebsiteController::class, 'disclaimer'])->name('disclaimer');
Route::get('/today-trans-secure', [WebsiteController::class, 'todayTransSecure'])->name('today.trans.secure');
Route::get('/terms-of-use-buyer-seller', [WebsiteController::class, 'termsOfUseBuyerSeller'])->name('terms.buyer.seller');
Route::get('/liability-of-services', [WebsiteController::class, 'liabilityOfServices'])->name('liability.services');
Route::get('/faq', [WebsiteController::class, 'faq'])->name('faq');
Route::get('/career', [WebsiteController::class, 'career'])->name('career');
Route::get('/import-export', [WebsiteController::class, 'importExport'])->name('import.export');
Route::post('/import-export', [WebsiteController::class, 'postImportExport'])->name('import.export.post');
Route::get('/national-distributorship', [WebsiteController::class, 'nationalDistributorship'])->name('national.distributorship');
Route::post('/national-distributorship', [WebsiteController::class, 'postNationalDistributorship'])->name('national.distributorship.post');
Route::get('/help-center', [WebsiteController::class, 'helpCenter'])->name('help.center');
Route::get('/sitemap', [WebsiteController::class, 'sitemap'])->name('sitemap');

// Newsletter Subscription
Route::post('/newsletter/subscribe', [WebsiteController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');


// Dashboard Routes - All traders redirect to unified trader panel
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth:trader'])->name('dashboard');


// Trader Profile Routes
Route::middleware('auth:trader')->prefix('trader')->name('trader.')->group(function () {
    // Profile Completion Routes (must be before middleware that blocks incomplete profiles)
    Route::prefix('profile-completion')->name('profile-completion.')->group(function () {
        Route::get('/', [App\Http\Controllers\ProfileCompletionController::class, 'show'])->name('show');
        Route::post('/', [App\Http\Controllers\ProfileCompletionController::class, 'store'])->name('store');
        Route::get('/status', [App\Http\Controllers\ProfileCompletionController::class, 'status'])->name('status');
        Route::get('/edit', [App\Http\Controllers\ProfileCompletionController::class, 'edit'])->name('edit');
        Route::put('/update', [App\Http\Controllers\ProfileCompletionController::class, 'update'])->name('update');
    });

    // Dashboard (with profile completion middleware)
    Route::get('/dashboard', [App\Http\Controllers\Trader\TraderProductController::class, 'dashboard'])
        ->middleware('profile.completion')
        ->name('dashboard');

    Route::get('/profile', [App\Http\Controllers\Trader\TraderProfileController::class, 'show'])
        ->middleware('profile.completion')
        ->name('profile.show');
    // Apply profile completion middleware to all protected routes
    Route::middleware('profile.completion')->group(function () {
        Route::get('/profile/edit', [App\Http\Controllers\Trader\TraderProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [App\Http\Controllers\Trader\TraderProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profile/password', [App\Http\Controllers\Trader\TraderProfileController::class, 'updatePassword'])->name('profile.password');
        Route::post('/profile/save-address-for-checkout', [App\Http\Controllers\Trader\TraderProfileController::class, 'saveAddressForCheckout'])->name('profile.save-address-for-checkout');

        // Document Management Routes
        Route::get('/documents', [App\Http\Controllers\Trader\TraderDocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [App\Http\Controllers\Trader\TraderDocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}', [App\Http\Controllers\Trader\TraderDocumentController::class, 'show'])->name('documents.show');
    Route::patch('/documents/{document}/reupload', [App\Http\Controllers\Trader\TraderDocumentController::class, 'reupload'])->name('documents.reupload');
    Route::delete('/documents/{document}', [App\Http\Controllers\Trader\TraderDocumentController::class, 'destroy'])->name('documents.destroy');


    // Product Management Routes (Protected from buyers)
    Route::middleware('prevent.buyer.products')->group(function () {
        Route::resource('products', App\Http\Controllers\Trader\TraderProductController::class);
        Route::post('/products/{product}/toggle-status', [App\Http\Controllers\Trader\TraderProductController::class, 'toggleStatus'])->name('products.toggle-status');
        Route::get('/products/{product}/preview', [App\Http\Controllers\Trader\TraderProductController::class, 'preview'])->name('products.preview');

        // Expired Products Management (Task 59)
        Route::get('/products-expired', [App\Http\Controllers\Trader\TraderProductController::class, 'expiredProducts'])->name('products.expired');
        Route::patch('/products/{product}/extend-expiry', [App\Http\Controllers\Trader\TraderProductController::class, 'extendExpiry'])->name('products.extend-expiry');
        Route::delete('/products/{product}/remove-expiry', [App\Http\Controllers\Trader\TraderProductController::class, 'removeExpiry'])->name('products.remove-expiry');
    });


    // Product Inventory (Trader-scoped) - nested under products (Protected from buyers)
    Route::middleware('prevent.buyer.products')->prefix('products/{product}/inventory')->name('products.inventory.')->group(function () {
        Route::get('/', [App\Http\Controllers\Trader\ProductInventoryController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Trader\ProductInventoryController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Trader\ProductInventoryController::class, 'store'])->name('store');
        Route::get('/{inventory}', [App\Http\Controllers\Trader\ProductInventoryController::class, 'show'])->name('show');
        Route::get('/{inventory}/edit', [App\Http\Controllers\Trader\ProductInventoryController::class, 'edit'])->name('edit');
        Route::put('/{inventory}', [App\Http\Controllers\Trader\ProductInventoryController::class, 'update'])->name('update');
        Route::post('/{inventory}/resubmit', [App\Http\Controllers\Trader\ProductInventoryController::class, 'resubmit'])->name('resubmit');
        Route::delete('/{inventory}', [App\Http\Controllers\Trader\ProductInventoryController::class, 'destroy'])->name('destroy');
    });


    // API route for fetching consignment quantities (AJAX) - Protected from buyers
    Route::middleware('prevent.buyer.products')->get('/api/consignments/{consignment}/quantities', [App\Http\Controllers\Trader\ProductInventoryController::class, 'getConsignmentQuantities'])->name('api.consignment-quantities');

    // Order Management Routes
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [App\Http\Controllers\Trader\OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [App\Http\Controllers\Trader\OrderController::class, 'show'])->name('show');
        Route::post('/{order}/cancel', [App\Http\Controllers\Trader\OrderController::class, 'cancel'])->name('cancel');
        Route::post('/{order}/acknowledge-delivery/{item}', [App\Http\Controllers\Trader\OrderController::class, 'acknowledgeDelivery'])->name('acknowledge-delivery');

        // Shipping & Logistics Routes (Tasks 43-50)
        Route::prefix('{order}/shipping')->name('shipping.')->group(function () {
            Route::get('/', [App\Http\Controllers\Trader\ShippingController::class, 'show'])->name('show');
            Route::post('/dispatch', [App\Http\Controllers\Trader\ShippingController::class, 'submitDispatch'])->name('dispatch');
            Route::post('/document', [App\Http\Controllers\Trader\ShippingController::class, 'uploadDocument'])->name('document');
            Route::post('/tracking', [App\Http\Controllers\Trader\ShippingController::class, 'addTracking'])->name('tracking');
            Route::post('/pickup/schedule', [App\Http\Controllers\Trader\ShippingController::class, 'schedulePickup'])->name('pickup.schedule');
            Route::post('/pickup/confirm', [App\Http\Controllers\Trader\ShippingController::class, 'confirmPickup'])->name('pickup.confirm');
            Route::post('/insurance', [App\Http\Controllers\Trader\ShippingController::class, 'addInsurance'])->name('insurance');
            Route::post('/freight', [App\Http\Controllers\Trader\ShippingController::class, 'setFreightDetails'])->name('freight');
        });
    });

    // Provisional PO Management Routes
    Route::prefix('provisional-pos')->name('provisional-pos.')->group(function () {
        Route::get('/', [App\Http\Controllers\Trader\ProvisionalPOController::class, 'index'])->name('index');
        Route::get('/{provisionalPO}', [App\Http\Controllers\Trader\ProvisionalPOController::class, 'show'])->name('show');
    });

    // Seller Order Management Routes (Trader selling products - TraderOrders)
    Route::prefix('seller-orders')->name('seller-orders.')->group(function () {
        Route::get('/', [App\Http\Controllers\Trader\TraderOrderController::class, 'index'])->name('index');
        Route::get('/export', [App\Http\Controllers\Trader\TraderOrderController::class, 'export'])->name('export');
        Route::get('/{id}', [App\Http\Controllers\Trader\TraderOrderController::class, 'show'])->name('show');
        Route::post('/{id}/update-status', [App\Http\Controllers\Trader\TraderOrderController::class, 'updateStatus'])->name('update-status');
        Route::post('/{id}/cancel', [App\Http\Controllers\Trader\TraderOrderController::class, 'cancel'])->name('cancel');
        Route::get('/{id}/packing-slip', [App\Http\Controllers\Trader\TraderOrderController::class, 'packingSlip'])->name('packing-slip');
        Route::get('/{id}/download-pdf', [App\Http\Controllers\Trader\TraderOrderController::class, 'downloadPdf'])->name('download-pdf');
        Route::post('/{id}/regenerate-pdf', [App\Http\Controllers\Trader\TraderOrderController::class, 'regeneratePdf'])->name('regenerate-pdf');
    });

    // Bank Account Management Routes (Task 61)
    Route::prefix('bank-accounts')->name('bank-accounts.')->group(function () {
        Route::get('/', [App\Http\Controllers\Trader\BankAccountController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Trader\BankAccountController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Trader\BankAccountController::class, 'store'])->name('store');
        Route::get('/{bankAccount}/edit', [App\Http\Controllers\Trader\BankAccountController::class, 'edit'])->name('edit');
        Route::put('/{bankAccount}', [App\Http\Controllers\Trader\BankAccountController::class, 'update'])->name('update');
        Route::delete('/{bankAccount}', [App\Http\Controllers\Trader\BankAccountController::class, 'destroy'])->name('destroy');
        Route::patch('/{bankAccount}/set-default', [App\Http\Controllers\Trader\BankAccountController::class, 'setDefault'])->name('set-default');
    });

    // Notices Routes (Task 65)
    Route::prefix('notices')->name('notices.')->group(function () {
        Route::get('/', [App\Http\Controllers\Trader\NoticeController::class, 'index'])->name('index');
        Route::get('/unread-count', [App\Http\Controllers\Trader\NoticeController::class, 'unreadCount'])->name('unread-count');
        Route::get('/{notice}', [App\Http\Controllers\Trader\NoticeController::class, 'show'])->name('show');
        Route::post('/{notice}/mark-read', [App\Http\Controllers\Trader\NoticeController::class, 'markAsRead'])->name('mark-read');
    });

    // Proforma Invoice Routes (Task 53)
    Route::prefix('proforma-invoices')->name('proforma-invoices.')->group(function () {
        Route::get('/', [App\Http\Controllers\Trader\ProformaInvoiceController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Trader\ProformaInvoiceController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Trader\ProformaInvoiceController::class, 'store'])->name('store');
        Route::get('/{proformaInvoice}', [App\Http\Controllers\Trader\ProformaInvoiceController::class, 'show'])->name('show');
        Route::get('/{proformaInvoice}/download', [App\Http\Controllers\Trader\ProformaInvoiceController::class, 'downloadPDF'])->name('download');
        Route::post('/{proformaInvoice}/send', [App\Http\Controllers\Trader\ProformaInvoiceController::class, 'send'])->name('send');
        Route::delete('/{proformaInvoice}', [App\Http\Controllers\Trader\ProformaInvoiceController::class, 'destroy'])->name('destroy');
    });

    // Payment Receipts Routes (Task 62)
    Route::prefix('payments/receipts')->name('payments.receipts.')->group(function () {
        Route::get('/', [App\Http\Controllers\Trader\PaymentReceiptController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Trader\PaymentReceiptController::class, 'show'])->name('show');
        Route::get('/{id}/download', [App\Http\Controllers\Trader\PaymentReceiptController::class, 'downloadPdf'])->name('download');
        Route::post('/{id}/request', [App\Http\Controllers\Trader\PaymentReceiptController::class, 'requestPayment'])->name('request');
        Route::post('/statement', [App\Http\Controllers\Trader\PaymentReceiptController::class, 'downloadStatement'])->name('statement');
    });

    // Commission Reports Routes (Task 63)
    Route::prefix('commissions')->name('commissions.')->group(function () {
        Route::get('/', [App\Http\Controllers\Trader\CommissionReportController::class, 'index'])->name('index');
        Route::get('/summary', [App\Http\Controllers\Trader\CommissionReportController::class, 'summary'])->name('summary');
        Route::get('/{id}', [App\Http\Controllers\Trader\CommissionReportController::class, 'show'])->name('show');
        Route::get('/{id}/download', [App\Http\Controllers\Trader\CommissionReportController::class, 'downloadVoucher'])->name('download-voucher');
        Route::post('/statement', [App\Http\Controllers\Trader\CommissionReportController::class, 'downloadStatement'])->name('download-statement');
        Route::post('/{id}/acknowledge', [App\Http\Controllers\Trader\CommissionReportController::class, 'acknowledge'])->name('acknowledge');
    });

    // Subscription Management Routes (Task 64) - TEMPORARILY DISABLED
    /*
    Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
        Route::get('/plans', [App\Http\Controllers\Trader\SubscriptionController::class, 'plans'])->name('plans');
        Route::get('/checkout/{planId}', [App\Http\Controllers\Trader\SubscriptionController::class, 'checkout'])->name('checkout');
        Route::post('/purchase/{planId}', [App\Http\Controllers\Trader\SubscriptionController::class, 'purchase'])->name('purchase');
        Route::get('/status', [App\Http\Controllers\Trader\SubscriptionController::class, 'status'])->name('status');
        Route::post('/renew', [App\Http\Controllers\Trader\SubscriptionController::class, 'renew'])->name('renew');
        Route::post('/cancel', [App\Http\Controllers\Trader\SubscriptionController::class, 'cancel'])->name('cancel');
        Route::get('/{id}', [App\Http\Controllers\Trader\SubscriptionController::class, 'show'])->name('show');
    });
    */
    }); // End profile completion middleware group
}); // End trader routes group

// Admin Authentication Routes (Public)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [App\Http\Controllers\Admin\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Admin\AuthController::class, 'login']);
    Route::post('/logout', [App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');
});

// Admin Protected Routes
Route::prefix('admin')->name('admin.')->middleware(['admin.auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');

    // Profile Management
    Route::get('/profile', [App\Http\Controllers\Admin\AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [App\Http\Controllers\Admin\AuthController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [App\Http\Controllers\Admin\AuthController::class, 'showChangePasswordForm'])->name('change-password');
    Route::put('/change-password', [App\Http\Controllers\Admin\AuthController::class, 'changePassword'])->name('change-password.update');

    // Users Management (Admin Users & Traders)
    Route::middleware(['admin.auth:users'])->group(function () {
        Route::get('/users', [App\Http\Controllers\Admin\AdminController::class, 'adminUsers'])->name('users.index');
        Route::get('/users/create', [App\Http\Controllers\Admin\AdminController::class, 'createAdminUser'])->name('users.create');
        Route::post('/users', [App\Http\Controllers\Admin\AdminController::class, 'storeAdminUser'])->name('users.store');
        Route::get('/users/{id}/edit', [App\Http\Controllers\Admin\AdminController::class, 'editAdminUser'])->name('users.edit');
        Route::put('/users/{id}', [App\Http\Controllers\Admin\AdminController::class, 'updateAdminUser'])->name('users.update');
        Route::delete('/users/{id}', [App\Http\Controllers\Admin\AdminController::class, 'deleteAdminUser'])->name('users.delete');
    });

    // Traders Management
    Route::get('/traders', [App\Http\Controllers\Admin\TraderController::class, 'index'])->name('traders.index');
    Route::get('/traders/create', [App\Http\Controllers\Admin\TraderController::class, 'create'])->name('traders.create');
    Route::post('/traders', [App\Http\Controllers\Admin\TraderController::class, 'store'])->name('traders.store');
    Route::get('/traders/{trader}', [App\Http\Controllers\Admin\TraderController::class, 'show'])->name('traders.show');
    Route::get('/traders/{trader}/edit', [App\Http\Controllers\Admin\TraderController::class, 'edit'])->name('traders.edit');
    Route::put('/traders/{trader}', [App\Http\Controllers\Admin\TraderController::class, 'update'])->name('traders.update');
    Route::delete('/traders/{trader}', [App\Http\Controllers\Admin\TraderController::class, 'destroy'])->name('traders.delete');
    Route::post('/traders/{trader}/approve', [App\Http\Controllers\Admin\TraderController::class, 'approve'])->name('traders.approve');
    Route::post('/traders/{trader}/suspend', [App\Http\Controllers\Admin\TraderController::class, 'suspend'])->name('traders.suspend');
    Route::post('/traders/{trader}/activate', [App\Http\Controllers\Admin\TraderController::class, 'activate'])->name('traders.activate');
    Route::post('/traders/bulk-action', [App\Http\Controllers\Admin\TraderController::class, 'bulkAction'])->name('traders.bulk-action');
    // AJAX routes for location data
    Route::get('/countries/{country}/states', [App\Http\Controllers\Admin\TraderController::class, 'getStatesByCountry'])->name('traders.states');
    Route::get('/states/{state}/cities', [App\Http\Controllers\Admin\TraderController::class, 'getCitiesByState'])->name('traders.cities');

    // Trader Approvals Management
    Route::prefix('approvals/traders')->name('approvals.traders.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\TraderApprovalController::class, 'index'])->name('index');
        Route::get('/approved', [App\Http\Controllers\Admin\TraderApprovalController::class, 'approved'])->name('approved');
        Route::get('/rejected', [App\Http\Controllers\Admin\TraderApprovalController::class, 'rejected'])->name('rejected');
        Route::get('/{trader}', [App\Http\Controllers\Admin\TraderApprovalController::class, 'show'])->name('show');
        Route::post('/{trader}/approve', [App\Http\Controllers\Admin\TraderApprovalController::class, 'approve'])->name('approve');
        Route::post('/{trader}/reject', [App\Http\Controllers\Admin\TraderApprovalController::class, 'reject'])->name('reject');
        Route::post('/{trader}/disable', [App\Http\Controllers\Admin\TraderApprovalController::class, 'disable'])->name('disable');
        Route::post('/{trader}/impersonate', [App\Http\Controllers\Admin\TraderApprovalController::class, 'impersonate'])->name('impersonate');
        Route::post('/stop-impersonation', [App\Http\Controllers\Admin\TraderApprovalController::class, 'stopImpersonation'])->name('stop-impersonation');
        Route::post('/documents/{document}/verify', [App\Http\Controllers\Admin\TraderApprovalController::class, 'verifyDocument'])->name('documents.verify');
        Route::get('/documents/{document}/view', [App\Http\Controllers\Admin\TraderApprovalController::class, 'viewDocument'])->name('documents.view');
        Route::post('/bulk-approve', [App\Http\Controllers\Admin\TraderApprovalController::class, 'bulkApprove'])->name('bulk-approve');
    });

    // Categories Management - Masters Permission Required
    Route::middleware(['admin.auth:masters'])->group(function () {
        Route::get('/categories', [App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [App\Http\Controllers\Admin\CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'show'])->name('categories.show');
        Route::get('/categories/{category}/edit', [App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.delete');
        Route::patch('/categories/{category}/toggle-status', [App\Http\Controllers\Admin\CategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
        Route::post('/categories/bulk-action', [App\Http\Controllers\Admin\CategoryController::class, 'bulkAction'])->name('categories.bulk-action');
        Route::get('/categories/{category}/subcategories', [App\Http\Controllers\Admin\CategoryController::class, 'getSubCategories'])->name('categories.subcategories');

        // Sub Categories
        Route::get('/subcategories', [App\Http\Controllers\Admin\SubCategoryController::class, 'index'])->name('subcategories.index');
        Route::get('/subcategories/create', [App\Http\Controllers\Admin\SubCategoryController::class, 'create'])->name('subcategories.create');
        Route::post('/subcategories', [App\Http\Controllers\Admin\SubCategoryController::class, 'store'])->name('subcategories.store');
        Route::get('/subcategories/{subcategory}', [App\Http\Controllers\Admin\SubCategoryController::class, 'show'])->name('subcategories.show');
        Route::get('/subcategories/{subcategory}/edit', [App\Http\Controllers\Admin\SubCategoryController::class, 'edit'])->name('subcategories.edit');
        Route::put('/subcategories/{subcategory}', [App\Http\Controllers\Admin\SubCategoryController::class, 'update'])->name('subcategories.update');
        Route::delete('/subcategories/{subcategory}', [App\Http\Controllers\Admin\SubCategoryController::class, 'destroy'])->name('subcategories.delete');
        Route::patch('/subcategories/{subcategory}/toggle-status', [App\Http\Controllers\Admin\SubCategoryController::class, 'toggleStatus'])->name('subcategories.toggle-status');
        Route::post('/subcategories/bulk-action', [App\Http\Controllers\Admin\SubCategoryController::class, 'bulkAction'])->name('subcategories.bulk-action');
        Route::get('/categories/{category}/subcategories/ajax', [App\Http\Controllers\Admin\SubCategoryController::class, 'getByCategory'])->name('subcategories.by-category');

        // Parameters
        Route::get('/parameters', [App\Http\Controllers\Admin\ParameterController::class, 'index'])->name('parameters.index');
        Route::get('/parameters/create', [App\Http\Controllers\Admin\ParameterController::class, 'create'])->name('parameters.create');
        Route::post('/parameters', [App\Http\Controllers\Admin\ParameterController::class, 'store'])->name('parameters.store');
        Route::get('/parameters/{parameter}', [App\Http\Controllers\Admin\ParameterController::class, 'show'])->name('parameters.show');
        Route::get('/parameters/{parameter}/edit', [App\Http\Controllers\Admin\ParameterController::class, 'edit'])->name('parameters.edit');
        Route::put('/parameters/{parameter}', [App\Http\Controllers\Admin\ParameterController::class, 'update'])->name('parameters.update');
        Route::delete('/parameters/{parameter}', [App\Http\Controllers\Admin\ParameterController::class, 'destroy'])->name('parameters.delete');
        Route::patch('/parameters/{parameter}/toggle-status', [App\Http\Controllers\Admin\ParameterController::class, 'toggleStatus'])->name('parameters.toggle-status');
        Route::post('/parameters/bulk-action', [App\Http\Controllers\Admin\ParameterController::class, 'bulkAction'])->name('parameters.bulk-action');

        // Units of Measure
        Route::get('/uom', [App\Http\Controllers\Admin\UomController::class, 'index'])->name('uom.index');
        Route::post('/uom', [App\Http\Controllers\Admin\UomController::class, 'store'])->name('uom.store');
        Route::put('/uom/{uom}', [App\Http\Controllers\Admin\UomController::class, 'update'])->name('uom.update');
        Route::get('/uom/deactivate/{id}', [App\Http\Controllers\Admin\UomController::class, 'toggleStatus'])->name('uom.toggle-status');
        Route::delete('/uom/{uom}', [App\Http\Controllers\Admin\UomController::class, 'destroy'])->name('uom.delete');
        Route::get('/uom/by-type', [App\Http\Controllers\Admin\UomController::class, 'getByType'])->name('uom.by-type');
    });


    // Provisional PO Management - Admin Approval Workflow
    Route::prefix('provisional-pos')->name('provisional-pos.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\AdminProvisionalPOController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Admin\AdminProvisionalPOController::class, 'show'])->name('show');
        Route::post('/{id}/approve', [App\Http\Controllers\Admin\AdminProvisionalPOController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [App\Http\Controllers\Admin\AdminProvisionalPOController::class, 'reject'])->name('reject');
        Route::get('/{id}/download-pdf', [App\Http\Controllers\Admin\AdminProvisionalPOController::class, 'downloadPdf'])->name('download-pdf');
    });

    // Payment Receipts Management - Admin Verification
    Route::prefix('payments/receipts')->name('payments.receipts.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\PaymentReceiptController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Admin\PaymentReceiptController::class, 'show'])->name('show');
        Route::post('/{id}/verify', [App\Http\Controllers\Admin\PaymentReceiptController::class, 'verify'])->name('verify');
        Route::post('/{id}/reject', [App\Http\Controllers\Admin\PaymentReceiptController::class, 'reject'])->name('reject');
        Route::get('/{id}/download-proof', [App\Http\Controllers\Admin\PaymentReceiptController::class, 'downloadProof'])->name('download-proof');
    });

    // Company Settings Management
    Route::prefix('settings/company')->name('settings.company.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\CompanyMasterController::class, 'index'])->name('index');
        Route::get('/edit', [App\Http\Controllers\Admin\CompanyMasterController::class, 'edit'])->name('edit');
        Route::put('/', [App\Http\Controllers\Admin\CompanyMasterController::class, 'update'])->name('update');
        Route::post('/upload-logo', [App\Http\Controllers\Admin\CompanyMasterController::class, 'uploadLogo'])->name('upload-logo');
        Route::post('/upload-qr', [App\Http\Controllers\Admin\CompanyMasterController::class, 'uploadQrCode'])->name('upload-qr');
    });

    // Orders Management (Aggregator Model)
    Route::prefix('orders')->name('orders.')->group(function () {
        // Order list and details
        Route::get('/', [App\Http\Controllers\Admin\AdminOrderController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Admin\AdminOrderController::class, 'show'])->name('show');

        // Admin actions on orders
        Route::post('/{id}/confirm', [App\Http\Controllers\Admin\AdminOrderController::class, 'confirm'])->name('confirm');
        Route::post('/{id}/update-payment', [App\Http\Controllers\Admin\AdminOrderController::class, 'updatePayment'])->name('update-payment');
        Route::post('/{id}/split', [App\Http\Controllers\Admin\AdminOrderController::class, 'split'])->name('split');
        Route::post('/{id}/cancel', [App\Http\Controllers\Admin\AdminOrderController::class, 'cancel'])->name('cancel');

        // Trader Orders (split portions)
        Route::get('/trader-orders/list', [App\Http\Controllers\Admin\AdminOrderController::class, 'traderOrders'])->name('trader-orders.index');
        Route::get('/trader-orders/{id}', [App\Http\Controllers\Admin\AdminOrderController::class, 'showTraderOrder'])->name('trader-orders.show');
    });

    // Supplier Payment Management (Task 21 - Multi-Vendor Order Splitting)
    Route::prefix('supplier-payments')->name('supplier-payments.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\SupplierPaymentController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Admin\SupplierPaymentController::class, 'show'])->name('show');
        Route::post('/{id}/approve', [App\Http\Controllers\Admin\SupplierPaymentController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [App\Http\Controllers\Admin\SupplierPaymentController::class, 'reject'])->name('reject');
        Route::post('/{id}/mark-as-paid', [App\Http\Controllers\Admin\SupplierPaymentController::class, 'markAsPaid'])->name('mark-as-paid');
        Route::post('/{id}/put-on-hold', [App\Http\Controllers\Admin\SupplierPaymentController::class, 'putOnHold'])->name('put-on-hold');
        Route::post('/{id}/remove-hold', [App\Http\Controllers\Admin\SupplierPaymentController::class, 'removeHold'])->name('remove-hold');
        Route::post('/bulk-approve', [App\Http\Controllers\Admin\SupplierPaymentController::class, 'bulkApprove'])->name('bulk-approve');
    });

    // Products Management & Approval
    Route::prefix('products')->name('products.')->group(function () {
        // Product CRUD routes
        Route::get('/', [App\Http\Controllers\Admin\AdminProductController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\AdminProductController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\AdminProductController::class, 'store'])->name('store');
        Route::get('/{product}', [App\Http\Controllers\Admin\AdminProductController::class, 'show'])->name('show');
        Route::get('/{product}/edit', [App\Http\Controllers\Admin\AdminProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [App\Http\Controllers\Admin\AdminProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [App\Http\Controllers\Admin\AdminProductController::class, 'destroy'])->name('delete');

        // Product approval routes
        Route::get('/approval/queue', [App\Http\Controllers\Admin\AdminProductController::class, 'approvalQueue'])->name('approval.queue');
        Route::post('/{product}/approve', [App\Http\Controllers\Admin\AdminProductController::class, 'approve'])->name('approve');
        Route::post('/{product}/reject', [App\Http\Controllers\Admin\AdminProductController::class, 'reject'])->name('reject');
        Route::post('/bulk-approve', [App\Http\Controllers\Admin\AdminProductController::class, 'bulkApprove'])->name('bulk-approve');
        Route::post('/bulk-reject', [App\Http\Controllers\Admin\AdminProductController::class, 'bulkReject'])->name('bulk-reject');
        Route::post('/{product}/toggle-status', [App\Http\Controllers\Admin\AdminProductController::class, 'toggleStatus'])->name('toggle-status');

        // Product Inventory Management (Admin can manage inventory for any product)
        Route::prefix('{product}/inventory')->name('inventory.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\ProductInventoryController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Admin\ProductInventoryController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Admin\ProductInventoryController::class, 'store'])->name('store');
            Route::get('/{inventory}', [App\Http\Controllers\Admin\ProductInventoryController::class, 'show'])->name('show');
            Route::get('/{inventory}/edit', [App\Http\Controllers\Admin\ProductInventoryController::class, 'edit'])->name('edit');
            Route::put('/{inventory}', [App\Http\Controllers\Admin\ProductInventoryController::class, 'update'])->name('update');
            Route::delete('/{inventory}', [App\Http\Controllers\Admin\ProductInventoryController::class, 'destroy'])->name('destroy');
        });
    });

    // Approvals Management (Trader Registration Approvals) - Approval Permission Required
    Route::middleware(['admin.auth:approval'])->group(function () {
        Route::get('/approvals', [App\Http\Controllers\Admin\AdminController::class, 'approvals'])->name('approvals.index');
        Route::post('/approvals/{id}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approveTrader'])->name('approvals.approve');
        Route::post('/approvals/{id}/reject', [App\Http\Controllers\Admin\AdminController::class, 'rejectTrader'])->name('approvals.reject');

        // Verifications Management (Bank Details, Documents)
        Route::get('/verifications', [App\Http\Controllers\Admin\AdminController::class, 'verifications'])->name('verifications.index');
        Route::post('/verifications/{id}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approveVerification'])->name('verifications.approve');
        Route::post('/verifications/{id}/reject', [App\Http\Controllers\Admin\AdminController::class, 'rejectVerification'])->name('verifications.reject');
    });

    // Payments Management - Payments Permission Required
    Route::middleware(['admin.auth:payments'])->group(function () {
        Route::get('/payments', [App\Http\Controllers\Admin\AdminController::class, 'payments'])->name('payments.index');
        Route::get('/payments/receivables', [App\Http\Controllers\Admin\AdminController::class, 'receivables'])->name('payments.receivables');
        Route::get('/payments/payables', [App\Http\Controllers\Admin\AdminController::class, 'payables'])->name('payments.payables');
        Route::post('/payments/{id}/process', [App\Http\Controllers\Admin\AdminController::class, 'processPayment'])->name('payments.process');

        // Transactions Management
        Route::get('/transactions', [App\Http\Controllers\Admin\AdminController::class, 'transactions'])->name('transactions.index');
        Route::get('/transactions/{id}', [App\Http\Controllers\Admin\AdminController::class, 'showTransaction'])->name('transactions.show');

        // Commissions Management
        Route::get('/commissions', [App\Http\Controllers\Admin\AdminController::class, 'commissions'])->name('commissions.index');
        Route::get('/commissions/setup', [App\Http\Controllers\Admin\AdminController::class, 'commissionSetup'])->name('commissions.setup');
        Route::post('/commissions/setup', [App\Http\Controllers\Admin\AdminController::class, 'saveCommissionSetup'])->name('commissions.saveSetup');

        // Shipping & Logistics Management (Tasks 43-50)
        Route::prefix('shipping')->name('shipping.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\ShippingController::class, 'index'])->name('index');
            Route::get('/dashboard', [App\Http\Controllers\Admin\ShippingController::class, 'dashboard'])->name('dashboard');
            Route::get('/needs-follow-up', [App\Http\Controllers\Admin\ShippingController::class, 'needsFollowUp'])->name('needs-follow-up');
            Route::post('/{orderId}/follow-up', [App\Http\Controllers\Admin\ShippingController::class, 'sendFollowUp'])->name('send-follow-up');
            Route::post('/{orderId}/force-close', [App\Http\Controllers\Admin\ShippingController::class, 'forceClose'])->name('force-close');
            Route::get('/{orderId}', [App\Http\Controllers\Admin\ShippingController::class, 'show'])->name('show');
        });
    });

    // Reports - Reports Permission Required
    Route::middleware(['admin.auth:reports'])->group(function () {
        Route::get('/reports/registration', [App\Http\Controllers\Admin\AdminController::class, 'registrationReport'])->name('reports.registration');
        Route::get('/reports/email-intimations', [App\Http\Controllers\Admin\AdminController::class, 'emailIntimationsReport'])->name('reports.emailIntimations');
        Route::get('/reports/in-demand-items', [App\Http\Controllers\Admin\AdminController::class, 'inDemandItemsReport'])->name('reports.inDemandItems');
        Route::get('/reports/transactions', [App\Http\Controllers\Admin\AdminController::class, 'transactionsReport'])->name('reports.transactions');
        Route::get('/reports/payments', [App\Http\Controllers\Admin\AdminController::class, 'paymentsReport'])->name('reports.payments');

        // New Reports & Analytics (Tasks 116-127)
        Route::prefix('reports')->name('reports.')->group(function () {
            // Reports Dashboard (Task 125)
            Route::get('/', [App\Http\Controllers\Admin\ReportsDashboardController::class, 'index'])->name('index');
            // Shipment Reports (Task 116)
            Route::get('/shipments', [App\Http\Controllers\Admin\ShipmentReportController::class, 'index'])->name('shipments');
            Route::get('/shipments/export/{format}', [App\Http\Controllers\Admin\ShipmentReportController::class, 'export'])->name('shipments.export');
            
            // Customer Analytics (Task 117)
            Route::get('/customers', [App\Http\Controllers\Admin\CustomerAnalyticsController::class, 'index'])->name('customers');
            Route::get('/customers/{id}', [App\Http\Controllers\Admin\CustomerAnalyticsController::class, 'show'])->name('customers.show');
            Route::get('/customers/export/{format}', [App\Http\Controllers\Admin\CustomerAnalyticsController::class, 'export'])->name('customers.export');
            
            // Sales Analytics (Task 118)
            Route::get('/sales-analytics', [App\Http\Controllers\Admin\SalesAnalyticsController::class, 'index'])->name('sales-analytics');
            Route::get('/sales-analytics/trend-data', [App\Http\Controllers\Admin\SalesAnalyticsController::class, 'getTrendData'])->name('sales-analytics.trend-data');
            Route::get('/sales-analytics/top-products', [App\Http\Controllers\Admin\SalesAnalyticsController::class, 'getTopProducts'])->name('sales-analytics.top-products');
            Route::get('/sales-analytics/category-distribution', [App\Http\Controllers\Admin\SalesAnalyticsController::class, 'getCategoryDistribution'])->name('sales-analytics.category-distribution');
            Route::get('/sales-analytics/export/{format}', [App\Http\Controllers\Admin\SalesAnalyticsController::class, 'export'])->name('sales-analytics.export');
            
            // Seller Performance Reports (Task 119)
            Route::get('/sellers', [App\Http\Controllers\Admin\SellerReportController::class, 'index'])->name('sellers');
            Route::get('/sellers/{id}', [App\Http\Controllers\Admin\SellerReportController::class, 'show'])->name('sellers.show');
            Route::get('/sellers/export/{format}', [App\Http\Controllers\Admin\SellerReportController::class, 'export'])->name('sellers.export');
            
            // Buyer Activity Reports (Task 120)
            Route::get('/buyers', [App\Http\Controllers\Admin\BuyerReportController::class, 'index'])->name('buyers');
            Route::get('/buyers/{id}', [App\Http\Controllers\Admin\BuyerReportController::class, 'show'])->name('buyers.show');
            Route::get('/buyers/registration-trend', [App\Http\Controllers\Admin\BuyerReportController::class, 'getRegistrationTrendData'])->name('buyers.registration-trend');
            Route::get('/buyers/export/{format}', [App\Http\Controllers\Admin\BuyerReportController::class, 'export'])->name('buyers.export');
            
            // Product Performance Reports (Task 121)
            Route::get('/products', [App\Http\Controllers\Admin\ProductReportController::class, 'index'])->name('products');
            Route::get('/products/{id}', [App\Http\Controllers\Admin\ProductReportController::class, 'show'])->name('products.show');
            Route::get('/products/export/{format}', [App\Http\Controllers\Admin\ProductReportController::class, 'export'])->name('products.export');
            
            // Financial Summary Reports (Task 122)
            Route::get('/financial', [App\Http\Controllers\Admin\FinancialReportController::class, 'index'])->name('financial');
            Route::get('/financial/monthly-comparison', [App\Http\Controllers\Admin\FinancialReportController::class, 'getMonthlyComparison'])->name('financial.monthly-comparison');
            Route::get('/financial/payment-breakdown', [App\Http\Controllers\Admin\FinancialReportController::class, 'getPaymentBreakdown'])->name('financial.payment-breakdown');
            Route::get('/financial/export/{format}', [App\Http\Controllers\Admin\FinancialReportController::class, 'export'])->name('financial.export');
            Route::post('/financial/export-accounting', [App\Http\Controllers\Admin\FinancialReportController::class, 'exportAccounting'])->name('financial.export-accounting');
            
            // Inventory Status Report (New)
            Route::get('/inventory', [App\Http\Controllers\Admin\InventoryReportController::class, 'index'])->name('inventory');
            
            // Approval Time Analytics (Task 123)
            Route::get('/approvals', [App\Http\Controllers\Admin\ApprovalAnalyticsController::class, 'index'])->name('approvals');
            Route::get('/approvals/export/{format}', [App\Http\Controllers\Admin\ApprovalAnalyticsController::class, 'export'])->name('approvals.export');
            
            // Custom Report Builder (Task 126)
            Route::get('/custom-builder', [App\Http\Controllers\Admin\CustomReportController::class, 'index'])->name('custom-builder');
            Route::post('/custom-builder/generate', [App\Http\Controllers\Admin\CustomReportController::class, 'generate'])->name('custom-builder.generate');
            Route::get('/custom-builder/export', [App\Http\Controllers\Admin\CustomReportController::class, 'export'])->name('custom-builder.export');
            Route::post('/custom-builder/save', [App\Http\Controllers\Admin\CustomReportController::class, 'save'])->name('custom-builder.save');
            Route::get('/custom-builder/load/{id}', [App\Http\Controllers\Admin\CustomReportController::class, 'load'])->name('custom-builder.load');
            Route::delete('/custom-builder/delete/{id}', [App\Http\Controllers\Admin\CustomReportController::class, 'delete'])->name('custom-builder.delete');
            Route::get('/custom-builder/list', [App\Http\Controllers\Admin\CustomReportController::class, 'list'])->name('custom-builder.list');
            
            // Audit Logs
            Route::get('/audit-logs', [App\Http\Controllers\Admin\ReportAuditController::class, 'index'])->name('audit-logs');
            Route::get('/audit-logs/statistics', [App\Http\Controllers\Admin\ReportAuditController::class, 'statistics'])->name('audit-logs.statistics');
        });

        // Analytics
        Route::get('/analytics', [App\Http\Controllers\Admin\AdminController::class, 'analytics'])->name('analytics.index');
        Route::get('/analytics/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'analyticsDashboard'])->name('analytics.dashboard');
        Route::get('/analytics/traders', [App\Http\Controllers\Admin\AdminController::class, 'tradersAnalytics'])->name('analytics.traders');
        Route::get('/analytics/orders', [App\Http\Controllers\Admin\AdminController::class, 'ordersAnalytics'])->name('analytics.orders');
    });

    // Settings

    Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/reset', [App\Http\Controllers\Admin\SettingsController::class, 'reset'])->name('settings.reset');
    Route::post('/settings/clear.cache', [App\Http\Controllers\Admin\SettingsController::class, 'clearCache'])->name('settings.clear.cache');

    // Legacy Settings Routes (for backward compatibility)

    Route::get('/settings/email', [App\Http\Controllers\Admin\AdminController::class, 'emailSettings'])->name('settings.email');
    Route::post('/settings/email', [App\Http\Controllers\Admin\AdminController::class, 'saveEmailSettings'])->name('settings.saveEmail');

    // System Logs
    Route::get('/logs', [App\Http\Controllers\Admin\AdminController::class, 'logs'])->name('logs.index');
    Route::get('/logs/{date}', [App\Http\Controllers\Admin\AdminController::class, 'showLog'])->name('logs.show');
    Route::delete('/logs/{date}', [App\Http\Controllers\Admin\AdminController::class, 'deleteLog'])->name('logs.delete');

    // Backups
    Route::get('/backups', [App\Http\Controllers\Admin\AdminController::class, 'backups'])->name('backups.index');
    Route::post('/backups/create', [App\Http\Controllers\Admin\AdminController::class, 'createBackup'])->name('backups.create');
    Route::get('/backups/{id}/download', [App\Http\Controllers\Admin\AdminController::class, 'downloadBackup'])->name('backups.download');
    Route::delete('/backups/{id}', [App\Http\Controllers\Admin\AdminController::class, 'deleteBackup'])->name('backups.delete');

    // Notifications
    Route::get('/notifications', [App\Http\Controllers\Admin\AdminController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/send', [App\Http\Controllers\Admin\AdminController::class, 'sendNotification'])->name('notifications.send');
    Route::put('/notifications/{id}/mark-read', [App\Http\Controllers\Admin\AdminController::class, 'markNotificationRead'])->name('notifications.markRead');
});

// API Routes for Cascading Dropdowns
Route::prefix('api')->group(function () {
    Route::get('/countries', function () {
        return App\Models\Country::active()->orderBy('country_name')->get(['id', 'country_name']);
    });
    Route::get('/states/{country}', function ($countryId) {
        return App\Models\State::where('country_id', $countryId)->active()->orderBy('state_name')->get(['id', 'state_name']);
    });
    Route::get('/cities/{state}', function ($stateId) {
        return App\Models\City::where('state_id', $stateId)->active()->orderBy('city_name')->get(['id', 'city_name']);
    });

    // Subcategories by category for product forms
    Route::get('/categories/{category}/subcategories', function ($categoryId) {
        return App\Models\SubCategory::where('category_id', $categoryId)
            ->where('active', true)
            ->orderBy('sub_category_name')
            ->get(['id', 'sub_category_name']);
    })->name('api.categories.subcategories');

    // Parameters by subcategory for dynamic custom fields
    Route::get('/subcategories/{subcategory}/parameters', function ($subcategoryId) {
        $subCategory = App\Models\SubCategory::find($subcategoryId);
        if (!$subCategory) {
            return response()->json([]);
        }

        $parameters = $subCategory->parameters()
            ->where('active', true)
            ->withPivot('mandatory_flag', 'order')
            ->orderBy('sub_category_parameter.order')
            ->get()
            ->map(function ($param) {
                return [
                    'id' => $param->id,
                    'parameter_name' => $param->parameter_name,
                    'parameter_slug' => $param->parameter_slug,
                    'data_type' => $param->data_type,
                    'is_required' => (bool) $param->pivot->mandatory_flag,
                ];
            });

        return response()->json($parameters);
    })->name('api.subcategories.parameters');

    // Consignment quantities for dynamic dropdowns
    Route::get('/consignments/{consignment}/quantities', function ($consignmentId) {
        return App\Models\ConsignmentQuantity::where('consignment_id', $consignmentId)->where('is_active', true)
            ->orderBy('quantity')
            ->get(['id', 'quantity', 'quantity_label', 'net_weight', 'uom']);
    })->name('api.consignments.quantities');
});

// Buyer Routes (Authenticated Buyers - supports both web and trader guards)
Route::middleware(['auth:web,trader'])->prefix('buyer')->name('buyer.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Buyer\BuyerDashboardController::class, 'index'])->name('dashboard');

    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/active', [App\Http\Controllers\Buyer\BuyerDashboardController::class, 'activeOrders'])->name('active');
        Route::get('/history', [App\Http\Controllers\Buyer\BuyerDashboardController::class, 'ordersHistory'])->name('history');
        Route::get('/history/export-csv', [App\Http\Controllers\Buyer\BuyerDashboardController::class, 'exportOrdersCSV'])->name('history.export-csv');
        Route::get('/tentative', [App\Http\Controllers\Buyer\BuyerDashboardController::class, 'tentativeOrders'])->name('tentative');
        Route::get('/purchase-orders', [App\Http\Controllers\Buyer\BuyerDashboardController::class, 'purchaseOrders'])->name('purchase-orders');
        Route::get('/{order}', [App\Http\Controllers\Buyer\BuyerDashboardController::class, 'show'])->name('show');
    });

    // Profile (Task 74)
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/edit', [App\Http\Controllers\Buyer\ProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [App\Http\Controllers\Buyer\ProfileController::class, 'update'])->name('update');
        Route::put('/password', [App\Http\Controllers\Buyer\ProfileController::class, 'updatePassword'])->name('password');
        Route::post('/avatar', [App\Http\Controllers\Buyer\ProfileController::class, 'uploadAvatar'])->name('avatar');

        // Addresses
        Route::post('/addresses', [App\Http\Controllers\Buyer\ProfileController::class, 'addAddress'])->name('addresses.add');
        Route::put('/addresses/{id}', [App\Http\Controllers\Buyer\ProfileController::class, 'updateAddress'])->name('addresses.update');
        Route::post('/addresses/{id}/set-default', [App\Http\Controllers\Buyer\ProfileController::class, 'setDefaultAddress'])->name('addresses.set-default');
        Route::delete('/addresses/{id}', [App\Http\Controllers\Buyer\ProfileController::class, 'deleteAddress'])->name('addresses.delete');

        // Bank Details
        Route::post('/bank-details', [App\Http\Controllers\Buyer\ProfileController::class, 'addBankDetail'])->name('bank-details.add');
        Route::put('/bank-details/{id}', [App\Http\Controllers\Buyer\ProfileController::class, 'updateBankDetail'])->name('bank-details.update');
        Route::delete('/bank-details/{id}', [App\Http\Controllers\Buyer\ProfileController::class, 'deleteBankDetail'])->name('bank-details.delete');
    });

    // Payment Receipts (Task 70)
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/receipts', [App\Http\Controllers\Buyer\PaymentReceiptController::class, 'index'])->name('receipts');
        Route::get('/receipts/{id}', [App\Http\Controllers\Buyer\PaymentReceiptController::class, 'show'])->name('receipts.show');
        Route::get('/receipts/{id}/pdf', [App\Http\Controllers\Buyer\PaymentReceiptController::class, 'downloadPDF'])->name('receipts.pdf');
        Route::get('/history', [App\Http\Controllers\Buyer\PaymentReceiptController::class, 'paymentHistory'])->name('history');
    });

    // Favorites (Task 73)
    Route::prefix('favorites')->name('favorites.')->group(function () {
        Route::get('/', [App\Http\Controllers\Buyer\FavoriteController::class, 'index'])->name('index');
        Route::post('/toggle', [App\Http\Controllers\Buyer\FavoriteController::class, 'toggle'])->name('toggle');
        Route::get('/check', [App\Http\Controllers\Buyer\FavoriteController::class, 'check'])->name('check');
    });

    // Notices (Task 75)
    Route::prefix('notices')->name('notices.')->group(function () {
        Route::get('/', [App\Http\Controllers\Buyer\NoticeController::class, 'index'])->name('index');
        Route::post('/{id}/read', [App\Http\Controllers\Buyer\NoticeController::class, 'markRead'])->name('mark-read');
        Route::get('/unread-count', [App\Http\Controllers\Buyer\NoticeController::class, 'unreadCount'])->name('unread-count');
    });

    // Shipping & Logistics (Tasks 46-47)
    Route::prefix('shipping')->name('shipping.')->group(function () {
        Route::get('/tracking/{orderId}', [App\Http\Controllers\Buyer\ShippingController::class, 'viewTracking'])->name('tracking');
        Route::get('/pending-receipts', [App\Http\Controllers\Buyer\ShippingController::class, 'pendingReceipts'])->name('pending-receipts');
        Route::post('/{orderId}/confirm-receipt', [App\Http\Controllers\Buyer\ShippingController::class, 'confirmReceipt'])->name('confirm-receipt');
    });
});

require __DIR__ . '/auth.php';
