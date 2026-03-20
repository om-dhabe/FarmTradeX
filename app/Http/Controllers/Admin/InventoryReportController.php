<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductInventory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryReportController extends Controller
{
    /**
     * Display the inventory status report.
     */
    public function index(Request $request)
    {
        // Summary Stats
        $totalActive = ProductInventory::activeStatus()->count();
        $totalInactive = ProductInventory::inactiveStatus()->count();
        
        $expiringSoon = ProductInventory::activeStatus()
            ->where('valid_until', '<=', Carbon::now()->addDays(3))
            ->count();

        $expiredToday = ProductInventory::inactiveStatus()
            ->whereDate('valid_until', Carbon::yesterday()) // Assuming expiry happened at midnight after valid_until passed
            ->count();

        // Recent Inactive Items (Expired)
        $recentExpired = ProductInventory::inactiveStatus()
            ->with(['product', 'product.subCategory'])
            ->orderBy('valid_until', 'desc')
            ->limit(10)
            ->get();

        // Expiring Soon Items
        $expiringItems = ProductInventory::activeStatus()
            ->with(['product', 'product.subCategory'])
            ->where('valid_until', '<=', Carbon::now()->addDays(3))
            ->orderBy('valid_until', 'asc') // Sooner first
            ->limit(10)
            ->get();

        return view('admin.reports.inventory.index', compact(
            'totalActive', 
            'totalInactive', 
            'expiringSoon', 
            'expiredToday', 
            'recentExpired', 
            'expiringItems'
        ));
    }
    
    /**
     * Export feature can be added here later if needed.
     */
}
