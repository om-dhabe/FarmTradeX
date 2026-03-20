@extends('admin.layouts.app')

@section('title', 'Product Details - ' . $product->product_name)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Breadcrumbs -->
    @include('admin.reports.partials.breadcrumbs', [
        'breadcrumbs' => [
            ['title' => 'Product Performance', 'url' => route('admin.reports.products'), 'icon' => 'fas fa-box-open'],
            ['title' => $product->product_name, 'icon' => 'fas fa-box']
        ]
    ])

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('admin.reports.products') }}?from_date={{ request('from_date') }}&to_date={{ request('to_date') }}" 
                    class="text-blue-600 hover:text-blue-800">
                    <i class="fas fa-arrow-left mr-1"></i>Back to Products Report
                </a>
            </div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $product->product_name }}</h1>
            <p class="text-gray-600 mt-1">{{ $product->product_code }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.show', $product->id) }}" 
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                <i class="fas fa-external-link-alt mr-2"></i>View Product
            </a>
        </div>
    </div>

    <!-- Product Info -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-sm font-medium text-gray-500 mb-2">Category</h3>
            <p class="text-lg font-semibold text-gray-900">{{ $product->category->category_name ?? 'N/A' }}</p>
            <p class="text-sm text-gray-600">{{ $product->subCategory->sub_category_name ?? 'N/A' }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-sm font-medium text-gray-500 mb-2">Seller</h3>
            <p class="text-lg font-semibold text-gray-900">{{ $product->trader->business_name ?? 'N/A' }}</p>
            <p class="text-sm text-gray-600">{{ $product->trader->trader_id ?? 'N/A' }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-sm font-medium text-gray-500 mb-2">Status</h3>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                    {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                </span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                    {{ $product->is_approved ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ $product->is_approved ? 'Approved' : 'Pending' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Performance Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Units Sold</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($metrics->units_sold) }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-cubes text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total Revenue</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">₹{{ number_format($metrics->total_revenue, 2) }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-rupee-sign text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Avg Selling Price</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">₹{{ number_format($metrics->avg_selling_price, 2) }}</p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full">
                    <i class="fas fa-tag text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Current Stock</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($metrics->current_stock) }}</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium mt-1
                        {{ $metrics->stock_status_label == 'In Stock' ? 'bg-green-100 text-green-800' : 
                           ($metrics->stock_status_label == 'Low Stock' ? 'bg-yellow-100 text-yellow-800' : 
                           ($metrics->stock_status_label == 'Out of Stock' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                        {{ $metrics->stock_status_label }}
                    </span>
                </div>
                <div class="p-3 bg-yellow-100 rounded-full">
                    <i class="fas fa-warehouse text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Performance Indicators</h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-medium text-gray-700">Conversion Rate</span>
                        <span class="text-sm font-bold text-gray-900">{{ number_format($metrics->conversion_rate, 2) }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: {{ min(100, $metrics->conversion_rate * 10) }}%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Estimated purchase rate based on product age and sales</p>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-medium text-gray-700">Inventory Turnover</span>
                        <span class="text-sm font-bold text-gray-900">{{ number_format($metrics->inventory_turnover, 2) }}x</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ min(100, $metrics->inventory_turnover * 10) }}%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">How many times inventory is sold and replaced (annualized)</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Inventory Variants</h3>
            <div class="space-y-3">
                @forelse($product->inventory as $inventory)
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $inventory->quantity_label }}</p>
                        <p class="text-xs text-gray-500">₹{{ number_format($inventory->price_per_uom, 2) }} per {{ $inventory->uom }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-900">{{ number_format($inventory->available_quantity) }}</p>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                            {{ $inventory->is_in_stock ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $inventory->stock_status }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-500 text-center py-4">No inventory variants available</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sales History -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Recent Sales History</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order Number</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Buyer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($salesHistory as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $item->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">
                            <a href="{{ route('admin.orders.show', $item->order_id) }}" class="hover:text-blue-800">
                                {{ $item->order->order_number ?? 'N/A' }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ $item->order->buyer->business_name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($item->quantity) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ₹{{ number_format($item->unit_price, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600">
                            ₹{{ number_format($item->total, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $item->fulfillment_status == 'delivered' ? 'bg-green-100 text-green-800' : 
                                   ($item->fulfillment_status == 'shipped' ? 'bg-blue-100 text-blue-800' : 
                                   ($item->fulfillment_status == 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800')) }}">
                                {{ ucfirst($item->fulfillment_status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-3"></i>
                            <p>No sales history available for the selected period.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
