<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\Trader;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class TraderProfileController extends Controller
{
    /**
     * Show trader profile edit form
     */
    public function edit()
    {
        $trader = Auth::guard('trader')->user();
        $trader->load(['country', 'state', 'bankDetails', 'statutoryDetails', 'documents']);

        $countries = Country::active()->orderBy('country_name')->get();
        $states = State::where('country_id', $trader->country_id)->active()->orderBy('state_name')->get();

        return view('trader.profile.edit', compact('trader', 'countries', 'states'));
    }

    /**
     * Update trader profile
     */
    public function update(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:traders,email,' . $trader->id,
            'mobile_no' => 'required|digits_between:10,15',
            'whatsapp_no' => 'nullable|digits_between:10,15',
            'address' => 'required|string|max:500',
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'required|exists:states,id',
            'city' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'organization_name' => 'nullable|string|max:200',
            'gst_number' => 'nullable|string|max:15|regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            // Check if critical fields changed (requires re-approval)
            $criticalFields = ['email', 'mobile_no', 'gst_number', 'organization_name'];
            $requiresReapproval = false;

            foreach ($criticalFields as $field) {
                if ($trader->$field != $request->$field) {
                    $requiresReapproval = true;
                    break;
                }
            }

            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                // Delete old image
                if ($trader->profile_image && Storage::disk('public')->exists($trader->profile_image)) {
                    Storage::disk('public')->delete($trader->profile_image);
                }

                $path = $request->file('profile_image')->store('traders/profile', 'public');
                $trader->profile_image = $path;
            }

            // Update trader data
            $trader->fill($request->except(['profile_image', 'password']));

            // Generate trader name
            $trader->trader_name = trim($request->first_name . ' ' . ($request->middle_name ?? '') . ' ' . $request->last_name);

            // If critical fields changed, reset approval status
            if ($requiresReapproval && $trader->is_approved) {
                $trader->profile_status = Trader::PROFILE_UNDER_REVIEW;
                $trader->is_approved = false;
                $trader->status_remark = 'Profile updated - pending re-approval';
                $message = 'Profile updated successfully. Your account is now pending re-approval due to changes in critical information.';
            } else {
                $message = 'Profile updated successfully!';
            }

            $trader->save();

            DB::commit();

            return redirect()->route('trader.profile.edit')->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Trader profile update failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to update profile. Please try again.');
        }
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password:trader',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        try {
            $trader = Auth::guard('trader')->user();
            $trader->password = Hash::make($request->password);
            $trader->save();

            return redirect()->route('trader.profile.edit')->with('success', 'Password updated successfully!');
        } catch (\Exception $e) {
            Log::error('Password update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update password. Please try again.');
        }
    }

    /**
     * Show profile view (read-only)
     */
    public function show()
    {
        $trader = Auth::guard('trader')->user();
        $trader->load(['country', 'state', 'city', 'bankDetails', 'statutoryDetails', 'documents']);

        return view('trader.profile.show', compact('trader'));
    }
    
    /**
     * Save address for checkout (creates/updates buyer address)
     */
    public function saveAddressForCheckout(Request $request)
    {
        $trader = Auth::guard('trader')->user();
        
        $validated = $request->validate([
            'type' => 'required|in:shipping,billing',
            'label' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'address_line_1' => 'required|string',
            'address_line_2' => 'nullable|string',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'country' => 'required|string|max:100',
            'landmark' => 'nullable|string',
            'is_default' => 'boolean',
        ]);
        
        try {
            DB::beginTransaction();
            
            // Check if address already exists for this type
            $existingAddress = \App\Models\BuyerAddress::where('user_id', $trader->id)
                ->where('type', $validated['type'])
                ->where('is_default', true)
                ->first();
            
            if ($existingAddress) {
                // Update existing address
                $existingAddress->update($validated);
                $message = ucfirst($validated['type']) . ' address updated successfully for checkout!';
            } else {
                // Create new address
                $address = $trader->addresses()->create($validated);
                
                if ($request->input('is_default')) {
                    $address->setAsDefault();
                }
                
                $message = ucfirst($validated['type']) . ' address saved successfully for checkout!';
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Save address for checkout failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to save address. Please try again.'
            ], 500);
        }
    }
}
