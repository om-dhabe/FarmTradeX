<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\BuyerAddress;
use App\Models\BuyerBankDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Show the buyer profile edit form.
     */
    public function edit()
    {
        // Check if user is authenticated as trader (since system uses traders for buyers)
        if (Auth::guard('trader')->check()) {
            $buyer = Auth::guard('trader')->user();
        } else {
            $buyer = Auth::user();
        }
        
        $addresses = $buyer->addresses()->orderBy('is_default', 'desc')->get();
        $bankDetails = $buyer->bankDetails()->orderBy('is_default', 'desc')->get();

        return view('buyer.profile.edit', compact('buyer', 'addresses', 'bankDetails'));
    }

    /**
     * Update the buyer's profile information.
     */
    public function update(Request $request)
    {
        $buyer = Auth::guard('trader')->check() ? Auth::guard('trader')->user() : Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'business_name' => 'nullable|string|max:255',
            'gst_number' => 'nullable|string|max:20',
            'email' => 'required|email|unique:users,email,' . $buyer->id,
            'phone' => 'nullable|string|max:15',
            'mobile' => 'nullable|string|max:15',
            'whatsapp' => 'nullable|string|max:15',
        ]);

        $buyer->update($validated);

        return redirect()->route('buyer.profile.edit')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Update the buyer's password.
     */
    public function updatePassword(Request $request)
    {
        $buyer = Auth::guard('trader')->check() ? Auth::guard('trader')->user() : Auth::user();

        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $buyer->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('buyer.profile.edit')
            ->with('success', 'Password updated successfully!');
    }

    /**
     * Upload profile avatar.
     */
    public function uploadAvatar(Request $request)
    {
        $buyer = Auth::guard('trader')->check() ? Auth::guard('trader')->user() : Auth::user();

        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Delete old avatar if exists
        if ($buyer->profile_image_path) {
            Storage::disk('public')->delete($buyer->profile_image_path);
        }

        $path = $request->file('avatar')->store('avatars', 'public');

        $buyer->update(['profile_image_path' => $path]);

        return redirect()->route('buyer.profile.edit')
            ->with('success', 'Profile picture updated successfully!');
    }

    /**
     * Add a new address.
     */
    public function addAddress(Request $request)
    {
        $buyer = Auth::guard('trader')->check() ? Auth::guard('trader')->user() : Auth::user();

        $validated = $request->validate([
            'type' => 'required|in:shipping,billing',
            'label' => 'nullable|string|max:255',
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

        $address = $buyer->addresses()->create($validated);

        if ($request->input('is_default')) {
            $address->setAsDefault();
        }

        return redirect()->route('buyer.profile.edit')
            ->with('success', 'Address added successfully!');
    }

    /**
     * Update an existing address.
     */
    public function updateAddress(Request $request, $id)
    {
        try {
            $buyer = Auth::guard('trader')->check() ? Auth::guard('trader')->user() : Auth::user();
            $address = $buyer->addresses()->findOrFail($id);

            $validated = $request->validate([
                'type' => 'required|in:shipping,billing',
                'label' => 'nullable|string|max:255',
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

            $address->update($validated);

            if ($request->input('is_default')) {
                $address->setAsDefault();
            }

            // Return JSON for AJAX requests
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Address updated successfully!'
                ]);
            }

            return redirect()->route('buyer.profile.edit')
                ->with('success', 'Address updated successfully!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Update address failed: ' . $e->getMessage(), [
                'address_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update address: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Failed to update address');
        }
    }

    /**
     * Set an address as default.
     */
    public function setDefaultAddress(Request $request, $id)
    {
        $buyer = Auth::guard('trader')->check() ? Auth::guard('trader')->user() : Auth::user();
        
        try {
            $address = $buyer->addresses()->findOrFail($id);
            $address->setAsDefault();
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Default address updated successfully.'
                ]);
            }
            
            return redirect()->route('buyer.profile.edit')
                ->with('success', 'Default address updated successfully!');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update default address.'
                ], 500);
            }
            
            return redirect()->route('buyer.profile.edit')
                ->with('error', 'Failed to update default address.');
        }
    }

    /**
     * Delete an address.
     */
    public function deleteAddress(Request $request, $id)
    {
        try {
            $buyer = Auth::guard('trader')->check() ? Auth::guard('trader')->user() : Auth::user();
            
            if (!$buyer) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'User not authenticated'
                    ], 401);
                }
                return redirect()->route('login')->with('error', 'Please login to continue');
            }
            
            $address = $buyer->addresses()->findOrFail($id);
            $address->delete();

            // Return JSON for AJAX requests
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Address deleted successfully!'
                ]);
            }

            return redirect()->route('buyer.profile.edit')
                ->with('success', 'Address deleted successfully!');
                
        } catch (\Exception $e) {
            \Log::error('Error deleting address: ' . $e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete address: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Failed to delete address');
        }
    }

    /**
     * Add bank details.
     */
    public function addBankDetail(Request $request)
    {
        $buyer = Auth::guard('trader')->check() ? Auth::guard('trader')->user() : Auth::user();

        $validated = $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_holder_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'ifsc_code' => 'required|string|max:20',
            'branch_name' => 'nullable|string|max:255',
            'account_type' => 'nullable|string|max:255',
            'is_default' => 'boolean',
        ]);

        $bankDetail = $buyer->bankDetails()->create($validated);

        if ($request->input('is_default')) {
            $bankDetail->setAsDefault();
        }

        return redirect()->route('buyer.profile.edit')
            ->with('success', 'Bank details added successfully!');
    }

    /**
     * Update bank details.
     */
    public function updateBankDetail(Request $request, $id)
    {
        $buyer = Auth::guard('trader')->check() ? Auth::guard('trader')->user() : Auth::user();
        $bankDetail = $buyer->bankDetails()->findOrFail($id);

        $validated = $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_holder_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'ifsc_code' => 'required|string|max:20',
            'branch_name' => 'nullable|string|max:255',
            'account_type' => 'nullable|string|max:255',
            'is_default' => 'boolean',
        ]);

        $bankDetail->update($validated);

        if ($request->input('is_default')) {
            $bankDetail->setAsDefault();
        }

        return redirect()->route('buyer.profile.edit')
            ->with('success', 'Bank details updated successfully!');
    }

    /**
     * Delete bank details.
     */
    public function deleteBankDetail($id)
    {
        $buyer = Auth::user();
        $bankDetail = $buyer->bankDetails()->findOrFail($id);

        $bankDetail->delete();

        return redirect()->route('buyer.profile.edit')
            ->with('success', 'Bank details deleted successfully!');
    }
}
