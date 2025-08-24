{{-- resources/views/products/edit.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-edit me-2"></i>Edit Product</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Products
            </a>
            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-info">
                <i class="fas fa-eye me-1"></i>View Product
            </a>
        </div>
    </div>
</div>

<form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="row">
        <!-- Product Image & Status -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-image me-2"></i>Product Image
                    </h5>
                </div>
                <div class="card-body text-center">
                    <!-- Current Image Preview -->
                    <div id="current-image" class="mb-3">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="img-fluid rounded"
                                 style="max-height: 200px;">
                        @else
                            <div class="bg-light rounded p-4">
                                <i class="fas fa-image fa-3x text-muted"></i>
                                <p class="mt-2 text-muted">No image</p>
                            </div>
                        @endif
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-3">
                        <input type="file" 
                               class="form-control @error('image') is-invalid @enderror" 
                               id="image" 
                               name="image"
                               accept="image/*"
                               onchange="previewImage(this)">
                        @error('image')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Max file size: 2MB. Formats: JPG, PNG, GIF
                        </div>
                    </div>

                    <!-- Image Preview -->
                    <div id="image-preview" class="d-none">
                        <img id="preview-img" src="#" alt="Preview" class="img-fluid rounded mb-2" style="max-height: 200px;">
                        <br>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removePreview()">
                            <i class="fas fa-times me-1"></i>Remove Preview
                        </button>
                    </div>
                </div>
            </div>

            <!-- Status Card -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-toggle-on me-2"></i>Product Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="form-check form-switch">
                        <input class="form-check-input" 
                               type="checkbox" 
                               role="switch" 
                               id="is_active" 
                               name="is_active"
                               value="1"
                               {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            <span id="status-text">{{ $product->is_active ? 'Active' : 'Inactive' }}</span>
                        </label>
                    </div>
                    <div class="form-text">
                        <i class="fas fa-info-circle me-1"></i>
                        Only active products are available for transactions.
                    </div>
                </div>
            </div>

            <!-- Current Stock Alert -->
            @if($product->isLowStock())
            <div class="alert alert-warning mt-4" role="alert">
                <h6 class="alert-heading">
                    <i class="fas fa-exclamation-triangle me-1"></i>Low Stock Alert!
                </h6>
                <p class="mb-0">Current stock: <strong>{{ $product->stock_quantity }} {{ $product->unit }}</strong></p>
            </div>
            @endif
        </div>

        <!-- Product Form -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-cube me-2"></i>Product Information
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Product Name & SKU -->
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-tag me-1"></i>Product Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $product->name) }}"
                                       placeholder="Enter product name"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="sku" class="form-label">
                                    <i class="fas fa-barcode me-1"></i>SKU
                                </label>
                                <input type="text" 
                                       class="form-control @error('sku') is-invalid @enderror" 
                                       id="sku" 
                                       name="sku" 
                                       value="{{ old('sku', $product->sku) }}"
                                       placeholder="Auto-generated if empty">
                                @error('sku')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label for="category_id" class="form-label">
                            <i class="fas fa-tags me-1"></i>Category <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('category_id') is-invalid @enderror" 
                                id="category_id" 
                                name="category_id" 
                                required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left me-1"></i>Description
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="3"
                                  placeholder="Enter product description (optional)">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Pricing & Stock -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-dollar-sign me-2"></i>Pricing & Stock Information
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Prices -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="purchase_price" class="form-label">
                                    <i class="fas fa-arrow-down me-1 text-success"></i>Purchase Price <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" 
                                           class="form-control @error('purchase_price') is-invalid @enderror" 
                                           id="purchase_price" 
                                           name="purchase_price" 
                                           value="{{ old('purchase_price', $product->purchase_price) }}"
                                           min="0"
                                           step="0.01"
                                           placeholder="0"
                                           required>
                                    @error('purchase_price')
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="selling_price" class="form-label">
                                    <i class="fas fa-arrow-up me-1 text-primary"></i>Selling Price <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" 
                                           class="form-control @error('selling_price') is-invalid @enderror" 
                                           id="selling_price" 
                                           name="selling_price" 
                                           value="{{ old('selling_price', $product->selling_price) }}"
                                           min="0"
                                           step="0.01"
                                           placeholder="0"
                                           required>
                                    @error('selling_price')
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profit Margin Display -->
                    <div class="alert alert-info" role="alert" id="profit-info">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Profit per Unit:</strong> <span id="profit-amount">-</span>
                            </div>
                            <div class="col-md-6">
                                <strong>Profit Margin:</strong> <span id="profit-margin" class="badge">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Stock & Unit -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="min_stock" class="form-label">
                                    <i class="fas fa-exclamation-triangle me-1"></i>Minimum Stock <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                       class="form-control @error('min_stock') is-invalid @enderror" 
                                       id="min_stock" 
                                       name="min_stock" 
                                       value="{{ old('min_stock', $product->min_stock) }}"
                                       min="0"
                                       placeholder="0"
                                       required>
                                @error('min_stock')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="unit" class="form-label">
                                    <i class="fas fa-balance-scale me-1"></i>Unit <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('unit') is-invalid @enderror" 
                                        id="unit" 
                                        name="unit" 
                                        required>
                                    <option value="">Select Unit</option>
                                    <option value="pcs" {{ old('unit', $product->unit) == 'pcs' ? 'selected' : '' }}>Pieces (pcs)</option>
                                    <option value="kg" {{ old('unit', $product->unit) == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                    <option value="liter" {{ old('unit', $product->unit) == 'liter' ? 'selected' : '' }}>Liter (L)</option>
                                    <option value="meter" {{ old('unit', $product->unit) == 'meter' ? 'selected' : '' }}>Meter (m)</option>
                                    <option value="box" {{ old('unit', $product->unit) == 'box' ? 'selected' : '' }}>Box</option>
                                    <option value="pack" {{ old('unit', $product->unit) == 'pack' ? 'selected' : '' }}>Pack</option>
                                </select>
                                @error('unit')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-cubes me-1"></i>Current Stock
                                </label>
                                <div class="form-control-plaintext">
                                    <h5 class="mb-0 text-{{ $product->isLowStock() ? 'danger' : 'success' }}">
                                        {{ number_format($product->stock_quantity) }} {{ $product->unit }}
                                    </h5>
                                    <small class="text-muted">
                                        <a href="{{ route('stock-movements.create', ['product_id' => $product->id]) }}">
                                            Update stock via stock movement
                                        </a>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Current Product Info -->
                    <div class="alert alert-light border" role="alert">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle me-1"></i>Current Product Information
                        </h6>
                        <div class="row">
                            <div class="col-md-4">
                                <small><strong>Created:</strong> {{ $product->created_at->format('d F Y, H:i') }}</small>
                            </div>
                            <div class="col-md-4">
                                <small><strong>Last Updated:</strong> {{ $product->updated_at->format('d F Y, H:i') }}</small>
                            </div>
                            <div class="col-md-4">
                                <small><strong>Stock Movements:</strong> {{ $product->stockMovements()->count() }} records</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Cancel
                            </a>
                        </div>
                        <div>
                            <button type="button" class="btn btn-outline-warning me-2" onclick="resetForm()">
                                <i class="fas fa-undo me-1"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Update Product
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status toggle functionality
    const statusSwitch = document.getElementById('is_active');
    const statusText = document.getElementById('status-text');

    statusSwitch.addEventListener('change', function() {
        statusText.textContent = this.checked ? 'Active' : 'Inactive';
    });

    // Profit calculation
    const purchasePrice = document.getElementById('purchase_price');
    const sellingPrice = document.getElementById('selling_price');
    const profitAmount = document.getElementById('profit-amount');
    const profitMargin = document.getElementById('profit-margin');

    function calculateProfit() {
        const purchase = parseFloat(purchasePrice.value) || 0;
        const selling = parseFloat(sellingPrice.value) || 0;
        const profit = selling - purchase;
        const margin = purchase > 0 ? (profit / purchase * 100) : 0;

        profitAmount.textContent = 'Rp ' + profit.toLocaleString('id-ID');
        
        let badgeClass = 'bg-secondary';
        if (margin > 20) badgeClass = 'bg-success';
        else if (margin > 10) badgeClass = 'bg-warning';
        else if (margin > 0) badgeClass = 'bg-info';
        else badgeClass = 'bg-danger';

        profitMargin.className = `badge ${badgeClass}`;
        profitMargin.textContent = margin.toFixed(1) + '%';
    }

    purchasePrice.addEventListener('input', calculateProfit);
    sellingPrice.addEventListener('input', calculateProfit);

    // Calculate initial profit
    calculateProfit();

    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const categoryId = document.getElementById('category_id').value;
        const purchasePriceVal = parseFloat(document.getElementById('purchase_price').value) || 0;
        const sellingPriceVal = parseFloat(document.getElementById('selling_price').value) || 0;
        const minStock = parseInt(document.getElementById('min_stock').value) || 0;
        const unit = document.getElementById('unit').value;

        if (!name) {
            e.preventDefault();
            alert('Product name is required!');
            document.getElementById('name').focus();
            return false;
        }

        if (!categoryId) {
            e.preventDefault();
            alert('Please select a category!');
            document.getElementById('category_id').focus();
            return false;
        }

        if (purchasePriceVal < 0 || sellingPriceVal < 0) {
            e.preventDefault();
            alert('Prices cannot be negative!');
            return false;
        }

        if (minStock < 0) {
            e.preventDefault();
            alert('Minimum stock cannot be negative!');
            document.getElementById('min_stock').focus();
            return false;
        }

        if (!unit) {
            e.preventDefault();
            alert('Please select a unit!');
            document.getElementById('unit').focus();
            return false;
        }
    });
});

// Image preview functionality
function previewImage(input) {
    const file = input.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('current-image').classList.add('d-none');
            document.getElementById('image-preview').classList.remove('d-none');
            document.getElementById('preview-img').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
}

function removePreview() {
    document.getElementById('image').value = '';
    document.getElementById('current-image').classList.remove('d-none');
    document.getElementById('image-preview').classList.add('d-none');
}

// Reset form functionality
function resetForm() {
    if (confirm('Are you sure you want to reset all changes?')) {
        document.querySelector('form').reset();
        
        // Reset image preview
        removePreview();
        
        // Reset status text
        const originalStatus = {{ $product->is_active ? 'true' : 'false' }};
        document.getElementById('status-text').textContent = originalStatus ? 'Active' : 'Inactive';
        
        // Recalculate profit
        setTimeout(() => {
            const event = new Event('input');
            document.getElementById('purchase_price').dispatchEvent(event);
        }, 100);
    }
}

// Auto-generate SKU if empty
document.getElementById('name').addEventListener('input', function() {
    const skuField = document.getElementById('sku');
    if (!skuField.value) {
        const name = this.value.trim();
        if (name) {
            const sku = 'PRD-' + name.substring(0, 3).toUpperCase() + '-' + Math.random().toString(36).substring(2, 8).toUpperCase();
            skuField.placeholder = 'Suggested: ' + sku;
        }
    }
});
</script>
@endpush