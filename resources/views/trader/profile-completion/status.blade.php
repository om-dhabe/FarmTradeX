@extends('trader.layouts.app')

@section('title', 'Profile Status')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('trader.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Profile Status</li>
@endsection

@section('content')
<!-- Profile Status -->
<div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <i class="bi bi-person-badge me-3 fs-4"></i>
                    <h4 class="mb-0">Profile Status</h4>
                </div>
            </div>
                <div class="card-body text-center py-5">
                    {{-- Debug info (remove in production) --}}
                    @if(config('app.debug'))
                        <div class="alert alert-info small mb-3">
                            <strong>Debug:</strong> Status: {{ $trader->profile_completion_status ?? 'NULL' }} | 
                            Approved: {{ $trader->is_approved ? 'Y' : 'N' }} | 
                            Active: {{ $trader->is_active ? 'Y' : 'N' }} |
                            Can Access: {{ $trader->canAccessDashboard() ? 'Y' : 'N' }}
                        </div>
                    @endif

                    @if($trader->isProfileComplete())
                        <div class="mb-4">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-check-circle text-success" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                        <h5 class="text-success mb-3">Profile Approved!</h5>
                        <p class="text-muted mb-3">
                            Your profile has been approved. You now have full access to the dashboard.
                        </p>
                        <a href="{{ route('trader.dashboard') }}" class="btn btn-success btn-lg">
                            <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
                        </a>
                    @elseif($trader->isProfilePendingApproval())
                        <div class="mb-4">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-clock text-warning" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                        <h5 class="text-warning mb-3">Profile Under Review</h5>
                        <p class="text-muted mb-3">
                            Your profile has been submitted and is currently under admin review. 
                            You will be notified once your profile is approved.
                        </p>
                        <div class="alert alert-info border-0 bg-info bg-opacity-10">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Estimated approval time:</strong> 24-48 hours
                        </div>
                    @elseif($trader->isProfileRejected())
                        <div class="mb-4">
                            <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-x-circle text-danger" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                        <h5 class="text-danger mb-3">Profile Rejected</h5>
                        <p class="text-muted mb-3">
                            Your profile has been rejected. Please review the comments below and update your profile.
                        </p>
                        @if($trader->admin_comments)
                            <div class="alert alert-warning border-0 bg-warning bg-opacity-10 mb-4">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Admin Comments:</strong><br>
                                {{ $trader->admin_comments }}
                            </div>
                        @endif
                        <a href="{{ route('trader.profile-completion.edit') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-pencil-square me-2"></i>Update Profile
                        </a>
                    @else
                        <div class="mb-4">
                            <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-exclamation-triangle text-info" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                        <h5 class="text-info mb-3">Profile Incomplete</h5>
                        <p class="text-muted mb-3">
                            Please complete your profile to access all dashboard features.
                        </p>
                        <a href="{{ route('trader.profile-completion.show') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-person-check me-2"></i>Complete Profile
                        </a>
                    @endif

                    <hr class="my-4">
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                        @if($trader->isProfilePendingApproval())
                            <button class="btn btn-outline-primary" onclick="location.reload()">
                                <i class="bi bi-arrow-clockwise me-2"></i>Refresh Status
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection