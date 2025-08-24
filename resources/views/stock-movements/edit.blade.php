{{-- resources/views/stock-movements/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Stock Movement')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Edit Stock Movement</h4>
                </div>
                
                <form action="{{ route('stock-movements.update', $stockMovement) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Movement Information (Read Only) -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">Informasi Movement (Tidak dapat diubah)</h5>
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="row mb-2">
                                                    <div class="col-sm-5">
                                                        <strong>ID Movement:</strong>
                                                    </div>
                                                    <div class="col-sm-7">
                                                        #{{ str_pad($stockMovement->id, 6, '0', STR_PAD_LEFT) }}
                                                    </div>
                                                </div>

                                                <div class="row mb-2">
                                                    <div class="col-sm-5">
                                                        <strong>Tipe:</strong>
                                                    </div>
                                                    <div class="col-sm-7">
                                                        @if($stockMovement->type == 'in')
                                                            <span class="badge bg-success">Stock Masuk</span>
                                                        @else
                                                            <span class="badge bg-danger">Stock Keluar</span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="row mb-2">
                                                    <div class="col-sm-5">
                                                        <strong>Tanggal:</strong>
                                                    </div>
                                                    <div class="col-sm-7">
                                                        {{ $stockMovement->movement_date->format('d/m/Y H:i') }}
                                                    </div>
                                                </div>

                                                <div class="row mb-2">
                                                    <div class="col-sm-5">
                                                        <strong>Quantity:</strong>
                                                    </div>
                                                    <div class="col-sm-7">
                                                        {{ number_format($stockMovement->quantity) }} {{ $stockMovement->product->unit ?? 'pcs' }}
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="row mb-2">
                                                    <div class="col-sm-5">
                                                        <strong>Produk:</strong>
                                                    </div>
                                                    <div class="col-sm-7">
                                                        {{ $stockMovement->product->code }} - {{ $stockMovement->product->name }}
                                                    </div>
                                                </div>

                                                @if($stockMovement->supplier)
                                                <div class="row mb-2">
                                                    <div class="col-sm-5">
                                                        <strong>Supplier:</strong>
                                                    </div>
                                                    <div class="col-sm-7">
                                                        {{ $stockMovement->supplier->name }}
                                                    </div>
                                                </div>
                                                @endif

                                                @if($stockMovement->unit_price)
                                                <div class="row mb-2">
                                                    <div class="col-sm-5">
                                                        <strong>Harga Satuan:</strong>
                                                    </div>
                                                    <div class="col-sm-7">
                                                        Rp {{ number_format($stockMovement->unit_price, 2, ',', '.') }}
                                                    </div>
                                                </div>

                                                <div class="row mb-2">
                                                    <div class="col-sm-5">
                                                        <strong>Total Nilai:</strong>
                                                    </div>
                                                    <div class="col-sm-7">
                                                        <strong class="text-primary">
                                                            Rp {{ number_format($stockMovement->total_value, 2, ',', '.') }}
                                                        </strong>
                                                    </div>
                                                </div>
                                                @endif

                                                <div class="row mb-2">
                                                    <div class="col-sm-5">
                                                        <strong>Diinput oleh:</strong>
                                                    </div>
                                                    <div class="col-sm-7">
                                                        {{ $stockMovement->user->name }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Editable Fields -->
                        <div class="row">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">Data yang Dapat Diubah</h5>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="reference" class="form-label">
                                        Referensi <small class="text-muted">(PO, SO, Invoice, dll)</small>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('reference') is-invalid @enderror" 
                                           id="reference" 
                                           name="reference" 
                                           value="{{ old('reference', $stockMovement->reference) }}"
                                           maxlength="255"
                                           placeholder="Masukkan nomor referensi">
                                    @error('reference')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="notes" class="form-label">Catatan</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" 
                                              name="notes" 
                                              rows="3"
                                              placeholder="Masukkan catatan tambahan">{{ old('notes', $stockMovement->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Warning Message -->
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <strong>Perhatian:</strong> 
                                    Untuk keamanan data inventory, hanya referensi dan catatan yang dapat diubah. 
                                    Jika perlu mengubah data lain seperti quantity atau produk, silakan hapus movement ini dan buat yang baru.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <div>
                                <a href="{{ route('stock-movements.show', $stockMovement) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </div>
                            <div>
                                <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-secondary me-2">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto resize textarea
    document.addEventListener('DOMContentLoaded', function() {
        const textarea = document.getElementById('notes');
        if (textarea) {
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
            
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = this.scrollHeight + 'px';
            });
        }
    });
</script>
@endpush