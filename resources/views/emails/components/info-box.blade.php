@props(['type' => 'info'])

@php
    $classes = [
        'info' => 'info-box',
        'success' => 'success-box',
        'warning' => 'warning-box',
        'error' => 'error-box',
    ];
    $class = $classes[$type] ?? 'info-box';
@endphp

<div class="{{ $class }}">
    {{ $slot }}
</div>
