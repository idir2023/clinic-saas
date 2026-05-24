@extends('layouts.app')
@section('title', 'Medical Timeline')
@section('page-title', 'Medical History Timeline')
@section('page-subtitle', 'Complete view of your medical journey')
@section('content')

<div class="row g-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span class="card-title"><i class="fas fa-timeline me-2"></i> Your Medical Timeline</span>
                <a href="{{ route('patient.timeline.pdf') }}" class="btn btn-premium btn-ghost btn-sm-premium">
                    <i class="fas fa-file-pdf me-1"></i> Download Report
                </a>
            </div>
            <div class="card-body-custom">
                @php
                    $allEvents = collect();

                    $patient = auth()->user()->patient;
                    if ($patient) {
                        foreach ($patient->appointments as $apt) {
                            $allEvents->push([
                                'type' => 'appointment',
                                'date' => $apt->appointment_date,
                                'title' => 'Appointment with Dr. ' . ($apt->doctor->user->name ?? 'N/A'),
                                'description' => 'Status: ' . ucfirst($apt->status) . ($apt->type ? ' | Type: ' . $apt->type : ''),
                                'status' => $apt->status,
                                'icon' => 'fas fa-calendar-check',
                                'color' => $apt->status === 'completed' ? '#10b981' : '#6366f1',
                            ]);
                        }

                        foreach ($patient->medicalRecords as $record) {
                            $allEvents->push([
                                'type' => 'record',
                                'date' => $record->record_date,
                                'title' => 'Medical Consultation',
                                'description' => $record->diagnosis ? 'Diagnosis: ' . $record->diagnosis : 'General checkup',
                                'status' => 'completed',
                                'icon' => 'fas fa-notes-medical',
                                'color' => '#3b82f6',
                                'detail' => $record,
                            ]);
                        }

                        foreach ($patient->medicalRecords->whereNotNull('prescription') as $record) {
                            $allEvents->push([
                                'type' => 'prescription',
                                'date' => $record->record_date,
                                'title' => 'Prescription Issued',
                                'description' => $record->prescription,
                                'status' => 'completed',
                                'icon' => 'fas fa-prescription',
                                'color' => '#8b5cf6',
                            ]);
                        }
                    }

                    $allEvents = $allEvents->sortByDesc('date');
                @endphp

                @if($allEvents->count() > 0)
                <div class="timeline-container position-relative" style="padding-left:30px;">
                    <div style="position:absolute;left:11px;top:0;bottom:0;width:2px;background:var(--gray-200);"></div>

                    @foreach($allEvents as $event)
                    <div class="timeline-item position-relative mb-4" style="padding-left:20px;">
                        <div style="position:absolute;left:-26px;top:4px;width:26px;height:26px;border-radius:50%;background:{{ $event['color'] }};color:#fff;display:flex;align-items:center;justify-content:center;font-size:0.6rem;z-index:1;box-shadow:0 0 0 4px white, 0 0 0 5px var(--gray-100);">
                            <i class="{{ $event['icon'] }}"></i>
                        </div>
                        <div style="font-size:0.72rem;color:var(--gray-400);margin-bottom:0.2rem;">
                            {{ $event['date'] instanceof \Carbon\Carbon ? $event['date']->format('M d, Y') : \Carbon\Carbon::parse($event['date'])->format('M d, Y') }}
                        </div>
                        <div class="fw-semibold" style="font-size:0.88rem;color:var(--gray-800);">{{ $event['title'] }}</div>
                        <div style="font-size:0.8rem;color:var(--gray-500);">{{ $event['description'] }}</div>
                        @if(isset($event['detail']) && $event['detail']->treatment)
                        <div style="font-size:0.78rem;color:var(--gray-600);margin-top:0.3rem;">
                            <strong>Treatment:</strong> {{ $event['detail']->treatment }}
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-timeline"></i></div>
                    <h6>No medical history yet</h6>
                    <p>Your medical timeline will populate as you visit doctors.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
