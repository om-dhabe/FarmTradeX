@extends('admin.layouts.app')

@section('title', 'Units of Measure')
@section('page-title', 'UOM')

@section('page-header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="mb-2">
            <i class="fas fa-balance-scale me-3"></i>
            Units of Measure
        </h1>
        <p class="mb-0 opacity-75">
            Manage measurement units for product quantities
        </p>
    </div>
    @if(auth('admin')->user()->hasPermission('masters'))
    <button type="button" class="btn btn-light btn-lg" id="add_btn">
        <i class="fas fa-plus me-2"></i>
        Add UOM
    </button>
    @endif
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-list me-2"></i>
            List of Units of Measure
        </h5>
    </div>
    <div class="card-body">
        <form id="uom-form">
            @csrf
            <input type="hidden" name="id" id="uom-id">

            <div class="table-responsive">
                <table class="table table-hover" id="uom-table">
                    <thead>
                        <tr>
                            <th>Unit Name</th>
                            <th>Symbol</th>
                            <th>Type</th>
                            <th>Base Unit</th>
                            <th>Conversion Factor</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="uom-tbody">
                        @foreach($units as $unit)
                        <tr id="uom_tr{{ $unit->id }}" data-unit-id="{{ $unit->id }}">
                            <td class="unit-name">{{ $unit->unit_name }}</td>
                            <td class="unit-symbol">{{ $unit->unit_symbol }}</td>
                            <td class="unit-type">
                                <span class="badge bg-info">{{ $unit->unit_type_name }}</span>
                            </td>
                            <td class="base-unit">
                                @if($unit->baseUnit)
                                <span class="badge bg-secondary">{{ $unit->baseUnit->unit_symbol }}</span>
                                @else
                                <span class="text-muted">Base Unit</span>
                                @endif
                            </td>
                            <td class="conversion-factor">{{ $unit->conversion_factor }}</td>
                            <td class="order">{{ $unit->order ?? 0 }}</td>
                            <td class="status">
                                @if($unit->deleted_at == null)
                                <span class="badge bg-success">
                                    <i class="fas fa-check me-1"></i>
                                    Active
                                </span>
                                @else
                                <span class="badge bg-danger">
                                    <i class="fas fa-times me-1"></i>
                                    Inactive
                                </span>
                                @endif
                            </td>
                            <td class="actions">
                                <div class="btn-group" role="group">
                                    @if($unit->deleted_at == null && auth('admin')->user()->hasPermission('masters'))
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                        onclick="editUom({{ $unit->id }})" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    @endif

                                    @if(auth('admin')->user()->hasPermission('masters'))
                                    <a href="{{ route('admin.uom.toggle-status', $unit->id) }}"
                                        class="btn btn-sm btn-outline-{{ $unit->deleted_at == null ? 'danger' : 'success' }}"
                                        onclick="return confirm('Are you sure you want to {{ $unit->deleted_at == null ? 'deactivate' : 'activate' }} this unit?')"
                                        title="{{ $unit->deleted_at == null ? 'Deactivate' : 'Activate' }}">
                                        <i class="fas fa-{{ $unit->deleted_at == null ? 'lock' : 'unlock' }}"></i>
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    var units = @json($units);
    var unitTypes = @json($unitTypes);
    var baseUnits = @json($baseUnits);
    var editFlag = 0;
    var specificUom = null;

    $(document).ready(function () {
        // Show notifications
        @if (session('message'))
            $.notify("{{ session('message') }}", {
                type: '{{ session("er_type", "success") }}',
            });
        @endif

        @if (session('success'))
            $.notify("{{ session('success') }}", {
                type: 'success',
            });
        @endif

        @if (session('error'))
            $.notify("{{ session('error') }}", {
                type: 'danger',
            });
        @endif

        // Add button click
        $('#add_btn').click(function () {
            if (editFlag === 1) {
                cancelEdit();
            }
            $(this).attr('disabled', true);

            var row = '<tr id="new-uom-row">';
            row += '<td><input type="text" class="form-control form-control-sm" id="unit_name" name="unit_name" required></td>';
            row += '<td><input type="text" class="form-control form-control-sm" id="unit_symbol" name="unit_symbol" required></td>';
            row += '<td><select class="form-select form-select-sm" id="unit_type" name="unit_type" required>';
            row += '<option value="">Select Type</option>';
            $.each(unitTypes, function (key, value) {
                row += '<option value="' + key + '">' + value + '</option>';
            });
            row += '</select></td>';
            row += '<td><select class="form-select form-select-sm" id="base_unit_id" name="base_unit_id">';
            row += '<option value="">Base Unit</option>';
            $.each(baseUnits, function (index, unit) {
                row += '<option value="' + unit.id + '">' + unit.unit_name + ' (' + unit.unit_symbol + ')</option>';
            });
            row += '</select></td>';
            row += '<td><input type="number" class="form-control form-control-sm" id="conversion_factor" name="conversion_factor" value="1" step="0.000001" min="0"></td>';
            row += '<td><input type="number" class="form-control form-control-sm" id="order" name="order" value="0" min="0"></td>';
            row += '<td></td>';
            row += '<td><div class="btn-group" role="group">';
            row += '<button type="button" class="btn btn-sm btn-success" onclick="saveUom()" title="Save"><i class="fas fa-save"></i></button>';
            row += '<button type="button" class="btn btn-sm btn-danger" onclick="cancelAdd()" title="Cancel"><i class="fas fa-times"></i></button>';
            row += '</div></td>';
            row += '</tr>';

            $('#uom-tbody').prepend(row);
        });
    });

    function cancelAdd() {
        $('#new-uom-row').remove();
        $('#add_btn').attr('disabled', false);
    }

    function saveUom() {
        var formData = {
            _token: $('input[name="_token"]').val(),
            unit_name: $('#unit_name').val(),
            unit_symbol: $('#unit_symbol').val(),
            unit_type: $('#unit_type').val(),
            base_unit_id: $('#base_unit_id').val() || null,
            conversion_factor: $('#conversion_factor').val() || 1,
            order: $('#order').val() || 0,
            active: true
        };

        // Basic validation
        if (!formData.unit_name || !formData.unit_symbol || !formData.unit_type) {
            $.notify('Please fill all required fields', { type: 'danger' });
            return;
        }

        $.ajax({
            type: 'POST',
            url: '{{ route("admin.uom.store") }}',
            data: formData,
            success: function (response) {
                if (response.success) {
                    $.notify(response.message, { type: 'success' });
                    setTimeout(function () {
                        window.location.reload();
                    }, 1000);
                } else {
                    $.notify(response.message || 'Failed to save UOM', { type: 'danger' });
                }
            },
            error: function (xhr) {
                var message = 'Failed to save UOM';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    message = Object.values(xhr.responseJSON.errors).flat().join(', ');
                }
                $.notify(message, { type: 'danger' });
            }
        });
    }

    function editUom(id) {
        if (editFlag === 1) {
            cancelEdit();
        }

        if ($('#add_btn').attr('disabled') === 'disabled') {
            cancelAdd();
        }

        specificUom = units.find(u => u.id === id);

        if (!specificUom || specificUom.deleted_at !== null) {
            $.notify('Cannot edit deactivated UOM', { type: 'danger' });
            return;
        }

        editFlag = 1;

        var row = '<td><input type="text" class="form-control form-control-sm" id="unit_name" name="unit_name" value="' + specificUom.unit_name + '" required></td>';
        row += '<td><input type="text" class="form-control form-control-sm" id="unit_symbol" name="unit_symbol" value="' + specificUom.unit_symbol + '" required></td>';
        row += '<td><select class="form-select form-select-sm" id="unit_type" name="unit_type" required>';
        $.each(unitTypes, function (key, value) {
            row += '<option value="' + key + '"' + (specificUom.unit_type === key ? ' selected' : '') + '>' + value + '</option>';
        });
        row += '</select></td>';
        row += '<td><select class="form-select form-select-sm" id="base_unit_id" name="base_unit_id">';
        row += '<option value="">Base Unit</option>';
        $.each(baseUnits, function (index, unit) {
            var selected = specificUom.base_unit_id === unit.id ? ' selected' : '';
            row += '<option value="' + unit.id + '"' + selected + '>' + unit.unit_name + ' (' + unit.unit_symbol + ')</option>';
        });
        row += '</select></td>';
        row += '<td><input type="number" class="form-control form-control-sm" id="conversion_factor" name="conversion_factor" value="' + specificUom.conversion_factor + '" step="0.000001" min="0"></td>';
        row += '<td><input type="number" class="form-control form-control-sm" id="order" name="order" value="' + (specificUom.order || 0) + '" min="0"></td>';
        row += '<td></td>';
        row += '<td><div class="btn-group" role="group">';
        row += '<button type="button" class="btn btn-sm btn-success" onclick="updateUom(' + id + ')" title="Update"><i class="fas fa-save"></i></button>';
        row += '<button type="button" class="btn btn-sm btn-danger" onclick="cancelEdit()" title="Cancel"><i class="fas fa-times"></i></button>';
        row += '</div></td>';

        $('#uom_tr' + id).html(row);
    }

    function updateUom(id) {
        var formData = {
            _token: $('input[name="_token"]').val(),
            _method: 'PUT',
            unit_name: $('#unit_name').val(),
            unit_symbol: $('#unit_symbol').val(),
            unit_type: $('#unit_type').val(),
            base_unit_id: $('#base_unit_id').val() || null,
            conversion_factor: $('#conversion_factor').val() || 1,
            order: $('#order').val() || 0,
            active: true
        };

        // Basic validation
        if (!formData.unit_name || !formData.unit_symbol || !formData.unit_type) {
            $.notify('Please fill all required fields', { type: 'danger' });
            return;
        }

        $.ajax({
            type: 'POST',
            url: '{{ url("admin/uom") }}/' + id,
            data: formData,
            success: function (response) {
                if (response.success) {
                    $.notify(response.message, { type: 'success' });
                    setTimeout(function () {
                        window.location.reload();
                    }, 1000);
                } else {
                    $.notify(response.message || 'Failed to update UOM', { type: 'danger' });
                }
            },
            error: function (xhr) {
                var message = 'Failed to update UOM';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    message = Object.values(xhr.responseJSON.errors).flat().join(', ');
                }
                $.notify(message, { type: 'danger' });
            }
        });
    }

    function cancelEdit() {
        if (!specificUom) return;

        var row = '<td class="unit-name">' + specificUom.unit_name + '</td>';
        row += '<td class="unit-symbol">' + specificUom.unit_symbol + '</td>';
        row += '<td class="unit-type"><span class="badge bg-info">' + unitTypes[specificUom.unit_type] + '</span></td>';

        if (specificUom.base_unit) {
            row += '<td class="base-unit"><span class="badge bg-secondary">' + specificUom.base_unit.unit_symbol + '</span></td>';
        } else {
            row += '<td class="base-unit"><span class="text-muted">Base Unit</span></td>';
        }

        row += '<td class="conversion-factor">' + specificUom.conversion_factor + '</td>';
        row += '<td class="order">' + (specificUom.order || 0) + '</td>';

        if (specificUom.deleted_at === null) {
            row += '<td class="status"><span class="badge bg-success"><i class="fas fa-check me-1"></i>Active</span></td>';
        } else {
            row += '<td class="status"><span class="badge bg-danger"><i class="fas fa-times me-1"></i>Inactive</span></td>';
        }

        row += '<td class="actions"><div class="btn-group" role="group">';
        if (specificUom.deleted_at === null) {
            row += '<button type="button" class="btn btn-sm btn-outline-primary" onclick="editUom(' + specificUom.id + ')" title="Edit"><i class="fas fa-edit"></i></button>';
        }
        row += '<a href="{{ url("admin/uom/deactivate") }}/' + specificUom.id + '" class="btn btn-sm btn-outline-' + (specificUom.deleted_at === null ? 'danger' : 'success') + '" onclick="return confirm(\'Are you sure?\')" title="' + (specificUom.deleted_at === null ? 'Deactivate' : 'Activate') + '"><i class="fas fa-' + (specificUom.deleted_at === null ? 'lock' : 'unlock') + '"></i></a>';
        row += '</div></td>';

        $('#uom_tr' + specificUom.id).html(row);
        editFlag = 0;
        specificUom = null;
    }
</script>
@endpush