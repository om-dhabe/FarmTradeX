{{-- Breadcrumbs Component for Reports --}}
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb bg-light p-3 rounded">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.reports.index') }}" class="text-decoration-none">
                <i class="fas fa-chart-bar"></i> Reports & Analytics
            </a>
        </li>
        @if(isset($breadcrumbs) && is_array($breadcrumbs))
            @foreach($breadcrumbs as $breadcrumb)
                @if($loop->last)
                    <li class="breadcrumb-item active" aria-current="page">
                        @if(isset($breadcrumb['icon']))
                            <i class="{{ $breadcrumb['icon'] }}"></i>
                        @endif
                        {{ $breadcrumb['title'] }}
                    </li>
                @else
                    <li class="breadcrumb-item">
                        <a href="{{ $breadcrumb['url'] }}" class="text-decoration-none">
                            @if(isset($breadcrumb['icon']))
                                <i class="{{ $breadcrumb['icon'] }}"></i>
                            @endif
                            {{ $breadcrumb['title'] }}
                        </a>
                    </li>
                @endif
            @endforeach
        @endif
    </ol>
</nav>
