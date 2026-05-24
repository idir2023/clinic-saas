@extends('layouts.app')
@section('title', 'Analytics')
@section('page-title', 'Analytics & Reports')
@section('page-subtitle', 'Data-driven insights for your clinic')
@section('content')

<div class="row g-3 mb-4" data-aos="fade-up">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:linear-gradient(135deg,#eef2ff,#e0e7ff);color:#4f46e5;"><i class="fas fa-users"></i></div>
            <div>
                <div class="stat-label">Total Patients</div>
                <div class="stat-value">{{ $stats['total_patients'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);color:#059669;"><i class="fas fa-user-md"></i></div>
            <div>
                <div class="stat-label">Total Doctors</div>
                <div class="stat-value">{{ $stats['total_doctors'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:linear-gradient(135deg,#fef3c7,#fde68a);color:#d97706;"><i class="fas fa-calendar-check"></i></div>
            <div>
                <div class="stat-label">Appointments</div>
                <div class="stat-value">{{ $stats['total_appointments'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe);color:#2563eb;"><i class="fas fa-dollar-sign"></i></div>
            <div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">${{ number_format($stats['total_revenue'], 2) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4" data-aos="fade-up">
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header-custom"><span class="card-title"><i class="fas fa-chart-line me-2"></i> Revenue Overview</span></div>
            <div class="card-body-custom">
                <canvas id="revenueChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-custom">
            <div class="card-header-custom"><span class="card-title"><i class="fas fa-chart-donut me-2"></i> Appointment Status</span></div>
            <div class="card-body-custom">
                <canvas id="appointmentChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4" data-aos="fade-up">
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header-custom"><span class="card-title"><i class="fas fa-chart-bar me-2"></i> Monthly Appointments</span></div>
            <div class="card-body-custom">
                <canvas id="monthlyAppointmentsChart" height="180"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card-custom">
            <div class="card-header-custom"><span class="card-title"><i class="fas fa-clock me-2"></i> Peak Hours</span></div>
            <div class="card-body-custom p-0">
                @forelse($peakHours as $hour)
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom" style="border-color:var(--gray-100);">
                    <span style="font-size:0.8rem;color:var(--gray-600);">{{ $hour['hour'] }}</span>
                    <div class="d-flex align-items-center gap-2">
                        <div class="progress" style="width:100px;height:6px;border-radius:3px;background:var(--gray-100);">
                            <div class="progress-bar" style="width:{{ min(100, ($hour['count'] / max($peakHours[0]['count'] ?? 1, 1)) * 100) }}%;background:var(--primary);border-radius:3px;"></div>
                        </div>
                        <span class="badge-premium badge-confirmed" style="font-size:0.6rem;">{{ $hour['count'] }}</span>
                    </div>
                </div>
                @empty
                <div class="empty-state"><div class="empty-icon"><i class="fas fa-clock"></i></div><h6>No data</h6></div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card-custom">
            <div class="card-header-custom"><span class="card-title"><i class="fas fa-trophy me-2"></i> Top Doctors</span></div>
            <div class="card-body-custom p-0">
                @forelse($topDoctors as $i => $doc)
                <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom" style="border-color:var(--gray-100);">
                    <div style="width:24px;height:24px;border-radius:50%;background:{{ ['#f59e0b','#6366f1','#10b981','#3b82f6','#8b5cf6'][$i] }};color:#fff;display:flex;align-items:center;justify-content:center;font-size:0.65rem;font-weight:600;">{{ $i + 1 }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold" style="font-size:0.8rem;color:var(--gray-700);">{{ $doc['name'] }}</div>
                        <div style="font-size:0.68rem;color:var(--gray-400);">{{ $doc['specialty'] }}</div>
                    </div>
                    <span class="badge-premium badge-completed" style="font-size:0.6rem;">{{ $doc['completed_count'] }} done</span>
                </div>
                @empty
                <div class="empty-state"><div class="empty-icon"><i class="fas fa-trophy"></i></div><h6>No data</h6></div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-3" data-aos="fade-up">
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header-custom"><span class="card-title"><i class="fas fa-calendar-week me-2"></i> Weekly Appointments</span></div>
            <div class="card-body-custom">
                <canvas id="weeklyChart" height="150"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header-custom"><span class="card-title"><i class="fas fa-venus-mars me-2"></i> Patient Demographics</span></div>
            <div class="card-body-custom">
                <div class="row g-3 text-center">
                    <div class="col-4">
                        <div style="font-size:1.8rem;font-weight:700;color:#3b82f6;">{{ $patientStats['gender_distribution']['male'] }}</div>
                        <div style="font-size:0.72rem;color:var(--gray-400);">Male</div>
                    </div>
                    <div class="col-4">
                        <div style="font-size:1.8rem;font-weight:700;color:#ec4899;">{{ $patientStats['gender_distribution']['female'] }}</div>
                        <div style="font-size:0.72rem;color:var(--gray-400);">Female</div>
                    </div>
                    <div class="col-4">
                        <div style="font-size:1.8rem;font-weight:700;color:#8b5cf6;">{{ $patientStats['gender_distribution']['other'] }}</div>
                        <div style="font-size:0.72rem;color:var(--gray-400);">Other</div>
                    </div>
                </div>
                <div class="mt-3 d-flex justify-content-between px-2">
                    <div><span class="badge-premium badge-completed" style="font-size:0.6rem;">{{ $patientStats['new_this_month'] }} new this month</span></div>
                    <div><span class="badge-premium badge-confirmed" style="font-size:0.6rem;">{{ $patientStats['active'] }} active</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const colors = { primary: '#6366f1', success: '#10b981', warning: '#f59e0b', danger: '#ef4444', info: '#3b82f6' };

new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($revenueStats['monthly'], 'month')) !!},
        datasets: [{
            label: 'Revenue',
            data: {!! json_encode(array_column($revenueStats['monthly'], 'revenue')) !!},
            borderColor: colors.primary,
            backgroundColor: 'rgba(99,102,241,0.1)',
            fill: true,
            tension: 0.4,
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('appointmentChart'), {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Confirmed', 'Completed', 'Cancelled'],
        datasets: [{
            data: [{{ $appointmentStats['pending'] }}, {{ $appointmentStats['confirmed'] }}, {{ $appointmentStats['completed'] }}, {{ $appointmentStats['cancelled'] }}],
            backgroundColor: [colors.warning, colors.primary, colors.success, colors.danger],
            borderWidth: 0,
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('monthlyAppointmentsChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_column($monthlyAppointments, 'month')) !!},
        datasets: [
            { label: 'Total', data: {!! json_encode(array_column($monthlyAppointments, 'count')) !!}, backgroundColor: colors.primary },
            { label: 'Completed', data: {!! json_encode(array_column($monthlyAppointments, 'completed')) !!}, backgroundColor: colors.success },
        ]
    },
    options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('weeklyChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_column($weeklyAppointments, 'day')) !!},
        datasets: [
            { label: 'Total', data: {!! json_encode(array_column($weeklyAppointments, 'count')) !!}, backgroundColor: colors.primary },
            { label: 'Completed', data: {!! json_encode(array_column($weeklyAppointments, 'completed')) !!}, backgroundColor: colors.success },
        ]
    },
    options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
</script>
@endpush
