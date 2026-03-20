# Requirements Document

## Introduction

This document outlines the requirements for implementing a comprehensive Reports & Analytics system for the MahaMandi e-commerce platform. The system will provide administrators with detailed insights into business operations, including shipment tracking, customer behavior, sales performance, seller metrics, buyer activity, product performance, financial summaries, approval workflows, data export capabilities, and interactive dashboards.

## Glossary

- **System**: The MahaMandi Reports & Analytics Module
- **Admin**: Administrative user with access to reporting features
- **Trader**: A user who can act as both buyer and seller on the platform
- **Seller**: A trader who lists products for sale
- **Buyer**: A trader who purchases products
- **Order**: A confirmed purchase transaction
- **Provisional PO**: A pending purchase order awaiting admin approval and payment
- **TraderOrder**: A split portion of an order assigned to a specific seller for fulfillment
- **Shipment**: The logistics and delivery information for an order
- **Commission**: Platform fee charged on transactions
- **Repeat Customer**: A buyer who has made multiple purchases
- **Dashboard**: Interactive visual interface displaying key metrics and charts
- **Export**: The process of downloading report data in various formats (CSV, Excel, PDF)

## Requirements

### Requirement 1: Shipment Reports

**User Story:** As an admin, I want to view comprehensive shipment reports, so that I can track delivery performance and identify logistics issues

#### Acceptance Criteria

1. WHEN the admin accesses the shipment reports page, THE System SHALL display a list of all shipments with tracking information
2. THE System SHALL provide filters for shipment status (pending, dispatched, in-transit, delivered, failed)
3. THE System SHALL display shipment metrics including average delivery time, on-time delivery rate, and pending shipments count
4. WHEN the admin selects a date range, THE System SHALL filter shipments within that period
5. THE System SHALL allow the admin to search shipments by order number, tracking number, or buyer name

### Requirement 2: Repeat Customer Analysis

**User Story:** As an admin, I want to analyze repeat customer behavior, so that I can identify loyal customers and understand purchasing patterns

#### Acceptance Criteria

1. THE System SHALL identify and list all buyers who have made more than one purchase
2. THE System SHALL calculate and display the total number of orders per repeat customer
3. THE System SHALL calculate and display the total revenue generated from each repeat customer
4. THE System SHALL display the average order value for repeat customers
5. WHEN the admin views repeat customer details, THE System SHALL show the purchase history timeline

### Requirement 3: Sales Analytics Dashboard

**User Story:** As an admin, I want to view a comprehensive sales analytics dashboard, so that I can monitor overall business performance at a glance

#### Acceptance Criteria

1. THE System SHALL display total sales revenue for the current month, quarter, and year
2. THE System SHALL show sales trends using line charts for the past 12 months
3. THE System SHALL display top-selling products with revenue and quantity sold
4. THE System SHALL show sales distribution by category using pie charts
5. THE System SHALL calculate and display month-over-month growth percentage

### Requirement 4: Seller Performance Reports

**User Story:** As an admin, I want to evaluate seller performance metrics, so that I can identify top performers and address underperforming sellers

#### Acceptance Criteria

1. THE System SHALL list all sellers with their total sales volume and revenue
2. THE System SHALL calculate and display the order fulfillment rate for each seller
3. THE System SHALL show the average delivery time for each seller
4. THE System SHALL display the number of cancelled orders per seller
5. THE System SHALL rank sellers by performance score based on multiple metrics

### Requirement 5: Buyer Activity Reports

**User Story:** As an admin, I want to track buyer activity and engagement, so that I can understand customer behavior and improve retention

#### Acceptance Criteria

1. THE System SHALL display the total number of active buyers in the selected period
2. THE System SHALL show new buyer registrations over time using a line chart
3. THE System SHALL calculate and display the average order value per buyer
4. THE System SHALL list buyers by total purchase amount in descending order
5. THE System SHALL show buyer activity metrics including last purchase date and purchase frequency

