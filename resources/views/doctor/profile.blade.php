@extends('layouts.app')
@section('title', 'My Profile')
@section('page-title', 'My Profile')
@section('page-subtitle', 'Manage your profile information')
@section('content')
<div class="card-custom">
    <div class="card-header"><span>Profile Information</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('doctor.profile.update') }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required value="{{ $doctor->user->name }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required value="{{ $doctor->user->email }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ $doctor->user->phone }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Specialty</label>
                    <input type="text" name="specialty" class="form-control" value="{{ $doctor->specialty }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Qualification</label>
                    <input type="text" name="qualification" class="form-control" value="{{ $doctor->qualification }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Consultation Fee ($)</label>
                    <input type="number" step="0.01" name="fee" class="form-control" value="{{ $doctor->fee }}">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary-custom">Update Profile</button>
            </div>
        </form>
    </div>
</div>
@endsection
