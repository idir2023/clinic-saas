@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="card shadow-lg border-0 rounded-xl" style="width: 500px; max-width: 95%;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold" style="color: #4f46e5;">Create Account</h2>
                <p class="text-muted">Join ClinicMS today</p>
            </div>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-medium">Full Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="Enter your full name">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="Enter your email">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="Enter your phone number">
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Create password">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Confirm password">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100 py-2 mb-3 fw-semibold">Create Account</button>
                <p class="text-center text-muted mb-0" style="font-size: 0.875rem;">Already have an account? <a href="{{ route('login') }}" style="color: #4f46e5; font-weight: 600;">Sign In</a></p>
            </form>
        </div>
    </div>
</div>
@endsection
