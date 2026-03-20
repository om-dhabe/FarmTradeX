@extends('admin.layouts.app')

@section('title', 'System Settings')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0 text-gray-800">System Settings</h1>
                <div>
                    <form action="{{ route('admin.settings.clear.cache') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-warning">
                            <i class="fas fa-sync-alt"></i> Clear Cache
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(session('status'))
    <div class="alert alert-{{ session('status') }} alert-dismissible fade show" role="alert">
        <i class="fas fa-{{ session('status') == 'success' ? 'check-circle' : 'exclamation-triangle' }}"></i>
        {{ session('message') }}
        @if(session('errors'))
        <ul class="mb-0 mt-2">
            @foreach(session('errors') as $key => $error)
            <li><strong>{{ $key }}:</strong> {{ $error }}</li>
            @endforeach
        </ul>
        @endif
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="settingsTabs" role="tablist">
                    @foreach($settings as $group => $groupSettings)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $loop->first ? 'active' : '' }}" id="{{ $group }}-tab"
                            data-bs-toggle="tab" data-bs-target="#{{ $group }}" type="button" role="tab"
                            aria-controls="{{ $group }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                            {{ $groupLabels[$group] ?? ucwords(str_replace('_', ' ', $group)) }}
                        </button>
                    </li>
                    @endforeach
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="settingsTabsContent">
                    @foreach($settings as $group => $groupSettings)
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $group }}" role="tabpanel"
                        aria-labelledby="{{ $group }}-tab">

                        <h5 class="mb-4">{{ $groupLabels[$group] ?? ucwords(str_replace('_', ' ', $group)) }}</h5>

                        <div class="row">
                            @foreach($groupSettings as $setting)
                            <div class="col-md-6 mb-4">
                                <div class="form-group">
                                    <label for="{{ $setting->key }}" class="font-weight-bold">
                                        {{ $setting->label }}
                                        @if(!$setting->is_editable)
                                        <span class="badge badge-secondary badge-sm ml-2">Read Only</span>
                                        @endif
                                    </label>

                                    @if($setting->description)
                                    <small class="form-text text-muted d-block mb-2">{{ $setting->description }}</small>
                                    @endif

                                    @if($setting->input_type === 'toggle')
                                    <div class="form-check form-switch">
                                        <input type="hidden" name="settings[{{ $setting->key }}]" value="0">
                                        <input type="checkbox" class="form-check-input" id="{{ $setting->key }}"
                                            name="settings[{{ $setting->key }}]" value="1" {{ $setting->getTypedValue()
                                        ? 'checked' : '' }}
                                        {{ !$setting->is_editable ? 'disabled' : '' }}>
                                        <label class="form-check-label" for="{{ $setting->key }}">
                                            {{ $setting->getTypedValue() ? 'Enabled' : 'Disabled' }}
                                        </label>
                                    </div>

                                    @elseif($setting->input_type === 'select')
                                    <select class="form-control {{ !$setting->is_editable ? 'bg-light' : '' }}"
                                        id="{{ $setting->key }}" name="settings[{{ $setting->key }}]" {{
                                        !$setting->is_editable ? 'disabled' : '' }}>
                                        @if($setting->options)
                                        @foreach($setting->options as $option)
                                        <option value="{{ $option }}" {{ $setting->value == $option ? 'selected' : ''
                                            }}>
                                            {{ ucwords(str_replace('_', ' ', $option)) }}
                                        </option>
                                        @endforeach
                                        @endif
                                    </select>

                                    @elseif($setting->input_type === 'textarea')
                                    <textarea class="form-control {{ !$setting->is_editable ? 'bg-light' : '' }}"
                                        id="{{ $setting->key }}" name="settings[{{ $setting->key }}]" rows="3" {{
                                        !$setting->is_editable ? 'disabled' : '' }}>{{ $setting->value }}</textarea>

                                    @elseif($setting->input_type === 'number')
                                    <input type="number"
                                        class="form-control {{ !$setting->is_editable ? 'bg-light' : '' }}"
                                        id="{{ $setting->key }}" name="settings[{{ $setting->key }}]"
                                        value="{{ $setting->value }}"
                                        step="{{ $setting->type === 'decimal' ? '0.01' : '1' }}" {{
                                        !$setting->is_editable ? 'disabled' : '' }}>

                                    @else
                                    <input type="text"
                                        class="form-control {{ !$setting->is_editable ? 'bg-light' : '' }}"
                                        id="{{ $setting->key }}" name="settings[{{ $setting->key }}]"
                                        value="{{ $setting->value }}" {{ !$setting->is_editable ? 'disabled' : '' }}>
                                    @endif

                                    @if($setting->requires_cache_clear)
                                    <small class="form-text text-warning">
                                        <i class="fas fa-info-circle"></i> Changing this requires cache clear
                                    </small>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" onclick="window.location.reload()">
                        <i class="fas fa-undo"></i> Reset Changes
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Settings
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Auto-update toggle label text
        document.querySelectorAll('.form-check-input[type="checkbox"]').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                const label = this.nextElementSibling;
                if (label && label.classList.contains('form-check-label')) {
                    label.textContent = this.checked ? 'Enabled' : 'Disabled';
                }
            });
        });

        // Confirm before clearing cache
        const clearCacheForm = document.querySelector('form[action="{{ route('admin.settings.clear.cache') }}"]');
        if (clearCacheForm) {
            clearCacheForm.addEventListener('submit', function (e) {
                if (!confirm('Are you sure you want to clear all cached settings? This may temporarily affect performance.')) {
                    e.preventDefault();
                    return false;
                }
            });
        }
    });
</script>
@endpush
@endsection