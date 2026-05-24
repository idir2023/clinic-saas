@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="card shadow-lg border-0 rounded-xl" style="width: 420px; max-width: 95%;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold" style="color: #4f46e5;">Clinic<span style="color: #1e293b;">MS</span></h2>
                <p class="text-muted">Sign in to your account</p>
            </div>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-medium">Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="Enter your email">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Enter your password">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember" style="font-size: 0.875rem;">Remember me</label>
                    </div>
                    <a href="{{ route('password.request') }}" style="font-size: 0.875rem; color: #4f46e5;">Forgot password?</a>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100 py-2 mb-3 fw-semibold">Sign In</button>
                <p class="text-center text-muted mb-0" style="font-size: 0.875rem;">Don't have an account? <a href="{{ route('register') }}" style="color: #4f46e5; font-weight: 600;">Register</a></p>
            </form>
        </div>
    </div>
</div>
@endsection
