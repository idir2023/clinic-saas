@extends('layouts.app')
@section('title', 'My Prescriptions')
@section('page-title', 'My Prescriptions')
@section('page-subtitle', 'Your prescription history')
@section('content')
<div class="card-custom">
    <div class="card-header"><span>Prescriptions</span></div>
    <div class="card-body p-0">
        @forelse($prescriptions as $prescription)
        <div class="d-flex align-items-start gap-3 px-4 py-3 border-bottom" style="border-color:var(--gray-100);">
            <div class="stat-icon" style="background:var(--warning-bg);color:#b45309;width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-prescription"></i>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <strong style="font-size:0.88rem;color:var(--gray-800);">{{ $prescription->doctor->user->name ?? 'Doctor' }}</strong>
                        <span class="badge badge-premium badge-pending ms-2" style="font-size:0.6rem;">{{ $prescription->record_date?->format('M d, Y') }}</span>
                    </div>
                </div>
                <div style="font-size:0.85rem;color:var(--gray-600);margin-top:0.3rem;">{{ $prescription->prescription }}</div>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-prescription"></i></div>
            <h6>No prescriptions yet</h6>
            <p>Your doctor will provide prescriptions during your visits.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
