{{-- resources/views/stock-movements/create.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <a href="{{ route('stock-movements.index') }}" class="text-decoration-none">
            <i class="fas fa-exchange-alt me-2"></i>Stock Movements
        </a>
        <i class="fas fa-chevron-right mx-2 text-muted"></i>
        <span class="text-muted">Record Movement</span>
    </h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Record Stock Movement</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('stock-movements.store') }}" method="POST">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="product_id" class="form-label">Product <span class="text-danger">*</span></label>
                            <select class="form-select @error('product_id') is-invalid @enderror" 
                                    id="product_id" name="product_id" required>
                                <option value="">Select Product</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" 
                                            data-stock="{{ $product->stock_quantity }}"
                                            data-unit="{{ $product->unit }}"
                                            {{ old('product_id', request('product')) == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} ({{ $product->sku }}) - Stock: {{ $product->stock_quantity }} {{ $product->unit }}
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="type" class="form-label">Movement Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" 
                                    id="type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Stock In</option>
                                <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Stock Out</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                   id="quantity" name="quantity" value="{{ old('quantity') }}" 
                                   min="1" required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <span id="current-stock-info"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="unit_price" class="form-label">Unit Price</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('unit_price') is-invalid @enderror" 
                                       id="unit_price" name="unit_price" value="{{ old('unit_price') }}" 
                                       step="0.01" min="0">
                                @error('unit_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Optional for stock out movements</div>
                        </div>
                    </div>

                    <div class="mb-3" id="supplier-field">
                        <label for="supplier_id" class="form-label">Supplier <span class="text-danger">*</span></label>
                        <select class="form-select @error('supplier_id') is-invalid @enderror" 
                                id="supplier_id" name="supplier_id">
                            <option value="">Select Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('supplier_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Required for stock in movements</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="movement_date" class="form-label">Movement Date <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control @error('movement_date') is-invalid @enderror" 
                                   id="movement_date" name="movement_date" 
                                   value="{{ old('movement_date', date('Y-m-d\TH:i')) }}" required>
                            @error('movement_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="reference" class="form-label">Reference</label>
                            <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                                   id="reference" name="reference" value="{{ old('reference') }}" 
                                   placeholder="PO Number, SO Number, etc.">
                            @error('reference')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Total Calculation -->
                    <div class="alert alert-info d-none" id="total-calculation">
                        <h6><i class="fas fa-calculator me-2"></i>Calculation:</h6>
                        <div class="row">
                            <div class="col-sm-6">
                                <strong>Quantity:</strong> <span id="calc-quantity">0</span> <span id="calc-unit"></span>
                            </div>
                            <div class="col-sm-6">
                                <strong>Unit Price:</strong> Rp <span id="calc-unit-price">0</span>
                            </div>
                            <div class="col-12 mt-2">
                                <strong class="text-primary">Total Value:</strong> 
                                <span class="text-primary h5">Rp <span id="calc-total">0</span></span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('stock-movements.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Back to Movements
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Record Movement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Movement Types</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-success"><i class="fas fa-arrow-up me-2"></i>Stock In</h6>
                    <ul class="list-unstyled small">
                        <li>• Purchase from suppliers</li>
                        <li>• Returns from customers</li>
                        <li>• Production completed</li>
                        <li>• Initial stock entry</li>
                    </ul>
                </div>
                <div>
                    <h6 class="text-danger"><i class="fas fa-arrow-down me-2"></i>Stock Out</h6>
                    <ul class="list-unstyled small">
                        <li>• Sales to customers</li>
                        <li>• Returns to suppliers</li>
                        <li>• Damaged/expired items</li>
                        <li>• Internal usage</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="card mt-3" id="stock-warning" style="display: none;">
            <div class="card-header bg-warning">
                <h6 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Stock Warning</h6>
            </div>
            <div class="card-body">
                <p class="mb-0" id="warning-message"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const productSelect = document.getElementById('product_id');
    const typeSelect = document.getElementById('type');
    const quantityInput = document.getElementById('quantity');
    const unitPriceInput = document.getElementById('unit_price');
    const supplierField = document.getElementById('supplier-field');
    const supplierSelect = document.getElementById('supplier_id');
    const currentStockInfo = document.getElementById('current-stock-info');
    const stockWarning = document.getElementById('stock-warning');
    const warningMessage = document.getElementById('warning-message');
    const totalCalculation = document.getElementById('total-calculation');

    // Handle type change
    typeSelect.addEventListener('change', function() {
        if (this.value === 'in') {
            supplierSelect.setAttribute('required', 'required');
            supplierField.querySelector('.form-text').textContent = 'Required for stock in movements';
        } else if (this.value === 'out') {
            supplierSelect.removeAttribute('required');
            supplierField.querySelector('.form-text').textContent = 'Optional for stock out movements';
        }
        checkStockAvailability();
    });

    // Handle product change
    productSelect.addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        if (option.value) {
            const stock = option.dataset.stock;
            const unit = option.dataset.unit;
            currentStockInfo.textContent = `Current stock: ${stock} ${unit}`;
            document.getElementById('calc-unit').textContent = unit;
        } else {
            currentStockInfo.textContent = '';
        }
        checkStockAvailability();
    });

    // Handle quantity change
    quantityInput.addEventListener('input', function() {
        checkStockAvailability();
        calculateTotal();
    });

    // Handle unit price change
    unitPriceInput.addEventListener('input', calculateTotal);

    function checkStockAvailability() {
        const productOption = productSelect.options[productSelect.selectedIndex];
        const quantity = parseInt(quantityInput.value) || 0;
        const type = typeSelect.value;

        if (productOption.value && type === 'out' && quantity > 0) {
            const currentStock = parseInt(productOption.dataset.stock) || 0;
            
            if (quantity > currentStock) {
                stockWarning.style.display = 'block';
                warningMessage.textContent = `Insufficient stock! Requested: ${quantity}, Available: ${currentStock}`;
            } else {
                stockWarning.style.display = 'none';
            }
        } else {
            stockWarning.style.display = 'none';
        }
    }

    function calculateTotal() {
        const quantity = parseInt(quantityInput.value) || 0;
        const unitPrice = parseFloat(unitPriceInput.value) || 0;
        
        if (quantity > 0 && unitPrice > 0) {
            const total = quantity * unitPrice;
            
            document.getElementById('calc-quantity').textContent = quantity.toLocaleString();
            document.getElementById('calc-unit-price').textContent = unitPrice.toLocaleString('id-ID');
            document.getElementById('calc-total').textContent = total.toLocaleString('id-ID');
            
            totalCalculation.classList.remove('d-none');
        } else {
            totalCalculation.classList.add('d-none');
        }
    }

    // Initialize
    if (productSelect.value) {
        productSelect.dispatchEvent(new Event('change'));
    }
    if (typeSelect.value) {
        typeSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endpush