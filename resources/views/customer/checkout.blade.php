@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="mb-4">Checkout</h1>

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Shipping Information</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('checkout.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="shipping_address" class="form-label">Shipping Address *</label>
                                    <textarea class="form-control @error('shipping_address') is-invalid @enderror" 
                                              id="shipping_address" name="shipping_address" rows="4" required>{{ old('shipping_address') }}</textarea>
                                    @error('shipping_address')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone') }}" required>
                                    @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-check"></i> Place Order
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            @if($cart && $cart->items->count() > 0)
                                @foreach($cart->items as $item)
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>
                                            {{ $item->product->name }}<br>
                                            <small class="text-muted">Qty: {{ $item->quantity }}</small>
                                        </span>
                                        <strong>₹{{ number_format($item->subtotal, 2) }}</strong>
                                    </div>
                                @endforeach
                                <hr>
                            @endif
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <h5 class="mb-0">₹{{ number_format($cart->total, 2) }}</h5>
                            </div>
                            <a href="{{ route('customer.cart') }}" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-arrow-left"></i> Back to Cart
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
