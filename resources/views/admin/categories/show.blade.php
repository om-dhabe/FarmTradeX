@extends('admin.layouts.app')

@section('title', 'View Category')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Category Details: {{ $category->category_name }}</h3>
                    <div>
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tbody>
                                    <tr>
                                        <th width="200">Category Name:</th>
                                        <td>{{ $category->category_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Category Slug:</th>
                                        <td><code>{{ $category->category_slug }}</code></td>
                                    </tr>
                                    <tr>
                                        <th>Description:</th>
                                        <td>{{ $category->description ?: 'No description provided' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Display Order:</th>
                                        <td>{{ $category->order }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status:</th>
                                        <td>
                                            @if($category->active)
                                            <span class="badge bg-success">Active</span>
                                            @else
                                            <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Subcategories:</th>
                                        <td>
                                            <span class="badge bg-info">{{ $category->subCategories()->count() }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Created By:</th>
                                        <td>{{ $category->createdBy?->name ?? 'System' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Created At:</th>
                                        <td>{{ $category->created_at->format('F d, Y h:i A') }}</td>
                                    </tr>
                                    @if($category->updatedBy)
                                    <tr>
                                        <th>Last Updated By:</th>
                                        <td>{{ $category->updatedBy->name }}</td>
                                    </tr>
                                    @endif
                                    @if($category->updated_at)
                                    <tr>
                                        <th>Last Updated:</th>
                                        <td>{{ $category->updated_at->format('F d, Y h:i A') }}</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-4">
                            @if($category->image)
                            <div class="text-center">
                                <h5 class="mb-3">Category Image</h5>
                                <img src="{{ asset('storage/' . $category->image) }}"
                                    alt="{{ $category->category_name }}" class="img-fluid rounded border shadow-sm"
                                    style="max-height: 300px;">
                            </div>
                            @else
                            <div class="text-center text-muted">
                                <i class="fas fa-image fa-5x mb-3"></i>
                                <p>No image uploaded</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    @if($category->subCategories()->count() > 0)
                    <hr class="my-4">
                    <h5 class="mb-3">
                        <i class="fas fa-list"></i> Subcategories ({{ $category->subCategories()->count() }})
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Subcategory Name</th>
                                    <th>Description</th>
                                    <th>Parameters</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($category->subCategories as $subCategory)
                                <tr>
                                    <td>{{ $subCategory->sub_category_name }}</td>
                                    <td>{{ Str::limit($subCategory->description, 50) }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $subCategory->parameters()->count() }}
                                            params</span>
                                    </td>
                                    <td>
                                        @if($subCategory->active)
                                        <span class="badge bg-success">Active</span>
                                        @else
                                        <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.subcategories.show', $subCategory->id) }}"
                                            class="btn btn-sm btn-outline-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.subcategories.edit', $subCategory->id) }}"
                                            class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Category
                            </a>
                        </div>
                        <div>
                            <form action="{{ route('admin.categories.delete', $category->id) }}" method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this category? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" @if($category->subCategories()->count() >
                                    0) disabled title="Cannot delete category with subcategories" @endif>
                                    <i class="fas fa-trash"></i> Delete Category
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection