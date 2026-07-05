@extends('layouts.app')

@section('title', 'Home - Karni Marketplace')

@section('content')
<div class="container py-5">
    <div class="jumbotron">
        <h1 class="display-4">Welcome to <b><i>Karni</i></b></h1>
        <p class="lead">Your Multi-Vendor Marketplace Platform</p>
        <hr class="my-4">
        
        @auth
            <p>Welcome, <strong>{{ auth()->user()->name }}</strong>!</p>
            
            @if(auth()->user()->role === 'customer')
                <a class="btn btn-primary btn-lg" href="{{ route('customer.products') }}" role="button">
                    <i class="fas fa-shopping-bag"></i> Start Shopping
                </a>
            @elseif(auth()->user()->role === 'vendor')
                <a class="btn btn-primary btn-lg" href="{{ route('vendor.dashboard') }}" role="button">
                    <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                </a>
                <a class="btn btn-secondary btn-lg" href="{{ route('vendor.products.index') }}" role="button">
                    <i class="fas fa-box"></i> Manage Products
                </a>
            @elseif(auth()->user()->role === 'admin')
                <a class="btn btn-primary btn-lg" href="{{ route('user.index') }}" role="button">
                    <i class="fas fa-users"></i> Manage Users
                </a>
            @endif
        @else
            <p>Get started by registering or logging in to your account.</p>
            <a class="btn btn-primary btn-lg" href="{{ route('user.create') }}" role="button">
                <i class="fas fa-user-plus"></i> Register Now
            </a>
            <a class="btn btn-secondary btn-lg" href="{{ route('login') }}" role="button">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
        @endauth
    </div>

    <div class="row mt-5">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-store"></i> For Vendors</h5>
                    <p class="card-text">Sell your products to thousands of customers. Manage inventory and orders easily.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-shopping-cart"></i> For Customers</h5>
                    <p class="card-text">Browse and purchase from multiple vendors. Secure checkout and order tracking.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-cog"></i> For Admins</h5>
                    <p class="card-text">Manage users, categories, and platform settings. Monitor all marketplace activities.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
