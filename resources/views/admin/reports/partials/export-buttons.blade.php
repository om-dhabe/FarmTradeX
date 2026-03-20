{{-- Export Buttons Component --}}
@props([
    'route' => '',
    'exportRoute' => '', // Backward compatibility
    'formats' => ['csv', 'excel', 'pdf'],
    'label' => 'Export',
    'size' => 'md',
    'align' => 'right'
])

@php
    // Support both 'route' and 'exportRoute' parameters
    $exportUrl = $route ?: $exportRoute;
    
    $sizeClasses = [
        'sm' => 'btn-sm',
        'md' => '',
        'lg' => 'btn-lg',
    ];
    $buttonSize = $sizeClasses[$size] ?? '';
@endphp

<div class="d-inline-flex align-items-center">
    @if(count($formats) === 1)
        {{-- Single format button --}}
        @php
            $singleFormatUrl = str_contains($exportUrl, '{format}') 
                ? str_replace('{format}', $formats[0], $exportUrl)
                : $exportUrl . '/' . $formats[0];
        @endphp
        <form action="{{ $singleFormatUrl }}" method="GET" class="d-inline-block">
            @foreach(request()->except(['page', '_token', 'format']) as $key => $value)
                @if(is_array($value))
                    @foreach($value as $subValue)
                        <input type="hidden" name="{{ $key }}[]" value="{{ $subValue }}">
                    @endforeach
                @else
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            <button type="submit" class="btn btn-success {{ $buttonSize }}">
                <i class="fas fa-download mr-1"></i>
                {{ strtoupper($formats[0]) }}
            </button>
        </form>
    @else
        {{-- Multiple format dropdown --}}
        <div class="btn-group">
            <button type="button" class="btn btn-success {{ $buttonSize }} dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-download mr-1"></i>
                Export
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                @foreach($formats as $format)
                    @php
                        $formatUrl = str_contains($exportUrl, '{format}') 
                            ? str_replace('{format}', $format, $exportUrl)
                            : $exportUrl . '/' . $format;
                    @endphp
                    <form action="{{ $formatUrl }}" method="GET" class="d-inline w-100">
                        @foreach(request()->except(['page', '_token', 'format']) as $key => $value)
                            @if(is_array($value))
                                @foreach($value as $subValue)
                                    <input type="hidden" name="{{ $key }}[]" value="{{ $subValue }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endif
                        @endforeach
                        <button type="submit" class="dropdown-item">
                            @if($format === 'csv')
                                <i class="fas fa-file-csv text-success mr-2"></i>
                                Export as CSV
                            @elseif($format === 'excel' || $format === 'xlsx')
                                <i class="fas fa-file-excel text-success mr-2"></i>
                                Export as Excel
                            @elseif($format === 'pdf')
                                <i class="fas fa-file-pdf text-danger mr-2"></i>
                                Export as PDF
                            @endif
                        </button>
                    </form>
                @endforeach
            </div>
        </div>
    @endif
</div>

{{-- Loading indicator --}}
<div id="export-loading" class="modal fade" tabindex="-1" style="display: none;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                    <span class="sr-only">Loading...</span>
                </div>
                <h5 class="font-weight-bold">Generating Export...</h5>
                <p class="text-muted mb-0">Please wait while we prepare your file</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show loading indicator when export form is submitted
    const exportForms = document.querySelectorAll('form[action*="export"]');
    const loadingModal = document.getElementById('export-loading');
    
    if (loadingModal) {
        const modal = new bootstrap.Modal(loadingModal);
        
        exportForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                modal.show();
                
                // Hide loading after 10 seconds (in case download completes or is queued)
                setTimeout(() => {
                    modal.hide();
                }, 10000);
            });
        });
    }
});
</script>
@endpush
