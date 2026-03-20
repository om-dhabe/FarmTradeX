@php
    $unreadNotices = \App\Models\Notice::active()
        ->published()
        ->where(function ($q) {
            $q->where('buyer_id', auth()->id())->orWhere(function ($sq) {
                $sq->whereNull('buyer_id')->whereNull('trader_id');
            });
        })
        ->whereDoesntHave('reads', function ($q) {
            $q->where('buyer_id', auth()->id());
        })
        ->orderBy('priority', 'desc')
        ->orderBy('published_at', 'desc')
        ->limit(5)
        ->get();
@endphp

@if ($unreadNotices->count() > 0)
    <div class="card shadow-sm mb-4 border-primary">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h6 class="m-0">
                <i class="fas fa-bullhorn"></i> Notices
                <span class="badge bg-light text-dark ms-2">{{ $unreadNotices->count() }}</span>
            </h6>
            <a href="{{ route('buyer.notices.index') }}" class="btn btn-sm btn-light">View All</a>
        </div>
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                @foreach ($unreadNotices as $notice)
                    <div
                        class="list-group-item {{ $notice->priority === 'high' ? 'border-start border-danger border-3' : '' }}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="mb-1 small">
                                    @if ($notice->priority === 'high')
                                        <i class="fas fa-exclamation-circle text-danger"></i>
                                    @endif
                                    {{ Str::limit($notice->title, 50) }}
                                </h6>
                                <p class="mb-1 text-muted small">
                                    {{ Str::limit($notice->content, 100) }}
                                </p>
                                <span class="text-muted" style="font-size: 0.75rem;">
                                    {{ $notice->published_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
