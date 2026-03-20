<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trader;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TraderController extends Controller
{
    /**
     * Display a listing of traders
     */
    public function index(Request $request)
    {
        $query = Trader::with(['country', 'state', 'city', 'approvedBy']);

        // Apply filters
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'pending':
                    $query->pending();
                    break;
                case 'approved':
                    $query->approved();
                    break;
                case 'suspended':
                    $query->where('is_active', false);
                    break;
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('trader_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('mobile', 'LIKE', "%{$search}%")
                    ->orWhere('trader_id', 'LIKE', "%{$search}%")
                    ->orWhere('organization_name', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->filled('state_id')) {
            $query->where('state_id', $request->state_id);
        }

        $traders = $query->latest()->paginate(15)->withQueryString();

        // Get filter options
        $countries = Country::active()->get();
        $states = $request->filled('country_id')
            ? State::active()->where('country_id', $request->country_id)->get()
            : collect();

        return response()->view('admin.traders.index', compact('traders', 'countries', 'states'))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Show the form for creating a new trader
     */
    public function create()
    {
        $countries = Country::active()->get();
        return view('admin.traders.create', compact('countries'));
    }

    /**
     * Store a newly created trader
     */
    public function store(Request $request)
    {
        $request->validate([
            'trader_name' => 'required|string|max:255',
            'email' => 'required|email|unique:traders',
            'mobile' => 'required|string|max:15|unique:traders,mobile_no',
            'password' => 'required|string|min:8|confirmed',
            'address' => 'required|string',
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'required|exists:states,id',
            'city_id' => 'required|exists:cities,id',
            'pincode' => 'required|string|max:10',
            'organization_name' => 'nullable|string|max:255',
            'person_name' => 'nullable|string|max:255',
            'gst_number' => 'nullable|string|max:15|unique:traders',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_approved' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $data = $request->except(['password', 'password_confirmation', 'profile_image']);
        $data['password'] = Hash::make($request->password);
        $data['is_approved'] = $request->boolean('is_approved', false);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($data['is_approved']) {
            $data['approved_by'] = Auth::guard('admin')->id();
            $data['approved_at'] = now();
            $data['profile_status'] = Trader::PROFILE_APPROVED;
        }

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $imageName = 'trader-' . time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('traders', $imageName, 'public');
            $data['profile_image'] = $imagePath;
        }

        $trader = Trader::create($data);

        return redirect()->route('admin.traders.index')
            ->with('success', 'Trader created successfully.');
    }

    /**
     * Display the specified trader
     */
    public function show(Trader $trader)
    {
        $trader->load([
            'country',
            'state',
            'city',
            'approvedBy',
            'bankDetails',
            'statutoryDetails'
        ]);

        return view('admin.traders.show', compact('trader'));
    }

    /**
     * Show the form for editing the specified trader
     */
    public function edit(Trader $trader)
    {
        $countries = Country::active()->get();
        $states = State::active()->where('country_id', $trader->country_id)->get();
        $cities = City::active()->where('state_id', $trader->state_id)->get();

        return view('admin.traders.edit', compact('trader', 'countries', 'states', 'cities'));
    }

    /**
     * Update the specified trader
     */
    public function update(Request $request, Trader $trader)
    {
        $request->validate([
            'trader_name' => 'required|string|max:255',
            'email' => 'required|email|unique:traders,email,' . $trader->id,
            'mobile' => 'required|string|max:15|unique:traders,mobile_no,' . $trader->id,
            'password' => 'nullable|string|min:8|confirmed',
            'address' => 'required|string',
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'required|exists:states,id',
            'city_id' => 'required|exists:cities,id',
            'pincode' => 'required|string|max:10',
            'organization_name' => 'nullable|string|max:255',
            'person_name' => 'nullable|string|max:255',
            'gst_number' => 'nullable|string|max:15|unique:traders,gst_number,' . $trader->id,
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_approved' => 'boolean',
            'is_active' => 'boolean',
            'rating' => 'nullable|numeric|min:0|max:5',
        ]);

        $data = $request->except(['password', 'password_confirmation', 'profile_image']);

        // Update password if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $data['is_approved'] = $request->boolean('is_approved');
        $data['is_active'] = $request->boolean('is_active');

        // Handle approval status change
        if (!$trader->is_approved && $data['is_approved']) {
            $data['approved_by'] = Auth::guard('admin')->id();
            $data['approved_at'] = now();
            $data['profile_status'] = Trader::PROFILE_APPROVED;
        } elseif ($trader->is_approved && !$data['is_approved']) {
            $data['approved_by'] = null;
            $data['approved_at'] = null;
            $data['profile_status'] = Trader::PROFILE_REJECTED;
        }

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image
            if ($trader->profile_image && Storage::disk('public')->exists($trader->profile_image)) {
                Storage::disk('public')->delete($trader->profile_image);
            }

            $image = $request->file('profile_image');
            $imageName = 'trader-' . $trader->id . '-' . time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('traders', $imageName, 'public');
            $data['profile_image'] = $imagePath;
        }

        $trader->update($data);

        return redirect()->route('admin.traders.index')
            ->with('success', 'Trader updated successfully.');
    }

    /**
     * Remove the specified trader
     */
    public function destroy(Trader $trader)
    {
        // Delete profile image if exists
        if ($trader->profile_image && Storage::disk('public')->exists($trader->profile_image)) {
            Storage::disk('public')->delete($trader->profile_image);
        }

        $trader->delete();

        return redirect()->route('admin.traders.index')
            ->with('success', 'Trader deleted successfully.');
    }

    /**
     * Approve trader
     */
    public function approve(Trader $trader)
    {
        $trader->approve(Auth::guard('admin')->id());

        return redirect()->back()
            ->with('success', 'Trader approved successfully.');
    }

    /**
     * Suspend trader
     */
    public function suspend(Trader $trader)
    {
        $trader->suspend();

        return redirect()->back()
            ->with('success', 'Trader suspended successfully.');
    }

    /**
     * Activate trader
     */
    public function activate(Trader $trader)
    {
        $trader->activate();

        return redirect()->back()
            ->with('success', 'Trader activated successfully.');
    }

    /**
     * Get states by country (AJAX)
     */
    public function getStatesByCountry(Country $country)
    {
        $states = $country->activeStates()
            ->select('id', 'state_name')
            ->get();

        return response()->json($states);
    }

    /**
     * Get cities by state (AJAX)
     */
    public function getCitiesByState(State $state)
    {
        $cities = $state->activeCities()
            ->select('id', 'city_name')
            ->get();

        return response()->json($cities);
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,suspend,activate,delete',
            'traders' => 'required|array',
            'traders.*' => 'exists:traders,id',
        ]);

        $traders = Trader::whereIn('id', $request->traders);
        $count = $traders->count();
        $adminId = Auth::guard('admin')->id();

        switch ($request->action) {
            case 'approve':
                $traders->update([
                    'is_approved' => true,
                    'approved_by' => $adminId,
                    'approved_at' => now(),
                    'profile_status' => Trader::PROFILE_APPROVED,
                ]);
                $message = "{$count} traders approved successfully.";
                break;

            case 'suspend':
                $traders->update(['is_active' => false]);
                $message = "{$count} traders suspended successfully.";
                break;

            case 'activate':
                $traders->update(['is_active' => true]);
                $message = "{$count} traders activated successfully.";
                break;

            case 'delete':
                // Delete profile images
                $traderList = $traders->get();
                foreach ($traderList as $trader) {
                    if ($trader->profile_image && Storage::disk('public')->exists($trader->profile_image)) {
                        Storage::disk('public')->delete($trader->profile_image);
                    }
                }

                $traders->delete();
                $message = "{$count} traders deleted successfully.";
                break;
        }

        return redirect()->route('admin.traders.index')
            ->with('success', $message);
    }
}
