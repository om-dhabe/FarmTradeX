# Database Schema & ER Diagram - Mahamandi Platform

## Entity Relationship Diagram (Mermaid)

```mermaid
erDiagram
    %% Users and Authentication
    User ||--o{ TraderAddress : has
    User ||--o{ Cart : has
    User ||--o{ Order : places
    User ||--o{ Product : creates
    User ||--o{ TraderDocument : uploads
    User ||--o{ BankDetail : owns
    User ||--o{ StatutoryDetail : has
    User ||--o{ BuyerAddress : has
    User ||--o{ Subscription : has
    User ||--o{ NoticeRead : reads
    User ||--o{ BuyerFavorite : favorites

    AdminUser ||--o{ Order : confirms
    AdminUser ||--o{ Product : approves
    AdminUser ||--o{ Trader : approves

    %% Core Commerce
    Product ||--o{ ProductInventory : has
    Product ||--o{ ProductParameterValue : has
    Product ||--o{ ItemStockMovement : tracks
    Product ||--o{ Category : belongs_to
    Product ||--o{ SubCategory : belongs_to
    Product ||--o{ CartItem : in_cart
    Product ||--o{ OrderItem : ordered_in

    ProductInventory }o--|| Consignment : may_belong_to
    ProductInventory }o--|| UnitOfMeasure : uses

    Cart ||--o{ CartItem : contains
    Cart }o--|| User : owned_by

    Order ||--o{ OrderItem : contains
    Order ||--|| ProvisionalPO : converted_from
    Order ||--o{ TraderOrder : splits_to
    Order ||--o{ OrderStatusHistory : has
    Order ||--o{ PaymentTransaction : has

    OrderItem }o--|| ProductInventory : references
    OrderItem }o--|| Order : belongs_to
    OrderItem }o--|| TraderOrder : fulfilled_by

    TraderOrder }o--|| Order : split_from
    TraderOrder }o--|| User : seller
    TraderOrder ||--o{ Consignment : ships
    TraderOrder ||--o{ OrderReassignment : reassigned_to

    ProvisionalPO }o--|| User : buyer
    ProvisionalPO ||--o{ OrderItem : contains
    ProvisionalPO ||--o{ PaymentTransaction : paid_for
    ProvisionalPO ||--o{ BuyerPaymentReceipt : receipt

    %% Payments
    PaymentTransaction }o--|| ProvisionalPO : for
    PaymentTransaction }o--|| PaymentGateway : via
    PaymentTransaction }o--|| Order : for

    BuyerPaymentReceipt }o--|| User : buyer
    BuyerPaymentReceipt }o--|| Order : for
    BuyerPaymentReceipt }o--|| ProvisionalPO : for

    Refund }o--|| PaymentTransaction : from
    Refund }o--|| Order : for

    CommissionVoucher }o--|| Order : for
    CommissionVoucher }o--|| User : to_seller

    %% Master Data
    Category ||--o{ SubCategory : has

    Parameter }o--|| Category : for_category
    Parameter ||--o{ ProductParameterValue : values

    Country ||--o{ State : has
    State ||--o{ City : has

    UnitOfMeasure }o--|| ParameterType : type

    PackageType ||--o{ Consignment : uses

    %% Shipping & Logistics
    Consignment ||--o{ ConsignmentQuantity : has
    Consignment }o--|| TraderOrder : for_order
    Consignment }o--|| PackageType : type

    ConsignmentQuantity }o--|| ProductInventory : references

    %% Settings & Config
    Setting ||--|| User : configurable_by
    Setting }o--|| Category : for_category

    CompanyMaster ||--|| User : company_info

    %% Notifications
    Notice ||--o{ NoticeRead : read_by
    Notice }o--|| User : targeted_to

    NotificationPreference }o--|| User : preferences

    %% Reports
    SavedReport }o--|| User : created_by
    ReportAuditLog }o--|| User : accessed_by

    %% Subscriptions
    Subscription }o--|| SubscriptionPlan : plan
    Subscription }o--|| User : subscriber

    SubscriptionPlan ||--o{ Subscription : subscribed

    %% Users
    User {
        bigint id PK
        string name
        string email
        string phone
        string password
        string user_type "buyer/seller/both"
        boolean is_active
        boolean is_approved
        boolean profile_completed
        datetime email_verified_at
        datetime created_at
        datetime updated_at
    }

    AdminUser {
        bigint id PK
        string name
        string email
        string password
        string role
        boolean is_active
        datetime created_at
        datetime updated_at
    }

    %% Products
    Product {
        bigint id PK
        bigint trader_id FK
        bigint category_id FK
        bigint sub_category_id FK
        string product_name
        string product_code
        string description
        string slug
        string format_type "regular/mandi"
        boolean is_active
        boolean is_approved
        int approval_status
        string approval_remarks
        json image_gallery
        string meta_title
        string meta_description
        string meta_keywords
        json supply_states
        string dispatch_state_id
        string dispatch_city_id
        decimal total_stock_quantity
        decimal sold_quantity
        decimal reserved_quantity
        boolean track_inventory
        datetime expires_at
        json transport_charges
        json insurance_charges
        datetime created_at
        datetime updated_at
    }

    ProductInventory {
        bigint id PK
        bigint product_id FK
        bigint consignment_id FK
        string inventory_name
        string uom
        decimal price_per_uom
        decimal applicable_tax
        decimal min_order_qty
        decimal max_order_qty
        decimal available_qty
        boolean is_active
        datetime validity_start
        datetime validity_end
        json uoms_json
        int format_type
        datetime created_at
        datetime updated_at
    }

    Category {
        bigint id PK
        string name
        string slug
        string image
        boolean is_active
        decimal gst_percentage
        decimal our_margin
        datetime created_at
        datetime updated_at
    }

    SubCategory {
        bigint id PK
        bigint category_id FK
        string name
        string slug
        boolean is_active
        decimal gst_percentage
        decimal our_margin
        datetime created_at
        datetime updated_at
    }

    %% Orders
    Order {
        bigint id PK
        string order_number
        bigint buyer_id FK
        bigint provisional_po_id FK
        datetime order_date
        decimal subtotal
        decimal tax_amount
        decimal total_amount
        string payment_status
        string order_status
        boolean admin_confirmed
        bigint admin_confirmed_by FK
        datetime admin_confirmed_at
        boolean split_to_traders
        datetime split_at
        json buyer_details
        json billing_address
        json shipping_address
        datetime created_at
        datetime updated_at
    }

    TraderOrder {
        bigint id PK
        string trader_order_number
        bigint parent_order_id FK
        bigint trader_id FK
        decimal total_amount
        string fulfillment_status
        string status
        string tracking_number
        string courier_name
        datetime shipped_at
        datetime delivered_at
        json buyer_details
        json shipping_address
        json tracking_updates
        boolean goods_received_confirmed
        datetime goods_received_at
        string pdf_path
        string committed_dispatch_date
        string actual_dispatch_date
        datetime created_at
        datetime updated_at
    }

    ProvisionalPO {
        bigint id PK
        string po_number
        bigint buyer_id FK
        decimal subtotal
        decimal tax_amount
        decimal total_amount
        string payment_status
        string status
        datetime expires_at
        json items
        json billing_address
        json shipping_address
        datetime created_at
        datetime updated_at
    }

    %% Payments
    PaymentTransaction {
        bigint id PK
        string transaction_number
        bigint gateway_id FK
        bigint provisional_po_id FK
        bigint order_id FK
        string gateway_order_id
        string gateway_payment_id
        decimal amount
        string currency
        string status
        string payment_method
        json gateway_response
        datetime paid_at
        datetime created_at
        datetime updated_at
    }

    BuyerPaymentReceipt {
        bigint id PK
        string receipt_number
        bigint buyer_id FK
        bigint order_id FK
        bigint provisional_po_id FK
        decimal amount
        string payment_method
        string bank_name
        string transaction_number
        string receipt_path
        string status
        datetime created_at
        datetime updated_at
    }

    CommissionVoucher {
        bigint id PK
        string voucher_number
        bigint order_id FK
        bigint seller_id FK
        decimal l1_commission
        decimal l2_commission
        string status
        datetime issued_at
        datetime acknowledged_at
        datetime created_at
        datetime updated_at
    }
```

