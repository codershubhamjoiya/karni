@extends('layouts.app')

@section('title', 'Verify OTP - Karni')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Enter OTP</h5>
                </div>
                <div class="card-body">
                    @if (session('info'))
                        <div class="alert alert-info">
                            {{ session('info') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login.verify.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="otp" class="form-label">4-digit OTP</label>
                            <input type="text" class="form-control @error('otp') is-invalid @enderror" id="otp" name="otp" value="{{ old('otp') }}" maxlength="4" required>
                            @error('otp')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Verify OTP
                        </button>
                    </form>

                    <div class="mt-3 text-muted small">
                        An OTP has been sent to your registered phone number.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
