@extends('trader.layouts.app')

@section('title', 'Bank Accounts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">My Bank Accounts</h4>
                        <a href="{{ route('trader.bank-accounts.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Bank Account
                        </a>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if ($bankAccounts->isEmpty())
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> No bank accounts added yet.
                                <a href="{{ route('trader.bank-accounts.create') }}">Add your first bank account</a> to
                                receive payments.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Account Holder</th>
                                            <th>Bank Name</th>
                                            <th>Account Number</th>
                                            <th>IFSC Code</th>
                                            <th>Type</th>
                                            <th>Status</th>
                                            <th>Default</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($bankAccounts as $account)
                                            <tr>
                                                <td>{{ $account->account_holder_name }}</td>
                                                <td>{{ $account->bank_name }}<br><small
                                                        class="text-muted">{{ $account->branch_name }}</small></td>
                                                <td>{{ substr($account->account_number, 0, 4) }}****{{ substr($account->account_number, -4) }}
                                                </td>
                                                <td>{{ $account->ifsc_code }}</td>
                                                <td><span
                                                        class="badge bg-secondary">{{ ucfirst($account->account_type) }}</span>
                                                </td>
                                                <td>
                                                    @if ($account->status === 'approved')
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check-circle"></i> Approved
                                                        </span>
                                                    @elseif($account->status === 'rejected')
                                                        <span class="badge bg-danger" data-bs-toggle="tooltip"
                                                            title="{{ $account->rejection_reason }}">
                                                            <i class="fas fa-times-circle"></i> Rejected
                                                        </span>
                                                    @else
                                                        <span class="badge bg-warning">
                                                            <i class="fas fa-clock"></i> Pending
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($account->is_default)
                                                        <span class="badge bg-primary">
                                                            <i class="fas fa-star"></i> Default
                                                        </span>
                                                    @elseif($account->isApproved())
                                                        <form
                                                            action="{{ route('trader.bank-accounts.set-default', $account) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="btn btn-sm btn-outline-primary"
                                                                title="Set as default">
                                                                <i class="far fa-star"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        @if (!$account->isApproved())
                                                            <a href="{{ route('trader.bank-accounts.edit', $account) }}"
                                                                class="btn btn-outline-primary" title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        @endif

                                                        @if ($account->cancelled_cheque_path)
                                                            <a href="{{ Storage::url($account->cancelled_cheque_path) }}"
                                                                target="_blank" class="btn btn-outline-info"
                                                                title="View Document">
                                                                <i class="fas fa-file-alt"></i>
                                                            </a>
                                                        @endif

                                                        <form
                                                            action="{{ route('trader.bank-accounts.destroy', $account) }}"
                                                            method="POST" class="d-inline"
                                                            onsubmit="return confirm('Are you sure you want to delete this bank account?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-danger"
                                                                title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                            @if ($account->status === 'rejected' && $account->rejection_reason)
                                                <tr>
                                                    <td colspan="8" class="bg-light">
                                                        <small class="text-danger">
                                                            <strong>Rejection Reason:</strong>
                                                            {{ $account->rejection_reason }}
                                                        </small>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Initialize Bootstrap tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    </script>
@endpush