## Key Relationships Summary

### One-to-Many (1:N)
| Parent | Child | Relationship |
|--------|-------|--------------|
| User (Trader) | Product | Trader creates products |
| User (Trader) | Order | Buyer places orders |
| User (Trader) | Cart | One active cart per user |
| Product | ProductInventory | Multiple inventory items |
| Order | OrderItem | Multiple line items |
| Order | TraderOrder | Split to multiple sellers |
| Category | SubCategory | Categories have subcategories |
| State | City | States have cities |
| Notice | NoticeRead | Many reads per notice |
| User | SavedReport | Many saved reports |

### Many-to-One (N:1)
| Child | Parent | Relationship |
|-------|--------|--------------|
| Product | Category | Belongs to category |
| Product | SubCategory | Belongs to subcategory |
| OrderItem | Product | References product |
| OrderItem | ProductInventory | References inventory |
| TraderOrder | Order | Split from parent order |
| TraderOrder | User | Seller fulfillment |
| PaymentTransaction | ProvisionalPO | Payment for PO |
| PaymentTransaction | Order | Payment for order |

### One-to-One (1:1)
| Model | Related Model | Relationship |
|-------|---------------|--------------|
| User | StatutoryDetail | One tax profile |
| User | BankDetail | Primary bank account |
| User | Subscription | One active subscription |
| Order | ProvisionalPO | Converted from PO |
| CompanyMaster | - | Singleton company settings |

