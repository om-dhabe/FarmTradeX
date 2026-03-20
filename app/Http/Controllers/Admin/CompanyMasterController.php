<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CompanyMasterController extends Controller
{
    /**
     * Display company settings
     */
    public function index()
    {
        $company = CompanyMaster::getInstance();

        return view('admin.settings.company.index', compact('company'));
    }

    /**
     * Show edit form for company settings
     */
    public function edit()
    {
        $company = CompanyMaster::getInstance();

        return view('admin.settings.company.edit', compact('company'));
    }

    /**
     * Update company settings
     */
    public function update(Request $request)
    {
        $request->validate([
            // Basic Info
            'company_name' => 'required|string|max:200',
            'company_legal_name' => 'required|string|max:200',
            'company_type' => 'required|in:pvt_ltd,llp,partnership,proprietorship,other',
            'established_year' => 'nullable|digits:4|integer|min:1900|max:' . date('Y'),

            // Address
            'registered_address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'corporate_office_address' => 'nullable|string',

            // Contact
            'phone' => 'nullable|string|max:20',
            'mobile' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|url|max:200',
            'support_email' => 'nullable|email|max:100',
            'toll_free' => 'nullable|string|max:20',

            // Registration
            'pan_number' => 'nullable|string|max:20',
            'gst_number' => 'nullable|string|max:20',
            'cin_number' => 'nullable|string|max:30',
            'tan_number' => 'nullable|string|max:20',
            'msme_number' => 'nullable|string|max:50',
            'fssai_license' => 'nullable|string|max:50',
            'import_export_code' => 'nullable|string|max:30',

            // Bank Details
            'bank_name' => 'nullable|string|max:100',
            'account_number' => 'nullable|string|max:50',
            'account_holder_name' => 'nullable|string|max:200',
            'ifsc_code' => 'nullable|string|max:20',
            'branch_name' => 'nullable|string|max:100',
            'branch_address' => 'nullable|string',
            'upi_id' => 'nullable|string|max:100',

            // Branding
            'footer_text' => 'nullable|string',
            'company_tagline' => 'nullable|string|max:200',
            'brand_colors' => 'nullable|json',

            // Settings
            'currency' => 'nullable|string|max:10',
            'timezone' => 'nullable|string|max:50',
            'date_format' => 'nullable|string|max:20',
            'time_format' => 'nullable|string|max:20',
            'financial_year_start' => 'nullable|integer|between:1,12',

            // Files
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png|max:512',
            'header_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'watermark' => 'nullable|image|mimes:png|max:1024',
            'payment_qr_code' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        DB::beginTransaction();

        try {
            $company = CompanyMaster::getInstance();

            $data = $request->except(['logo', 'favicon', 'header_image', 'watermark', 'payment_qr_code']);

            // Handle file uploads
            if ($request->hasFile('logo')) {
                // Delete old logo
                if ($company->logo) {
                    Storage::disk('public')->delete($company->logo);
                }
                $data['logo'] = $request->file('logo')->store('company/branding', 'public');
            }

            if ($request->hasFile('favicon')) {
                if ($company->favicon) {
                    Storage::disk('public')->delete($company->favicon);
                }
                $data['favicon'] = $request->file('favicon')->store('company/branding', 'public');
            }

            if ($request->hasFile('header_image')) {
                if ($company->header_image) {
                    Storage::disk('public')->delete($company->header_image);
                }
                $data['header_image'] = $request->file('header_image')->store('company/branding', 'public');
            }

            if ($request->hasFile('watermark')) {
                if ($company->watermark) {
                    Storage::disk('public')->delete($company->watermark);
                }
                $data['watermark'] = $request->file('watermark')->store('company/branding', 'public');
            }

            if ($request->hasFile('payment_qr_code')) {
                if ($company->payment_qr_code) {
                    Storage::disk('public')->delete($company->payment_qr_code);
                }
                $data['payment_qr_code'] = $request->file('payment_qr_code')->store('company/bank', 'public');
            }

            // Parse brand colors if provided as JSON string
            if ($request->has('brand_colors') && is_string($request->brand_colors)) {
                $data['brand_colors'] = json_decode($request->brand_colors, true);
            }

            $company->update($data);

            DB::commit();

            return redirect()->route('admin.settings.company.index')
                ->with('success', 'Company settings updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Company settings update failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update company settings. Please try again.');
        }
    }

    /**
     * Upload logo via AJAX
     */
    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        try {
            $company = CompanyMaster::getInstance();

            // Delete old logo
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }

            $path = $request->file('logo')->store('company/branding', 'public');
            $company->update(['logo' => $path]);

            return response()->json([
                'success' => true,
                'message' => 'Logo uploaded successfully.',
                'url' => $company->logo_url,
            ]);

        } catch (\Exception $e) {
            Log::error('Logo upload failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload logo.',
            ], 500);
        }
    }

    /**
     * Upload QR code via AJAX
     */
    public function uploadQrCode(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $company = CompanyMaster::getInstance();

            // Delete old QR code
            if ($company->payment_qr_code) {
                Storage::disk('public')->delete($company->payment_qr_code);
            }

            $path = $request->file('qr_code')->store('company/bank', 'public');
            $company->update(['payment_qr_code' => $path]);

            return response()->json([
                'success' => true,
                'message' => 'QR code uploaded successfully.',
                'url' => $company->qr_code_url,
            ]);

        } catch (\Exception $e) {
            Log::error('QR code upload failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload QR code.',
            ], 500);
        }
    }
}
