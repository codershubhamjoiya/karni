@extends('layouts.app')

@section('title', 'Vendor Profile - Karni')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="mb-4">Manage Your Profile</h1>
            <p class="text-muted">Complete and update your seller shop profile.</p>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Profile Summary</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <p class="text-muted small">Wallet Balance</p>
                            <h5>₹{{ number_format(auth()->user()->wallet_balance ?? 0, 2) }}</h5>
                        </div>
                        <div class="col-md-4">
                            <p class="text-muted small">Total Earnings</p>
                            <h5>₹{{ number_format($profile->total_earnings ?? 0, 2) }}</h5>
                        </div>
                        <div class="col-md-4">
                            <p class="text-muted small">Total Paid</p>
                            <h5>₹{{ number_format($profile->total_paid ?? 0, 2) }}</h5>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Shop Details</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('vendor.profile.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="shop_name" class="form-label">Shop Name</label>
                            <input type="text" class="form-control @error('shop_name') is-invalid @enderror" 
                                   id="shop_name" name="shop_name" value="{{ old('shop_name', $profile->shop_name ?? '') }}">
                            @error('shop_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="shop_description" class="form-label">Shop Description</label>
                            <textarea class="form-control @error('shop_description') is-invalid @enderror" 
                                      id="shop_description" name="shop_description" rows="4">{{ old('shop_description', $profile->shop_description ?? '') }}</textarea>
                            @error('shop_description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="logo" class="form-label">Shop Logo</label>
                            <input type="file" class="form-control @error('logo') is-invalid @enderror" 
                                   id="logo" name="logo" accept="image/*">
                            @error('logo')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <hr>

                        <h6>Payment Information</h6>

                        <div class="mb-3">
                            <label for="bank_account" class="form-label">Bank Account Number</label>
                            <input type="text" class="form-control @error('bank_account') is-invalid @enderror" 
                                   id="bank_account" name="bank_account" value="{{ old('bank_account', $profile->bank_account ?? '') }}">
                            @error('bank_account')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="upi_id" class="form-label">UPI ID</label>
                            <input type="text" class="form-control @error('upi_id') is-invalid @enderror" 
                                   id="upi_id" name="upi_id" value="{{ old('upi_id', $profile->upi_id ?? '') }}" placeholder="example@upi">
                            @error('upi_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="commission_rate" class="form-label">Commission Rate (%)</label>
                            <input type="number" step="0.01" min="0" max="100" 
                                   class="form-control @error('commission_rate') is-invalid @enderror" 
                                   id="commission_rate" name="commission_rate" value="{{ old('commission_rate', $profile->commission_rate ?? '') }}">
                            @error('commission_rate')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save"></i> Save Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

