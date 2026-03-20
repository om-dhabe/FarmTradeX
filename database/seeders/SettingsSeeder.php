<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = $this->getSettings();

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        $this->command->info('✅ ' . count($settings) . ' settings seeded successfully!');
    }

    /**
     * Get all settings definitions.
     */
    private function getSettings(): array
    {
        return array_merge(
            $this->getProductExpirySettings(),
            $this->getProductApprovalSettings(),
            $this->getInventorySettings(),
            $this->getProductMediaSettings(),
            $this->getProductPricingSettings(),
            $this->getQuotationSettings(),
            $this->getTransportSettings(),
            $this->getInsuranceSettings(),
            $this->getProductDisplaySettings()
        );
    }

    private function getProductExpirySettings(): array
    {
        return [
            [
                'key' => 'products.expiry.enabled',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'products_expiry',
                'label' => 'Enable Product Expiry',
                'description' => 'Enable automatic expiry for product listings',
                'input_type' => 'toggle',
                'display_order' => 1,
                'is_public' => true,
                'is_editable' => true,
            ],
            [
                'key' => 'products.expiry.default_days',
                'value' => null,
                'type' => 'number',
                'group' => 'products_expiry',
                'label' => 'Default Expiry Days',
                'description' => 'Default number of days before product listing expires (leave empty for no default)',
                'input_type' => 'number',
                'display_order' => 2,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'products.expiry.allow_custom',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'products_expiry',
                'label' => 'Allow Custom Expiry',
                'description' => 'Allow traders to set custom expiry dates',
                'input_type' => 'toggle',
                'display_order' => 3,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'products.expiry.min_days',
                'value' => '7',
                'type' => 'number',
                'group' => 'products_expiry',
                'label' => 'Minimum Expiry Days',
                'description' => 'Minimum allowed expiry period in days',
                'input_type' => 'number',
                'display_order' => 4,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'products.expiry.max_days',
                'value' => '365',
                'type' => 'number',
                'group' => 'products_expiry',
                'label' => 'Maximum Expiry Days',
                'description' => 'Maximum allowed expiry period in days',
                'input_type' => 'number',
                'display_order' => 5,
                'is_public' => false,
                'is_editable' => true,
            ],
        ];
    }

    private function getProductApprovalSettings(): array
    {
        return [
            [
                'key' => 'products.approval.require_approval_for_traders',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'products_approval',
                'label' => 'Require Trader Approval',
                'description' => 'Require admin approval for trader-submitted products',
                'input_type' => 'toggle',
                'display_order' => 1,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'products.approval.auto_approve_admin_products',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'products_approval',
                'label' => 'Auto-Approve Admin Products',
                'description' => 'Automatically approve products created by admin',
                'input_type' => 'toggle',
                'display_order' => 2,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'products.approval.allow_edit_pending',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'products_approval',
                'label' => 'Allow Edit Pending Products',
                'description' => 'Allow traders to edit products with pending approval',
                'input_type' => 'toggle',
                'display_order' => 3,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'products.approval.send_approval_emails',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'products_approval',
                'label' => 'Send Approval Emails',
                'description' => 'Send email notifications on product approval/rejection',
                'input_type' => 'toggle',
                'display_order' => 4,
                'is_public' => false,
                'is_editable' => true,
            ],
        ];
    }

    private function getInventorySettings(): array
    {
        return [
            [
                'key' => 'inventory.enabled',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'inventory',
                'label' => 'Enable Inventory Tracking',
                'description' => 'Enable stock inventory tracking system',
                'input_type' => 'toggle',
                'display_order' => 1,
                'is_public' => true,
                'is_editable' => true,
                'requires_cache_clear' => true,
            ],
            [
                'key' => 'inventory.reserve_on_checkout',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'inventory',
                'label' => 'Reserve on Checkout',
                'description' => 'Reserve stock when buyer proceeds to checkout',
                'input_type' => 'toggle',
                'display_order' => 2,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'inventory.deduct_on_po_confirm',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'inventory',
                'label' => 'Deduct on PO Confirmation',
                'description' => 'Deduct stock when purchase order is confirmed',
                'input_type' => 'toggle',
                'display_order' => 3,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'inventory.restore_on_cancel',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'inventory',
                'label' => 'Restore on Cancellation',
                'description' => 'Restore stock when order is cancelled',
                'input_type' => 'toggle',
                'display_order' => 4,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'inventory.auto_disable_on_zero',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'inventory',
                'label' => 'Auto-Disable on Zero',
                'description' => 'Automatically disable product when stock reaches zero',
                'input_type' => 'toggle',
                'display_order' => 5,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'inventory.low_stock_alerts',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'inventory',
                'label' => 'Low Stock Alerts',
                'description' => 'Send alerts when stock falls below threshold',
                'input_type' => 'toggle',
                'display_order' => 6,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'inventory.default_low_stock_threshold',
                'value' => '10',
                'type' => 'number',
                'group' => 'inventory',
                'label' => 'Default Low Stock Threshold',
                'description' => 'Default low stock threshold quantity',
                'input_type' => 'number',
                'display_order' => 7,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'inventory.show_stock_to_buyers',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'inventory',
                'label' => 'Show Stock to Buyers',
                'description' => 'Display available stock quantity to buyers',
                'input_type' => 'toggle',
                'display_order' => 8,
                'is_public' => true,
                'is_editable' => true,
            ],
        ];
    }

    private function getProductMediaSettings(): array
    {
        return [
            [
                'key' => 'products.media.require_primary_image',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'products_media',
                'label' => 'Require Primary Image',
                'description' => 'Make primary product image mandatory',
                'input_type' => 'toggle',
                'display_order' => 1,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'products.media.max_gallery_images',
                'value' => '5',
                'type' => 'number',
                'group' => 'products_media',
                'label' => 'Max Gallery Images',
                'description' => 'Maximum number of gallery images allowed',
                'input_type' => 'number',
                'display_order' => 2,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'products.media.max_image_size',
                'value' => '2048',
                'type' => 'number',
                'group' => 'products_media',
                'label' => 'Max Image Size (KB)',
                'description' => 'Maximum image file size in kilobytes',
                'input_type' => 'number',
                'display_order' => 3,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'products.media.allow_video',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'products_media',
                'label' => 'Allow Video',
                'description' => 'Allow product video uploads or URLs',
                'input_type' => 'toggle',
                'display_order' => 4,
                'is_public' => false,
                'is_editable' => true,
            ],
        ];
    }

    private function getProductPricingSettings(): array
    {
        return [
            [
                'key' => 'products.pricing.min_price',
                'value' => '1',
                'type' => 'decimal',
                'group' => 'products_pricing',
                'label' => 'Minimum Price',
                'description' => 'Minimum allowed product price',
                'input_type' => 'number',
                'display_order' => 1,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'products.pricing.default_currency',
                'value' => 'INR',
                'type' => 'string',
                'group' => 'products_pricing',
                'label' => 'Default Currency',
                'description' => 'Default currency code (INR, USD, EUR)',
                'input_type' => 'select',
                'options' => ['INR', 'USD', 'EUR', 'GBP'],
                'display_order' => 2,
                'is_public' => true,
                'is_editable' => true,
            ],
        ];
    }

    private function getQuotationSettings(): array
    {
        return [
            [
                'key' => 'products.quotation.default_validity_days',
                'value' => '30',
                'type' => 'number',
                'group' => 'quotation',
                'label' => 'Default Quotation Validity (Days)',
                'description' => 'Default quotation validity period in days',
                'input_type' => 'number',
                'display_order' => 1,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'products.quotation.allow_spot_price',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'quotation',
                'label' => 'Allow Spot Pricing',
                'description' => 'Allow prices subject to market conditions',
                'input_type' => 'toggle',
                'display_order' => 2,
                'is_public' => false,
                'is_editable' => true,
            ],
        ];
    }

    private function getTransportSettings(): array
    {
        return [
            [
                'key' => 'transport.charges_type',
                'value' => 'negotiable',
                'type' => 'string',
                'group' => 'transport',
                'label' => 'Default Transport Charges Type',
                'description' => 'Default transport charges payment type',
                'input_type' => 'select',
                'options' => ['paid_by_seller', 'paid_by_buyer', 'included', 'negotiable'],
                'display_order' => 1,
                'is_public' => true,
                'is_editable' => true,
            ],
            [
                'key' => 'transport.show_calculator',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'transport',
                'label' => 'Show Transport Calculator',
                'description' => 'Display transport cost calculator to buyers',
                'input_type' => 'toggle',
                'display_order' => 2,
                'is_public' => true,
                'is_editable' => true,
            ],
            [
                'key' => 'transport.allow_custom_rates',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'transport',
                'label' => 'Allow Custom Rates',
                'description' => 'Allow traders to set custom transport rates',
                'input_type' => 'toggle',
                'display_order' => 3,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'transport.packaging_included',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'transport',
                'label' => 'Packaging Charges Included',
                'description' => 'Include packaging charges in base price by default',
                'input_type' => 'toggle',
                'display_order' => 4,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'transport.loading_unloading_included',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'transport',
                'label' => 'Loading/Unloading Included',
                'description' => 'Include loading/unloading charges by default',
                'input_type' => 'toggle',
                'display_order' => 5,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'transport.default_delivery_terms',
                'value' => 'ex_warehouse',
                'type' => 'string',
                'group' => 'transport',
                'label' => 'Default Delivery Terms',
                'description' => 'Default Incoterms for deliveries',
                'input_type' => 'select',
                'options' => ['ex_warehouse', 'fob', 'cif', 'cfr', 'delivered', 'custom'],
                'display_order' => 6,
                'is_public' => true,
                'is_editable' => true,
            ],
        ];
    }

    private function getInsuranceSettings(): array
    {
        return [
            [
                'key' => 'insurance.type',
                'value' => 'optional',
                'type' => 'string',
                'group' => 'insurance',
                'label' => 'Default Insurance Type',
                'description' => 'Default insurance availability',
                'input_type' => 'select',
                'options' => ['not_available', 'optional', 'included', 'mandatory'],
                'display_order' => 1,
                'is_public' => true,
                'is_editable' => true,
            ],
            [
                'key' => 'insurance.default_rate',
                'value' => '2',
                'type' => 'decimal',
                'group' => 'insurance',
                'label' => 'Default Insurance Rate (%)',
                'description' => 'Default insurance rate percentage',
                'input_type' => 'number',
                'display_order' => 2,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'insurance.charges_type',
                'value' => 'percentage',
                'type' => 'string',
                'group' => 'insurance',
                'label' => 'Insurance Charges Type',
                'description' => 'How insurance charges are calculated',
                'input_type' => 'select',
                'options' => ['fixed', 'percentage'],
                'display_order' => 3,
                'is_public' => false,
                'is_editable' => true,
            ],
            [
                'key' => 'insurance.show_details',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'insurance',
                'label' => 'Show Insurance Details',
                'description' => 'Display insurance coverage details to buyers',
                'input_type' => 'toggle',
                'display_order' => 4,
                'is_public' => true,
                'is_editable' => true,
            ],
        ];
    }

    private function getProductDisplaySettings(): array
    {
        return [
            [
                'key' => 'products.display.per_page',
                'value' => '15',
                'type' => 'number',
                'group' => 'products_display',
                'label' => 'Products Per Page',
                'description' => 'Number of products to display per page',
                'input_type' => 'number',
                'display_order' => 1,
                'is_public' => true,
                'is_editable' => true,
            ],
            [
                'key' => 'products.display.show_out_of_stock',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'products_display',
                'label' => 'Show Out of Stock',
                'description' => 'Display products that are out of stock',
                'input_type' => 'toggle',
                'display_order' => 2,
                'is_public' => true,
                'is_editable' => true,
            ],
        ];
    }
}
