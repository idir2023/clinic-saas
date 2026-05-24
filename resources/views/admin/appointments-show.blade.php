@extends('layouts.app')
@section('title', 'Appointment #'.$appointment->id)
@section('page-title', 'Appointment #'.$appointment->id)
@section('page-subtitle', 'Appointment details')
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card-custom">
            <div class="card-header"><span>Appointment Info</span></div>
            <div class="card-body">
                <div class="mb-3"><small class="text-muted d-block">Date</small><span class="fw-semibold">{{ $appointment->appointment_date?->format('l, F d, Y') }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Time</small><span class="fw-semibold">{{ $appointment->appointment_time?->format('h:i A') }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Status</small><span class="badge-status status-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span></div>
                @if($appointment->notes)
                <div><small class="text-muted d-block">Notes</small><p class="mb-0">{{ $appointment->notes }}</p></div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-custom h-100">
            <div class="card-header d-flex align-items-center gap-2"><i class="fas fa-user-injured text-primary"></i><span>Patient</span></div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="avatar-circle bg-primary text-white">{{ substr($appointment->patient->first_name ?? '?', 0, 1) }}{{ substr($appointment->patient->last_name ?? '?', 0, 1) }}</div>
                    <div><h6 class="mb-0">{{ $appointment->patient->first_name ?? 'N/A' }} {{ $appointment->patient->last_name ?? '' }}</h6></div>
                </div>
                <a href="{{ route('admin.patients.show', $appointment->patient) }}" class="btn btn-soft-primary btn-sm">View Profile</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-custom h-100">
            <div class="card-header d-flex align-items-center gap-2"><i class="fas fa-user-md" style="color: #4f46e5;"></i><span>Doctor</span></div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="avatar-circle" style="background: #eef2ff; color: #4f46e5;">{{ substr($appointment->doctor->user->name ?? '?', 0, 1) }}</div>
                    <div><h6 class="mb-0">{{ $appointment->doctor->user->name ?? 'N/A' }}</h6><small class="text-muted">{{ $appointment->doctor->specialty ?? '' }}</small></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mt-4">
    <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-custom"><i class="fas fa-arrow-left me-1"></i> Back</a>
</div>
@endsection
