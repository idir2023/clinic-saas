@extends('layouts.app')
@section('title', 'Settings')
@section('page-title', 'Settings')
@section('page-subtitle', 'System configuration')
@section('content')
<div class="card-custom">
    <div class="card-header"><span>Clinic Settings</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.settings') }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Clinic Name</label>
                    <input type="text" name="clinic_name" class="form-control" value="{{ config('app.name') }}" placeholder="Your Clinic Name">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Clinic Phone</label>
                    <input type="text" name="clinic_phone" class="form-control" placeholder="Clinic phone number">
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Clinic Address</label>
                    <input type="text" name="clinic_address" class="form-control" placeholder="Clinic address">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary-custom">Save Settings</button>
            </div>
        </form>
    </div>
</div>
@endsection
