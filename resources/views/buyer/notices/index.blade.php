@extends('buyer.layouts.app')

@section('title', 'Notices & Announcements')

@section('content')
    <div class="container-fluid">
        <h2 class="mb-4"><i class="fas fa-bullhorn"></i> Notices & Announcements</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                @forelse ($notices as $notice)
                    @php
                        $isRead = $notice->hasBeenReadByBuyer(auth()->id());
                        $isHigh = $notice->priority === 'high';
                    @endphp
                    <div class="notice-item border-start border-3 {{ $isHigh ? 'border-danger' : 'border-info' }} ps-3 mb-3 {{ !$isRead ? 'bg-light' : '' }}"
                        data-notice-id="{{ $notice->id }}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">
                                    @if (!$isRead)
                                        <span class="badge bg-primary me-2">New</span>
                                    @endif
                                    @if ($isHigh)
                                        <i class="fas fa-exclamation-circle text-danger"></i>
                                    @endif
                                    {{ $notice->title }}
                                </h6>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-calendar"></i> {{ $notice->published_at->format('M d, Y h:i A') }}
                                    @if ($notice->expires_at)
                                        | <i class="fas fa-clock"></i> Expires: {{ $notice->expires_at->format('M d, Y') }}
                                    @endif
                                </p>
                                <p class="mb-0">{{ $notice->content }}</p>
                            </div>
                            @if (!$isRead)
                                <button class="btn btn-sm btn-outline-primary mark-read ms-3" data-id="{{ $notice->id }}">
                                    <i class="fas fa-check"></i> Mark Read
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                        <p>No notices at the moment</p>
                    </div>
                @endforelse

                @if ($notices->hasPages())
                    <div class="mt-4">
                        {{ $notices->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('.mark-read').on('click', function() {
                    const btn = $(this);
                    const noticeId = btn.data('id');

                    $.ajax({
                        url: `/buyer/notices/${noticeId}/read`,
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                btn.closest('.notice-item')
                                    .removeClass('bg-light')
                                    .find('.badge').remove();
                                btn.fadeOut();
                            }
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
