@extends('layouts.app')
@section('title', 'Patient Timeline')
@section('page-title', 'Medical History Timeline')
@section('page-subtitle', $patient->first_name . ' ' . $patient->last_name)
@section('content')

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-custom">
            <div class="card-header-custom"><span class="card-title"><i class="fas fa-user me-2"></i> Patient Info</span></div>
            <div class="card-body-custom">
                <div class="text-center mb-3">
                    <div class="table-avatar" style="width:64px;height:64px;font-size:1.4rem;margin:0 auto;background:linear-gradient(135deg,#6366f1,#818cf8);">
                        {{ substr($patient->first_name,0,1) }}{{ substr($patient->last_name,0,1) }}
                    </div>
                    <h5 class="mt-2 mb-0">{{ $patient->first_name }} {{ $patient->last_name }}</h5>
                    <small style="color:var(--gray-400);">{{ $patient->email }}</small>
                </div>
                <div class="d-flex flex-column gap-1">
                    @if($patient->phone)<div style="font-size:0.78rem;"><i class="fas fa-phone me-2" style="width:16px;color:var(--gray-400);"></i>{{ $patient->phone }}</div>@endif
                    @if($patient->gender)<div style="font-size:0.78rem;"><i class="fas fa-venus-mars me-2" style="width:16px;color:var(--gray-400);"></i>{{ ucfirst($patient->gender) }}</div>@endif
                    @if($patient->blood_group)<div style="font-size:0.78rem;"><i class="fas fa-tint me-2" style="width:16px;color:var(--gray-400);"></i>{{ $patient->blood_group }}</div>@endif
                    @if($patient->date_of_birth)<div style="font-size:0.78rem;"><i class="fas fa-birthday-cake me-2" style="width:16px;color:var(--gray-400);"></i>{{ $patient->date_of_birth->format('M d, Y') }}</div>@endif
                </div>
                <hr>
                <a href="{{ route('admin.patients.pdf', $patient) }}" class="btn btn-premium btn-sm-premium w-100">
                    <i class="fas fa-file-pdf me-1"></i> Download Full Report
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header-custom"><span class="card-title"><i class="fas fa-timeline me-2"></i> Medical Timeline</span></div>
            <div class="card-body-custom">
                @php
                    $allEvents = collect();
                    foreach ($patient->appointments as $apt) {
                        $allEvents->push(['type'=>'appointment','date'=>$apt->appointment_date,'title'=>'Appointment with Dr. '.($apt->doctor->user->name ?? 'N/A'),'description'=>'Status: '.ucfirst($apt->status),'color'=>$apt->status === 'completed' ? '#10b981' : '#6366f1','icon'=>'fas fa-calendar-check']);
                    }
                    foreach ($patient->medicalRecords as $record) {
                        $allEvents->push(['type'=>'record','date'=>$record->record_date,'title'=>'Medical Record','description'=>($record->diagnosis ? 'Diagnosis: '.$record->diagnosis : 'Checkup'),'color'=>'#3b82f6','icon'=>'fas fa-notes-medical','detail'=>$record]);
                        if ($record->prescription) {
                            $allEvents->push(['type'=>'prescription','date'=>$record->record_date,'title'=>'Prescription','description'=>$record->prescription,'color'=>'#8b5cf6','icon'=>'fas fa-prescription']);
                        }
                    }
                    $allEvents = $allEvents->sortByDesc('date');
                @endphp

                @if($allEvents->count() > 0)
                <div class="timeline-container position-relative" style="padding-left:30px;">
                    <div style="position:absolute;left:11px;top:0;bottom:0;width:2px;background:var(--gray-200);"></div>
                    @foreach($allEvents as $event)
                    <div class="timeline-item position-relative mb-4" style="padding-left:20px;">
                        <div style="position:absolute;left:-26px;top:4px;width:26px;height:26px;border-radius:50%;background:{{ $event['color'] }};color:#fff;display:flex;align-items:center;justify-content:center;font-size:0.6rem;z-index:1;box-shadow:0 0 0 4px white;">
                            <i class="{{ $event['icon'] }}"></i>
                        </div>
                        <div style="font-size:0.72rem;color:var(--gray-400);">{{ \Carbon\Carbon::parse($event['date'])->format('M d, Y') }}</div>
                        <div class="fw-semibold" style="font-size:0.88rem;">{{ $event['title'] }}</div>
                        <div style="font-size:0.8rem;color:var(--gray-500);">{{ $event['description'] }}</div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state"><div class="empty-icon"><i class="fas fa-timeline"></i></div><h6>No medical history</h6></div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
