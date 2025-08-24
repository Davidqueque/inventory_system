{{-- resources/views/stock-movements/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Stock Movement')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detail Stock Movement</h4>
                    <div>
                        <a href="{{ route('stock-movements.edit', $stockMovement) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('stock-movements.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <!-- Movement Information -->
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Informasi Movement</h5>
                            
                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>ID Movement:</strong>
                                </div>
                                <div class="col-sm-8">
                                    #{{ str_pad($stockMovement->id, 6, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Tipe Movement:</strong>
                                </div>
                                <div class="col-sm-8">
                                    @if($stockMovement->type == 'in')
                                        <span class="badge bg-success">Stock Masuk</span>
                                    @else
                                        <span class="badge bg-danger">Stock Keluar</span>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Tanggal Movement:</strong>
                                </div>
                                <div class="col-sm-8">
                                    {{ $stockMovement->movement_date->format('d/m/Y H:i') }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Quantity:</strong>
                                </div>
                                <div class="col-sm-8">
                                    {{ number_format($stockMovement->quantity) }} {{ $stockMovement->product->unit ?? 'pcs' }}
                                </div>
                            </div>

                            @if($stockMovement->unit_price)
                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Harga Satuan:</strong>
                                </div>
                                <div class="col-sm-8">
                                    Rp {{ number_format($stockMovement->unit_price, 2, ',', '.') }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Total Nilai:</strong>
                                </div>
                                <div class="col-sm-8">
                                    <strong class="text-primary">
                                        Rp {{ number_format($stockMovement->total_value, 2, ',', '.') }}
                                    </strong>
                                </div>
                            </div>
                            @endif

                            @if($stockMovement->reference)
                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Referensi:</strong>
                                </div>
                                <div class="col-sm-8">
                                    {{ $stockMovement->reference }}
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Product & Supplier Information -->
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Informasi Produk</h5>
                            
                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Kode Produk:</strong>
                                </div>
                                <div class="col-sm-8">
                                    {{ $stockMovement->product->code }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Nama Produk:</strong>
                                </div>
                                <div class="col-sm-8">
                                    {{ $stockMovement->product->name }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Kategori:</strong>
                                </div>
                                <div class="col-sm-8">
                                    {{ $stockMovement->product->category->name ?? '-' }}
                                </div>
                            </div>

                            @if($stockMovement->supplier)
                            <h5 class="text-primary mb-3 mt-4">Informasi Supplier</h5>
                            
                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Nama Supplier:</strong>
                                </div>
                                <div class="col-sm-8">
                                    {{ $stockMovement->supplier->name }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Kontak:</strong>
                                </div>
                                <div class="col-sm-8">
                                    {{ $stockMovement->supplier->phone ?? '-' }}
                                </div>
                            </div>
                            @endif

                            <h5 class="text-primary mb-3 mt-4">Informasi Sistem</h5>
                            
                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Diinput oleh:</strong>
                                </div>
                                <div class="col-sm-8">
                                    {{ $stockMovement->user->name }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Dibuat:</strong>
                                </div>
                                <div class="col-sm-8">
                                    {{ $stockMovement->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Diupdate:</strong>
                                </div>
                                <div class="col-sm-8">
                                    {{ $stockMovement->updated_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($stockMovement->notes)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="text-primary mb-3">Catatan</h5>
                            <div class="card bg-light">
                                <div class="card-body">
                                    {{ $stockMovement->notes }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('stock-movements.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('stock-movements.edit', $stockMovement) }}" class="btn btn-warning me-2">
                                <i class="fas fa-edit"></i> Edit Movement
                            </a>
                            
                            <form method="POST" action="{{ route('stock-movements.destroy', $stockMovement) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus movement ini? Stock akan dikembalikan ke kondisi sebelumnya.')">
                                    <i class="fas fa-trash"></i> Hapus Movement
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