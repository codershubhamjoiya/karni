@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Available Products</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('customer.cart') }}" class="btn btn-primary">
                <i class="fas fa-shopping-cart"></i> View Cart
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <form action="{{ route('customer.products') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Search products...">
                </div>
                <div class="col-md-3">
                    <label for="category_id" class="form-label">Category</label>
                    <select id="category_id" name="category_id" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="min_price" class="form-label">Min Price</label>
                    <input type="number" id="min_price" name="min_price" class="form-control" value="{{ request('min_price') }}" min="0" step="0.01">
                </div>
                <div class="col-md-2">
                    <label for="max_price" class="form-label">Max Price</label>
                    <input type="number" id="max_price" name="max_price" class="form-control" value="{{ request('max_price') }}" min="0" step="0.01">
                </div>
                <div class="col-md-1 d-grid">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
                <div class="col-12 mt-2">
                    <a href="{{ route('customer.products') }}" class="text-decoration-none">Clear filters</a>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($products->count() > 0)
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="product-image-container" style="height: 200px; overflow: hidden;">
                            @if($product->image)
                                <img src="{{ asset('uploads/products/'.$product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="card-img-top" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="width: 100%; height: 100%; background: #f2f2f2; display: flex; align-items: center; justify-content: center;">
                                    <span class="text-muted">No Image</span>
                                </div>
                            @endif
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted" style="font-size: 0.9rem;">
                                {{ Str::limit($product->description, 80) }}
                            </p>
                            <div class="mb-3">
                                <span class="badge bg-info">{{ $product->category->name }}</span>
                                <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">₹{{ number_format($product->price, 2) }}</h5>
                            </div>
                        </div>
                        <div class="card-footer bg-light">
                            <a href="{{ route('product.show', $product) }}" class="btn btn-sm btn-outline-secondary w-100 mb-2">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                            @if($product->stock > 0)
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <div class="input-group mb-2">
                                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control form-control-sm">
                                        <button type="submit" class="btn btn-sm btn-primary w-100">
                                            <i class="fas fa-shopping-cart"></i> Add to Cart
                                        </button>
                                    </div>
                                </form>
                            @else
                                <button class="btn btn-sm btn-secondary w-100" disabled>
                                    Out of Stock
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <h4>No products available</h4>
            <p>Products will be available soon!</p>
        </div>
    @endif
</div>
@endsection