## Missing/Problematic Constraints

### Foreign Keys Not Enforced
| Table | Column | References | Issue |
|-------|--------|------------|-------|
| products | trader_id | users(id) | FK exists but may not be enforced |
| products | category_id | categories(id) | FK exists |
| orders | buyer_id | users(id) | FK exists |
| order_items | order_id | orders(id) | FK exists |
| order_items | product_id | products(id) | FK exists |

### Nullable Foreign Keys
| Table | Column | Nullable | Reason |
|-------|--------|----------|--------|
| products | trader_id | YES | Admin-created products |
| product_inventory | consignment_id | YES | Standalone inventory |
| buyer_addresses | user_id | NO | Proper FK |

### Missing Indexes (Potential Performance Issues)
- `orders.buyer_id` - Indexed but verify usage
- `orders.order_status` - Needs index for filtering
- `trader_orders.trader_id` - Needs index for seller queries
- `products.category_id` - Indexed
- `payment_transactions.provisional_po_id` - Indexed

### Anomalies Detected

1. **Dual Address Tables**: `buyer_addresses` and `trader_addresses` - Potential normalization issue
2. **Multiple Bank Tables**: `bank_details` and `trader_bank_accounts` - Duplication risk
3. **Statutory Details**: Separate table but linked via user_id
4. **Composite Status Fields**: Multiple status fields in Order/TraderOrder models

## Migration History Summary

### Major Migration Phases

| Phase | Migrations | Purpose |
|-------|------------|---------|
| Core | 2025_10_15_* | Products, inventory, carts, orders |
| Enhanced | 2025_10_17_* | Addresses, dispatch cities |
| Workflow | 2025_10_21_* | Order splitting, confirmations |
| Financial | 2025_10_23_* | Payments, receipts, POS |
| Logistics | 2025_10_29_* | Insurance, consignment quantities |
| Multi-vendor | 2025_10_30_* | Trader orders, shipping |
| Management | 2025_10_31_* | Payments, refunds, commissions |
| User Profile | 2025_11_03_* | Buyer profiles, favorites |
| Documents | 2025_11_04_* | Profile completion |
| Reports | 2025_11_07_* | Saved reports, audit logs |
| Analytics | 2025_11_10_* | Report optimization, indexes |
| Data Fixes | 2025_11_11_* | Data migrations, fixes |
| Notifications | 2025_11_21_* | Notification preferences, logs |
| Inventory | 2025_12_15_* | Stock tracking enhancements |
| Recent | 2026_01_* | Order reassignments, format types |

Total Migrations: **83**

## Seeded Data

| Seeder | Purpose |
|--------|---------|
| CountrySeeder | Country data |
| StateSeeder | Indian states |
| CitySeeder | Major Indian cities |
| CategorySeeder | Product categories |
| SubCategorySeeder | Subcategories with GST |
| ParameterSeeder | Product parameters (grades, varieties) |
| UomSeeder | Units of measure |
| PackageTypeSeeder | Shipping package types |
| AdminUserSeeder | Initial admin users |
| SettingsSeeder | System settings |
| ProductSeeder | Sample products |

Total Seeders: **31**

## Schema Statistics

| Metric | Value |
|--------|-------|
| Total Tables | 50+ |
| Primary Tables | Core commerce (15) |
| Supporting Tables | Master data (10) |
| Junction Tables | Relationships (5) |
| Settings/Config | Configuration (5) |
| Migrations | 83 |
| Seeders | 31 |
