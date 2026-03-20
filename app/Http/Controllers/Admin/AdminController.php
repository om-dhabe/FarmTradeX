<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trader;
use App\Models\Category;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Get real statistics from database
        $stats = [
            // Trader statistics
            'total_traders' => Trader::count(),
            'pending_traders' => Trader::pending()->count(),
            'approved_traders' => Trader::approved()->count(),
            'active_traders' => Trader::active()->count(),

            // Category statistics
            'total_categories' => Category::count(),
            'active_categories' => Category::active()->count(),
            'total_subcategories' => DB::table('sub_categories')->count(),

            // Placeholder for other stats (will be filled when those modules are complete)
            'total_orders' => 0,
            'pending_orders' => 0,
            'total_products' => 0,
            'active_products' => 0,
        ];

        // Get recent activities (placeholder data for now)
        $recent_activities = [
            [
                'type' => 'trader_registration',
                'title' => 'New Trader Registration',
                'description' => 'A new trader has registered and is pending approval',
                'time' => '2 hours ago'
            ],
            [
                'type' => 'category_added',
                'title' => 'Category Added',
                'description' => 'New category "Spices" has been added to the system',
                'time' => '5 hours ago'
            ],
            [
                'type' => 'admin_login',
                'title' => 'Admin Login',
                'description' => 'Admin user logged into the system',
                'time' => '1 day ago'
            ],
        ];

        // Get pending approvals for immediate attention
        $pending_approvals = Trader::pending()
                                   ->with(['country', 'state', 'city'])
                                   ->latest()
                                   ->take(5)
                                   ->get();

        return view('admin.dashboard.index', compact('stats', 'recent_activities', 'pending_approvals'));
    }

    // Admin Users Management
    public function adminUsers(Request $request)
    {
        $query = AdminUser::query();

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                  ->orWhere('last_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $adminUsers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('adminUsers'));
    }

    public function createAdminUser()
    {
        return view('admin.users.create');
    }

    public function storeAdminUser(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:admin_users',
            'password' => 'required|string|min:8|confirmed',
            'mobile_no' => 'nullable|string|max:15',
            'is_active' => 'boolean',
            'reports' => 'boolean',
            'approval' => 'boolean',
            'trading' => 'boolean',
            'users' => 'boolean',
            'masters' => 'boolean',
            'payments' => 'boolean',
        ]);

        $data = $request->except(['password', 'password_confirmation']);
        $data['password'] = bcrypt($request->password);
        $data['confirmation_password'] = bcrypt($request->password);
        $data['created_by'] = auth('admin')->id();
        $data['is_active'] = $request->boolean('is_active', true);

        AdminUser::create($data);

        return redirect()->route('admin.users.index')
                         ->with('success', 'Admin user created successfully.');
    }

    public function editAdminUser($id)
    {
        $adminUser = AdminUser::findOrFail($id);
        return view('admin.users.edit', compact('adminUser'));
    }

    public function updateAdminUser(Request $request, $id)
    {
        $adminUser = AdminUser::findOrFail($id);

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:admin_users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'mobile_no' => 'nullable|string|max:15',
            'is_active' => 'boolean',
            'reports' => 'boolean',
            'approval' => 'boolean',
            'trading' => 'boolean',
            'users' => 'boolean',
            'masters' => 'boolean',
            'payments' => 'boolean',
        ]);

        $data = $request->except(['password', 'password_confirmation']);

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
            $data['confirmation_password'] = bcrypt($request->password);
        }

        $data['updated_by'] = auth('admin')->id();
        $data['is_active'] = $request->boolean('is_active', $adminUser->is_active);

        $adminUser->update($data);

        return redirect()->route('admin.users.index')
                         ->with('success', 'Admin user updated successfully.');
    }

    public function deleteAdminUser($id)
    {
        $adminUser = AdminUser::findOrFail($id);

        // Prevent self-deletion
        if ($adminUser->id === auth('admin')->id()) {
            return redirect()->route('admin.users.index')
                             ->with('error', 'You cannot delete your own account.');
        }

        $adminUser->delete();

        return redirect()->route('admin.users.index')
                         ->with('success', 'Admin user deleted successfully.');
    }

    // Traders Management
    public function traders()
    {
        $traders = collect([
            ['id' => 1, 'name' => 'Rajesh Kumar', 'type' => 'Buyer', 'status' => 'Active', 'registered_at' => '2024-01-15'],
            ['id' => 2, 'name' => 'Priya Sharma', 'type' => 'Supplier', 'status' => 'Pending', 'registered_at' => '2024-01-20'],
            ['id' => 3, 'name' => 'Amit Patel', 'type' => 'Both', 'status' => 'Active', 'registered_at' => '2024-01-18'],
        ]);

        return view('admin.traders.index', compact('traders'));
    }

    public function createTrader()
    {
        return view('admin.traders.create');
    }

    public function storeTrader(Request $request)
    {
        // Validation and store logic
        return redirect()->route('admin.traders.index')->with('success', 'Trader created successfully');
    }

    public function showTrader($id)
    {
        $trader = ['id' => $id, 'name' => 'Sample Trader', 'type' => 'Buyer', 'status' => 'Active'];
        return view('admin.traders.show', compact('trader'));
    }

    public function editTrader($id)
    {
        $trader = ['id' => $id, 'name' => 'Sample Trader', 'type' => 'Buyer', 'status' => 'Active'];
        return view('admin.traders.edit', compact('trader'));
    }

    public function updateTrader(Request $request, $id)
    {
        // Update logic
        return redirect()->route('admin.traders.index')->with('success', 'Trader updated successfully');
    }

    public function deleteTrader($id)
    {
        // Delete logic
        return redirect()->route('admin.traders.index')->with('success', 'Trader deleted successfully');
    }

    // Orders Management
    public function orders()
    {
        $orders = collect([
            ['id' => 1, 'trader' => 'Rajesh Kumar', 'type' => 'Buy', 'product' => 'Wheat', 'quantity' => '100 MT', 'status' => 'Active'],
            ['id' => 2, 'trader' => 'Priya Sharma', 'type' => 'Sell', 'product' => 'Rice', 'quantity' => '50 MT', 'status' => 'Completed'],
        ]);

        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = ['id' => $id, 'trader' => 'Sample Trader', 'type' => 'Buy', 'product' => 'Wheat'];
        return view('admin.orders.show', compact('order'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        // Update order status logic
        return redirect()->route('admin.orders.index')->with('success', 'Order status updated');
    }

    // Products Management
    public function products()
    {
        $products = collect([
            ['id' => 1, 'name' => 'Wheat', 'category' => 'Grains', 'status' => 'Active', 'suppliers' => 25],
            ['id' => 2, 'name' => 'Rice', 'category' => 'Grains', 'status' => 'Active', 'suppliers' => 18],
            ['id' => 3, 'name' => 'Cotton', 'category' => 'Cash Crops', 'status' => 'Active', 'suppliers' => 12],
        ]);

        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        return view('admin.products.create');
    }

    public function storeProduct(Request $request)
    {
        return redirect()->route('admin.products.index')->with('success', 'Product created successfully');
    }

    public function showProduct($id)
    {
        $product = ['id' => $id, 'name' => 'Sample Product', 'category' => 'Grains', 'status' => 'Active'];
        return view('admin.products.show', compact('product'));
    }

    public function editProduct($id)
    {
        $product = ['id' => $id, 'name' => 'Sample Product', 'category' => 'Grains', 'status' => 'Active'];
        return view('admin.products.edit', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully');
    }

    public function deleteProduct($id)
    {
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully');
    }

    // Categories Management
    public function categories()
    {
        $categories = collect([
            ['id' => 1, 'name' => 'Grains', 'products_count' => 15, 'status' => 'Active'],
            ['id' => 2, 'name' => 'Cash Crops', 'products_count' => 8, 'status' => 'Active'],
            ['id' => 3, 'name' => 'Pulses', 'products_count' => 12, 'status' => 'Active'],
        ]);

        return view('admin.categories.index', compact('categories'));
    }

    public function createCategory()
    {
        return view('admin.categories.create');
    }

    public function storeCategory(Request $request)
    {
        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully');
    }

    public function editCategory($id)
    {
        $category = ['id' => $id, 'name' => 'Sample Category', 'status' => 'Active'];
        return view('admin.categories.edit', compact('category'));
    }

    public function updateCategory(Request $request, $id)
    {
        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully');
    }

    public function deleteCategory($id)
    {
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully');
    }


// Approvals Management - Redirect to Trader Approvals

    public function approvals()
    {

// Redirect to the proper trader approvals controller
return redirect()->route('admin.approvals.traders.index');

    }

    public function approveTrader(Request $request, $id)
    {

// Redirect to the proper trader approvals controller
return redirect()->route('admin.approvals.traders.show', $id);

    }

    public function rejectTrader(Request $request, $id)
    {

// Redirect to the proper trader approvals controller
return redirect()->route('admin.approvals.traders.show', $id);

    }

    // Verifications Management
    public function verifications()
    {
        $verifications = collect([
            ['id' => 1, 'trader_name' => 'Trader 1', 'type' => 'Bank Details', 'status' => 'Pending', 'submitted_at' => '2024-01-22'],
            ['id' => 2, 'trader_name' => 'Trader 2', 'type' => 'Documents', 'status' => 'Pending', 'submitted_at' => '2024-01-23'],
        ]);

        return view('admin.verifications.index', compact('verifications'));
    }

    public function approveVerification(Request $request, $id)
    {
        return redirect()->route('admin.verifications.index')->with('success', 'Verification approved');
    }

    public function rejectVerification(Request $request, $id)
    {
        return redirect()->route('admin.verifications.index')->with('success', 'Verification rejected');
    }

    // Payments Management
    public function payments()
    {
        $payments = collect([
            ['id' => 1, 'trader' => 'Trader 1', 'type' => 'Receivable', 'amount' => 50000, 'status' => 'Pending'],
            ['id' => 2, 'trader' => 'Trader 2', 'type' => 'Payable', 'amount' => 30000, 'status' => 'Completed'],
        ]);

        return view('admin.payments.index', compact('payments'));
    }

    public function receivables()
    {
        $receivables = collect([
            ['id' => 1, 'trader' => 'Trader 1', 'amount' => 50000, 'due_date' => '2024-02-01', 'status' => 'Pending'],
        ]);

        return view('admin.payments.receivables', compact('receivables'));
    }

    public function payables()
    {
        $payables = collect([
            ['id' => 1, 'trader' => 'Trader 2', 'amount' => 30000, 'due_date' => '2024-02-05', 'status' => 'Pending'],
        ]);

        return view('admin.payments.payables', compact('payables'));
    }

    public function processPayment(Request $request, $id)
    {
        return redirect()->route('admin.payments.index')->with('success', 'Payment processed successfully');
    }

    // Transactions Management
    public function transactions()
    {
        $transactions = collect([
            ['id' => 1, 'type' => 'Commission', 'amount' => 2500, 'trader' => 'Trader 1', 'date' => '2024-01-20'],
            ['id' => 2, 'type' => 'Payment', 'amount' => 50000, 'trader' => 'Trader 2', 'date' => '2024-01-22'],
        ]);

        return view('admin.transactions.index', compact('transactions'));
    }

    public function showTransaction($id)
    {
        $transaction = ['id' => $id, 'type' => 'Commission', 'amount' => 2500, 'trader' => 'Sample Trader'];
        return view('admin.transactions.show', compact('transaction'));
    }

    // Commissions Management
    public function commissions()
    {
        $commissions = collect([
            ['id' => 1, 'trader' => 'Trader 1', 'order_value' => 100000, 'commission_rate' => '2%', 'commission_amount' => 2000],
            ['id' => 2, 'trader' => 'Trader 2', 'order_value' => 150000, 'commission_rate' => '3%', 'commission_amount' => 4500],
        ]);

        return view('admin.commissions.index', compact('commissions'));
    }

    public function commissionSetup()
    {
        $settings = [
            'domestic_rate' => 2.0,
            'international_rate' => 3.0,
            'minimum_order_value' => 10000,
        ];

        return view('admin.commissions.setup', compact('settings'));
    }

    public function saveCommissionSetup(Request $request)
    {
        return redirect()->route('admin.commissions.setup')->with('success', 'Commission settings updated');
    }

    // Reports
    public function reports()
    {
        return view('admin.reports.index');
    }

    public function registrationReport()
    {
        $registrations = collect([
            ['date' => '2024-01-20', 'registrations' => 5, 'approvals' => 3, 'rejections' => 1],
            ['date' => '2024-01-21', 'registrations' => 3, 'approvals' => 2, 'rejections' => 0],
        ]);

        return view('admin.reports.registration', compact('registrations'));
    }

    public function emailIntimationsReport()
    {
        $emails = collect([
            ['date' => '2024-01-20', 'type' => 'Registration Confirmation', 'sent' => 15, 'failed' => 1],
            ['date' => '2024-01-21', 'type' => 'Order Notification', 'sent' => 25, 'failed' => 0],
        ]);

        return view('admin.reports.email-intimations', compact('emails'));
    }

    public function inDemandItemsReport()
    {
        $items = collect([
            ['item' => 'Wheat', 'demand_count' => 45, 'supply_count' => 23, 'gap' => 22],
            ['item' => 'Rice', 'demand_count' => 32, 'supply_count' => 28, 'gap' => 4],
        ]);

        return view('admin.reports.in-demand-items', compact('items'));
    }

    public function transactionsReport()
    {
        return view('admin.reports.transactions');
    }

    public function paymentsReport()
    {
        return view('admin.reports.payments');
    }

    // Analytics - Redirect to new Reports Dashboard
    public function analytics()
    {
        return redirect()->route('admin.reports.index');
    }

    public function analyticsDashboard()
    {
        return redirect()->route('admin.reports.index');
    }

    public function tradersAnalytics()
    {
        return redirect()->route('admin.reports.sellers');
    }

    public function ordersAnalytics()
    {
        return redirect()->route('admin.reports.sales-analytics');
    }

    // Settings
    public function settings()
    {
        $settings = [
            'site_name' => 'FarmTradeX',
            'commission_rate_domestic' => 2.0,
            'commission_rate_international' => 3.0,
            'email_notifications' => true,
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function emailSettings()
    {
        $emailSettings = [
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 587,
            'smtp_username' => 'admin@farmtradex.com',
            'notifications_enabled' => true,
        ];

        return view('admin.settings.email', compact('emailSettings'));
    }

    public function saveEmailSettings(Request $request)
    {
        return redirect()->route('admin.settings.email')->with('success', 'Email settings updated');
    }

    // System Logs
    public function logs()
    {
        $logs = collect([
            ['date' => '2024-01-23', 'file' => 'laravel.log', 'size' => '2.5 MB', 'entries' => 150],
            ['date' => '2024-01-22', 'file' => 'laravel.log', 'size' => '1.8 MB', 'entries' => 120],
        ]);

        return view('admin.logs.index', compact('logs'));
    }

    public function showLog($date)
    {
        $logContent = "Sample log content for date: {$date}";
        return view('admin.logs.show', compact('date', 'logContent'));
    }

    public function deleteLog($date)
    {
        return redirect()->route('admin.logs.index')->with('success', 'Log deleted successfully');
    }

    // Backups
    public function backups()
    {
        $backups = collect([
            ['id' => 1, 'filename' => 'backup_2024_01_23.sql', 'size' => '15.2 MB', 'created_at' => '2024-01-23 10:00:00'],
            ['id' => 2, 'filename' => 'backup_2024_01_22.sql', 'size' => '14.8 MB', 'created_at' => '2024-01-22 10:00:00'],
        ]);

        return view('admin.backups.index', compact('backups'));
    }

    public function createBackup()
    {
        return redirect()->route('admin.backups.index')->with('success', 'Backup created successfully');
    }

    public function downloadBackup($id)
    {
        // Download logic
        return redirect()->route('admin.backups.index')->with('info', 'Backup download started');
    }

    public function deleteBackup($id)
    {
        return redirect()->route('admin.backups.index')->with('success', 'Backup deleted successfully');
    }

    // Notifications
    public function notifications()
    {
        $notifications = collect([
            ['id' => 1, 'title' => 'New Trader Registration', 'message' => 'A new trader has registered', 'read' => false, 'created_at' => '2024-01-23 09:30:00'],
            ['id' => 2, 'title' => 'Payment Received', 'message' => 'Payment of ₹50,000 received', 'read' => true, 'created_at' => '2024-01-22 14:15:00'],
        ]);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function sendNotification(Request $request)
    {
        return redirect()->route('admin.notifications')->with('success', 'Notification sent successfully');
    }

    public function markNotificationRead($id)
    {
        return redirect()->route('admin.notifications')->with('success', 'Notification marked as read');
    }

    // Profile Management
    public function profile()
    {
        $profile = [
            'name' => 'Admin User',
            'email' => 'admin@farmtradex.com',
            'role' => 'Super Admin',
            'last_login' => '2024-01-23 09:00:00',
        ];

        return view('admin.profile.index', compact('profile'));
    }

    public function changePassword(Request $request)
    {
        return redirect()->route('admin.profile')->with('success', 'Password changed successfully');
    }
}