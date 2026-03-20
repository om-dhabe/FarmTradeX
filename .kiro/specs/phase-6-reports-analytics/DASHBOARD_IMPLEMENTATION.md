# Reports & Analytics Dashboard - Implementation Guide

## Overview
The Reports & Analytics Dashboard provides a comprehensive view of business metrics with interactive visualizations and quick access to detailed reports.

## Dashboard Layout

```
┌─────────────────────────────────────────────────────────────────┐
│  Reports & Analytics Dashboard                                  │
│  Comprehensive business intelligence and performance insights   │
├─────────────────────────────────────────────────────────────────┤
│  KPI Cards (4 columns)                                          │
│  ┌──────────────┐ ┌──────────────┐ ┌──────────────┐ ┌─────────┐│
│  │ Total Revenue│ │ Total Orders │ │   Active     │ │Products ││
│  │  ₹125,450.00 │ │    1,234     │ │  Customers   │ │  Sold   ││
│  │   ↑ 12.5%    │ │   ↑ 8.3%     │ │     567      │ │  8,901  ││
│  │ vs last month│ │ vs last month│ │   ↑ 15.2%    │ │ ↓ 3.1%  ││
│  └──────────────┘ └──────────────┘ └──────────────┘ └─────────┘│
├─────────────────────────────────────────────────────────────────┤
│  Quick Access to Reports (4 columns x 2 rows)                   │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐ ┌──────────┐ │
│  │ 🚚 Shipment │ │ 👥 Customer │ │ 📈 Sales    │ │ 🏪 Seller│ │
│  │   Reports   │ │  Analytics  │ │  Analytics  │ │Performance│ │
│  └─────────────┘ └─────────────┘ └─────────────┘ └──────────┘ │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐ ┌──────────┐ │
│  │ 🛍️ Buyer    │ │ 📦 Product  │ │ 💰 Financial│ │ ✅ Approval│ │
│  │  Activity   │ │ Performance │ │   Reports   │ │ Analytics│ │
│  └─────────────┘ └─────────────┘ └─────────────┘ └──────────┘ │
├─────────────────────────────────────────────────────────────────┤
│  Summary Charts (2 columns)                                     │
│  ┌──────────────────────────┐ ┌──────────────────────────┐    │
│  │ Sales Trend (12 Months)  │ │ Sales by Category        │    │
│  │ [Line Chart]             │ │ [Pie Chart]              │    │
│  │                          │ │                          │    │
│  └──────────────────────────┘ └──────────────────────────┘    │
├─────────────────────────────────────────────────────────────────┤
│  Top 10 Products (Full Width)                                   │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │ [Horizontal Bar Chart]                                    │  │
│  │                                                           │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
```

## File Structure

```
app/
├── Http/Controllers/Admin/
│   └── ReportsDashboardController.php    # Dashboard controller
├── Services/
│   └── ReportService.php                 # Data service (updated)

resources/views/admin/reports/
└── index.blade.php                       # Dashboard view

public/js/
├── charts.js                             # Chart configurations
└── reports.js                            # Frontend interactions

routes/
└── web.php                               # Routes (updated)
```

## Key Features

### 1. KPI Cards
- **Total Revenue:** Current month revenue with percentage change
- **Total Orders:** Current month orders with percentage change
- **Active Customers:** Unique buyers with percentage change
- **Products Sold:** Total quantity sold with percentage change

Each card includes:
- Large, readable number
- Color-coded border (green, blue, purple, orange)
- Icon indicator
- Percentage change with arrow (↑/↓)
- Comparison text

### 2. Quick Access Links
Eight report types with hover effects:
- Shipment Reports (blue)
- Customer Analytics (purple)
- Sales Analytics (green)
- Seller Performance (indigo)
- Buyer Activity (teal)
- Product Performance (yellow)
- Financial Reports (red)
- Approval Analytics (pink)

### 3. Interactive Charts

#### Sales Trend Chart (Line)
- Shows 12 months of revenue data
- Smooth line with area fill
- Hover tooltips with formatted values
- Responsive design

#### Category Distribution Chart (Pie)
- Shows sales by category
- Color-coded segments
- Percentage labels in tooltips
- Legend on the right

#### Top Products Chart (Horizontal Bar)
- Shows top 10 products by revenue
- Green bars with hover effects
- Truncated product names (30 chars)
- Formatted currency values

## Chart.js Functions

### Available Functions

```javascript
// Line chart for time-series data
createLineChart(ctx, data, options)

// Bar chart for comparative data
createBarChart(ctx, data, options)

// Pie chart for distribution
createPieChart(ctx, data, options)

// Doughnut chart variant
createDoughnutChart(ctx, data, options)

// Update chart data dynamically
updateChartData(chart, newData)

// Destroy chart safely
destroyChart(chart)
```

