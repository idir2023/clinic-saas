@extends('layouts.app')
@section('title', $patient->first_name . ' ' . $patient->last_name)
@section('page-title', $patient->first_name . ' ' . $patient->last_name)
@section('page-subtitle', 'Patient medical history')
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card-custom">
            <div class="card-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-circle bg-primary text-white">{{ substr($patient->first_name, 0, 1) }}{{ substr($patient->last_name, 0, 1) }}</div>
                    <div><h6 class="mb-0">{{ $patient->first_name }} {{ $patient->last_name }}</h6><small class="text-muted">Patient #{{ $patient->id }}</small></div>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3"><small class="text-muted d-block">Phone</small><span class="fw-semibold">{{ $patient->phone }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">DOB</small><span class="fw-semibold">{{ $patient->date_of_birth?->format('M d, Y') ?? 'N/A' }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Gender</small><span class="fw-semibold">{{ ucfirst($patient->gender ?? 'N/A') }}</span></div>
                <div class="mb-3"><small class="text-muted d-block">Blood Group</small><span class="fw-semibold">{{ $patient->blood_group ?? 'N/A' }}</span></div>
                @if($patient->allergies)
                <div><small class="text-muted d-block">Allergies</small><p class="mb-0">{{ $patient->allergies }}</p></div>
                @endif
                <button class="btn btn-soft-success btn-sm mt-3 w-100" data-bs-toggle="collapse" data-bs-target="#addRecord"><i class="fas fa-notes-medical me-1"></i> Add Medical Record</button>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="collapse mb-3" id="addRecord">
            <div class="card-custom">
                <div class="card-header"><span>New Medical Record</span></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('doctor.medical-records.store', $patient) }}" class="ajax-form" data-reload="true">
                        @csrf
                        <input type="hidden" name="record_date" value="{{ date('Y-m-d') }}">
                        <div class="row g-3">
                            <div class="col-md-6"><textarea name="symptoms" class="form-control" rows="2" placeholder="Symptoms"></textarea></div>
                            <div class="col-md-6"><textarea name="vitals" class="form-control" rows="2" placeholder="Vitals"></textarea></div>
                            <div class="col-md-6"><textarea name="diagnosis" class="form-control" rows="2" placeholder="Diagnosis"></textarea></div>
                            <div class="col-md-6"><textarea name="treatment" class="form-control" rows="2" placeholder="Treatment"></textarea></div>
                            <div class="col-12"><textarea name="prescription" class="form-control" rows="2" placeholder="Prescription"></textarea></div>
                        </div>
                        <button type="submit" class="btn btn-primary-custom mt-3">Save</button>
                    </form>
                </div>
            </div>
        </div>

        <ul class="nav nav-tabs mb-3">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#records"><i class="fas fa-notes-medical me-1"></i> Medical Records</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#appts"><i class="fas fa-calendar-check me-1"></i> Appointments</button></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="records">
                <div class="card-custom">
                    <div class="card-header"><span>Medical Records</span></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-custom mb-0">
                                <thead><tr><th>Date</th><th>Diagnosis</th><th>Treatment</th><th>Prescription</th></tr></thead>
                                <tbody>
                                    @forelse($patient->medicalRecords as $rec)
                                    <tr><td>{{ $rec->record_date?->format('M d, Y') }}</td><td>{{ Str::limit($rec->diagnosis, 40) }}</td><td>{{ Str::limit($rec->treatment, 40) }}</td><td>{{ Str::limit($rec->prescription, 40) }}</td></tr>
                                    @empty <tr><td colspan="4" class="text-center text-muted py-3">No records</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="appts">
                <div class="card-custom">
                    <div class="card-header"><span>Appointments</span></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-custom mb-0">
                                <thead><tr><th>Date</th><th>Time</th><th>Status</th></tr></thead>
                                <tbody>
                                    @forelse($patient->appointments as $apt)
                                    <tr><td>{{ $apt->appointment_date?->format('M d, Y') }}</td><td>{{ $apt->appointment_time?->format('h:i A') }}</td><td><span class="badge-status status-{{ $apt->status }}">{{ ucfirst($apt->status) }}</span></td></tr>
                                    @empty <tr><td colspan="3" class="text-center text-muted py-3">No appointments</td></tr>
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
    <a href="{{ route('doctor.patients') }}" class="btn btn-outline-custom"><i class="fas fa-arrow-left me-1"></i> Back</a>
</div>
@endsection
