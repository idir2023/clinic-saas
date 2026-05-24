@extends('layouts.app')
@section('title', 'My Dashboard')
@section('page-title', 'Patient Dashboard')
@section('page-subtitle', 'Your health overview at a glance')
@section('content')
<div class="welcome-hero welcome-hero-patient fade-in" data-aos="fade-down">
    <div class="row align-items-center">
        <div class="col-md-7">
            <h2>Good {{ now()->hour < 12 ? 'Morning' : (now()->hour < 17 ? 'Afternoon' : 'Evening') }}, {{ auth()->user()->name }}</h2>
            <p>Welcome to your health dashboard. Manage appointments, view records, and stay on top of your care.</p>
            <div class="hero-date"><i class="far fa-calendar-alt me-1"></i> {{ now()->format('l, F j, Y') }}</div>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <a href="{{ route('patient.appointments.create') }}" class="btn btn-premium btn-primary-premium btn-lg-premium" style="background:rgba(255,255,255,0.2);box-shadow:none;">
                <i class="fas fa-plus-circle"></i> Book Appointment
            </a>
        </div>
    </div>
</div>

{{-- Next Appointment Highlight + Stats --}}
<div class="row g-3 mb-4">
    <div class="col-lg-5" data-aos="fade-up">
        @if($nextAppointment)
        <div class="card-custom" style="border-left: 4px solid var(--primary);">
            <div class="card-body-custom">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge-premium badge-{{ $nextAppointment->status }}">
                        <span class="status-dot {{ $nextAppointment->status === 'pending' ? 'yellow' : 'blue' }}"></span>
                        {{ ucfirst($nextAppointment->status) }}
                    </span>
                    <small style="color:var(--gray-400);font-size:0.7rem;">Next Appointment</small>
                </div>
                <h5 style="font-weight:700;color:var(--gray-900);margin-bottom:0.25rem;">
                    {{ $nextAppointment->doctor->user->name ?? 'N/A' }}
                </h5>
                <p style="color:var(--gray-500);font-size:0.85rem;margin-bottom:0.5rem;">
                    {{ $nextAppointment->doctor->specialty ?? 'General' }}
                </p>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <span style="font-size:0.85rem;color:var(--gray-600);">
                        <i class="far fa-calendar-alt me-1" style="color:var(--primary);"></i>
                        {{ $nextAppointment->appointment_date?->format('l, M d, Y') }}
                    </span>
                    <span style="font-size:0.85rem;color:var(--gray-600);">
                        <i class="far fa-clock me-1" style="color:var(--primary);"></i>
                        {{ $nextAppointment->appointment_time?->format('h:i A') }}
                    </span>
                </div>
            </div>
        </div>
        @else
        <div class="card-custom" style="border-left: 4px solid var(--primary);">
            <div class="card-body-custom text-center py-4">
                <div style="font-size:2.5rem;margin-bottom:0.75rem;opacity:0.3;"><i class="fas fa-calendar-plus"></i></div>
                <h6 style="color:var(--gray-500);">No upcoming appointments</h6>
                <p style="font-size:0.82rem;color:var(--gray-400);margin-bottom:1rem;">Book your first appointment today.</p>
                <a href="{{ route('patient.appointments.create') }}" class="btn btn-premium btn-primary-premium">
                    <i class="fas fa-plus-circle"></i> Book Now
                </a>
            </div>
        </div>
        @endif
    </div>
    <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div style="font-size:1.75rem;font-weight:700;color:var(--gray-900);letter-spacing:-0.03em;">
                        <span class="counter-value" data-target="{{ $appointmentsCount }}">0</span>
                    </div>
                    <div class="stat-label mt-1">Total Visits</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div style="font-size:1.75rem;font-weight:700;color:var(--gray-900);letter-spacing:-0.03em;">
                        <span class="counter-value" data-target="{{ $completedCount }}">0</span>
                    </div>
                    <div class="stat-label mt-1">Completed</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div style="font-size:1.75rem;font-weight:700;color:var(--gray-900);letter-spacing:-0.03em;">
                        <span class="counter-value" data-target="{{ $prescriptionsCount }}">0</span>
                    </div>
                    <div class="stat-label mt-1">Prescriptions</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Upcoming Appointments + Billing --}}
