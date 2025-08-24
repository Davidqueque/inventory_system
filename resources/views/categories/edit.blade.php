{{-- resources/views/categories/edit.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-edit me-2"></i>Edit Category</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Categories
            </a>
            <a href="{{ route('categories.show', $category) }}" class="btn btn-outline-info">
                <i class="fas fa-eye me-1"></i>View Category
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-tags me-2"></i>Category Information
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-tag me-1"></i>Category Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $category->name) }}"
                               placeholder="Enter category name"
                               required>
                        @error('name')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Category name must be unique and descriptive.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left me-1"></i>Description
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="4"
                                  placeholder="Enter category description (optional)">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Brief description about this category (optional).
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-toggle-on me-1"></i>Status
                        </label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   role="switch" 
                                   id="is_active" 
                                   name="is_active"
                                   value="1"
                                   {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                <span id="status-text">{{ $category->is_active ? 'Active' : 'Inactive' }}</span>
                            </label>
                        </div>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Only active categories will be available for product assignment.
                        </div>
                    </div>

                    <!-- Current Category Info -->
                    <div class="alert alert-info" role="alert">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle me-1"></i>Current Category Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <small><strong>Created:</strong> {{ $category->created_at->format('d F Y, H:i') }}</small>
                            </div>
                            <div class="col-md-6">
                                <small><strong>Last Updated:</strong> {{ $category->updated_at->format('d F Y, H:i') }}</small>
                            </div>
                        </div>
                        <small class="mt-2 d-block">
                            <strong>Products Count:</strong> {{ $category->products()->count() }} products
                        </small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Cancel
                            </a>
                        </div>
                        <div>
                            <button type="reset" class="btn btn-outline-warning me-2">
                                <i class="fas fa-undo me-1"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Update Category
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Additional Information -->
        @if($category->products()->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2 text-warning"></i>Important Notice
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-2">
                    <strong>This category contains {{ $category->products()->count() }} product(s).</strong>
                </p>
                <p class="mb-0">
                    Changes to this category may affect the associated products. 
                    If you deactivate this category, products may still reference it, but it won't be available for new product assignments.
                </p>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSwitch = document.getElementById('is_active');
    const statusText = document.getElementById('status-text');

    statusSwitch.addEventListener('change', function() {
        statusText.textContent = this.checked ? 'Active' : 'Inactive';
    });

    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        
        if (!name) {
            e.preventDefault();
            alert('Category name is required!');
            document.getElementById('name').focus();
            return false;
        }
    });

    // Reset button functionality
    const resetButton = document.querySelector('button[type="reset"]');
    resetButton.addEventListener('click', function(e) {
        if (!confirm('Are you sure you want to reset all changes?')) {
            e.preventDefault();
        } else {
            // Reset the status text to original value
            const originalStatus = {{ $category->is_active ? 'true' : 'false' }};
            statusText.textContent = originalStatus ? 'Active' : 'Inactive';
        }
    });
});
</script>
@endpush