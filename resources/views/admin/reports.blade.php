@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports')
@section('page-subtitle', 'System-wide analytics')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background: #eef2ff; color: #4f46e5;"><i class="fas fa-users"></i></div>
            <div><div class="label">Total Patients</div><div class="value">{{ $totalPatients }}</div></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background: #dbeafe; color: #2563eb;"><i class="fas fa-user-md"></i></div>
            <div><div class="label">Total Doctors</div><div class="value">{{ $totalDoctors }}</div></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background: #d1fae5; color: #059669;"><i class="fas fa-calendar-check"></i></div>
            <div><div class="label">Total Appointments</div><div class="value">{{ $totalAppointments }}</div></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background: #fef3c7; color: #d97706;"><i class="fas fa-dollar-sign"></i></div>
            <div><div class="label">Total Revenue</div><div class="value">${{ number_format($totalRevenue, 2) }}</div></div>
        </div>
    </div>
</div>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card-custom">
            <div class="card-header"><span>Appointment Statistics</span></div>
            <div class="card-body">
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Completed</span><span class="fw-semibold">{{ $completedAppointments }}</span></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Cancelled</span><span class="fw-semibold">{{ $cancelledAppointments }}</span></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-custom">
            <div class="card-header"><span>Billing Statistics</span></div>
            <div class="card-body">
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Total Revenue</span><span class="fw-semibold">${{ number_format($totalRevenue, 2) }}</span></div>
                <div class="d-flex justify-content-between py-2"><span class="text-muted">Unpaid Invoices</span><span class="fw-semibold">{{ $unpaidInvoices }}</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
