@extends('layouts.app')
@section('title', 'Edit Patient')
@section('page-title', 'Edit Patient')
@section('page-subtitle', $patient->first_name . ' ' . $patient->last_name)
@section('content')
<div class="card-custom">
    <div class="card-header"><span>Patient Information</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.patients.update', $patient) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-medium">First Name <span class="text-danger">*</span></label>
                    <input type="text" name="first_name" class="form-control" required value="{{ $patient->first_name }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Last Name <span class="text-danger">*</span></label>
                    <input type="text" name="last_name" class="form-control" required value="{{ $patient->last_name }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Phone <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control" required value="{{ $patient->phone }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $patient->email }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control" value="{{ $patient->date_of_birth?->format('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Gender</label>
                    <select name="gender" class="form-select">
                        <option value="">Select Gender</option>
                        <option value="male" {{ $patient->gender == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ $patient->gender == 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Blood Group</label>
                    <select name="blood_group" class="form-select">
                        <option value="">Select</option>
                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                        <option value="{{ $bg }}" {{ $patient->blood_group == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">City</label>
                    <input type="text" name="city" class="form-control" value="{{ $patient->city }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Address</label>
                    <input type="text" name="address" class="form-control" value="{{ $patient->address }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Allergies</label>
                    <textarea name="allergies" class="form-control" rows="2">{{ $patient->allergies }}</textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">Update Patient</button>
                <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-custom">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
