
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Trader Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">Profile Status</h5>
                            <span
                                class="badge {{ $isApproved ? 'bg-success' : ($profileStatus == 'Rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $profileStatus }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">Approval Progress</h5>
                            <div class="progress mb-2" style="height: 24px;">
                                <div class="progress-bar" role="progressbar" style="width: {{ round(($progress/$steps)*100) }}%"
                                    aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="{{ $steps }}">
                                    {{ round(($progress/$steps)*100) }}%
                                </div>
                            </div>
                            <ul class="list-unstyled mb-0">
                                <li><i class="bi bi-file-earmark-check"></i> Documents Verified: {{ $documentsVerified }} / {{
                                    $documentsCount }}</li>
                                <li><i class="bi bi-bank"></i> Bank Details: {{ ($bankDetails && $bankDetails->account_verified) ?
                                    'Verified' : 'Pending' }}</li>
                                <li><i class="bi bi-file-earmark-text"></i> Statutory Details: {{ ($statutoryDetails &&
                                    $statutoryDetails->is_verified) ? 'Verified' : 'Pending' }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">Next Steps</h5>
                            <ul class="list-unstyled mb-0">
                                @if(!$isApproved)
                                <li><i class="bi bi-upload"></i> Complete document uploads</li>
                                <li><i class="bi bi-bank"></i> Add/verify bank details</li>
                                <li><i class="bi bi-file-earmark-text"></i> Add/verify statutory details</li>
                                @else
                                <li><i class="bi bi-check-circle"></i> All steps completed!</li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
