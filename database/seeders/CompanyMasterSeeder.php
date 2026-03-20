<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CompanyMaster;

class CompanyMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = CompanyMaster::first();

        if ($company) {
            // Update existing record with bank details
            $company->update([
                'company_name' => 'FarmTradeX Agri Trade Pvt Ltd',
                'company_legal_name' => 'FarmTradeX Agri Trade Private Limited',
                'company_type' => 'pvt_ltd',
                'established_year' => 2020,
                'registered_address' => '123, Mandi Road, APMC Market',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'pincode' => '400001',
                'country' => 'India',
                'phone' => '+91-22-12345678',
                'mobile' => '+91-9876543210',
                'email' => 'info@farmtradex.com',
                'website' => 'https://www.farmtradex.com',
                'support_email' => 'support@farmtradex.com',
                'toll_free' => '1800-123-4567',
                'pan_number' => 'AABCM1234A',
                'gst_number' => '27AABCM1234A1ZP',
                // Bank Details
                'bank_name' => 'State Bank of India',
                'account_number' => '1234567890123456',
                'account_holder_name' => 'FarmTradeX Agri Trade Pvt Ltd',
                'ifsc_code' => 'SBIN0001234',
                'branch_name' => 'Mumbai Main Branch',
                'branch_address' => 'Fort, Mumbai - 400001',
                'upi_id' => 'farmtradex@sbi',
                // Settings
                'currency' => 'INR',
                'timezone' => 'Asia/Kolkata',
                'date_format' => 'd-m-Y',
                'time_format' => 'h:i A',
                'financial_year_start' => 4,
            ]);
        } else {
            // Create new record with bank details
            CompanyMaster::create([
                'company_name' => 'FarmTradeX Agri Trade Pvt Ltd',
                'company_legal_name' => 'FarmTradeX Agri Trade Private Limited',
                'company_type' => 'pvt_ltd',
                'established_year' => 2020,
                'registered_address' => '123, Mandi Road, APMC Market',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'pincode' => '400001',
                'country' => 'India',
                'phone' => '+91-22-12345678',
                'mobile' => '+91-9876543210',
                'email' => 'info@farmtradex.com',
                'website' => 'https://www.farmtradex.com',
                'support_email' => 'support@farmtradex.com',
                'toll_free' => '1800-123-4567',
                'pan_number' => 'AABCM1234A',
                'gst_number' => '27AABCM1234A1ZP',
                // Bank Details
                'bank_name' => 'State Bank of India',
                'account_number' => '1234567890123456',
                'account_holder_name' => 'FarmTradeX Agri Trade Pvt Ltd',
                'ifsc_code' => 'SBIN0001234',
                'branch_name' => 'Mumbai Main Branch',
                'branch_address' => 'Fort, Mumbai - 400001',
                'upi_id' => 'farmtradex@sbi',
                // Settings
                'currency' => 'INR',
                'timezone' => 'Asia/Kolkata',
                'date_format' => 'd-m-Y',
                'time_format' => 'h:i A',
                'financial_year_start' => 4,
            ]);
        }
    }
}
