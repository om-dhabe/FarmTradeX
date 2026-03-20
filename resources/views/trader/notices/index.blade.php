@extends('trader.layouts.app')

@section('title', 'Notices & Announcements')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-bell me-2"></i>Notices & Announcements</h4>
                    </div>
                    <div class="card-body">
                        @if ($notices->isEmpty())
                            <div class="text-center text-muted py-5">
                                <i class="fas fa-inbox fa-4x mb-3"></i>
                                <h5>No Notices Available</h5>
                                <p>You're all caught up! There are no notices at this time.</p>
                            </div>
                        @else
                            @foreach ($notices as $notice)
                                @php
                                    $isRead = $notice->hasBeenReadBy(Auth::guard('trader')->id());
                                    $isHighPriority = $notice->priority === 'high';
                                @endphp

                                <div
                                    class="notice-card {{ !$isRead ? 'unread' : '' }} {{ $isHighPriority ? 'high-priority' : '' }} mb-4 p-4 border rounded">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-3">
                                                @if ($isHighPriority)
                                                    <span class="badge bg-danger me-2 px-3 py-2">
                                                        <i class="fas fa-exclamation-triangle"></i> IMPORTANT
                                                    </span>
                                                @elseif($notice->priority === 'medium')
                                                    <span class="badge bg-warning text-dark me-2 px-3 py-2">
                                                        <i class="fas fa-info-circle"></i> MEDIUM
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary me-2 px-3 py-2">
                                                        <i class="fas fa-info"></i> LOW
                                                    </span>
                                                @endif

                                                @if ($notice->type === 'individual')
                                                    <span class="badge bg-info me-2 px-3 py-2">
                                                        <i class="fas fa-user"></i> Personal Message
                                                    </span>
                                                @else
                                                    <span class="badge bg-primary me-2 px-3 py-2">
                                                        <i class="fas fa-users"></i> General Notice
                                                    </span>
                                                @endif

                                                @if (!$isRead)
                                                    <span class="badge bg-success me-2 px-3 py-2">
                                                        <i class="fas fa-circle" style="font-size: 8px;"></i> NEW
                                                    </span>
                                                @endif
                                            </div>

                                            <h5 class="mb-2 {{ !$isRead ? 'fw-bold' : '' }}">
                                                {{ $notice->title }}
                                            </h5>

                                            <div class="notice-content mb-3">
                                                {!! nl2br(e($notice->content)) !!}
                                            </div>

                                            <div
                                                class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                                <div class="text-muted small">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    Published: {{ $notice->published_at->format('d M Y, h:i A') }}

                                                    @if ($notice->expires_at)
                                                        <span class="ms-3 text-warning">
                                                            <i class="fas fa-clock me-1"></i>
                                                            Expires: {{ $notice->expires_at->format('d M Y') }}
                                                        </span>
                                                    @endif
                                                </div>

                                                @if (!$isRead)
                                                    <button type="button" class="btn btn-sm btn-primary mark-read-btn"
                                                        data-notice-id="{{ $notice->id }}">
                                                        <i class="fas fa-check me-1"></i> Mark as Read
                                                    </button>
                                                @else
                                                    <span class="text-success small">
                                                        <i class="fas fa-check-circle me-1"></i> Read
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            <div class="mt-4">
                                {{ $notices->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .notice-card {
            transition: all 0.3s ease;
            background-color: #fff;
        }

        .notice-card.unread {
            background-color: #f8f9fa;
            border-left: 5px solid #0d6efd !important;
        }

        .notice-card.high-priority {
            border-left: 5px solid #dc3545 !important;
        }

        .notice-card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .notice-content {
            font-size: 1rem;
            line-height: 1.6;
            color: #495057;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mark as read functionality
            document.querySelectorAll('.mark-read-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const noticeId = this.dataset.noticeId;
                    const noticeCard = this.closest('.notice-card');

                    fetch(`/trader/notices/${noticeId}/mark-read`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').content
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                noticeCard.classList.remove('unread');
                                this.outerHTML =
                                    '<span class="text-success small"><i class="fas fa-check-circle me-1"></i> Read</span>';
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Failed to mark notice as read. Please try again.');
                        });
                });
            });
        });
    </script>
@endpush
