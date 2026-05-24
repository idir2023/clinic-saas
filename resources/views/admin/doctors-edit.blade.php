@extends('layouts.app')
@section('title', 'Edit Doctor')
@section('page-title', 'Edit Doctor')
@section('page-subtitle', $doctor->user->name ?? '')
@section('content')
<div class="card-custom">
    <div class="card-header"><span>Doctor Information</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.doctors.update', $doctor) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12"><h6 class="fw-semibold text-muted border-bottom pb-2">Account Details</h6></div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required value="{{ $doctor->user->name ?? '' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required value="{{ $doctor->user->email ?? '' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">New Password (leave blank to keep current)</label>
                    <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ $doctor->user->phone ?? '' }}">
                </div>
                <div class="col-12"><h6 class="fw-semibold text-muted border-bottom pb-2 mt-2">Professional Details</h6></div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Specialty</label>
                    <input type="text" name="specialty" class="form-control" value="{{ $doctor->specialty }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">License Number</label>
                    <input type="text" name="license_number" class="form-control" value="{{ $doctor->license_number }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Qualification</label>
                    <input type="text" name="qualification" class="form-control" value="{{ $doctor->qualification }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Experience (Years)</label>
                    <input type="number" name="experience_years" class="form-control" value="{{ $doctor->experience_years ?? 0 }}" min="0">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Consultation Fee ($)</label>
                    <input type="number" step="0.01" name="fee" class="form-control" value="{{ $doctor->fee ?? 0 }}" min="0">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ $doctor->is_active ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !$doctor->is_active ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">Update Doctor</button>
                <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-custom">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
