@extends('layouts.app')
@section('title', $patient->first_name . ' ' . $patient->last_name)
@section('page-title', $patient->first_name . ' ' . $patient->last_name)
@section('page-subtitle', 'Patient profile and medical records')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card-custom">
            <div class="card-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-circle bg-primary text-white avatar-lg">{{ substr($patient->first_name, 0, 1) }}{{ substr($patient->last_name, 0, 1) }}</div>
                    <div><h6 class="mb-0">{{ $patient->first_name }} {{ $patient->last_name }}</h6><small class="text-muted">Patient #{{ $patient->id }}</small></div>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3"><small class="text-muted d-block">Email</small><span class="fw-semibold">{{ $patient->email ?? 'N/A' }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Phone</small><span class="fw-semibold">{{ $patient->phone }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Date of Birth</small><span class="fw-semibold">{{ $patient->date_of_birth?->format('M d, Y') ?? 'N/A' }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Gender</small><span class="fw-semibold">{{ ucfirst($patient->gender ?? 'N/A') }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Blood Group</small><span class="fw-semibold">{{ $patient->blood_group ?? 'N/A' }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Address</small><span class="fw-semibold">{{ $patient->address ?? 'N/A' }}{{ $patient->city ? ', '.$patient->city : '' }}</span></div>
                @if($patient->allergies)
                <div><small class="text-muted d-block">Allergies</small><p class="mb-0">{{ $patient->allergies }}</p></div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <ul class="nav nav-tabs mb-3" id="patientTabs">
            <li class="nav-item"><button class="nav-link active" id="apt-tab" data-bs-toggle="tab" data-bs-target="#apt"><i class="fas fa-calendar-check me-1"></i>Appointments</button></li>
            <li class="nav-item"><button class="nav-link" id="inv-tab" data-bs-toggle="tab" data-bs-target="#inv"><i class="fas fa-file-invoice me-1"></i>Invoices</button></li>
            <li class="nav-item"><button class="nav-link" id="rx-tab" data-bs-toggle="tab" data-bs-target="#rx"><i class="fas fa-notes-medical me-1"></i>Medical Records</button></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="apt">
                <div class="card-custom">
                    <div class="card-header"><span>Appointment History</span></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-custom mb-0">
                                <thead><tr><th>Date</th><th>Time</th><th>Doctor</th><th>Status</th></tr></thead>
                                <tbody>
                                    @forelse($patient->appointments as $apt)
                                    <tr>
                                        <td>{{ $apt->appointment_date?->format('M d, Y') }}</td>
                                        <td>{{ $apt->appointment_time?->format('h:i A') }}</td>
                                        <td>{{ $apt->doctor->user->name ?? 'N/A' }}</td>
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
            <div class="tab-pane fade" id="inv">
                <div class="card-custom">
                    <div class="card-header"><span>Invoices</span></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-custom mb-0">
                                <thead><tr><th>Invoice</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
                                <tbody>
                                    @forelse($patient->invoices ?? [] as $inv)
                                    <tr>
                                        <td><a href="{{ route('admin.billing.show', $inv) }}">{{ $inv->invoice_number }}</a></td>
                                        <td>${{ number_format($inv->total, 2) }}</td>
                                        <td><span class="badge-status status-{{ $inv->status }}">{{ ucfirst($inv->status) }}</span></td>
                                        <td>{{ $inv->created_at?->format('M d, Y') }}</td>
                                    </tr>
                                    @empty <tr><td colspan="4" class="text-center text-muted py-3">No invoices</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="rx">
                <div class="card-custom">
                    <div class="card-header"><span>Medical Records</span></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-custom mb-0">
                                <thead><tr><th>Date</th><th>Doctor</th><th>Diagnosis</th><th>Treatment</th></tr></thead>
                                <tbody>
                                    @forelse($patient->medicalRecords ?? [] as $rec)
                                    <tr>
                                        <td>{{ $rec->record_date?->format('M d, Y') }}</td>
                                        <td>{{ $rec->doctor->user->name ?? 'N/A' }}</td>
                                        <td>{{ Str::limit($rec->diagnosis, 30) }}</td>
                                        <td>{{ Str::limit($rec->treatment, 30) }}</td>
                                    </tr>
                                    @empty <tr><td colspan="4" class="text-center text-muted py-3">No records</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mt-4">
    <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-custom"><i class="fas fa-arrow-left me-1"></i> Back</a>
    <a href="{{ route('admin.patients.edit', $patient) }}" class="btn btn-primary-custom"><i class="fas fa-edit me-1"></i> Edit</a>
</div>
@endsection
