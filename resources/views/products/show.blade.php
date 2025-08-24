{{-- resources/views/products/show.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-cube me-2"></i>Product Details</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Products
            </a>
            <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i>Edit Product
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Product Image & Basic Info -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-image me-2"></i>Product Image</h5>
            </div>
            <div class="card-body text-center">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         alt="{{ $product->name }}" 
                         class="img-fluid rounded mb-3"
                         style="max-height: 300px;">
                @else
                    <div class="bg-light rounded p-5 mb-3">
                        <i class="fas fa-image fa-4x text-muted"></i>
                        <p class="mt-3 text-muted">No image available</p>
                    </div>
                @endif

                <!-- Quick Actions -->
                <div class="d-grid gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i>Edit Product
                    </a>
                    <a href="{{ route('stock-movements.create', ['product_id' => $product->id]) }}" class="btn btn-success">
                        <i class="fas fa-plus me-1"></i>Add Stock
                    </a>
                </div>
            </div>
        </div>

        <!-- Stock Alert -->
        @if($product->isLowStock())
        <div class="alert alert-warning mt-3" role="alert">
            <h6 class="alert-heading">
                <i class="fas fa-exclamation-triangle me-1"></i>Low Stock Alert!
            </h6>
            <p class="mb-0">This product is running low on stock. Current stock: <strong>{{ $product->stock_quantity }} {{ $product->unit }}</strong></p>
        </div>
        @endif
    </div>

    <!-- Product Details -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Product Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Product Name:</strong>
                    </div>
                    <div class="col-md-9">
                        <h4 class="text-primary">{{ $product->name }}</h4>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>SKU:</strong>
                    </div>
                    <div class="col-md-9">
                        <code class="fs-6">{{ $product->sku }}</code>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Category:</strong>
                    </div>
                    <div class="col-md-9">
                        <a href="{{ route('categories.show', $product->category) }}" class="badge bg-info text-decoration-none fs-6">
                            <i class="fas fa-tag me-1"></i>{{ $product->category->name }}
                        </a>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Description:</strong>
                    </div>
                    <div class="col-md-9">
                        @if($product->description)
                            <p class="mb-0">{{ $product->description }}</p>
                        @else
                            <span class="text-muted">No description provided</span>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Status:</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }} fs-6">
                            <i class="fas fa-{{ $product->is_active ? 'check-circle' : 'times-circle' }} me-1"></i>
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing & Stock Information -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-dollar-sign me-2"></i>Pricing & Stock</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="border rounded p-3 mb-3">
                            <h6 class="text-muted mb-2">
                                <i class="fas fa-arrow-down me-1"></i>Purchase Price
                            </h6>
                            <h4 class="text-success mb-0">
                                Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3 mb-3">
                            <h6 class="text-muted mb-2">
                                <i class="fas fa-arrow-up me-1"></i>Selling Price
                            </h6>
                            <h4 class="text-primary mb-0">
                                Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center border rounded p-3">
                            <h6 class="text-muted mb-2">Current Stock</h6>
                            <h3 class="mb-0 text-{{ $product->isLowStock() ? 'danger' : 'success' }}">
                                {{ number_format($product->stock_quantity) }}
                            </h3>
                            <small class="text-muted">{{ $product->unit }}</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center border rounded p-3">
                            <h6 class="text-muted mb-2">Minimum Stock</h6>
                            <h3 class="mb-0">{{ number_format($product->min_stock) }}</h3>
                            <small class="text-muted">{{ $product->unit }}</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center border rounded p-3">
                            <h6 class="text-muted mb-2">Unit</h6>
                            <h3 class="mb-0 text-info">{{ strtoupper($product->unit) }}</h3>
                            <small class="text-muted">Unit type</small>
                        </div>
                    </div>
                </div>

                <!-- Profit Margin -->
                @php
                    $profit = $product->selling_price - $product->purchase_price;
                    $margin = $product->purchase_price > 0 ? (($profit / $product->purchase_price) * 100) : 0;
                @endphp
                <div class="alert alert-info mt-3" role="alert">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Profit per Unit:</strong> 
                            Rp {{ number_format($profit, 0, ',', '.') }}
                        </div>
                        <div class="col-md-6">
                            <strong>Profit Margin:</strong> 
                            <span class="badge bg-{{ $margin > 20 ? 'success' : ($margin > 10 ? 'warning' : 'danger') }}">
                                {{ number_format($margin, 1) }}%
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timestamps -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-clock me-2"></i>Timeline</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Created</h6>
                        <p class="mb-0">{{ $product->created_at->format('d F Y, H:i') }}</p>
                        <small class="text-muted">{{ $product->created_at->diffForHumans() }}</small>
                    </div>
                    <div class="col-md-6">
                        <h6>Last Updated</h6>
                        <p class="mb-0">{{ $product->updated_at->format('d F Y, H:i') }}</p>
                        <small class="text-muted">{{ $product->updated_at->diffForHumans() }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stock Movements History -->
@if($product->stockMovements->count() > 0)
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="fas fa-history me-2"></i>Stock Movement History ({{ $product->stockMovements->count() }})
        </h5>
        <a href="{{ route('stock-movements.create', ['product_id' => $product->id]) }}" class="btn btn-sm btn-success">
            <i class="fas fa-plus me-1"></i>Add Movement
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Reference</th>
                        <th>User</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($product->stockMovements->take(10) as $movement)
                    <tr>
                        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge bg-{{ $movement->type === 'in' ? 'success' : 'danger' }}">
                                <i class="fas fa-arrow-{{ $movement->type === 'in' ? 'up' : 'down' }} me-1"></i>
                                {{ ucfirst($movement->type) }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ number_format($movement->quantity) }}</strong> {{ $product->unit }}
                        </td>
                        <td>{{ $movement->reference ?? '-' }}</td>
                        <td>{{ $movement->user->name ?? 'System' }}</td>
                        <td>{{ Str::limit($movement->notes, 30) ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($product->stockMovements->count() > 10)
        <div class="text-center mt-3">
            <a href="{{ route('stock-movements.index', ['product' => $product->id]) }}" class="btn btn-outline-primary">
                View All Stock Movements
            </a>
        </div>
        @endif
    </div>
</div>
@else
<div class="card mt-4">
    <div class="card-body text-center py-5">
        <i class="fas fa-history fa-3x text-muted mb-3"></i>
        <h5>No Stock Movements</h5>
        <p class="text-muted">This product doesn't have any stock movement history yet.</p>
        <a href="{{ route('stock-movements.create', ['product_id' => $product->id]) }}" class="btn btn-success">
            <i class="fas fa-plus me-1"></i>Add First Movement
        </a>
    </div>
</div>
@endif

@endsection