### Options Object

```javascript
{
    title: 'Chart Title',
    showLegend: true,
    legendPosition: 'right',
    tooltipPrefix: '₹',
    tooltipSuffix: ' units',
    yAxisLabel: 'Revenue',
    xAxisLabel: 'Month',
    yAxisPrefix: '₹',
    xAxisPrefix: '',
    indexAxis: 'y' // for horizontal bars
}
```

## Usage Examples

### Creating a Line Chart

```javascript
const ctx = document.getElementById('myChart').getContext('2d');
const chart = createLineChart(ctx, {
    labels: ['Jan', 'Feb', 'Mar'],
    datasets: [{
        label: 'Revenue',
        data: [10000, 15000, 12000],
        borderColor: '#3B82F6',
        backgroundColor: 'rgba(59, 130, 246, 0.1)',
        tension: 0.4,
        fill: true
    }]
}, {
    tooltipPrefix: '₹',
    yAxisPrefix: '₹',
    yAxisLabel: 'Revenue (₹)'
});
```

### Creating a Bar Chart

```javascript
const ctx = document.getElementById('myChart').getContext('2d');
const chart = createBarChart(ctx, {
    labels: ['Product A', 'Product B', 'Product C'],
    datasets: [{
        label: 'Sales',
        data: [5000, 7000, 6000],
        backgroundColor: '#10B981',
        borderColor: '#059669',
        borderWidth: 1
    }]
}, {
    indexAxis: 'y', // horizontal bars
    tooltipPrefix: '₹',
    xAxisPrefix: '₹'
});
```

### Creating a Pie Chart

```javascript
const ctx = document.getElementById('myChart').getContext('2d');
const chart = createPieChart(ctx, {
    labels: ['Category A', 'Category B', 'Category C'],
    datasets: [{
        data: [30000, 20000, 15000],
        backgroundColor: ['#3B82F6', '#10B981', '#F59E0B'],
        borderColor: '#ffffff',
        borderWidth: 2
    }]
}, {
    legendPosition: 'right',
    tooltipPrefix: '₹'
});
```

## Color Palette

```javascript
const chartColors = {
    primary: '#3B82F6',   // Blue
    success: '#10B981',   // Green
    warning: '#F59E0B',   // Orange
    danger: '#EF4444',    // Red
    purple: '#8B5CF6',    // Purple
    pink: '#EC4899',      // Pink
    cyan: '#06B6D4',      // Cyan
    lime: '#84CC16',      // Lime
    indigo: '#6366F1',    // Indigo
    teal: '#14B8A6',      // Teal
};
```

## Caching Strategy

All dashboard data is cached for 10 minutes:
- `dashboard_kpi_stats` - KPI statistics
- `dashboard_sales_trend` - Sales trend data
- `dashboard_category_data` - Category distribution
- `dashboard_top_products` - Top products

Cache is automatically cleared when:
- New orders are created
- Orders are updated
- Products are modified

## Performance Optimization

1. **Database Queries:**
   - Optimized with proper indexes
   - Aggregation at database level
   - Minimal data transfer

2. **Caching:**
   - 10-minute TTL for dashboard data
   - Granular cache keys
   - Automatic invalidation

3. **Frontend:**
   - Lazy loading of charts
   - Responsive images
   - Minified JavaScript

## Responsive Design

- **Desktop (>1024px):** 4-column grid for KPI cards and quick access
- **Tablet (768-1024px):** 2-column grid
- **Mobile (<768px):** 1-column stack

Charts automatically resize to fit container.

## Browser Compatibility

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Accessibility

- Semantic HTML structure
- ARIA labels on interactive elements
- Keyboard navigation support
- Screen reader friendly
- High contrast colors

## Future Enhancements

1. **Real-time Updates:**
   - WebSocket integration
   - Auto-refresh every 5 minutes
   - Live data streaming

2. **Customization:**
   - User-configurable KPIs
   - Drag-and-drop widgets
   - Saved dashboard layouts

3. **Advanced Filters:**
   - Date range picker
   - Multi-select filters
   - Saved filter presets

4. **Export:**
   - Dashboard PDF export
   - Email scheduled reports
   - Automated reports

## Troubleshooting

### Charts Not Rendering
1. Check Chart.js is loaded
2. Verify canvas element exists
3. Check console for errors
4. Ensure data is valid JSON

### Data Not Loading
1. Check cache is working
2. Verify database queries
3. Check permissions
4. Review error logs

### Performance Issues
1. Check cache TTL
2. Optimize database queries
3. Add indexes if needed
4. Review query execution time

## Support

For issues or questions:
1. Check error logs in `storage/logs`
2. Review browser console
3. Check database query logs
4. Contact development team
