@extends('layouts.app')
@section('title', 'Forgot Password')
@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="card shadow-lg border-0 rounded-xl" style="width: 420px; max-width: 95%;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold" style="color: #4f46e5;">Forgot Password?</h2>
                <p class="text-muted">Enter your email to receive a reset link</p>
            </div>
            @if (session('status'))
                <div class="alert alert-success alert-custom">{{ session('status') }}</div>
            @endif
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-medium">Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="Enter your email">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary-custom w-100 py-2 mb-3 fw-semibold">Send Reset Link</button>
                <p class="text-center mb-0"><a href="{{ route('login') }}" style="color: #4f46e5; font-size: 0.875rem;">Back to Login</a></p>
            </form>
        </div>
    </div>
</div>
@endsection
