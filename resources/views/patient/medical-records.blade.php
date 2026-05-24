@extends('layouts.app')
@section('title', 'My Medical Records')
@section('page-title', 'My Medical Records')
@section('page-subtitle', 'Your medical history')
@section('content')
<div class="card-custom">
    <div class="card-header"><span>Medical Records</span></div>
    <div class="card-body p-0">
        @forelse($records as $record)
        <div class="d-flex align-items-start gap-3 px-4 py-3 border-bottom" style="border-color:var(--gray-100);">
            <div class="stat-icon" style="background:var(--primary-bg);color:var(--primary);width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-notes-medical"></i>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <strong style="font-size:0.88rem;color:var(--gray-800);">{{ $record->doctor->user->name ?? 'Doctor' }}</strong>
                        <span class="badge badge-premium badge-completed ms-2" style="font-size:0.6rem;">{{ $record->record_date?->format('M d, Y') }}</span>
                    </div>
                </div>
                @if($record->diagnosis)
                <div style="font-size:0.82rem;color:var(--gray-600);margin-top:0.3rem;"><span class="fw-semibold">Diagnosis:</span> {{ $record->diagnosis }}</div>
                @endif
                @if($record->treatment)
                <div style="font-size:0.82rem;color:var(--gray-600);"><span class="fw-semibold">Treatment:</span> {{ $record->treatment }}</div>
                @endif
                @if($record->prescription)
                <div style="font-size:0.82rem;color:var(--gray-600);"><span class="fw-semibold">Prescription:</span> {{ $record->prescription }}</div>
                @endif
            </div>
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-notes-medical"></i></div>
            <h6>No medical records yet</h6>
            <p>Your medical records will appear here after your first visit.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
