<?php

namespace Database\Seeders;

use App\Models\Trader;
use App\Models\BankDetail;
use App\Models\StatutoryDetail;
use App\Models\TraderDocument;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TraderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Starting Trader Seeding...');

        // Get India and a state/city for addresses
        $india = Country::where('country_name', 'India')->first();
        $maharashtra = State::where('state_name', 'Maharashtra')->first();
        $mumbai = City::where('city_name', 'Mumbai')->first();
        $pune = City::where('city_name', 'Pune')->first();

        if (!$india || !$maharashtra || !$mumbai) {
            $this->command->error('Required location data not found. Please run CountrySeeder first.');
            return;
        }

        // Use Pune if available, otherwise Mumbai
        $puneCity = $pune ? $pune : $mumbai;

        // 1. GST Registered Buyer - Approved
        $this->command->info('Creating GST Registered Buyer (Approved)...');
        $buyer1 = Trader::create([
            'trader_id' => 'TR000001',
            'first_name' => 'Ramesh',
            'middle_name' => 'Kumar',
            'last_name' => 'Sharma',
            'trader_name' => 'Ramesh Kumar Sharma',
            'email' => 'buyer1@farmtradex.com',
            'mobile_no' => '9876543210',
            'mobile_no_cc' => $india->id,
            'whatsapp_no' => '9876543210',
            'whatsapp_no_cc' => $india->id,
            'password' => Hash::make('password'),
            'user_type' => Trader::TYPE_BUYER,
            'profile_status' => Trader::PROFILE_APPROVED,
            'is_approved' => true,
            'is_active' => true,
            'email_verified' => true,
            'mobile_no_verified' => true,
            'email_verified_at' => now(),
            'mobile_verified_at' => now(),
            'approved_at' => now(),
            'user_verified_at' => now(),
            'address' => '123, Business Plaza, Andheri East',
            'country_id' => $india->id,
            'state_id' => $maharashtra->id,
            'city_id' => $mumbai->id,
            'pincode' => '400069',
            'organization_name' => 'Sharma Traders Pvt Ltd',
            'person_name' => 'Ramesh Kumar Sharma',
            'gst_number' => '27AABCS1234F1Z5',
            'rating' => 4.5,
        ]);

        $this->createBankDetails($buyer1, $mumbai);
        $this->createStatutoryDetails($buyer1, $mumbai, true);
        $this->createDocuments($buyer1, true);

        // 2. GST Registered Seller - Approved
        $this->command->info('Creating GST Registered Seller (Approved)...');
        $seller1 = Trader::create([
            'trader_id' => 'TR000002',
            'first_name' => 'Sunita',
            'middle_name' => 'Devi',
            'last_name' => 'Patel',
            'trader_name' => 'Sunita Devi Patel',
            'email' => 'seller1@farmtradex.com',
            'mobile_no' => '9876543211',
            'mobile_no_cc' => $india->id,
            'whatsapp_no' => '9876543211',
            'whatsapp_no_cc' => $india->id,
            'password' => Hash::make('password'),
            'user_type' => Trader::TYPE_SELLER,
            'profile_status' => Trader::PROFILE_APPROVED,
            'is_approved' => true,
            'is_active' => true,
            'email_verified' => true,
            'mobile_no_verified' => true,
            'email_verified_at' => now(),
            'mobile_verified_at' => now(),
            'approved_at' => now(),
            'user_verified_at' => now(),
            'address' => '456, Agricultural Market, Pune Road',
            'country_id' => $india->id,
            'state_id' => $maharashtra->id,
            'city_id' => $puneCity->id,
            'pincode' => '411001',
            'organization_name' => 'Patel Agro Exports',
            'person_name' => 'Sunita Devi Patel',
            'gst_number' => '27BBCDE2345G2Y6',
            'rating' => 4.8,
        ]);

        $this->createBankDetails($seller1, $puneCity);
        $this->createStatutoryDetails($seller1, $puneCity, true);
        $this->createDocuments($seller1, true);

        // 3. Non-GST Registered Buyer - Approved
        $this->command->info('Creating Non-GST Registered Buyer (Approved)...');
        $buyer2 = Trader::create([
            'trader_id' => 'TR000003',
            'first_name' => 'Rajesh',
            'last_name' => 'Yadav',
            'trader_name' => 'Rajesh Yadav',
            'email' => 'buyer2@farmtradex.com',
            'mobile_no' => '9876543212',
            'mobile_no_cc' => $india->id,
            'whatsapp_no' => '9876543212',
            'whatsapp_no_cc' => $india->id,
            'password' => Hash::make('password'),
            'user_type' => Trader::TYPE_NON_GST,
            'profile_status' => Trader::PROFILE_APPROVED,
            'is_approved' => true,
            'is_active' => true,
            'email_verified' => true,
            'mobile_no_verified' => true,
            'email_verified_at' => now(),
            'mobile_verified_at' => now(),
            'approved_at' => now(),
            'user_verified_at' => now(),
            'address' => '789, Small Farmers Complex',
            'country_id' => $india->id,
            'state_id' => $maharashtra->id,
            'city_id' => $mumbai->id,
            'pincode' => '400042',
            'organization_name' => 'Rajesh Small Farm',
            'person_name' => 'Rajesh Yadav',
            'gst_number' => null, // Non-GST
            'rating' => 4.2,
        ]);

        $this->createBankDetails($buyer2, $mumbai);
        $this->createStatutoryDetails($buyer2, $mumbai, false); // No GST
        $this->createDocuments($buyer2, true, false); // No GST doc

        // 4. Both Buyer & Seller - Approved
        $this->command->info('Creating Both Buyer & Seller (Approved)...');
        $both1 = Trader::create([
            'trader_id' => 'TR000004',
            'first_name' => 'Priya',
            'middle_name' => 'Singh',
            'last_name' => 'Rajput',
            'trader_name' => 'Priya Singh Rajput',
            'email' => 'both1@farmtradex.com',
            'mobile_no' => '9876543213',
            'mobile_no_cc' => $india->id,
            'whatsapp_no' => '9876543213',
            'whatsapp_no_cc' => $india->id,
            'password' => Hash::make('password'),
            'user_type' => Trader::TYPE_BOTH,
            'profile_status' => Trader::PROFILE_APPROVED,
            'is_approved' => true,
            'is_active' => true,
            'email_verified' => true,
            'mobile_no_verified' => true,
            'email_verified_at' => now(),
            'mobile_verified_at' => now(),
            'approved_at' => now(),
            'user_verified_at' => now(),
            'address' => '321, Trade Center, Vashi',
            'country_id' => $india->id,
            'state_id' => $maharashtra->id,
            'city_id' => $mumbai->id,
            'pincode' => '400703',
            'organization_name' => 'Rajput Agri Business',
            'person_name' => 'Priya Singh Rajput',
            'gst_number' => '27CDEFG3456H3Z7',
            'rating' => 4.6,
        ]);

        $this->createBankDetails($both1, $mumbai);
        $this->createStatutoryDetails($both1, $mumbai, true);
        $this->createDocuments($both1, true);

        // 5. Pending Trader - Under Review
        $this->command->info('Creating Pending Trader (Under Review)...');
        $pending1 = Trader::create([
            'trader_id' => 'TR000005',
            'first_name' => 'Amit',
            'last_name' => 'Verma',
            'trader_name' => 'Amit Verma',
            'email' => 'pending1@farmtradex.com',
            'mobile_no' => '9876543214',
            'mobile_no_cc' => $india->id,
            'whatsapp_no' => '9876543214',
            'whatsapp_no_cc' => $india->id,
            'password' => Hash::make('password'),
            'user_type' => Trader::TYPE_SELLER,
            'profile_status' => Trader::PROFILE_UNDER_REVIEW,
            'is_approved' => false,
            'is_active' => true,
            'email_verified' => true,
            'mobile_no_verified' => true,
            'email_verified_at' => now(),
            'mobile_verified_at' => now(),
            'address' => '555, New Market Area',
            'country_id' => $india->id,
            'state_id' => $maharashtra->id,
            'city_id' => $puneCity->id,
            'pincode' => '411038',
            'organization_name' => 'Verma Trading Co',
            'person_name' => 'Amit Verma',
            'gst_number' => '27DEFGH4567I4A8',
            'rating' => 0,
        ]);

        $this->createBankDetails($pending1, $puneCity);
        $this->createStatutoryDetails($pending1, $puneCity, true);
        $this->createDocuments($pending1, false); // Pending verification

        // 6. Rejected Trader
        $this->command->info('Creating Rejected Trader...');
        $rejected1 = Trader::create([
            'trader_id' => 'TR000006',
            'first_name' => 'Manoj',
            'last_name' => 'Gupta',
            'trader_name' => 'Manoj Gupta',
            'email' => 'rejected1@farmtradex.com',
            'mobile_no' => '9876543215',
            'mobile_no_cc' => $india->id,
            'password' => Hash::make('password'),
            'user_type' => Trader::TYPE_BUYER,
            'profile_status' => Trader::PROFILE_REJECTED,
            'status_remark' => 'Invalid GST certificate. Please resubmit with valid documents.',
            'is_approved' => false,
            'is_active' => true,
            'email_verified' => true,
            'email_verified_at' => now(),
            'address' => '888, Old Building',
            'country_id' => $india->id,
            'state_id' => $maharashtra->id,
            'city_id' => $mumbai->id,
            'pincode' => '400001',
            'organization_name' => 'Gupta Enterprises',
            'person_name' => 'Manoj Gupta',
            'gst_number' => '27INVALID123',
            'rating' => 0,
        ]);

        $this->createBankDetails($rejected1, $mumbai, false);
        $this->createStatutoryDetails($rejected1, $mumbai, true, false);

        $this->command->info('✅ Trader seeding completed successfully!');
        $this->command->info('Total Traders Created: 6');
        $this->command->info('  - GST Buyer (Approved): 1');
        $this->command->info('  - GST Seller (Approved): 1');
        $this->command->info('  - Non-GST Buyer (Approved): 1');
        $this->command->info('  - Both Buyer & Seller (Approved): 1');
        $this->command->info('  - Pending Approval: 1');
        $this->command->info('  - Rejected: 1');
    }

    /**
     * Create bank details for trader
     */
    private function createBankDetails($trader, $city, $verified = true)
    {
        BankDetail::create([
            'trader_id' => $trader->id,
            'bank_name' => 'State Bank of India',
            'account_holder_name' => $trader->trader_name,
            'account_number' => '1234567890' . $trader->id,
            'ifsc_code' => 'SBIN0001234',
            'micr_code' => '400002001',
            'branch_name' => $city->city_name . ' Main Branch',
            'branch_email' => 'branch@sbi.com',
            'address_line_1' => 'SBI Building, Main Road',
            'address_line_2' => $city->city_name,
            'city_id' => $city->id,
            'zip_code' => $trader->pincode,
            'account_type' => 1, // Savings
            'account_verified' => $verified,
            'active_flag' => true,
            'approval_status' => $verified ? 1 : 0,
            'approved_at' => $verified ? now() : null,
            'attachment' => 'traders/documents/cheque_' . $trader->trader_id . '.pdf',
        ]);
    }

    /**
     * Create statutory details for trader
     */
    private function createStatutoryDetails($trader, $city, $hasGst = true, $verified = true)
    {
        StatutoryDetail::create([
            'trader_id' => $trader->id,
            'company_name' => $trader->organization_name,
            'company_address' => $trader->address,
            'city_id' => $city->id,
            'pincode' => $trader->pincode,
            'gst_number' => $hasGst ? $trader->gst_number : null,
            'pan_number' => $this->generatePanNumber($trader->first_name, $trader->last_name),
            'tan_number' => null,
            'cin_number' => null,
            'fssai_license_number' => 'FSSAI' . str_pad($trader->id, 10, '0', STR_PAD_LEFT),
            'apmc_license_number' => $trader->isSeller() ? 'APMC' . str_pad($trader->id, 8, '0', STR_PAD_LEFT) : null,
            'firm_constitution' => 1, // Proprietorship
            'establishment_date' => now()->subYears(5),
            'annual_turnover' => rand(1000000, 50000000),
            'gst_certificate' => $hasGst ? 'traders/documents/gst_' . $trader->trader_id . '.pdf' : null,
            'pan_card' => 'traders/documents/pan_' . $trader->trader_id . '.pdf',
            'license_attachment' => 'traders/documents/license_' . $trader->trader_id . '.pdf',
            'verification_status' => $verified ? 1 : 0,
            'verified_at' => $verified ? now() : null,
        ]);
    }

    /**
     * Create documents for trader
     */
    private function createDocuments($trader, $verified = true, $hasGst = true)
    {
        $status = $verified ? TraderDocument::STATUS_VERIFIED : TraderDocument::STATUS_PENDING;

        // PAN Card
        TraderDocument::create([
            'trader_id' => $trader->id,
            'document_type' => TraderDocument::DOC_PAN_CARD,
            'document_number' => $this->generatePanNumber($trader->first_name, $trader->last_name),
            'document_name' => 'PAN Card',
            'file_path' => 'traders/documents/' . $trader->trader_id . '_pan.pdf',
            'file_name' => 'pan_card.pdf',
            'file_type' => 'pdf',
            'file_size' => 245678,
            'verification_status' => $status,
            'verified_by' => $verified ? 1 : null,
            'verified_at' => $verified ? now() : null,
            'uploaded_by' => $trader->id,
            'is_active' => true,
        ]);

        // GST Certificate (if applicable)
        if ($hasGst && $trader->gst_number) {
            TraderDocument::create([
                'trader_id' => $trader->id,
                'document_type' => TraderDocument::DOC_GST_CERTIFICATE,
                'document_number' => $trader->gst_number,
                'document_name' => 'GST Certificate',
                'file_path' => 'traders/documents/' . $trader->trader_id . '_gst.pdf',
                'file_name' => 'gst_certificate.pdf',
                'file_type' => 'pdf',
                'file_size' => 356789,
                'verification_status' => $status,
                'verified_by' => $verified ? 1 : null,
                'verified_at' => $verified ? now() : null,
                'uploaded_by' => $trader->id,
                'is_active' => true,
            ]);
        }

        // Cancelled Cheque
        TraderDocument::create([
            'trader_id' => $trader->id,
            'document_type' => TraderDocument::DOC_CANCELLED_CHEQUE,
            'document_name' => 'Cancelled Cheque',
            'file_path' => 'traders/documents/' . $trader->trader_id . '_cheque.pdf',
            'file_name' => 'cancelled_cheque.pdf',
            'file_type' => 'pdf',
            'file_size' => 189234,
            'verification_status' => $status,
            'verified_by' => $verified ? 1 : null,
            'verified_at' => $verified ? now() : null,
            'uploaded_by' => $trader->id,
            'is_active' => true,
        ]);

        // Aadhaar Card
        TraderDocument::create([
            'trader_id' => $trader->id,
            'document_type' => TraderDocument::DOC_AADHAAR_CARD,
            'document_number' => $this->generateAadhaarNumber(),
            'document_name' => 'Aadhaar Card',
            'file_path' => 'traders/documents/' . $trader->trader_id . '_aadhaar.pdf',
            'file_name' => 'aadhaar_card.pdf',
            'file_type' => 'pdf',
            'file_size' => 298765,
            'verification_status' => $status,
            'verified_by' => $verified ? 1 : null,
            'verified_at' => $verified ? now() : null,
            'uploaded_by' => $trader->id,
            'is_active' => true,
        ]);
    }

    /**
     * Generate realistic PAN number
     */
    private function generatePanNumber($firstName, $lastName)
    {
        $firstLetter = strtoupper(substr($lastName, 0, 1));
        $secondLetter = strtoupper(substr($firstName, 0, 1));
        $thirdLetter = strtoupper(substr($lastName, 1, 1));
        return $firstLetter . $secondLetter . $thirdLetter . 'PQ' . rand(1000, 9999) . chr(rand(65, 90));
    }

    /**
     * Generate realistic Aadhaar number
     */
    private function generateAadhaarNumber()
    {
        return rand(2000, 9999) . ' ' . rand(1000, 9999) . ' ' . rand(1000, 9999);
    }
}