### Requirement 6: Product Performance Reports

**User Story:** As an admin, I want to analyze product performance metrics, so that I can optimize inventory and identify trending products

#### Acceptance Criteria

1. THE System SHALL list all products with total units sold and revenue generated
2. THE System SHALL identify and display the top 10 best-selling products
3. THE System SHALL identify and display products with low sales or no sales in the past 30 days
4. THE System SHALL show product views-to-purchase conversion rate
5. THE System SHALL display inventory turnover rate for each product

### Requirement 7: Financial Summary Reports

**User Story:** As an admin, I want to view comprehensive financial summaries, so that I can track revenue, expenses, and profitability

#### Acceptance Criteria

1. THE System SHALL display total revenue, total commissions earned, and net profit for the selected period
2. THE System SHALL show payment status breakdown (paid, pending, partial, failed)
3. THE System SHALL calculate and display outstanding receivables from buyers
4. THE System SHALL calculate and display outstanding payables to sellers
5. THE System SHALL provide month-by-month financial comparison for the current year

### Requirement 8: Approval Time Analytics

**User Story:** As an admin, I want to analyze approval workflow efficiency, so that I can identify bottlenecks and improve processing times

#### Acceptance Criteria

1. THE System SHALL calculate and display the average time taken to approve trader registrations
2. THE System SHALL calculate and display the average time taken to approve product listings
3. THE System SHALL calculate and display the average time taken to approve provisional POs
4. THE System SHALL identify and display approval requests that have been pending for more than 48 hours
5. THE System SHALL show approval trends over time using line charts

### Requirement 9: Export Functionality

**User Story:** As an admin, I want to export report data in multiple formats, so that I can share insights with stakeholders and perform offline analysis

#### Acceptance Criteria

1. WHEN the admin clicks the export button on any report, THE System SHALL provide format options (CSV, Excel, PDF)
2. THE System SHALL generate the export file with all visible data and applied filters
3. THE System SHALL include report metadata (generation date, filters applied, date range) in the export
4. THE System SHALL allow the admin to download the generated file immediately
5. THE System SHALL maintain the original data formatting and column structure in the export

### Requirement 10: Dashboard Visualizations

**User Story:** As an admin, I want to view interactive dashboard visualizations, so that I can quickly understand key metrics and trends

#### Acceptance Criteria

1. THE System SHALL display key performance indicators (KPIs) as cards showing current value and percentage change
2. THE System SHALL render line charts for time-series data with interactive tooltips
3. THE System SHALL render bar charts for comparative data with color-coded categories
4. THE System SHALL render pie charts for distribution data with percentage labels
5. WHEN the admin hovers over chart elements, THE System SHALL display detailed information in tooltips

### Requirement 11: Custom Report Builder

**User Story:** As an admin, I want to create custom reports with selected metrics and filters, so that I can generate specific insights for different business needs

#### Acceptance Criteria

1. THE System SHALL provide a report builder interface with available metrics and dimensions
2. THE System SHALL allow the admin to select multiple metrics (revenue, orders, products, etc.)
3. THE System SHALL allow the admin to apply filters (date range, category, status, trader type)
4. THE System SHALL allow the admin to choose grouping options (by day, week, month, category, trader)
5. WHEN the admin saves a custom report, THE System SHALL store the configuration for future use

### Requirement 12: Data Export for Accounting

**User Story:** As an admin, I want to export financial data in accounting-friendly formats, so that I can integrate with accounting software and maintain financial records

#### Acceptance Criteria

1. THE System SHALL provide a dedicated accounting export section with transaction data
2. THE System SHALL export transaction details including date, order number, buyer, seller, amount, commission, and tax
3. THE System SHALL format the export data according to standard accounting practices (debit/credit columns)
4. THE System SHALL allow the admin to select a specific date range for accounting exports
5. THE System SHALL include a summary row with totals for all numeric columns in the export
