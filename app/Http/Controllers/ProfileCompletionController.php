<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trader;
use App\Models\BankDetail;
use App\Models\StatutoryDetail;
use App\Models\TraderDocument;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileCompletionController extends Controller
{

    /**
     * Show the profile completion form
     */
    public function show()
    {
        $trader = Auth::guard('trader')->user();
        
        // Refresh the trader model from database to get latest status
        $trader->refresh();
        
        // If already approved, redirect to dashboard
        if ($trader->canAccessDashboard()) {
            return redirect()->route('trader.dashboard');
        }

        // Load existing data from registration
        $existingData = $this->getExistingRegistrationData($trader);

        return view('trader.profile-completion.form', compact('trader', 'existingData'));
    }

    /**
     * Store the completed profile data
     */
    public function store(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'business_name' => 'required|string|max:255',
            'business_constitution' => 'required|integer|between:1,8',
            'nature_of_business' => 'required|integer|between:1,12',
            'pan_number' => 'required|string|size:10|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
            'gst_number' => 'nullable|string|max:15',
            'account_number' => 'required|string|max:50',
            'bank_name' => 'required|string|max:255',
            'ifsc_code' => 'required|string|max:20',
            'branch_name' => 'required|string|max:255',
        ]);

        // Prepare profile completion data
        $profileData = [
            'personal_info' => [
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'address' => $request->address,
            ],
            'business_info' => [
                'business_name' => $request->business_name,
                'business_constitution' => $request->business_constitution,
                'nature_of_business' => $request->nature_of_business,
                'registration_number' => $request->registration_number,
                'pan_number' => $request->pan_number,
                'gst_number' => $request->gst_number,
            ],
            'bank_details' => [
                'account_number' => $request->account_number,
                'bank_name' => $request->bank_name,
                'ifsc_code' => $request->ifsc_code,
                'branch_name' => $request->branch_name,
            ],
        ];

        // Update trader with profile completion data
        $trader->update([
            'profile_completion_data' => $profileData,
            'profile_completion_status' => Trader::COMPLETION_PENDING_APPROVAL,
            'profile_completed_at' => now(),
        ]);

        // Create separate bank details and statutory details records for admin review
        $this->createBankDetailsFromProfile($trader, $profileData);
        $this->createStatutoryDetailsFromProfile($trader, $profileData);

        return redirect()->route('trader.profile-completion.status')
            ->with('success', 'Profile submitted successfully! Please wait for admin approval.');
    }

    /**
     * Show profile approval status
     */
    public function status()
    {
        $trader = Auth::guard('trader')->user();
        
        // Refresh the trader model from database to get latest status
        $trader->refresh();
        

        
        // If already approved, redirect to dashboard
        if ($trader->canAccessDashboard()) {
            return redirect()->route('trader.dashboard')
                ->with('success', 'Welcome! Your profile has been approved.');
        }

        return view('trader.profile-completion.status', compact('trader'));
    }

    /**
     * Show edit form for rejected profiles
     */
    public function edit()
    {
        $trader = Auth::guard('trader')->user();
        
        // Only allow editing if profile is rejected or incomplete
        if (!$trader->needsProfileCompletion()) {
            return redirect()->route('trader.profile-completion.status');
        }

        // Load existing data from registration
        $existingData = $this->getExistingRegistrationData($trader);

        return view('trader.profile-completion.edit', compact('trader', 'existingData'));
    }

    /**
     * Update rejected profile
     */
    public function update(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        // Only allow updating if profile is rejected or incomplete
        if (!$trader->needsProfileCompletion()) {
            return redirect()->route('trader.profile-completion.status');
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'business_name' => 'required|string|max:255',
            'business_constitution' => 'required|integer|between:1,8',
            'nature_of_business' => 'required|integer|between:1,12',
            'pan_number' => 'required|string|size:10|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
            'gst_number' => 'nullable|string|max:15',
            'account_number' => 'required|string|max:50',
            'bank_name' => 'required|string|max:255',
            'ifsc_code' => 'required|string|max:20',
            'branch_name' => 'required|string|max:255',
        ]);

        // Prepare updated profile completion data
        $profileData = [
            'personal_info' => [
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'address' => $request->address,
            ],
            'business_info' => [
                'business_name' => $request->business_name,
                'business_constitution' => $request->business_constitution,
                'nature_of_business' => $request->nature_of_business,
                'registration_number' => $request->registration_number,
                'pan_number' => $request->pan_number,
                'gst_number' => $request->gst_number,
            ],
            'bank_details' => [
                'account_number' => $request->account_number,
                'bank_name' => $request->bank_name,
                'ifsc_code' => $request->ifsc_code,
                'branch_name' => $request->branch_name,
            ],
        ];

        // Update trader with new profile completion data
        $trader->update([
            'profile_completion_data' => $profileData,
            'profile_completion_status' => Trader::COMPLETION_PENDING_APPROVAL,
            'profile_completed_at' => now(),
            'admin_comments' => null, // Clear previous rejection comments
        ]);

        // Update separate bank details and statutory details records for admin review
        $this->createBankDetailsFromProfile($trader, $profileData);
        $this->createStatutoryDetailsFromProfile($trader, $profileData);

        return redirect()->route('trader.profile-completion.status')
            ->with('success', 'Profile updated and resubmitted successfully! Please wait for admin approval.');
    }

    /**
     * Create or update bank details from profile completion data
     */
    private function createBankDetailsFromProfile($trader, $profileData)
    {
        $bankData = $profileData['bank_details'];
        
        // Create or update bank details record
        $trader->bankDetails()->updateOrCreate(
            ['trader_id' => $trader->id],
            [
                'bank_name' => $bankData['bank_name'],
                'account_holder_name' => $profileData['personal_info']['full_name'],
                'account_number' => $bankData['account_number'],
                'ifsc_code' => $bankData['ifsc_code'],
                'branch_name' => $bankData['branch_name'],
                'city_id' => $trader->city_id ?? 1, // Use trader's city or default
                'account_type' => 1, // Default to savings
                'account_verified' => false, // Will be verified by admin
            ]
        );
    }

    /**
     * Create or update statutory details from profile completion data
     */
    private function createStatutoryDetailsFromProfile($trader, $profileData)
    {
        // Extract PAN and GST from business info or trader data
        $panNumber = $profileData['business_info']['pan_number'] ?? $trader->pan_number ?? null;
        $gstNumber = $profileData['business_info']['gst_number'] ?? $trader->gst_number ?? null;
        
        // Create or update statutory details record
        $trader->statutoryDetails()->updateOrCreate(
            ['trader_id' => $trader->id],
            [
                'pan_number' => $panNumber,
                'gst_number' => $gstNumber,
                'company_name' => $profileData['business_info']['business_name'],
                'verification_status' => 0, // Pending verification
            ]
        );
    }

    /**
     * Get existing registration data to pre-populate the form
     */
    private function getExistingRegistrationData($trader)
    {
        // Get PAN number from documents if available
        $panDocument = $trader->documents()
            ->where('document_type', \App\Models\TraderDocument::DOC_PAN_CARD)
            ->first();

        return [
            'personal_info' => [
                'full_name' => $trader->trader_name,
                'phone' => $trader->mobile_no,
                'address' => $trader->address,
            ],
            'business_info' => [
                'business_name' => $trader->organization_name,
                'business_constitution' => $trader->business_constitution,
                'nature_of_business' => $trader->nature_of_business,
                'pan_number' => $panDocument->document_number ?? null,
                'gst_number' => $trader->gst_number,
            ],
        ];
    }
}
