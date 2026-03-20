<!-- Notices Widget for Trader Dashboard -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-primary">
        <h6 class="m-0 font-weight-bold text-white">
            <i class="fas fa-bell me-2"></i>Notices & Announcements
        </h6>
        <a href="{{ route('trader.notices.index') }}" class="btn btn-sm btn-light">
            View All
        </a>
    </div>
    <div class="card-body">
        @php
            $trader = Auth::guard('trader')->user();
            $notices = App\Models\Notice::where(function ($query) use ($trader) {
                $query->where('type', 'general')->orWhere(function ($q) use ($trader) {
                    $q->where('type', 'individual')->where('trader_id', $trader->id);
                });
            })
                ->active()
                ->published()
                ->latest('published_at')
                ->limit(5)
                ->get();
        @endphp

        @if ($notices->isEmpty())
            <div class="text-center text-muted py-4">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <p>No notices at this time</p>
            </div>
        @else
            <div class="notices-list">
                @foreach ($notices as $notice)
                    @php
                        $isRead = $notice->hasBeenReadBy($trader->id);
                        $isHighPriority = $notice->priority === 'high';
                    @endphp

                    <div
                        class="notice-item {{ !$isRead ? 'unread' : '' }} {{ $isHighPriority ? 'high-priority' : '' }} mb-3 p-3 border rounded">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-2">
                                    @if ($isHighPriority)
                                        <span class="badge bg-danger me-2">
                                            <i class="fas fa-exclamation-triangle"></i> Important
                                        </span>
                                    @endif
                                    @if ($notice->type === 'individual')
                                        <span class="badge bg-info me-2">
                                            <i class="fas fa-user"></i> Personal
                                        </span>
                                    @endif
                                    @if (!$isRead)
                                        <span class="badge bg-success me-2">
                                            <i class="fas fa-circle" style="font-size: 8px;"></i> New
                                        </span>
                                    @endif
                                    <small class="text-muted">
                                        {{ $notice->published_at->diffForHumans() }}
                                    </small>
                                </div>

                                <h6 class="mb-2 {{ !$isRead ? 'fw-bold' : '' }}">
                                    <a href="{{ route('trader.notices.show', $notice) }}"
                                        class="text-decoration-none text-dark">
                                        {{ $notice->title }}
                                    </a>
                                </h6>

                                <p class="mb-0 text-muted small">
                                    {{ Str::limit(strip_tags($notice->content), 120) }}
                                </p>
                            </div>

                            <div class="ms-3">
                                @if (!$isRead)
                                    <button type="button" class="btn btn-sm btn-outline-primary mark-read-btn"
                                        data-notice-id="{{ $notice->id }}" title="Mark as read">
                                        <i class="fas fa-check"></i>
                                    </button>
                                @endif
                            </div>
                        </div>

                        @if ($notice->expires_at)
                            <div class="mt-2">
                                <small class="text-warning">
                                    <i class="fas fa-clock"></i> Expires: {{ $notice->expires_at->format('d M Y') }}
                                </small>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<style>
    .notice-item {
        transition: all 0.3s ease;
        background-color: #fff;
    }

    .notice-item.unread {
        background-color: #f8f9fa;
        border-left: 4px solid #0d6efd !important;
    }

    .notice-item.high-priority {
        border-left: 4px solid #dc3545 !important;
    }

    .notice-item:hover {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        transform: translateY(-2px);
    }

    .notices-list {
        max-height: 500px;
        overflow-y: auto;
    }
</style>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mark as read functionality
            document.querySelectorAll('.mark-read-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const noticeId = this.dataset.noticeId;
                    const noticeItem = this.closest('.notice-item');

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
                                noticeItem.classList.remove('unread');
                                this.remove();

                                // Update unread count if exists
                                updateUnreadCount();
                            }
                        })
                        .catch(error => console.error('Error:', error));
                });
            });

            // Function to update unread count
            function updateUnreadCount() {
                fetch('/trader/notices/unread-count')
                    .then(response => response.json())
                    .then(data => {
                        const badge = document.querySelector('.notice-count-badge');
                        if (badge) {
                            if (data.count > 0) {
                                badge.textContent = data.count;
                                badge.style.display = 'inline-block';
                            } else {
                                badge.style.display = 'none';
                            }
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        });
    </script>
@endpush
