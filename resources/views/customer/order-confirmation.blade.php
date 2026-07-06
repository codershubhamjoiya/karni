@extends('layouts.app')

@section('title', 'Order Confirmation - Karni')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Thank you for your order!</h1>
            <p class="text-muted">Your order has been placed successfully.</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-list"></i> My Orders
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order #{{ $order->id }}</h5>
                </div>
                <div class="card-body">
                    <p><strong>Status:</strong> <span class="badge bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span></p>
                    <p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                    <hr>
                    <p><strong>Shipping Address:</strong></p>
                    <p>{{ $order->shipping_address }}</p>
                    <p><strong>Phone:</strong></p>
                    <p>{{ $order->phone }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Items</h5>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>₹{{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>₹{{ number_format($item->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong>₹{{ number_format($order->total_amount, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <strong>Free</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <h5 class="mb-0">₹{{ number_format($order->total_amount, 2) }}</h5>
                    </div>
                    <a href="{{ route('customer.products') }}" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-shopping-bag"></i> Continue Shopping
                    </a>
                    <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-list"></i> View All Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
