@extends('layouts.app')

@section('title', 'Products - Admin - Karni')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>All Products</h1>
            <p class="text-muted">View and manage all products in the marketplace</p>
        </div>
        @if(auth()->check() && auth()->user()->role === 'vendor')
        <div class="col-md-4 text-end">
            <a href="{{ route('vendor.products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Product
            </a>
        </div>
        @endif
    </div>

    <div class="row">
        @forelse($products as $product)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="product-image-container" style="height: 200px; overflow: hidden;">
                        <img src="{{ asset('uploads/products/'.$product->image) }}" 
                             alt="{{ $product->name }}" 
                             class="card-img-top" 
                             style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted" style="font-size: 0.9rem;">
                            {{ Str::limit($product->description, 80) }}
                        </p>
                        <div class="mb-2">
                            <span class="badge bg-info">{{ $product->category->name }}</span>
                            <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                Stock: {{ $product->stock }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">₹{{ number_format($product->price, 2) }}</h5>
                            <small class="text-muted">Vendor: {{ $product->vendor->name ?? 'N/A' }}</small>
                        </div>
                    </div>
                    <div class="card-footer bg-light">
                        <a href="{{ route('product.show', $product) }}" class="btn btn-sm btn-outline-secondary w-100 mb-2">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                        @if(auth()->check() && auth()->user()->role === 'vendor' && auth()->id() === $product->vendor_id)
                        <a href="{{ route('vendor.products.edit', $product) }}" class="btn btn-sm btn-outline-primary w-100">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center py-5">
                    <h4>No products found</h4>
                    <p>Start by adding your first product</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection