@extends('layouts.app')

@section('title', 'Supplier Details')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="h4 mb-1">
                        <i class="fas fa-truck me-2"></i>{{ $supplier->name }}
                        @if($supplier->is_active)
                            <span class="badge bg-success ms-2">Active</span>
                        @else
                            <span class="badge bg-danger ms-2">Inactive</span>
                        @endif
                    </h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('suppliers.index') }}">Suppliers</a></li>
                            <li class="breadcrumb-item active">{{ $supplier->name }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="btn-group">
                    <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Supplier Details Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Supplier Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="35%">Supplier Name:</th>
                                    <td><strong>{{ $supplier->name }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Supplier Code:</th>
                                    <td>
                                        @if($supplier->code)
                                            <span class="badge bg-secondary">{{ $supplier->code }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Company:</th>
                                    <td>{{ $supplier->company ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Contact Person:</th>
                                    <td>{{ $supplier->contact_person ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        @if($supplier->is_active)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>Active
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times me-1"></i>Inactive
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="35%">Email:</th>
                                    <td>
                                        @if($supplier->email)
                                            <a href="mailto:{{ $supplier->email }}" class="text-decoration-none">
                                                <i class="fas fa-envelope text-info me-1"></i>{{ $supplier->email }}
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td>
                                        @if($supplier->phone)
                                            <a href="tel:{{ $supplier->phone }}" class="text-decoration-none">
                                                <i class="fas fa-phone text-success me-1"></i>{{ $supplier->phone }}
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Website:</th>
                                    <td>
                                        @if($supplier->website)
                                            <a href="{{ $supplier->website }}" target="_blank" class="text-decoration-none">
                                                <i class="fas fa-globe text-primary me-1"></i>Visit Website
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tax Number:</th>
                                    <td>{{ $supplier->tax_number ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Member Since:</th>
                                    <td>{{ $supplier->created_at->format('d M Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($supplier->address || $supplier->city || $supplier->province)
                    <hr>
                    <h6 class="mb-3">
                        <i class="fas fa-map-marker-alt me-2"></i>Address Information
                    </h6>
                    <div class="row">
                        <div class="col-md-12">
                            <p class="mb-1">
                                <strong>Address:</strong> {{ $supplier->address ?: 'Not specified' }}
                            </p>
                            @if($supplier->city || $supplier->province || $supplier->postal_code)
                            <p class="mb-0">
                                <strong>Location:</strong> 
                                {{ $supplier->city }}{{ $supplier->city && $supplier->province ? ', ' : '' }}{{ $supplier->province }}{{ $supplier->postal_code ? ' ' . $supplier->postal_code : '' }}
                            </p>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if($supplier->description)
                    <hr>
                    <h6 class="mb-3">
                        <i class="fas fa-file-alt me-2"></i>Description / Notes
                    </h6>
                    <p class="text-muted mb-0">{{ $supplier->description }}</p>
                    @endif
                </div>
            </div>

            <!-- Products from this Supplier -->
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-boxes me-2"></i>Products from this Supplier
                    </h6>
                    <a href="{{ route('stock-movements.create', ['supplier_id' => $supplier->id]) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>Add Stock Movement
                    </a>
                </div>
                <div class="card-body">
                    @if($supplier->stockMovements && $supplier->stockMovements->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>SKU</th>
                                        <th>Last Movement</th>
                                        <th>Quantity</th>
                                        <th>Type</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($supplier->stockMovements->take(10) as $movement)
                                    <tr>
                                        <td>
                                            <strong>{{ $movement->product->name ?? 'Product' }}</strong>
                                            @if($movement->product && $movement->product->image)
                                                <br><img src="{{ Storage::url($movement->product->image) }}" 
                                                        alt="{{ $movement->product->name }}" 
                                                        width="30" height="30" 
                                                        class="rounded">
                                            @endif
                                        </td>
                                        <td>
                                            @if($movement->product)
                                                <code>{{ $movement->product->sku }}</code>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $movement->reference ?: '-' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $movement->type == 'in' ? 'success' : 'danger' }}">
                                                {{ $movement->type == 'in' ? '+' : '-' }}{{ $movement->quantity }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($movement->type == 'in')
                                                <span class="badge bg-success">Stock In</span>
                                            @else
                                                <span class="badge bg-danger">Stock Out</span>
                                            @endif
                                        </td>
                                        <td>{{ $movement->created_at->format('d M Y, H:i') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($supplier->stockMovements->count() > 10)
                        <div class="text-center mt-3">
                            <a href="{{ route('stock-movements.index', ['supplier_id' => $supplier->id]) }}" class="btn btn-outline-primary">
                                <i class="fas fa-list me-1"></i>View All Movements ({{ $supplier->stockMovements->count() }})
                            </a>
                        </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Stock Movements</h5>
                            <p class="text-muted">No stock movements have been recorded for this supplier yet.</p>
                            <a href="{{ route('stock-movements.create', ['supplier_id' => $supplier->id]) }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Add First Stock Movement
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Statistics Card -->
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Supplier Statistics
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center p-3 bg-primary text-white rounded">
                                <i class="fas fa-boxes fa-2x mb-2"></i>
                                <h4 class="mb-0">{{ $supplier->products_count ?? 0 }}</h4>
                                <small>Products</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 bg-success text-white rounded">
                                <i class="fas fa-exchange-alt fa-2x mb-2"></i>
                                <h4 class="mb-0">{{ $supplier->stockMovements ? $supplier->stockMovements->count() : 0 }}</h4>
                                <small>Total Movements</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 bg-info text-white rounded">
                                <i class="fas fa-arrow-up fa-2x mb-2"></i>
                                <h4 class="mb-0">{{ $supplier->stockMovements ? $supplier->stockMovements->where('type', 'in')->sum('quantity') : 0 }}</h4>
                                <small>Stock In</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 bg-warning text-white rounded">
                                <i class="fas fa-arrow-down fa-2x mb-2"></i>
                                <h4 class="mb-0">{{ $supplier->stockMovements ? $supplier->stockMovements->where('type', 'out')->sum('quantity') : 0 }}</h4>
                                <small>Stock Out</small>
                            </div>
                        </div>
                    </div>

                    <hr>
                    
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Member Since:</span>
                        <strong>{{ $supplier->created_at->format('M d, Y') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Last Updated:</span>
                        <strong>{{ $supplier->updated_at->format('M d, Y') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Days Active:</span>
                        <strong>{{ $supplier->created_at->diffInDays(now()) }} days</strong>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-outline-warning">
                            <i class="fas fa-edit me-2"></i>Edit Supplier
                        </a>
                        <a href="{{ route('stock-movements.create', ['supplier_id' => $supplier->id]) }}" class="btn btn-outline-success">
                            <i class="fas fa-plus me-2"></i>Add Stock Movement
                        </a>
                        <a href="{{ route('stock-movements.index', ['supplier_id' => $supplier->id]) }}" class="btn btn-outline-info">
                            <i class="fas fa-list me-2"></i>View All Movements
                        </a>
                        <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-truck me-2"></i>All Suppliers
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Card -->
            @if($supplier->email || $supplier->phone || $supplier->website)
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-address-book me-2"></i>Contact Supplier
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($supplier->email)
                        <a href="mailto:{{ $supplier->email }}" class="btn btn-outline-primary">
                            <i class="fas fa-envelope me-2"></i>Send Email
                        </a>
                        @endif
                        @if($supplier->phone)
                        <a href="tel:{{ $supplier->phone }}" class="btn btn-outline-success">
                            <i class="fas fa-phone me-2"></i>Call Now
                        </a>
                        @endif
                        @if($supplier->website)
                        <a href="{{ $supplier->website }}" target="_blank" class="btn btn-outline-info">
                            <i class="fas fa-globe me-2"></i>Visit Website
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection