@extends('layouts.app')

@section('title', 'Vendor Dashboard - Karni')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Vendor Dashboard</h1>
            <p class="text-muted">Welcome to your vendor panel. Manage your products and orders here.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="card-title text-muted">Total Products</h6>
                    <h3 class="card-text">{{ $vendor_product_count ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="card-title text-muted">Total Orders</h6>
                    <h3 class="card-text">{{ $vendor_order_count ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <a href="{{ route('vendor.products.create') }}" class="btn btn-primary btn-lg w-100">
                <i class="fas fa-plus"></i> Add Product
            </a>
        </div>
        <div class="col-md-4 mb-3">
            <a href="{{ route('vendor.products.index') }}" class="btn btn-info btn-lg w-100">
                <i class="fas fa-box"></i> Manage Products
            </a>
        </div>
        <div class="col-md-4 mb-3">
            <a href="{{ route('vendor.orders.index') }}" class="btn btn-secondary btn-lg w-100">
                <i class="fas fa-receipt"></i> View Orders
            </a>
        </div>
    </div>

    <hr class="my-4">

    <div class="row">
        <div class="col-md-6 mb-3">
            <a href="{{ route('vendor.profile') }}" class="btn btn-outline-primary w-100">
                <i class="fas fa-user"></i> View Profile
            </a>
        </div>
        <div class="col-md-6 mb-3">
            <a href="{{ route('vendor.profile') }}" class="btn btn-outline-secondary w-100">
                <i class="fas fa-edit"></i> Edit Profile
            </a>
        </div>
    </div>
</div>
@endsection
