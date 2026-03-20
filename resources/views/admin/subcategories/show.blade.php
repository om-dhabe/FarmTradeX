@extends('admin.layouts.app')

@section('title', 'View Sub Category')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">View Sub Category: {{ $subcategory->sub_category_name }}</h3>
                    <div class="d-flex gap-2">
                        @if(auth('admin')->user()->hasPermission('masters'))
                        <a href="{{ route('admin.subcategories.edit', $subcategory) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        @endif
                        <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Sub Categories
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <input type="text" class="form-control" value="{{ $subcategory->category->category_name ?? 'N/A' }}" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Sub Category Name</label>
                                <input type="text" class="form-control" value="{{ $subcategory->sub_category_name }}" disabled>
                                <small class="form-text text-muted">
                                    Slug: <code>{{ $subcategory->sub_category_slug }}</code>
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" rows="3" disabled>{{ $subcategory->description }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Sub Category Image</label>
                                <div class="mb-3" id="imagePreview">
                                    @if($subcategory->image)
                                    <img id="preview" src="{{ asset('storage/' . $subcategory->image) }}"
                                        alt="Current Image" class="img-fluid rounded border" style="max-height: 200px;">
                                    @else
                                    <div class="text-muted p-4 border rounded bg-light text-center">
                                        <i class="fas fa-image fa-3x mb-2"></i>
                                        <p class="mb-0">No image uploaded</p>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">GST Percentage (%)</label>
                                        <input type="text" class="form-control" value="{{ $subcategory->gst_percentage ?? 0 }}%" disabled>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Our Margin (%)</label>
                                        <input type="text" class="form-control" value="{{ $subcategory->our_margin ?? 0 }}%" disabled>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Inventory Validity Period (Days)</label>
                                        <input type="text" class="form-control" value="{{ $subcategory->inventory_validity_days ?? 7 }} Days" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Display Order</label>
                                        <input type="text" class="form-control" value="{{ $subcategory->order ?? 0 }}" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" {{ $subcategory->active ? 'checked' : '' }} disabled>
                                    <label class="form-check-label">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <h5 class="mb-3">
                            <i class="fas fa-sliders-h"></i> Parameters Mapping
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="50">#</th>
                                        <th>Parameter Name</th>
                                        <th>Description</th>
                                        <th width="150" class="text-center">Mandatory</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($parameters as $parameter)
                                    @php
                                        $isSelected = in_array($parameter->id, $selectedParameters);
                                        $isMandatory = in_array($parameter->id, $mandatoryParameters);
                                    @endphp
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input" {{ $isSelected ? 'checked' : '' }} disabled>
                                        </td>
                                        <td>
                                            {{ $parameter->parameter_name }}
                                        </td>
                                        <td>{{ $parameter->description ?? '-' }}</td>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input" {{ $isMandatory ? 'checked' : '' }} disabled>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            No parameters available.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <hr class="my-4">
                    
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-box me-2"></i>Product Statistics</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-4">
                                    <div class="p-3">
                                        <h3 class="mb-1">{{ $subcategory->products()->count() }}</h3>
                                        <p class="text-muted mb-0">Total Products</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3">
                                        <h3 class="mb-1">{{ $subcategory->products()->where('is_active', true)->count() }}</h3>
                                        <p class="text-muted mb-0">Active Products</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3">
                                        <h3 class="mb-1">{{ $subcategory->products()->where('approval_status', 0)->count() }}</h3>
                                        <p class="text-muted mb-0">Pending Approval</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        @if(auth('admin')->user()->hasPermission('masters'))
                        <a href="{{ route('admin.subcategories.edit', $subcategory) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Go to Edit
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection