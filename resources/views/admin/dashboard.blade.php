@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')
@section('page-subtitle', 'System-wide analytics and control panel')
@section('content')
{{-- Hero Welcome --}}
<div class="welcome-hero fade-in" data-aos="fade-down">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>Good {{ now()->hour < 12 ? 'Morning' : (now()->hour < 17 ? 'Afternoon' : 'Evening') }}, {{ auth()->user()->name }} 👋</h2>
            <p>Welcome to your ClinicMS admin dashboard. Here's what's happening today.</p>
            <div class="hero-date"><i class="far fa-calendar-alt me-1"></i> {{ now()->format('l, F j, Y') }}</div>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('admin.appointments.index') }}" class="btn btn-premium btn-primary-premium btn-lg-premium">
                <i class="fas fa-calendar-plus"></i> Manage Appointments
            </a>
        </div>
    </div>
</div>

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="0">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background: linear-gradient(135deg, #eef2ff, #e0e7ff); color: #4f46e5;">
                <i class="fas fa-users"></i>
            </div>
            <div class="flex-grow-1">
                <div class="stat-label">Total Patients</div>
                <div class="stat-value"><span class="counter-value" data-target="{{ $totalPatients }}">0</span></div>
                <div class="stat-change up"><i class="fas fa-arrow-up me-1"></i>{{ $patientChange }}% vs last month</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="75">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #2563eb;">
                <i class="fas fa-user-md"></i>
            </div>
            <div class="flex-grow-1">
                <div class="stat-label">Total Doctors</div>
                <div class="stat-value"><span class="counter-value" data-target="{{ $totalDoctors }}">0</span></div>
                <div class="stat-footer">{{ \App\Models\Doctor::where('is_active', true)->count() }} active</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="150">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #059669;">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="flex-grow-1">
                <div class="stat-label">Total Appointments</div>
                <div class="stat-value"><span class="counter-value" data-target="{{ $totalAppointments }}">0</span></div>
                <div class="stat-change {{ $appointmentChange >= 0 ? 'up' : 'down' }}">
                    <i class="fas fa-{{ $appointmentChange >= 0 ? 'arrow-up' : 'arrow-down' }} me-1"></i>{{ abs($appointmentChange) }}% vs last month
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="225">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706;">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="flex-grow-1">
                <div class="stat-label">Monthly Revenue</div>
                <div class="stat-value">$<span class="counter-value" data-target="{{ intval($monthlyRevenue) }}">0</span></div>
                <div class="stat-change {{ $revenueChange >= 0 ? 'up' : 'down' }}">
                    <i class="fas fa-{{ $revenueChange >= 0 ? 'arrow-up' : 'arrow-down' }} me-1"></i>{{ abs($revenueChange) }}% vs last month
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8" data-aos="fade-up">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-chart-line"></i> Revenue Overview</span>
                <span class="badge badge-premium badge-completed">This Year</span>
            </div>
            <div class="card-body-custom">
                <canvas id="revenueChart" height="280"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-chart-pie"></i> Appointment Status</span>
            </div>
            <div class="card-body-custom text-center">
                <canvas id="statusChart" height="240"></canvas>
                <div class="row g-2 mt-3">
                    <div class="col-6"><small class="d-block text-muted" style="font-size:0.65rem;">Pending</small><strong>{{ $statusCounts['pending'] }}</strong></div>
                    <div class="col-6"><small class="d-block text-muted" style="font-size:0.65rem;">Confirmed</small><strong>{{ $statusCounts['confirmed'] }}</strong></div>
                    <div class="col-6"><small class="d-block text-muted" style="font-size:0.65rem;">Completed</small><strong>{{ $statusCounts['completed'] }}</strong></div>
                    <div class="col-6"><small class="d-block text-muted" style="font-size:0.65rem;">Cancelled</small><strong>{{ $statusCounts['cancelled'] }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Analytics Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
        <div class="card-custom">
            <div class="card-body-custom">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:linear-gradient(135deg,#eef2ff,#e0e7ff);color:#4f46e5;width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div>
                        <div class="stat-label" style="font-size:0.7rem;">Weekly Revenue</div>
                        <div class="stat-value" style="font-size:1.3rem;">${{ number_format($weeklyRevenue, 0) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="75">
        <div class="card-custom">
            <div class="card-body-custom">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);color:#059669;width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-calendar-week"></i>
                    </div>
                    <div>
                        <div class="stat-label" style="font-size:0.7rem;">This Week's Appointments</div>
                        <div class="stat-value" style="font-size:1.3rem;">{{ $weeklyAppointments }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
        <div class="card-custom">
            <div class="card-body-custom">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe);color:#2563eb;width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div>
                        <div class="stat-label" style="font-size:0.7rem;">New Patients This Month</div>
                        <div class="stat-value" style="font-size:1.3rem;">{{ $newPatientsThisMonth }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tables Row --}}
<div class="row g-3 mb-4">
    <div class="col-lg-7" data-aos="fade-up">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-clock"></i> Recent Appointments</span>
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-premium btn-ghost btn-sm-premium">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                    <table class="table table-premium mb-0">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAppointments as $apt)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="table-avatar" style="background: linear-gradient(135deg, #6366f1, #818cf8);">
                                            {{ substr($apt->patient->first_name ?? '?', 0, 1) }}{{ substr($apt->patient->last_name ?? '', 0, 1) }}
                                        </div>
                                        <span class="fw-semibold" style="color:var(--gray-700);font-size:0.8rem;">
                                            {{ $apt->patient->first_name ?? 'N/A' }} {{ $apt->patient->last_name ?? '' }}
                                        </span>
                                    </div>
                                </td>
                                <td>{{ $apt->doctor->user->name ?? 'N/A' }}</td>
                                <td>{{ $apt->appointment_date?->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge-premium badge-{{ $apt->status }}">
                                        <span class="status-dot {{ $apt->status === 'pending' ? 'yellow' : ($apt->status === 'confirmed' ? 'blue' : ($apt->status === 'completed' ? 'green' : 'red')) }}"></span>
                                        {{ ucfirst($apt->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="fas fa-calendar-times"></i></div>
                                        <h6>No appointments yet</h6>
                                        <p>Appointments will appear here once patients start booking.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-trophy"></i> Top Doctors</span>
            </div>
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                    <table class="table table-premium mb-0">
                        <thead>
                            <tr>
                                <th>Doctor</th>
                                <th>Specialty</th>
                                <th>Appts</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($doctors as $doc)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="table-avatar" style="background: linear-gradient(135deg, #10b981, #34d399);">
                                            {{ substr($doc->user->name ?? '?', 0, 1) }}
                                        </div>
                                        <span style="color:var(--gray-700);font-size:0.8rem;">{{ $doc->user->name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td>{{ $doc->specialty ?? 'N/A' }}</td>
                                <td><span class="badge-premium badge-completed">{{ $doc->appointments_count }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="3"><div class="empty-state py-3"><p class="mb-0">No doctors yet</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions + Recent Users --}}
<div class="row g-3">
    <div class="col-lg-4" data-aos="fade-up">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-bolt"></i> Quick Actions</span>
            </div>
            <div class="card-body-custom">
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('admin.doctors.create') }}" class="quick-action-card d-block">
                            <div class="qa-icon" style="background: linear-gradient(135deg, #eef2ff, #e0e7ff); color: #4f46e5;">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <div class="qa-title">Add Doctor</div>
                            <div class="qa-desc">Register new doctor</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.patients.index') }}" class="quick-action-card d-block">
                            <div class="qa-icon" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #059669;">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="qa-title">Patients</div>
                            <div class="qa-desc">View all patients</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.billing.create') }}" class="quick-action-card d-block">
                            <div class="qa-icon" style="background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706;">
                                <i class="fas fa-file-invoice"></i>
                            </div>
                            <div class="qa-title">New Invoice</div>
                            <div class="qa-desc">Create invoice</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.reports') }}" class="quick-action-card d-block">
                            <div class="qa-icon" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #2563eb;">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <div class="qa-title">Reports</div>
                            <div class="qa-desc">View analytics</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="75">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-users"></i> Recent Users</span>
            </div>
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                    <table class="table table-premium mb-0">
                        <thead>
                            <tr><th>User</th><th>Role</th><th>Joined</th></tr>
                        </thead>
                        <tbody>
                            @forelse($recentUsers as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="table-avatar" style="background: linear-gradient(135deg, #8b5cf6, #a78bfa);">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <span style="color:var(--gray-700);font-size:0.8rem;">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td><span class="badge-premium badge-active">{{ $user->roles->first()?->name ?? 'N/A' }}</span></td>
                                <td style="font-size:0.75rem;">{{ $user->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3"><div class="empty-state py-3"><p class="mb-0">No users</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="150">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-info-circle"></i> System Overview</span>
            </div>
            <div class="card-body-custom">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span style="font-size:0.82rem;color:var(--gray-500);">Today's Appointments</span>
                    <strong>{{ $todayAppointments }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span style="font-size:0.82rem;color:var(--gray-500);">Pending Appointments</span>
                    <strong>{{ $pendingAppointments }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span style="font-size:0.82rem;color:var(--gray-500);">Total Revenue</span>
                    <strong>${{ number_format($totalRevenue, 0) }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span style="font-size:0.82rem;color:var(--gray-500);">Total Invoices</span>
                    <strong>{{ $totalInvoices }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span style="font-size:0.82rem;color:var(--gray-500);">Unpaid Invoices</span>
                    <strong class="text-danger">{{ $unpaidInvoices }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            datasets: [{
                label: 'Revenue',
                data: @json($revenueData),
                borderColor: '#6366f1',
                backgroundColor: (ctx) => {
                    const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 280);
                    g.addColorStop(0, 'rgba(99,102,241,0.25)');
                    g.addColorStop(1, 'rgba(99,102,241,0.0)');
                    return g;
                },
                fill: true,
                tension: 0.45,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#6366f1',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                borderWidth: 2.5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { callback: v => '$' + v.toLocaleString() } },
                x: { grid: { display: false } }
            },
            interaction: { intersect: false, mode: 'index' }
        }
    });

    // Status Chart
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Confirmed', 'Completed', 'Cancelled'],
            datasets: [{
                data: [{{ $statusCounts['pending'] }}, {{ $statusCounts['confirmed'] }}, {{ $statusCounts['completed'] }}, {{ $statusCounts['cancelled'] }}],
                backgroundColor: ['#f59e0b', '#6366f1', '#10b981', '#ef4444'],
                borderWidth: 0,
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { display: false },
            }
        }
    });
});
</script>
@endpush