<div class="row g-3 mb-4">
    <div class="col-lg-6" data-aos="fade-up">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-calendar-alt"></i> Upcoming Appointments</span>
                <a href="{{ route('patient.appointments') }}" class="btn btn-premium btn-ghost btn-sm-premium">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body-custom p-0">
                @if($upcomingAppointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-premium mb-0">
                        <thead>
                            <tr><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingAppointments as $apt)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="table-avatar" style="background: linear-gradient(135deg, #0ea5e9, #38bdf8);">
                                            {{ substr($apt->doctor->user->name ?? '?', 0, 1) }}
                                        </div>
                                        <span style="font-size:0.8rem;">{{ $apt->doctor->user->name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td style="font-size:0.75rem;">{{ $apt->appointment_date?->format('M d, Y') }}</td>
                                <td style="font-size:0.75rem;">{{ $apt->appointment_time?->format('h:i A') }}</td>
                                <td>
                                    <span class="badge-premium badge-{{ $apt->status }}">
                                        <span class="status-dot {{ $apt->status === 'pending' ? 'yellow' : 'blue' }}"></span>
                                        {{ ucfirst($apt->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-calendar-check"></i></div>
                    <h6>No upcoming appointments</h6>
                    <p>Book a visit with your preferred doctor.</p>
                    <a href="{{ route('patient.appointments.create') }}" class="btn btn-premium btn-primary-premium btn-sm-premium mt-2">
                        <i class="fas fa-plus-circle"></i> Book Now
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-file-invoice-dollar"></i> Invoices</span>
                <a href="{{ route('patient.billing') }}" class="btn btn-premium btn-ghost btn-sm-premium">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body-custom p-0">
                @if($invoices->count() > 0)
                <div class="table-responsive">
                    <table class="table table-premium mb-0">
                        <thead>
                            <tr><th>Invoice #</th><th>Date</th><th>Amount</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach($invoices as $inv)
                            <tr>
                                <td><span style="font-size:0.8rem;font-weight:600;">#{{ $inv->id }}</span></td>
                                <td style="font-size:0.75rem;">{{ $inv->created_at->format('M d, Y') }}</td>
                                <td style="font-weight:600;">${{ number_format($inv->total, 2) }}</td>
                                <td>
                                    <span class="badge-premium badge-{{ $inv->status }}">
                                        {{ ucfirst($inv->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-file-invoice"></i></div>
                    <h6>No invoices yet</h6>
                    <p>Your billing history will appear here.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Bottom Row: Quick Links + Account Summary --}}
<div class="row g-3">
    <div class="col-lg-4" data-aos="fade-up">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-link"></i> Quick Links</span>
            </div>
            <div class="card-body-custom">
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('patient.appointments.create') }}" class="quick-action-card d-block">
                            <div class="qa-icon" style="background: linear-gradient(135deg, #eef2ff, #e0e7ff); color: #4f46e5;">
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <div class="qa-title">Book Appointment</div>
                            <div class="qa-desc">Schedule a visit</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('patient.medical-records') }}" class="quick-action-card d-block">
                            <div class="qa-icon" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #059669;">
                                <i class="fas fa-notes-medical"></i>
                            </div>
                            <div class="qa-title">Medical Records</div>
                            <div class="qa-desc">View health history</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('patient.prescriptions') }}" class="quick-action-card d-block">
                            <div class="qa-icon" style="background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706;">
                                <i class="fas fa-prescription"></i>
                            </div>
                            <div class="qa-title">Prescriptions</div>
                            <div class="qa-desc">View medications</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('patient.profile') }}" class="quick-action-card d-block">
                            <div class="qa-icon" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #2563eb;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="qa-title">My Profile</div>
                            <div class="qa-desc">Update details</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="75">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-credit-card"></i> Billing Summary</span>
            </div>
            <div class="card-body-custom">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span style="font-size:0.82rem;color:var(--gray-500);">Paid Invoices</span>
                    <strong class="text-success">{{ $paidInvoices }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span style="font-size:0.82rem;color:var(--gray-500);">Unpaid Invoices</span>
                    <strong class="text-danger">{{ $unpaidInvoices }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span style="font-size:0.82rem;color:var(--gray-500);">Total Bill</span>
                    <strong>${{ number_format($totalBill, 2) }}</strong>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="150">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-chart-pie"></i> Activity Summary</span>
            </div>
            <div class="card-body-custom text-center py-3">
                @php $hasActivity = ($appointmentsCount + $medicalRecordsCount + $prescriptionsCount) > 0; @endphp
                @if($hasActivity)
                <canvas id="patientActivityChart" height="160"></canvas>
                @else
                <div class="py-3">
                    <div style="font-size:2.5rem;color:var(--gray-200);margin-bottom:0.5rem;"><i class="fas fa-chart-pie"></i></div>
                    <p style="font-size:0.82rem;color:var(--gray-400);">No activity data yet. Start by booking an appointment.</p>
                </div>
                @endif
                <div class="row g-2 mt-2">
                    <div class="col-4">
                        <small class="d-block text-muted" style="font-size:0.65rem;">Appointments</small>
                        <strong>{{ $appointmentsCount }}</strong>
                    </div>
                    <div class="col-4">
                        <small class="d-block text-muted" style="font-size:0.65rem;">Medical Records</small>
                        <strong>{{ $medicalRecordsCount }}</strong>
                    </div>
                    <div class="col-4">
                        <small class="d-block text-muted" style="font-size:0.65rem;">Prescriptions</small>
                        <strong>{{ $prescriptionsCount }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
$(function() {
    var canvas = document.getElementById('patientActivityChart');
    if (canvas && typeof Chart !== 'undefined') {
        try {
            new Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels: ['Appointments', 'Medical Records', 'Prescriptions'],
                    datasets: [{
                        data: [{{ $appointmentsCount }}, {{ $medicalRecordsCount }}, {{ $prescriptionsCount }}],
                        backgroundColor: ['#6366f1', '#10b981', '#f59e0b'],
                        borderWidth: 0,
                        hoverOffset: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: { legend: { display: false } }
                }
            });
        } catch(e) {}
    }
});
</script>
@endpush