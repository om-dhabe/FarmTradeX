<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * Company Master: Single-record system storing all company/platform details
     * for branding, bank details, registration info, and settings.
     */
    public function up(): void
    {
        Schema::create('company_master', function (Blueprint $table) {
            $table->id();

            // BASIC INFO (4 fields)
            $table->string('company_name', 200)->comment('Display name');
            $table->string('company_legal_name', 200)->comment('Legal registered name');
            $table->enum('company_type', ['pvt_ltd', 'llp', 'partnership', 'proprietorship', 'other'])
                ->default('pvt_ltd')->comment('Business entity type');
            $table->year('established_year')->nullable()->comment('Year of establishment');

            // ADDRESS (6 fields)
            $table->text('registered_address')->nullable()->comment('Registered office address');
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('pincode', 20)->nullable();
            $table->string('country', 100)->default('India');
            $table->text('corporate_office_address')->nullable()->comment('Corporate/main office if different');

            // CONTACT (6 fields)
            $table->string('phone', 20)->nullable()->comment('Primary phone');
            $table->string('mobile', 20)->nullable()->comment('Mobile number');
            $table->string('email', 100)->nullable()->comment('Primary email');
            $table->string('website', 200)->nullable()->comment('Company website URL');
            $table->string('support_email', 100)->nullable()->comment('Customer support email');
            $table->string('toll_free', 20)->nullable()->comment('Toll-free number');

            // REGISTRATION (7 fields)
            $table->string('pan_number', 20)->nullable()->comment('PAN number');
            $table->string('gst_number', 20)->nullable()->comment('GST registration number');
            $table->string('cin_number', 30)->nullable()->comment('Corporate Identification Number');
            $table->string('tan_number', 20)->nullable()->comment('Tax Deduction Account Number');
            $table->string('msme_number', 50)->nullable()->comment('MSME registration');
            $table->string('fssai_license', 50)->nullable()->comment('FSSAI license for food business');
            $table->string('import_export_code', 30)->nullable()->comment('IEC for import/export');

            // BANK DETAILS (8 fields)
            $table->string('bank_name', 100)->nullable()->comment('Primary bank name');
            $table->string('account_number', 50)->nullable()->comment('Bank account number');
            $table->string('account_holder_name', 200)->nullable()->comment('Account holder name');
            $table->string('ifsc_code', 20)->nullable()->comment('IFSC code');
            $table->string('branch_name', 100)->nullable()->comment('Bank branch name');
            $table->text('branch_address')->nullable()->comment('Bank branch address');
            $table->string('upi_id', 100)->nullable()->comment('UPI ID for payments');
            $table->string('payment_qr_code', 255)->nullable()->comment('QR code image path');

            // BRANDING (7 fields)
            $table->string('logo', 255)->nullable()->comment('Company logo path');
            $table->string('favicon', 255)->nullable()->comment('Favicon path');
            $table->string('header_image', 255)->nullable()->comment('Header image for print documents');
            $table->text('footer_text')->nullable()->comment('Footer text for print documents');
            $table->string('company_tagline', 200)->nullable()->comment('Company tagline/slogan');
            $table->json('brand_colors')->nullable()->comment('Primary, secondary, accent colors');
            $table->string('watermark', 255)->nullable()->comment('Watermark image for documents');

            // SETTINGS (5 fields)
            $table->string('currency', 10)->default('INR')->comment('Default currency');
            $table->string('timezone', 50)->default('Asia/Kolkata')->comment('Default timezone');
            $table->string('date_format', 20)->default('d-m-Y')->comment('Date display format');
            $table->string('time_format', 20)->default('h:i A')->comment('Time display format');
            $table->tinyInteger('financial_year_start')->default(4)->comment('Financial year start month (1-12)');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_master');
    }
};
