@extends('layouts.app')

@section('title', $product->name . ' - Karni')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm">
                @if($product->image)
                    <img src="{{ asset('uploads/products/'.$product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 450px; object-fit: cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center" style="height: 450px; background: #f2f2f2;">
                        <span class="text-muted">No Image Available</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="card-title">{{ $product->name }}</h1>
                    <p class="text-muted mb-2">Category: {{ $product->category->name }}</p>
                    <p class="text-muted mb-2">Vendor: {{ $product->vendor->name ?? 'N/A' }}</p>
                    <h3 class="text-primary">₹{{ number_format($product->price, 2) }}</h3>
                    <div class="mb-3">
                        <span class="badge bg-info">{{ $product->category->name }}</span>
                        <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}
                        </span>
                    </div>
                    <p class="card-text">{{ $product->description }}</p>

                    @if(auth()->check() && auth()->user()->role === 'customer' && $product->stock > 0)
                        <form action="{{ route('cart.add') }}" method="POST" class="mb-3">
                            @csrf
                            <div class="row g-2 align-items-end">
                                <div class="col-sm-4">
                                    <label for="quantity" class="form-label">Quantity</label>
                                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control">
                                </div>
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <div class="col-sm-8 d-grid">
                                    <button type="submit" class="btn btn-primary mt-4">
                                        <i class="fas fa-shopping-cart"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif

                    <a href="{{ route('customer.products') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Shop
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
