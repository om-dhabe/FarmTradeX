# Design Document

## Overview

The Reports & Analytics system provides comprehensive business intelligence capabilities for the MahaMandi platform. It enables administrators to monitor operations, analyze performance, track shipments, understand customer behavior, and make data-driven decisions. The system includes 12 distinct report types, interactive dashboards with visualizations, and flexible export functionality.

### Key Features

- Shipment tracking and delivery performance reports
- Repeat customer analysis and loyalty metrics
- Sales analytics with trend visualization
- Seller and buyer performance evaluation
- Product performance and inventory insights
- Financial summaries and accounting exports
- Approval workflow efficiency analytics
- Custom report builder with filters
- Multi-format data export (CSV, Excel, PDF)
- Interactive dashboard with charts and KPIs

## Architecture

### Component Structure

```
app/
├── Http/
│   └── Controllers/
│       └── Admin/
│           ├── ReportController.php (Base report controller)
│           ├── ShipmentReportController.php
│           ├── CustomerAnalyticsController.php
│           ├── SalesAnalyticsController.php
│           ├── SellerReportController.php
│           ├── BuyerReportController.php
│           ├── ProductReportController.php
│           ├── FinancialReportController.php
│           ├── ApprovalAnalyticsController.php
│           └── CustomReportController.php
├── Services/
│   ├── ReportService.php (Core reporting logic)
│   ├── ExportService.php (Export functionality)
│   └── ChartService.php (Chart data preparation)
├── Exports/ (Laravel Excel exports)
│   ├── ShipmentReportExport.php
│   ├── CustomerReportExport.php
│   ├── SalesReportExport.php
│   ├── SellerReportExport.php
│   ├── BuyerReportExport.php
│   ├── ProductReportExport.php
│   ├── FinancialReportExport.php
│   └── AccountingExport.php
└── Models/
    └── (Existing models: Order, TraderOrder, Trader, Product, etc.)

resources/
└── views/
    └── admin/
        └── reports/
            ├── index.blade.php (Reports dashboard)
            ├── shipments.blade.php
            ├── customers.blade.php
            ├── sales-analytics.blade.php
            ├── sellers.blade.php
            ├── buyers.blade.php
            ├── products.blade.php
            ├── financial.blade.php
            ├── approvals.blade.php
            ├── custom-builder.blade.php
            └── partials/
                ├── filters.blade.php
                ├── export-buttons.blade.php
                └── charts.blade.php

public/
└── js/
    ├── reports.js (Report interactions)
    └── charts.js (Chart.js configurations)
```

### Technology Stack

- **Backend**: Laravel 10.x
- **Database**: MySQL (existing schema)
- **Export**: Laravel Excel (maatwebsite/excel)
- **PDF Generation**: DomPDF or Laravel Snappy
- **Charts**: Chart.js (frontend)
- **UI Framework**: Tailwind CSS (existing)
- **Data Tables**: DataTables.js (for interactive tables)

## Components and Interfaces

### 1. Base Report Controller

**Purpose**: Provides common functionality for all report controllers

**Key Methods**:
- `applyDateFilter($query, $request)` - Apply date range filters
- `applyStatusFilter($query, $request, $field)` - Apply status filters
- `applySearchFilter($query, $request, $fields)` - Apply search across fields
- `getPaginatedResults($query, $perPage)` - Get paginated data
- `exportReport($data, $format, $filename)` - Export data in specified format

### 2. Shipment Report Controller

**Route**: `/admin/reports/shipments`

**Methods**:
- `index(Request $request)` - Display shipment report with filters
- `export(Request $request, $format)` - Export shipment data

**Data Sources**:
- `TraderOrder` model (fulfillment_status, tracking_number, shipped_at, delivered_at)
- `Order` model (parent order details)
- `Trader` model (buyer and seller information)

**Filters**:
- Date range (shipped_at, delivered_at)
- Fulfillment status (pending, shipped, delivered)
- Trader (buyer/seller)
- Search (order number, tracking number)

**Metrics**:
- Total shipments
- Average delivery time (days)
- On-time delivery rate (%)
- Pending shipments count
- Failed/delayed shipments

### 3. Customer Analytics Controller

**Route**: `/admin/reports/customers`

**Methods**:
- `index(Request $request)` - Display repeat customer analysis
- `show($traderId)` - Show individual customer details
- `export(Request $request, $format)` - Export customer data

**Data Sources**:
- `Trader` model (buyers only)
- `Order` model (purchase history)
- `ProvisionalPO` model (pending orders)

**Analysis**:
- Identify repeat customers (>1 order)
- Calculate total orders per customer
- Calculate total revenue per customer
- Calculate average order value
- Show purchase frequency and timeline

**Metrics**:
- Total repeat customers
- Average orders per repeat customer
- Total revenue from repeat customers
- Customer lifetime value (CLV)
- Repeat purchase rate (%)

### 4. Sales Analytics Controller

**Route**: `/admin/reports/sales-analytics`

**Methods**:
- `index(Request $request)` - Display sales dashboard
- `getTrendData($period)` - Get sales trend data for charts
- `getTopProducts($limit)` - Get top-selling products
- `getCategoryDistribution()` - Get sales by category
- `export(Request $request, $format)` - Export sales data

**Data Sources**:
- `Order` model (paid orders)
- `OrderItem` model (product-level sales)
- `Product` model (product details)
- `Category` and `SubCategory` models

**Visualizations**:
- Line chart: Sales trend (12 months)
- Bar chart: Top 10 products
- Pie chart: Sales by category
- KPI cards: Total revenue, growth %, average order value

**Metrics**:
- Total sales revenue (month/quarter/year)
- Month-over-month growth (%)
- Year-over-year growth (%)
- Average order value
- Total orders count
- Top-selling products
- Sales by category

### 5. Seller Performance Controller

**Route**: `/admin/reports/sellers`

**Methods**:
- `index(Request $request)` - Display seller performance report
- `show($traderId)` - Show individual seller details
- `export(Request $request, $format)` - Export seller data

