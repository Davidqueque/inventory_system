{{-- resources/views/categories/show.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-eye me-2"></i>Category Details</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Categories
            </a>
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i>Edit Category
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Category Information -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Category Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Name:</strong>
                    </div>
                    <div class="col-md-9">
                        <h4 class="text-primary">{{ $category->name }}</h4>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Description:</strong>
                    </div>
                    <div class="col-md-9">
                        @if($category->description)
                            <p class="mb-0">{{ $category->description }}</p>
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
                        <span class="badge bg-{{ $category->is_active ? 'success' : 'secondary' }} fs-6">
                            <i class="fas fa-{{ $category->is_active ? 'check-circle' : 'times-circle' }} me-1"></i>
                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Created:</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $category->created_at->format('d F Y, H:i') }}
                        <small class="text-muted">({{ $category->created_at->diffForHumans() }})</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <strong>Last Updated:</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $category->updated_at->format('d F Y, H:i') }}
                        <small class="text-muted">({{ $category->updated_at->diffForHumans() }})</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-chart-bar me-2"></i>Statistics</h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-cubes fa-3x text-primary mb-2"></i>
                        <h2 class="mb-0">{{ number_format($category->products->count()) }}</h2>
                        <small class="text-muted">Total Products</small>
                    </div>
                </div>

                <div class="row text-center mt-4">
                    <div class="col-6">
                        <div class="border-end">
                            <h5 class="mb-0">{{ $category->created_at->format('M Y') }}</h5>
                            <small class="text-muted">Created</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h5 class="mb-0">{{ $category->updated_at->format('M Y') }}</h5>
                        <small class="text-muted">Updated</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Products in this Category -->
@if($category->products->count() > 0)
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="fas fa-cubes me-2"></i>Products in this Category ({{ $category->products->count() }})
        </h5>
        <a href="{{ route('products.create', ['category_id' => $category->id]) }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i>Add Product
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>SKU</th>
                        <th>Stock</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($category->products as $product)
                    <tr>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            @if($product->description)
                                <br><small class="text-muted">{{ Str::limit($product->description, 30) }}</small>
                            @endif
                        </td>
                        <td>
                            <code>{{ $product->sku ?? '-' }}</code>
                        </td>
                        <td>
                            <span class="badge bg-{{ $product->stock > 0 ? 'success' : 'danger' }}">
                                {{ $product->stock ?? 0 }}
                            </span>
                        </td>
                        <td>
                            @if(isset($product->price))
                                <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@else
<div class="card mt-4">
    <div class="card-body text-center py-5">
        <i class="fas fa-cubes fa-3x text-muted mb-3"></i>
        <h5>No Products Yet</h5>
        <p class="text-muted">This category doesn't have any products yet.</p>
        <a href="{{ route('products.create', ['category_id' => $category->id]) }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Add First Product
        </a>
    </div>
</div>
@endif

@endsection