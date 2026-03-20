<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Trader;
use App\Models\TraderDocument;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Map user_type strings from UI to Trader constants
        $userTypeMap = [
            'buyer' => Trader::TYPE_BUYER,
            'supplier' => Trader::TYPE_SELLER,
            'trader' => Trader::TYPE_BOTH, // full trading access implies both
        ];

        $validated = $request->validate([
            // Step 1
            'user_type' => ['required', 'in:buyer,supplier,trader'],
            // Step 2
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:traders,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // Step 3
            'mobile_no_cc' => ['nullable', 'string', 'max:5'],
            'mobile_no' => ['required', 'string', 'max:15'],
            'whatsapp_no_cc' => ['nullable', 'string', 'max:5'],
            'whatsapp_no' => ['nullable', 'string', 'max:15'],
            'address_line_1' => ['required', 'string', 'max:1000'],
            'address_line_2' => ['nullable', 'string', 'max:1000'],
            'zip_code' => ['required', 'string', 'max:10'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            // Step 4
            'firm_name' => ['nullable', 'string', 'max:255'],
            'business_constitution' => ['nullable', 'integer', 'between:1,8'],
            'nature_of_business' => ['nullable', 'integer', 'between:1,12'],
            'pan_no' => ['nullable', 'string', 'max:10'],
            'gst_no' => ['nullable', 'string', 'max:15'],
            // Step 5 uploads
            'profile_image' => ['nullable', 'image', 'max:2048'],
            'pan_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'gst_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            // Terms
            'terms_accepted' => ['accepted'],
        ]);

        $userType = $userTypeMap[$validated['user_type']];

        // Look up location IDs from database
        $country = Country::where('country_name', $validated['country'])->first();
        $state = State::where('state_name', $validated['state'])
            ->when($country, fn($q) => $q->where('country_id', $country->id ?? null))
            ->first();
        $city = City::where('city_name', $validated['city'])
            ->when($state, fn($q) => $q->where('state_id', $state->id ?? null))
            ->first();

        // Prepare core trader data
        $traderData = [
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'] ?? null,
            'last_name' => $validated['last_name'],
            'trader_name' => trim(($validated['first_name'] . ' ' . ($validated['middle_name'] ?? '') . ' ' . $validated['last_name'])),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'mobile_no_cc' => null, // stored as FK in our schema; mapping from code list can be added later
            'mobile_no' => $validated['mobile_no'],
            'whatsapp_no_cc' => null,
            'whatsapp_no' => $validated['whatsapp_no'] ?? null,
            'address' => trim(($validated['address_line_1'] . ' ' . ($validated['address_line_2'] ?? ''))),
            'country_id' => $country->id ?? null,
            'state_id' => $state->id ?? null,
            'city_id' => $city->id ?? null,
            'pincode' => $validated['zip_code'],
            'organization_name' => $validated['firm_name'] ?? null,
            'person_name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'gst_number' => $validated['gst_no'] ?? null,
            'business_constitution' => $validated['business_constitution'] ?? null,
            'nature_of_business' => $validated['nature_of_business'] ?? null,
            'user_type' => $userType,
            'profile_status' => Trader::PROFILE_UNDER_REVIEW, // Ready for admin approval
            'profile_completion_status' => Trader::COMPLETION_INCOMPLETE, // New users need to complete profile
            'is_active' => true,
        ];

        // Create trader
        $trader = Trader::create($traderData);

        // Dispatch admin alert for new trader registration
        event(new \App\Events\AdminNewTraderRegistration($trader));

        // Handle uploads -> save basic paths in TraderDocument for verification workflow
        if ($request->hasFile('pan_attachment')) {
            $file = $request->file('pan_attachment');
            $path = $file->store('traders/documents', 'public');
            TraderDocument::create([
                'trader_id' => $trader->id,
                'document_type' => TraderDocument::DOC_PAN_CARD,
                'document_number' => $validated['pan_no'] ?? null,
                'document_name' => 'PAN Card',
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize(),
                'verification_status' => TraderDocument::STATUS_PENDING,
                'uploaded_by' => $trader->id,
                'is_active' => true,
            ]);
        }

        if ($request->hasFile('gst_attachment')) {
            $file = $request->file('gst_attachment');
            $path = $file->store('traders/documents', 'public');
            TraderDocument::create([
                'trader_id' => $trader->id,
                'document_type' => TraderDocument::DOC_GST_CERTIFICATE,
                'document_number' => $validated['gst_no'] ?? null,
                'document_name' => 'GST Certificate',
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize(),
                'verification_status' => TraderDocument::STATUS_PENDING,
                'uploaded_by' => $trader->id,
                'is_active' => true,
            ]);
        }

        // Optional: profile image stored on trader directly (path only)
        if ($request->hasFile('profile_image')) {
            $img = $request->file('profile_image');
            $imgPath = $img->store('traders/profile', 'public');
            $trader->profile_image = $imgPath;
            $trader->save();
        }

        event(new Registered($trader));

        // Login using the trader guard
        Auth::guard('trader')->login($trader);

        // Redirect to trader dashboard (unified for all trader types)
        return redirect(route('dashboard', absolute: false));
    }
}