**Data Sources**:
- `Trader` model (sellers only)
- `TraderOrder` model (fulfillment data)
- `Product` model (seller's products)
- `OrderItem` model (sales data)

**Performance Metrics**:
- Total sales volume (units)
- Total revenue generated
- Order fulfillment rate (%)
- Average delivery time (days)
- Cancelled orders count
- Product approval rate (%)
- Customer rating (if available)
- Performance score (composite metric)

**Ranking**:
- Rank sellers by performance score
- Performance score calculation:
  - Fulfillment rate (40%)
  - Delivery time (30%)
  - Sales volume (20%)
  - Cancellation rate (10%)

### 6. Buyer Activity Controller

**Route**: `/admin/reports/buyers`

**Methods**:
- `index(Request $request)` - Display buyer activity report
- `show($traderId)` - Show individual buyer details
- `getRegistrationTrend($period)` - Get new buyer registrations over time
- `export(Request $request, $format)` - Export buyer data

**Data Sources**:
- `Trader` model (buyers only)
- `Order` model (purchase history)
- `Cart` model (cart activity)

**Metrics**:
- Total active buyers
- New buyer registrations (period)
- Average order value per buyer
- Purchase frequency
- Last purchase date
- Cart abandonment rate (%)
- Buyer retention rate (%)

**Visualizations**:
- Line chart: New buyer registrations over time
- Bar chart: Top buyers by purchase amount
- Table: Buyer activity details

### 7. Product Performance Controller

**Route**: `/admin/reports/products`

**Methods**:
- `index(Request $request)` - Display product performance report
- `getTopProducts($limit)` - Get best-selling products
- `getLowPerformingProducts()` - Get products with low/no sales
- `export(Request $request, $format)` - Export product data

**Data Sources**:
- `Product` model
- `OrderItem` model (sales data)
- `ProductInventory` model (stock data)

**Metrics**:
- Total units sold
- Total revenue generated
- Views-to-purchase conversion rate (%)
- Inventory turnover rate
- Stock availability
- Average selling price
- Profit margin (if cost data available)

**Analysis**:
- Top 10 best-selling products
- Products with no sales (30 days)
- Products with low stock
- Trending products (increasing sales)
- Declining products (decreasing sales)

### 8. Financial Report Controller

**Route**: `/admin/reports/financial`

**Methods**:
- `index(Request $request)` - Display financial summary
- `getMonthlyComparison($year)` - Get month-by-month comparison
- `getPaymentBreakdown()` - Get payment status breakdown
- `export(Request $request, $format)` - Export financial data
- `exportForAccounting(Request $request)` - Export accounting-friendly format

**Data Sources**:
- `Order` model (revenue data)
- `SupplierPaymentRecord` model (payables)
- `PaymentTransaction` model (payment details)
- `TraderOrder` model (commission data)

**Metrics**:
- Total revenue (period)
- Total commissions earned
- Net profit
- Outstanding receivables
- Outstanding payables
- Payment status breakdown (paid/pending/partial/failed)
- Month-by-month comparison

**Visualizations**:
- Bar chart: Monthly revenue comparison
- Pie chart: Payment status distribution
- Line chart: Revenue vs. profit trend

### 9. Approval Analytics Controller

**Route**: `/admin/reports/approvals`

**Methods**:
- `index(Request $request)` - Display approval analytics
- `getApprovalTrends($type, $period)` - Get approval trends over time
- `getPendingApprovals()` - Get pending approval requests
- `export(Request $request, $format)` - Export approval data

**Data Sources**:
- `Trader` model (trader approvals)
- `Product` model (product approvals)
- `ProvisionalPO` model (PO approvals)

**Metrics**:
- Average approval time (trader registrations)
- Average approval time (product listings)
- Average approval time (provisional POs)
- Pending approvals (>48 hours)
- Approval rate (%)
- Rejection rate (%)

**Visualizations**:
- Line chart: Approval trends over time
- Bar chart: Average approval time by type
- Table: Pending approvals with time elapsed

### 10. Custom Report Builder Controller

**Route**: `/admin/reports/custom-builder`

**Methods**:
- `index()` - Display report builder interface
- `generate(Request $request)` - Generate custom report
- `save(Request $request)` - Save custom report configuration
- `load($reportId)` - Load saved custom report
- `export(Request $request, $format)` - Export custom report

**Available Metrics**:
- Revenue
- Orders count
- Products sold
- Buyers count
- Sellers count
- Commissions
- Shipments
- Approvals

**Available Dimensions**:
- Date (day/week/month/quarter/year)
- Category
- Subcategory
- Trader type (buyer/seller)
- Status
- Location (state/city)

**Filters**:
- Date range
- Category
- Status
- Trader
- Product
- Amount range

**Grouping Options**:
- By day/week/month/year
- By category/subcategory
- By trader
- By location

## Data Models

### Existing Models (No Changes Required)

The system leverages existing models without requiring schema changes:

- **Order**: Main order data with payment and status information
- **TraderOrder**: Split orders with fulfillment and shipping data
- **OrderItem**: Individual line items with product and pricing
- **Trader**: Buyer and seller information
- **Product**: Product catalog data
- **ProductInventory**: Stock and inventory data
- **ProvisionalPO**: Pending purchase orders
- **SupplierPaymentRecord**: Payment tracking for sellers
- **PaymentTransaction**: Payment transaction details
- **Category/SubCategory**: Product categorization

### Optional: Report Configuration Model (Future Enhancement)

```php
// For saving custom report configurations
class SavedReport extends Model
{
    protected $fillable = [
        'admin_user_id',
        'report_name',
        'report_type',
        'configuration', // JSON: metrics, filters, grouping
        'is_public',
        'schedule', // For scheduled reports (future)
    ];
    
    protected $casts = [
        'configuration' => 'array',
        'is_public' => 'boolean',
    ];
}
```

## Error Handling

### Validation Errors

- Invalid date ranges (from_date > to_date)
- Invalid filter values
- Missing required parameters for custom reports

**Response**: Return with validation error messages and preserve form input

### Data Errors

- No data available for selected filters
- Export file generation failures
- Database query timeouts for large datasets

**Response**: Show user-friendly error messages with suggestions

### Export Errors

- File size too large (>50MB)
- Insufficient memory for PDF generation
- Invalid export format

**Response**: Suggest alternative formats or date range reduction

## Testing Strategy

### Unit Tests

1. **Report Service Tests**
   - Test date filter logic
   - Test metric calculations
   - Test data aggregation methods

2. **Export Service Tests**
   - Test CSV generation
   - Test Excel generation
   - Test PDF generation
   - Test file naming conventions

3. **Chart Service Tests**
   - Test data transformation for charts
   - Test trend calculation
   - Test percentage calculations

### Integration Tests

1. **Controller Tests**
   - Test report index pages load correctly
   - Test filters apply correctly
   - Test export downloads work
   - Test pagination works

2. **Database Tests**
   - Test complex queries return correct data
   - Test query performance with large datasets
   - Test aggregation accuracy

### Feature Tests

1. **End-to-End Report Generation**
   - Admin can view shipment report
   - Admin can filter by date range
   - Admin can export to CSV
   - Admin can export to Excel
   - Admin can export to PDF

2. **Dashboard Visualization**
   - Charts render correctly
   - KPIs display accurate data
   - Interactive elements work

3. **Custom Report Builder**
   - Admin can select metrics
   - Admin can apply filters
   - Admin can save configuration
   - Admin can load saved reports

### Manual Testing Checklist

- [ ] All report pages load without errors
- [ ] Filters work correctly and persist
- [ ] Search functionality works
- [ ] Pagination works correctly
- [ ] Export buttons generate files
- [ ] Downloaded files contain correct data
- [ ] Charts render properly
- [ ] Tooltips display on hover
- [ ] Mobile responsive design works
- [ ] Performance is acceptable (<3s load time)

## Performance Considerations

### Database Optimization

1. **Indexes**
   - Ensure indexes on frequently filtered columns:
     - `orders.created_at`
     - `orders.payment_status`
     - `orders.order_status`
     - `trader_orders.fulfillment_status`
     - `trader_orders.shipped_at`
     - `trader_orders.delivered_at`
     - `traders.user_type`
     - `traders.is_approved`

2. **Query Optimization**
   - Use eager loading to prevent N+1 queries
   - Use `select()` to limit columns retrieved
   - Use `chunk()` for large dataset exports
   - Cache frequently accessed report data (5-15 minutes)

3. **Aggregation**
   - Use database aggregation functions (SUM, AVG, COUNT)
   - Avoid loading full models when only aggregates needed
   - Use raw queries for complex calculations

### Caching Strategy

```php
// Cache report data for 10 minutes
$stats = Cache::remember('sales_stats_' . $period, 600, function() use ($period) {
    return $this->calculateSalesStats($period);
});

// Cache chart data for 15 minutes
$chartData = Cache::remember('sales_trend_12months', 900, function() {
    return $this->getSalesTrendData(12);
});
```

### Export Optimization

1. **Chunking**
   - Process large exports in chunks (1000 rows at a time)
   - Use queue jobs for exports >10,000 rows

2. **Memory Management**
   - Use generators for CSV exports
   - Stream data instead of loading all in memory
   - Set appropriate memory limits

3. **File Size Limits**
   - Limit exports to 50,000 rows
   - Suggest date range reduction for larger datasets
   - Provide option to email large exports

## Security Considerations

### Access Control

- All report routes protected by `admin.auth` middleware
- Additional permission checks for sensitive financial data
- Audit log for report access and exports

### Data Privacy

- Mask sensitive customer information in exports
- Redact payment details (show last 4 digits only)
- Comply with data protection regulations

### Export Security

- Generate unique, time-limited download URLs
- Store exports in secure, non-public directory
- Auto-delete exported files after 24 hours
- Scan exports for sensitive data before download

## UI/UX Design

### Report Dashboard Layout

```
┌─────────────────────────────────────────────────────────┐
│  Reports & Analytics                                     │
├─────────────────────────────────────────────────────────┤
│  [Shipments] [Customers] [Sales] [Sellers] [Buyers]    │
│  [Products] [Financial] [Approvals] [Custom Builder]    │
├─────────────────────────────────────────────────────────┤
│  Quick Stats (KPI Cards)                                │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐  │
│  │ Revenue  │ │ Orders   │ │ Customers│ │ Products │  │
│  │ $125,450 │ │   1,234  │ │    567   │ │   890    │  │
│  │  ↑ 12%   │ │  ↑ 8%    │ │  ↑ 15%   │ │  ↓ 3%    │  │
│  └──────────┘ └──────────┘ └──────────┘ └──────────┘  │
├─────────────────────────────────────────────────────────┤
│  Sales Trend (Last 12 Months)                           │
│  [Line Chart]                                            │
├─────────────────────────────────────────────────────────┤
│  Top Products                    Sales by Category      │
│  [Bar Chart]                     [Pie Chart]            │
└─────────────────────────────────────────────────────────┘
```

### Individual Report Layout

```
┌─────────────────────────────────────────────────────────┐
│  Shipment Report                                         │
├─────────────────────────────────────────────────────────┤
│  Filters:                                                │
│  [Date Range] [Status] [Trader] [Search]  [Apply]       │
│  Export: [CSV] [Excel] [PDF]                            │
├─────────────────────────────────────────────────────────┤
│  Summary Metrics                                         │
│  Total: 1,234 | Avg Delivery: 5.2 days | On-time: 87%  │
├─────────────────────────────────────────────────────────┤
│  Data Table                                              │
│  Order #  | Buyer | Status | Shipped | Delivered | Days │
│  ORD-001  | ABC   | ✓      | Jan 1   | Jan 5     | 4    │
│  ORD-002  | XYZ   | ✓      | Jan 2   | Jan 8     | 6    │
│  ...                                                     │
│  [Pagination: 1 2 3 ... 10]                             │
└─────────────────────────────────────────────────────────┘
```

### Chart Interactions

- **Hover**: Show detailed tooltip with exact values
- **Click**: Drill down to detailed view (if applicable)
- **Legend**: Toggle data series visibility
- **Responsive**: Adapt to screen size

### Color Scheme

- **Success/Positive**: Green (#10B981)
- **Warning**: Yellow (#F59E0B)
- **Danger/Negative**: Red (#EF4444)
- **Info**: Blue (#3B82F6)
- **Neutral**: Gray (#6B7280)

## Implementation Phases

### Phase 1: Core Infrastructure (Week 1)
- Set up base report controller
- Implement report service
- Create export service
- Set up Chart.js integration

### Phase 2: Basic Reports (Week 2)
- Shipment reports
- Customer analytics
- Sales analytics dashboard

### Phase 3: Performance Reports (Week 3)
- Seller performance reports
- Buyer activity reports
- Product performance reports

### Phase 4: Financial & Advanced (Week 4)
- Financial summary reports
- Approval analytics
- Accounting exports

### Phase 5: Custom Builder & Polish (Week 5)
- Custom report builder
- Dashboard visualizations
- Performance optimization
- Testing and bug fixes

## Dependencies

### PHP Packages

```json
{
    "maatwebsite/excel": "^3.1",
    "barryvdh/laravel-dompdf": "^2.0"
}
```

### JavaScript Libraries

```json
{
    "chart.js": "^4.0",
    "datatables.net": "^1.13",
    "datatables.net-dt": "^1.13"
}
```

### Installation Commands

```bash
composer require maatwebsite/excel
composer require barryvdh/laravel-dompdf
npm install chart.js datatables.net datatables.net-dt
```

## API Endpoints (for AJAX)

```
GET  /admin/reports/api/sales-trend?period=12months
GET  /admin/reports/api/top-products?limit=10
GET  /admin/reports/api/category-distribution
GET  /admin/reports/api/kpi-stats
GET  /admin/reports/api/approval-trends?type=trader&period=30days
```

## Configuration

### config/reports.php

```php
return [
    'cache_ttl' => env('REPORTS_CACHE_TTL', 600), // 10 minutes
    'export_chunk_size' => env('REPORTS_EXPORT_CHUNK', 1000),
    'export_max_rows' => env('REPORTS_EXPORT_MAX', 50000),
    'export_storage_path' => 'exports/reports',
    'export_retention_hours' => 24,
    'date_format' => 'd-m-Y',
    'datetime_format' => 'd-m-Y H:i:s',
    'currency_symbol' => '₹',
    'decimal_places' => 2,
];
```
