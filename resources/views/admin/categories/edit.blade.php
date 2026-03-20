@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Edit Category: {{ $category->category_name }}</h3>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Categories
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="category_name" class="form-label">Category Name *</label>
                                    <input type="text" class="form-control @error('category_name') is-invalid @enderror"
                                        id="category_name" name="category_name"
                                        value="{{ old('category_name', $category->category_name) }}"
                                        placeholder="Enter category name" required>
                                    @error('category_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Slug: <strong>{{ $category->category_slug }}</strong>
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                        id="description" name="description" rows="4"
                                        placeholder="Enter category description">{{ old('description', $category->description) }}</textarea>
                                    @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                @if($category->subCategories()->count() > 0)
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    This category has <strong>{{ $category->subCategories()->count() }}</strong>
                                    subcategories.
                                </div>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="image" class="form-label">Category Image</label>
                                    <input type="file" class="form-control @error('image') is-invalid @enderror"
                                        id="image" name="image" accept="image/*" onchange="previewImage(this)">
                                    @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Accepted formats: JPG, PNG, GIF (Max: 2MB)
                                    </small>
                                </div>

                                <div class="mb-3" id="imagePreview">
                                    @if($category->image)
                                    <img id="preview" src="{{ asset('storage/' . $category->image) }}"
                                        alt="{{ $category->category_name }}" class="img-fluid rounded border"
                                        style="max-height: 200px;">
                                    <div class="mt-2">
                                        <small class="text-muted">Current image</small>
                                    </div>
                                    @else
                                    <img id="preview" src="#" alt="Image Preview" class="img-fluid rounded border"
                                        style="max-height: 200px; display: none;">
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label for="order" class="form-label">Display Order</label>
                                    <input type="number" class="form-control @error('order') is-invalid @enderror"
                                        id="order" name="order" value="{{ old('order', $category->order) }}" min="0"
                                        placeholder="0">
                                    @error('order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Lower numbers appear first
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="active" name="active"
                                            value="1" {{ old('active', $category->active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="active">
                                            Active
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Inactive categories won't be visible to traders
                                    </small>
                                </div>

                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Category Info</h6>
                                        <small class="text-muted d-block mb-1">
                                            <i class="fas fa-user"></i> Created by: {{ $category->createdBy?->name ??
                                            'System' }}
                                        </small>
                                        <small class="text-muted d-block mb-1">
                                            <i class="fas fa-calendar"></i> Created: {{ $category->created_at->format('M
                                            d, Y H:i') }}
                                        </small>
                                        @if($category->updated_at)
                                        <small class="text-muted d-block">
                                            <i class="fas fa-edit"></i> Updated: {{ $category->updated_at->format('M d,
                                            Y H:i') }}
                                        </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        const preview = document.getElementById('preview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush