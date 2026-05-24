@extends('layouts.app')
@section('title', 'Appointment #'.$appointment->id)
@section('page-title', 'Appointment #'.$appointment->id)
@section('page-subtitle', 'Appointment details')
@section('content')
<div class="row g-4">
    <div class="col-md-6">
        <div class="card-custom">
            <div class="card-header"><span>Appointment Info</span></div>
            <div class="card-body">
                <div class="mb-3"><small class="text-muted d-block">Doctor</small><span class="fw-semibold">{{ $appointment->doctor->user->name ?? 'N/A' }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Specialty</small><span class="fw-semibold">{{ $appointment->doctor->specialty ?? 'N/A' }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Date</small><span class="fw-semibold">{{ $appointment->appointment_date?->format('l, F d, Y') }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Time</small><span class="fw-semibold">{{ $appointment->appointment_time?->format('h:i A') }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Status</small><span class="badge-status status-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span></div>
                @if($appointment->notes)
                <div><small class="text-muted d-block">Notes</small><p class="mb-0">{{ $appointment->notes }}</p></div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        @if($appointment->medicalRecord)
        <div class="card-custom">
            <div class="card-header"><span>Medical Record</span></div>
            <div class="card-body">
                @if($appointment->medicalRecord->diagnosis)
                <div class="mb-3"><small class="text-muted d-block">Diagnosis</small><p>{{ $appointment->medicalRecord->diagnosis }}</p></div>
                @endif
                @if($appointment->medicalRecord->treatment)
                <div class="mb-3"><small class="text-muted d-block">Treatment</small><p>{{ $appointment->medicalRecord->treatment }}</p></div>
                @endif
                @if($appointment->medicalRecord->prescription)
                <div class="mb-3"><small class="text-muted d-block">Prescription</small><p>{{ $appointment->medicalRecord->prescription }}</p></div>
                @endif
            </div>
        </div>
        @endif
        @if($appointment->invoice)
        <div class="card-custom mt-3">
            <div class="card-header"><span>Invoice</span></div>
            <div class="card-body">
                <div class="mb-2"><small class="text-muted d-block">Invoice #</small><span class="fw-semibold">{{ $appointment->invoice->invoice_number }}</span></div>
                <div class="mb-2"><small class="text-muted d-block">Amount</small><span class="fw-semibold">${{ number_format($appointment->invoice->total, 2) }}</span></div>
                <a href="{{ route('patient.billing.show', $appointment->invoice) }}" class="btn btn-soft-primary btn-sm">View Invoice</a>
            </div>
        </div>
        @endif
    </div>
</div>
<div class="mt-4">
    <a href="{{ route('patient.appointments') }}" class="btn btn-outline-custom"><i class="fas fa-arrow-left me-1"></i> Back</a>
</div>
@endsection
