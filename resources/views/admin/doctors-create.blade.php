@extends('layouts.app')
@section('title', 'Create Doctor')
@section('page-title', 'Create Doctor')
@section('page-subtitle', 'Add a new doctor')
@section('content')
<div class="card-custom">
    <div class="card-header"><span>Doctor Information</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.doctors.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12"><h6 class="fw-semibold text-muted border-bottom pb-2">Account Details</h6></div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Doctor's full name">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required placeholder="doctor@example.com">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" required placeholder="Create password">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Phone</label>
                    <input type="text" name="phone" class="form-control" placeholder="Phone number">
                </div>
                <div class="col-12"><h6 class="fw-semibold text-muted border-bottom pb-2 mt-2">Professional Details</h6></div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Specialty</label>
                    <input type="text" name="specialty" class="form-control" placeholder="e.g., Cardiology">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">License Number</label>
                    <input type="text" name="license_number" class="form-control" placeholder="Medical license number">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Qualification</label>
                    <input type="text" name="qualification" class="form-control" placeholder="e.g., MD, PhD">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Experience (Years)</label>
                    <input type="number" name="experience_years" class="form-control" value="0" min="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Consultation Fee ($)</label>
                    <input type="number" step="0.01" name="fee" class="form-control" value="0" min="0">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">Create Doctor</button>
                <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-custom">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
