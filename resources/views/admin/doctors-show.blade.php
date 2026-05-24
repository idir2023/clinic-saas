@extends('layouts.app')
@section('title', $doctor->user->name ?? 'Doctor')
@section('page-title', $doctor->user->name ?? 'Doctor')
@section('page-subtitle', $doctor->specialty)
@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background: #dbeafe; color: #2563eb;"><i class="fas fa-calendar-check"></i></div>
            <div><div class="label">Appointments</div><div class="value">{{ $doctor->appointments_count }}</div></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background: #d1fae5; color: #059669;"><i class="fas fa-user-injured"></i></div>
            <div><div class="label">Patients</div><div class="value">{{ $doctor->appointments_count ?? 0 }}</div></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background: #fef3c7; color: #d97706;"><i class="fas fa-dollar-sign"></i></div>
            <div><div class="label">Consultation Fee</div><div class="value">${{ number_format($doctor->fee ?? 0, 2) }}</div></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card-custom">
            <div class="card-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-circle" style="background: #eef2ff; color: #4f46e5; width: 56px; height: 56px; font-size: 1.25rem;">{{ substr($doctor->user->name ?? 'D', 0, 1) }}</div>
                    <div><h6 class="mb-0">{{ $doctor->user->name ?? 'N/A' }}</h6><small class="text-muted">{{ $doctor->specialty }}</small></div>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3"><small class="text-muted d-block">License Number</small><span class="fw-semibold">{{ $doctor->license_number ?? 'N/A' }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Email</small><span class="fw-semibold">{{ $doctor->user->email ?? 'N/A' }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Phone</small><span class="fw-semibold">{{ $doctor->user->phone ?? 'N/A' }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Qualification</small><span class="fw-semibold">{{ $doctor->qualification ?? 'N/A' }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Experience</small><span class="fw-semibold">{{ $doctor->experience_years ?? 0 }} years</span></div>
                <div class="mb-3"><small class="text-muted d-block">Status</small>
                    @if($doctor->is_active)<span class="badge-status status-paid">Active</span>@else<span class="badge-status status-cancelled">Inactive</span>@endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card-custom">
            <div class="card-header d-flex justify-content-between">
                <span>Appointments</span>
                <a href="{{ route('admin.appointments.index', ['doctor_id' => $doctor->id]) }}" class="btn btn-primary-custom btn-sm">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Patient</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($appointments as $apt)
                            <tr>
                                <td><a href="{{ route('admin.patients.show', $apt->patient) }}" class="text-dark fw-medium">{{ $apt->patient->first_name }} {{ $apt->patient->last_name }}</a></td>
                                <td>{{ $apt->appointment_date?->format('M d, Y') }}</td>
                                <td>{{ $apt->appointment_time?->format('h:i A') }}</td>
                                <td><span class="badge-status status-{{ $apt->status }}">{{ ucfirst($apt->status) }}</span></td>
                            </tr>
                            @empty <tr><td colspan="4" class="text-center text-muted py-3">No appointments</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mt-4">
    <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-custom"><i class="fas fa-arrow-left me-1"></i> Back</a>
    <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-primary-custom"><i class="fas fa-edit me-1"></i> Edit</a>
</div>
@endsection
