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
            <div class="card-header"><i class="fas fa-user-injured text-primary me-1"></i>Patient</div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="avatar-circle bg-primary text-white">{{ substr($appointment->patient->first_name ?? '?', 0, 1) }}{{ substr($appointment->patient->last_name ?? '?', 0, 1) }}</div>
                    <div><h6 class="mb-0">{{ $appointment->patient->first_name ?? 'N/A' }} {{ $appointment->patient->last_name ?? '' }}</h6><small class="text-muted">ID: #{{ $appointment->patient_id }}</small></div>
                </div>
                <a href="{{ route('doctor.patients.show', $appointment->patient) }}" class="btn btn-soft-info btn-sm">View Profile</a>
                <button class="btn btn-soft-success btn-sm" data-bs-toggle="collapse" data-bs-target="#addRecord"><i class="fas fa-notes-medical me-1"></i> Add Record</button>
            </div>
        </div>
    </div>
</div>

<div class="collapse mt-4" id="addRecord">
    <div class="card-custom">
        <div class="card-header"><span>Add Medical Record</span></div>
        <div class="card-body">
            <form method="POST" action="{{ route('doctor.medical-records.store', $appointment->patient) }}" class="ajax-form" data-reload="true">
                @csrf
                <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                <input type="hidden" name="record_date" value="{{ date('Y-m-d') }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Symptoms</label>
                        <textarea name="symptoms" class="form-control" rows="2" placeholder="Patient symptoms"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Vitals</label>
                        <textarea name="vitals" class="form-control" rows="2" placeholder="Blood pressure, temperature, etc."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Diagnosis</label>
                        <textarea name="diagnosis" class="form-control" rows="2" placeholder="Diagnosis"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Treatment</label>
                        <textarea name="treatment" class="form-control" rows="2" placeholder="Treatment plan"></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Prescription</label>
                        <textarea name="prescription" class="form-control" rows="2" placeholder="Medication and dosage"></textarea>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary-custom">Save Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($appointment->medicalRecord)
<div class="card-custom mt-4">
    <div class="card-header"><span>Medical Record</span></div>
    <div class="card-body">
        <div class="row g-3">
            @if($appointment->medicalRecord->symptoms)
            <div class="col-md-6"><small class="text-muted d-block">Symptoms</small><p>{{ $appointment->medicalRecord->symptoms }}</p></div>
            @endif
            @if($appointment->medicalRecord->vitals)
            <div class="col-md-6"><small class="text-muted d-block">Vitals</small><p>{{ $appointment->medicalRecord->vitals }}</p></div>
            @endif
            @if($appointment->medicalRecord->diagnosis)
            <div class="col-md-6"><small class="text-muted d-block">Diagnosis</small><p>{{ $appointment->medicalRecord->diagnosis }}</p></div>
            @endif
            @if($appointment->medicalRecord->treatment)
            <div class="col-md-6"><small class="text-muted d-block">Treatment</small><p>{{ $appointment->medicalRecord->treatment }}</p></div>
            @endif
            @if($appointment->medicalRecord->prescription)
            <div class="col-12"><small class="text-muted d-block">Prescription</small><p>{{ $appointment->medicalRecord->prescription }}</p></div>
            @endif
        </div>
    </div>
</div>
@endif

<div class="mt-4">
    <a href="{{ route('doctor.appointments') }}" class="btn btn-outline-custom"><i class="fas fa-arrow-left me-1"></i> Back</a>
</div>
@endsection
