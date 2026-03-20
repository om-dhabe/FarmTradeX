<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\TraderBankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BankAccountController extends Controller
{
    /**
     * Display a listing of bank accounts
     */
    public function index()
    {
        $bankAccounts = Auth::guard('trader')->user()
            ->bankAccounts()
            ->latest()
            ->get();

        return view('trader.bank-accounts.index', compact('bankAccounts'));
    }

    /**
     * Show the form for creating a new bank account
     */
    public function create()
    {
        return view('trader.bank-accounts.create');
    }

    /**
     * Store a newly created bank account
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_holder_name' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'branch_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'ifsc_code' => 'required|string|size:11',
            'account_type' => 'required|in:savings,current',
            'cancelled_cheque' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'is_default' => 'boolean',
        ]);

        $trader = Auth::guard('trader')->user();

        // Handle file upload
        if ($request->hasFile('cancelled_cheque')) {
            $path = $request->file('cancelled_cheque')->store('bank-documents', 'public');
            $validated['cancelled_cheque_path'] = $path;
        }

        // If this is set as default, unset other defaults
        if ($request->boolean('is_default')) {
            $trader->bankAccounts()->update(['is_default' => false]);
        }

        $validated['trader_id'] = $trader->id;
        $validated['is_default'] = $request->boolean('is_default');

        $bankAccount = TraderBankAccount::create($validated);

        return redirect()->route('trader.bank-accounts.index')
            ->with('success', 'Bank account added successfully. Pending admin approval.');
    }

    /**
     * Show the form for editing the specified bank account
     */
    public function edit(TraderBankAccount $bankAccount)
    {
        // Check ownership
        if ($bankAccount->trader_id !== Auth::guard('trader')->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Can't edit approved accounts
        if ($bankAccount->isApproved()) {
            return redirect()->route('trader.bank-accounts.index')
                ->with('error', 'Cannot edit approved bank account.');
        }

        return view('trader.bank-accounts.edit', compact('bankAccount'));
    }

    /**
     * Update the specified bank account
     */
    public function update(Request $request, TraderBankAccount $bankAccount)
    {
        // Check ownership
        if ($bankAccount->trader_id !== Auth::guard('trader')->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Can't edit approved accounts
        if ($bankAccount->isApproved()) {
            return redirect()->route('trader.bank-accounts.index')
                ->with('error', 'Cannot edit approved bank account.');
        }

        $validated = $request->validate([
            'account_holder_name' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'branch_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'ifsc_code' => 'required|string|size:11',
            'account_type' => 'required|in:savings,current',
            'cancelled_cheque' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'is_default' => 'boolean',
        ]);

        // Handle file upload
        if ($request->hasFile('cancelled_cheque')) {
            // Delete old file
            if ($bankAccount->cancelled_cheque_path) {
                Storage::disk('public')->delete($bankAccount->cancelled_cheque_path);
            }
            $path = $request->file('cancelled_cheque')->store('bank-documents', 'public');
            $validated['cancelled_cheque_path'] = $path;
        }

        // If this is set as default, unset other defaults
        if ($request->boolean('is_default')) {
            $bankAccount->trader->bankAccounts()
                ->where('id', '!=', $bankAccount->id)
                ->update(['is_default' => false]);
        }

        $validated['is_default'] = $request->boolean('is_default');
        $validated['status'] = 'pending'; // Reset to pending after edit

        $bankAccount->update($validated);

        return redirect()->route('trader.bank-accounts.index')
            ->with('success', 'Bank account updated successfully. Pending admin approval.');
    }

    /**
     * Remove the specified bank account
     */
    public function destroy(TraderBankAccount $bankAccount)
    {
        // Check ownership
        if ($bankAccount->trader_id !== Auth::guard('trader')->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete file
        if ($bankAccount->cancelled_cheque_path) {
            Storage::disk('public')->delete($bankAccount->cancelled_cheque_path);
        }

        $bankAccount->delete();

        return redirect()->route('trader.bank-accounts.index')
            ->with('success', 'Bank account deleted successfully.');
    }

    /**
     * Set a bank account as default
     */
    public function setDefault(TraderBankAccount $bankAccount)
    {
        // Check ownership
        if ($bankAccount->trader_id !== Auth::guard('trader')->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Must be approved
        if (!$bankAccount->isApproved()) {
            return redirect()->route('trader.bank-accounts.index')
                ->with('error', 'Only approved accounts can be set as default.');
        }

        // Unset other defaults
        $bankAccount->trader->bankAccounts()->update(['is_default' => false]);

        // Set this as default
        $bankAccount->update(['is_default' => true]);

        return redirect()->route('trader.bank-accounts.index')
            ->with('success', 'Default bank account updated successfully.');
    }
}
