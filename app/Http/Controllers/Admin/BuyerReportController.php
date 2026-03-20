<?php

namespace App\Http\Controllers\Admin;

use App\Models\Trader;
use App\Models\Order;
use App\Services\ExportService;
use App\Exports\BuyerReportExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class BuyerReportController extends ReportController
{
    protected $exportService;

    public function __construct(ExportService $exportService)
    {
        $this->exportService = $exportService;
    }

    /**
     * Get buyer location string
     */
    protected function getBuyerLocation($buyer)
    {
        $location = [];
        
        if ($buyer->city_id && $buyer->city && is_object($buyer->city)) {
            $location[] = $buyer->city->city_name;
        } elseif ($buyer->city && is_string($buyer->city)) {
            $location[] = $buyer->city;
        }
        
        if ($buyer->state_id && $buyer->state && is_object($buyer->state)) {
            $location[] = $buyer->state->state_name;
        }
        
        return !empty($location) ? implode(', ', $location) : 'N/A';
    }

    /**
     * Display buyer activity report
     */
    public function index(Request $request)
    {
        $this->validateDateRange($request);

        // Get filters
        $fromDate = $request->from_date;
        $toDate = $request->to_date;
        $search = $request->search;

        // Build query for buyers
        $query = Trader::buyers()
            ->with(['orders' => function ($q) use ($fromDate, $toDate) {
                $q->where('payment_status', 'paid');
                if ($fromDate) {
                    $q->whereDate('created_at', '>=', $fromDate);
                }
                if ($toDate) {
                    $q->whereDate('created_at', '<=', $toDate);
                }
            }])
            ->withCount(['orders as order_count' => function ($q) use ($fromDate, $toDate) {
                $q->where('payment_status', 'paid');
                if ($fromDate) {
                    $q->whereDate('created_at', '>=', $fromDate);
                }
                if ($toDate) {
                    $q->whereDate('created_at', '<=', $toDate);
                }
            }])
            ->withSum(['orders as total_purchase' => function ($q) use ($fromDate, $toDate) {
                $q->where('payment_status', 'paid');
                if ($fromDate) {
                    $q->whereDate('created_at', '>=', $fromDate);
                }
                if ($toDate) {
                    $q->whereDate('created_at', '<=', $toDate);
                }
            }], 'total_amount');

        // Apply search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('trader_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('trader_id', 'LIKE', "%{$search}%")
                    ->orWhere('organization_name', 'LIKE', "%{$search}%");
            });
        }

        // Get buyers with activity
        $buyers = $query->having('order_count', '>', 0)
            ->orderByDesc('total_purchase')
            ->paginate(20)
            ->withQueryString();

        // Calculate metrics
        $metrics = $this->getBuyerActivityMetrics($fromDate, $toDate);

        // Get registration trend data
        $registrationTrend = $this->getRegistrationTrend($fromDate, $toDate);

        return view('admin.reports.buyers', compact('buyers', 'metrics', 'registrationTrend'));
    }

    /**
     * Show individual buyer details
     */
    public function show(Request $request, $traderId)
    {
        $buyer = Trader::buyers()->findOrFail($traderId);

        $fromDate = $request->from_date;
        $toDate = $request->to_date;

        // Get buyer's orders
        $ordersQuery = $buyer->orders()->where('payment_status', 'paid');

        if ($fromDate) {
            $ordersQuery->whereDate('created_at', '>=', $fromDate);
        }
        if ($toDate) {
            $ordersQuery->whereDate('created_at', '<=', $toDate);
        }

        $orders = $ordersQuery->orderByDesc('created_at')->paginate(20)->withQueryString();

        // Calculate buyer-specific metrics
        $totalOrders = $ordersQuery->count();
        $totalSpent = $ordersQuery->sum('total_amount');
        $avgOrderValue = $totalOrders > 0 ? $totalSpent / $totalOrders : 0;
        $lastPurchase = $ordersQuery->max('created_at');

        // Calculate purchase frequency (orders per month)
        $firstOrder = $ordersQuery->min('created_at');
        $monthsSinceFirst = $firstOrder ? Carbon::parse($firstOrder)->diffInMonths(now()) + 1 : 1;
        $purchaseFrequency = $totalOrders / $monthsSinceFirst;

        $buyerMetrics = [
            'total_orders' => $totalOrders,
            'total_spent' => $totalSpent,
            'avg_order_value' => $avgOrderValue,
            'last_purchase' => $lastPurchase,
            'purchase_frequency' => round($purchaseFrequency, 2),
            'first_order' => $firstOrder,
        ];

        return view('admin.reports.buyer-details', compact('buyer', 'orders', 'buyerMetrics'));
    }

    /**
     * Get buyer activity metrics
     */
    protected function getBuyerActivityMetrics($fromDate = null, $toDate = null): array
    {
        $cacheKey = 'buyer_activity_metrics_' . md5($fromDate . $toDate);

        return Cache::remember($cacheKey, config('reports.cache_ttl'), function () use ($fromDate, $toDate) {
            // Count total active buyers (buyers with at least one paid order in period)
            $activeBuyersQuery = Trader::buyers()
                ->whereHas('orders', function ($q) use ($fromDate, $toDate) {
                    $q->where('payment_status', 'paid');
                    if ($fromDate) {
                        $q->whereDate('created_at', '>=', $fromDate);
                    }
                    if ($toDate) {
                        $q->whereDate('created_at', '<=', $toDate);
                    }
                });

            $totalActiveBuyers = $activeBuyersQuery->count();

            // Count new buyer registrations in period
            $newBuyersQuery = Trader::buyers();
            if ($fromDate) {
                $newBuyersQuery->whereDate('created_at', '>=', $fromDate);
            }
            if ($toDate) {
                $newBuyersQuery->whereDate('created_at', '<=', $toDate);
            }
            $newBuyers = $newBuyersQuery->count();

            // Calculate average order value per buyer
            $ordersQuery = Order::where('payment_status', 'paid');
            if ($fromDate) {
                $ordersQuery->whereDate('created_at', '>=', $fromDate);
            }
            if ($toDate) {
                $ordersQuery->whereDate('created_at', '<=', $toDate);
            }

            $totalRevenue = $ordersQuery->sum('total_amount');
            $totalOrders = $ordersQuery->count();
            $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

            // Calculate buyer retention rate (buyers with >1 order)
            $repeatBuyers = Trader::buyers()
                ->withCount(['orders as order_count' => function ($q) use ($fromDate, $toDate) {
                    $q->where('payment_status', 'paid');
                    if ($fromDate) {
                        $q->whereDate('created_at', '>=', $fromDate);
                    }
                    if ($toDate) {
                        $q->whereDate('created_at', '<=', $toDate);
                    }
                }])
                ->having('order_count', '>', 1)
                ->count();

            $retentionRate = $totalActiveBuyers > 0 ? ($repeatBuyers / $totalActiveBuyers) * 100 : 0;

            return [
                'total_active_buyers' => $totalActiveBuyers,
                'new_buyers' => $newBuyers,
                'avg_order_value' => round($avgOrderValue, 2),
                'total_revenue' => $totalRevenue,
                'total_orders' => $totalOrders,
                'repeat_buyers' => $repeatBuyers,
                'retention_rate' => round($retentionRate, 2),
            ];
        });
    }

    /**
     * Generate new buyer registration trend data
     */
    public function getRegistrationTrend($fromDate = null, $toDate = null): array
    {
        $cacheKey = 'buyer_registration_trend_' . md5($fromDate . $toDate);

        return Cache::remember($cacheKey, config('reports.cache_ttl'), function () use ($fromDate, $toDate) {
            // Determine period
            $startDate = $fromDate ? Carbon::parse($fromDate) : Carbon::now()->subMonths(12);
            $endDate = $toDate ? Carbon::parse($toDate) : Carbon::now();

            $data = [];
            $months = $startDate->diffInMonths($endDate) + 1;

            for ($i = 0; $i < $months; $i++) {
                $monthStart = $startDate->copy()->addMonths($i)->startOfMonth();
                $monthEnd = $startDate->copy()->addMonths($i)->endOfMonth();

                // Don't go beyond end date
                if ($monthEnd->gt($endDate)) {
                    $monthEnd = $endDate;
                }

                $count = Trader::buyers()
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->count();

                $data[] = [
                    'month' => $monthStart->format('M Y'),
                    'count' => $count,
                ];
            }

            return $data;
        });
    }

    /**
     * Get registration trend data via AJAX
     */
    public function getRegistrationTrendData(Request $request)
    {
        $fromDate = $request->from_date;
        $toDate = $request->to_date;

        $data = $this->getRegistrationTrend($fromDate, $toDate);

        return response()->json($data);
    }

    /**
     * Export buyer activity report
     */
    public function export(Request $request, $format = 'csv')
    {
        $this->validateDateRange($request);

        $fromDate = $request->from_date;
        $toDate = $request->to_date;
        $search = $request->search;

        // Build query for buyers
        $query = Trader::buyers()
            ->withCount(['orders as order_count' => function ($q) use ($fromDate, $toDate) {
                $q->where('payment_status', 'paid');
                if ($fromDate) {
                    $q->whereDate('created_at', '>=', $fromDate);
                }
                if ($toDate) {
                    $q->whereDate('created_at', '<=', $toDate);
                }
            }])
            ->withSum(['orders as total_purchase' => function ($q) use ($fromDate, $toDate) {
                $q->where('payment_status', 'paid');
                if ($fromDate) {
                    $q->whereDate('created_at', '>=', $fromDate);
                }
                if ($toDate) {
                    $q->whereDate('created_at', '<=', $toDate);
                }
            }], 'total_amount')
            ->with(['orders' => function ($q) use ($fromDate, $toDate) {
                $q->where('payment_status', 'paid');
                if ($fromDate) {
                    $q->whereDate('created_at', '>=', $fromDate);
                }
                if ($toDate) {
                    $q->whereDate('created_at', '<=', $toDate);
                }
                $q->orderByDesc('created_at');
            }]);

        // Apply search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('trader_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('trader_id', 'LIKE', "%{$search}%")
                    ->orWhere('organization_name', 'LIKE', "%{$search}%");
            });
        }

        $buyers = $query->having('order_count', '>', 0)
            ->orderByDesc('total_purchase')
            ->get();

        // Prepare export data
        $exportData = collect();
        foreach ($buyers as $buyer) {
            $lastPurchase = $buyer->orders->first()?->created_at;
            $firstPurchase = $buyer->orders->last()?->created_at;
            
            // Calculate purchase frequency
            $monthsSinceFirst = $firstPurchase ? Carbon::parse($firstPurchase)->diffInMonths(now()) + 1 : 1;
            $purchaseFrequency = $buyer->order_count / $monthsSinceFirst;

            $avgOrderValue = $buyer->order_count > 0 ? $buyer->total_purchase / $buyer->order_count : 0;

            $exportData->push([
                'Buyer ID' => $buyer->trader_id,
                'Buyer Name' => $buyer->trader_name ?? $buyer->organization_name,
                'Email' => $buyer->email,
                'Mobile' => $buyer->mobile_no,
                'Total Orders' => $buyer->order_count,
                'Total Purchase Amount' => number_format($buyer->total_purchase ?? 0, 2),
                'Average Order Value' => number_format($avgOrderValue, 2),
                'Last Purchase Date' => $lastPurchase ? $lastPurchase->format('d-m-Y') : 'N/A',
                'First Purchase Date' => $firstPurchase ? $firstPurchase->format('d-m-Y') : 'N/A',
                'Purchase Frequency (orders/month)' => number_format($purchaseFrequency, 2),
                'Registration Date' => $buyer->created_at->format('d-m-Y'),
                'Status' => $buyer->is_active ? 'Active' : 'Inactive',
            ]);
        }

        $headers = [
            'Buyer ID',
            'Buyer Name',
            'Email',
            'Mobile',
            'Total Orders',
            'Total Purchase Amount',
            'Average Order Value',
            'Last Purchase Date',
            'First Purchase Date',
            'Purchase Frequency (orders/month)',
            'Registration Date',
            'Status',
        ];

        $filename = 'buyer-activity-report-' . date('Y-m-d');
        $dateRange = $this->getDateRangeLabel($request);

        $export = new BuyerReportExport($exportData, $headers);

        return $this->exportService->export($export, $format, $filename, [
            'title' => 'Buyer Activity Report',
            'date_range' => $dateRange,
        ]);
    }
}
