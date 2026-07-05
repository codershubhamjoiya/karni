@extends('layouts.app')

@section('title', 'My Profile - Karni')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">My Profile</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Name</label>
                        <p class="mb-0">{{ $user->name }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Email</label>
                        <p class="mb-0">{{ $user->email }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Phone</label>
                        <p class="mb-0">{{ $user->phone }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Role</label>
                        <p class="mb-0">
                            <span class="badge bg-info">{{ ucfirst($user->role) }}</span>
                        </p>
                    </div>

                    @if($user->role === 'customer' && $user->wallet_balance)
                        <div class="mb-3">
                            <label class="text-muted small">Wallet Balance</label>
                            <p class="mb-0"><strong>₹{{ number_format($user->wallet_balance, 2) }}</strong></p>
                        </div>
                    @endif

                    <hr>
                    <a href="{{ route('customer.products') }}" class="btn btn-primary mb-2 w-100">
                        <i class="fas fa-shopping-bag"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

