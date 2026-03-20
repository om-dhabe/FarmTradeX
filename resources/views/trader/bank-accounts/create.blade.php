@extends('trader.layouts.app')

@section('title', isset($bankAccount) ? 'Edit Bank Account' : 'Add Bank Account')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">{{ isset($bankAccount) ? 'Edit Bank Account' : 'Add New Bank Account' }}</h4>
                    </div>
                    <div class="card-body">
                        <form
                            action="{{ isset($bankAccount) ? route('trader.bank-accounts.update', $bankAccount) : route('trader.bank-accounts.store') }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            @if (isset($bankAccount))
                                @method('PUT')
                            @endif

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="account_holder_name" class="form-label">Account Holder Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('account_holder_name') is-invalid @enderror"
                                        id="account_holder_name" name="account_holder_name"
                                        value="{{ old('account_holder_name', $bankAccount->account_holder_name ?? '') }}"
                                        required>
                                    @error('account_holder_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="bank_name" class="form-label">Bank Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('bank_name') is-invalid @enderror"
                                        id="bank_name" name="bank_name"
                                        value="{{ old('bank_name', $bankAccount->bank_name ?? '') }}" required>
                                    @error('bank_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="branch_name" class="form-label">Branch Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('branch_name') is-invalid @enderror"
                                        id="branch_name" name="branch_name"
                                        value="{{ old('branch_name', $bankAccount->branch_name ?? '') }}" required>
                                    @error('branch_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="account_number" class="form-label">Account Number <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('account_number') is-invalid @enderror"
                                        id="account_number" name="account_number"
                                        value="{{ old('account_number', $bankAccount->account_number ?? '') }}" required>
                                    @error('account_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="ifsc_code" class="form-label">IFSC Code <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('ifsc_code') is-invalid @enderror"
                                        id="ifsc_code" name="ifsc_code"
                                        value="{{ old('ifsc_code', $bankAccount->ifsc_code ?? '') }}" maxlength="11"
                                        pattern="[A-Z]{4}0[A-Z0-9]{6}" placeholder="e.g., SBIN0001234" required>
                                    <small class="form-text text-muted">11 characters (e.g., SBIN0001234)</small>
                                    @error('ifsc_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="account_type" class="form-label">Account Type <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('account_type') is-invalid @enderror"
                                        id="account_type" name="account_type" required>
                                        <option value="">Select Type</option>
                                        <option value="savings"
                                            {{ old('account_type', $bankAccount->account_type ?? '') === 'savings' ? 'selected' : '' }}>
                                            Savings</option>
                                        <option value="current"
                                            {{ old('account_type', $bankAccount->account_type ?? 'current') === 'current' ? 'selected' : '' }}>
                                            Current</option>
                                    </select>
                                    @error('account_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="cancelled_cheque" class="form-label">
                                        Cancelled Cheque
                                        @if (!isset($bankAccount))
                                            <span class="text-danger">*</span>
                                        @endif
                                    </label>
                                    <input type="file"
                                        class="form-control @error('cancelled_cheque') is-invalid @enderror"
                                        id="cancelled_cheque" name="cancelled_cheque" accept=".jpg,.jpeg,.png,.pdf"
                                        {{ !isset($bankAccount) ? 'required' : '' }}>
                                    <small class="form-text text-muted">Upload image or PDF (Max: 2MB)</small>
                                    @if (isset($bankAccount) && $bankAccount->cancelled_cheque_path)
                                        <div class="mt-2">
                                            <a href="{{ Storage::url($bankAccount->cancelled_cheque_path) }}"
                                                target="_blank" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-file-alt"></i> View Current Document
                                            </a>
                                        </div>
                                    @endif
                                    @error('cancelled_cheque')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_default" name="is_default"
                                            value="1"
                                            {{ old('is_default', $bankAccount->is_default ?? false) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_default">
                                            Set as default account for payments
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Your bank account will be verified by admin before
                                activation. You'll receive a notification once approved.
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('trader.bank-accounts.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> {{ isset($bankAccount) ? 'Update' : 'Add' }} Bank Account
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('ifsc_code').addEventListener('input', function(e) {
            // Convert to uppercase
            e.target.value = e.target.value.toUpperCase();
        });
    </script>
@endpush
