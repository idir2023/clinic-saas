@extends('layouts.app')
@section('title', 'Doctor Dashboard')
@section('page-title', 'Doctor Dashboard')
@section('page-subtitle', 'Your schedule and patient overview')
@section('content')

{{-- Welcome Header --}}
<div class="welcome-hero welcome-hero-doctor fade-in" data-aos="fade-down">
    <div class="row align-items-center">
        <div class="col-md-7">
            <div class="d-flex align-items-center gap-3 mb-1">
                <span class="badge-premium" style="background:rgba(255,255,255,0.2);color:#fff;font-size:0.65rem;padding:0.2rem 0.6rem;">
                    <span class="status-dot" style="background:#34d399;width:6px;height:6px;"></span>
                    {{ $todayCount > 0 ? $todayCount.' appointment'.($todayCount>1?'s':'') : 'No appointments' }} today
                </span>
            </div>
            <h2>Good {{ $greeting }}, Dr. {{ auth()->user()->name }}</h2>
            <p class="mb-1">Here's what's happening with your practice today.</p>
            <div class="hero-date"><i class="far fa-calendar-alt me-1"></i> {{ $todayDateFormatted }}</div>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <a href="{{ route('doctor.schedule') }}" class="btn btn-premium btn-lg-premium" style="background:rgba(255,255,255,0.15);border:1.5px solid rgba(255,255,255,0.3);box-shadow:none;color:#fff;">
                <i class="fas fa-calendar-alt me-1"></i> Full Schedule
            </a>
            <a href="{{ route('doctor.appointments') }}" class="btn btn-premium btn-lg-premium ms-2" style="background:rgba(255,255,255,0.15);border:1.5px solid rgba(255,255,255,0.3);box-shadow:none;color:#fff;">
                <i class="fas fa-list me-1"></i> All Appointments
            </a>
        </div>
    </div>
</div>

{{-- Stats Cards --}}
<div class="row g-3 mb-4" data-aos="fade-up" data-aos-delay="50">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);color:#059669;">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div>
                <div class="stat-label">Today's Appointments</div>
                <div class="stat-value"><span class="counter-value" data-target="{{ $todayCount }}">0</span></div>
                <div class="stat-footer d-flex gap-2">
                    <span><span class="status-dot orange"></span>{{ $todayStatusCounts['pending'] }} pending</span>
                    <span><span class="status-dot blue"></span>{{ $todayStatusCounts['confirmed'] }} confirmed</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:linear-gradient(135deg,#eef2ff,#e0e7ff);color:#4f46e5;">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <div class="stat-label">Total Patients</div>
                <div class="stat-value"><span class="counter-value" data-target="{{ $totalPatients }}">0</span></div>
                <div class="stat-footer">Unique patients under your care</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:linear-gradient(135deg,#fef3c7,#fde68a);color:#d97706;">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div>
                <div class="stat-label">Pending</div>
                <div class="stat-value"><span class="counter-value" data-target="{{ $pendingAppointments }}">0</span></div>
                <div class="stat-footer">Awaiting confirmation</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe);color:#2563eb;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <div class="stat-label">Completed</div>
                <div class="stat-value"><span class="counter-value" data-target="{{ $completedAppointments }}">0</span></div>
                <div class="stat-footer">{{ $totalAppointmentsAll }} total all time</div>
            </div>
        </div>
    </div>
</div>

{{-- Main Row: Schedule + Upcoming --}}
<div class="row g-3 mb-4">
    <div class="col-lg-7" data-aos="fade-up">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-clock"></i> Today's Schedule</span>
                <span class="badge-premium badge-{{ $todayCount > 0 ? 'confirmed' : 'pending' }}">{{ $todayCount }} today</span>
            </div>
            <div class="card-body-custom p-0">
                @if($todayAppointments->count() > 0)
                <div class="p-3">
                    @foreach($todayAppointments as $apt)
                    @php
                        $statusColors = ['pending'=>'#f59e0b','confirmed'=>'#6366f1','completed'=>'#10b981','cancelled'=>'#ef4444'];
                        $borderColor = $statusColors[$apt->status] ?? '#6366f1';
                    @endphp
                    <div class="d-flex align-items-start gap-3 py-2 px-2 rounded-3 mb-1" style="border-left:3px solid {{ $borderColor }};background:var(--gray-50);">
                        <div style="min-width:65px;text-align:center;">
                            <div style="font-size:0.75rem;font-weight:600;color:var(--gray-500);">{{ $apt->appointment_time?->format('h:i A') }}</div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold" style="font-size:0.88rem;color:var(--gray-800);">{{ $apt->patient->first_name }} {{ $apt->patient->last_name }}</div>
                            @if($apt->type)
                            <div style="font-size:0.72rem;color:var(--gray-400);">{{ $apt->type }}</div>
                            @endif
                        </div>
                        <div>
                            <span class="badge-premium badge-{{ $apt->status }}">
                                <span class="status-dot {{ $apt->status === 'pending' ? 'orange' : ($apt->status === 'confirmed' ? 'blue' : ($apt->status === 'completed' ? 'green' : 'red')) }}"></span>
                                {{ ucfirst($apt->status) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-calendar-day"></i></div>
                    <h6>No appointments today</h6>
                    <p>Your schedule is clear. Have a great day!</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-5" data-aos="fade-up" data-aos-delay="75">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-calendar-week"></i> Upcoming</span>
                <a href="{{ route('doctor.appointments') }}" class="btn btn-premium btn-ghost btn-sm-premium">View All</a>
            </div>
            <div class="card-body-custom p-0">
                @if($upcomingAppointments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-premium mb-0">
                        <thead>
                            <tr><th>Patient</th><th>Date</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingAppointments as $apt)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="table-avatar" style="background:linear-gradient(135deg,#14b8a6,#2dd4bf);">
                                            {{ substr($apt->patient->first_name ?? '?',0,1) }}{{ substr($apt->patient->last_name ?? '',0,1) }}
                                        </div>
                                        <span class="fw-semibold" style="font-size:0.8rem;color:var(--gray-700);">{{ $apt->patient->first_name }} {{ $apt->patient->last_name }}</span>
                                    </div>
                                </td>
                                <td style="font-size:0.75rem;">{{ $apt->appointment_date?->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge-premium badge-{{ $apt->status }}">
                                        <span class="status-dot {{ $apt->status === 'pending' ? 'orange' : ($apt->status === 'confirmed' ? 'blue' : 'green') }}"></span>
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
                    <div class="empty-icon"><i class="fas fa-calendar-plus"></i></div>
                    <h6>No upcoming appointments</h6>
                    <p>Future bookings will appear here.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Bottom Row: Recent Patients + Quick Actions + Notifications --}}
<div class="row g-3">
    <div class="col-lg-6" data-aos="fade-up">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-user-injured"></i> Recent Patients</span>
                <a href="{{ route('doctor.patients') }}" class="btn btn-premium btn-ghost btn-sm-premium">View All</a>
            </div>
            <div class="card-body-custom p-0">
                @if($recentPatients->count() > 0)
                <div class="table-responsive">
                    <table class="table table-premium mb-0">
                        <thead>
                            <tr><th>Patient</th><th>Last Visit</th><th>Total Visits</th><th></th></tr>
                        </thead>
                        <tbody>
                            @foreach($recentPatients as $p)
                            @php $lastApt = $p->appointments->first(); @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="table-avatar" style="background:linear-gradient(135deg,#6366f1,#818cf8);">
                                            {{ substr($p->first_name,0,1) }}{{ substr($p->last_name,0,1) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold" style="font-size:0.8rem;color:var(--gray-700);">{{ $p->first_name }} {{ $p->last_name }}</div>
                                            <div style="font-size:0.68rem;color:var(--gray-400);">{{ $p->phone ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size:0.75rem;">{{ $lastApt?->appointment_date?->format('M d, Y') ?? 'N/A' }}</td>
                                <td><span class="badge-premium badge-completed" style="font-size:0.65rem;">{{ $p->appointments->count() }} visits</span></td>
                                <td>
                                    <a href="{{ route('doctor.patients.show', $p) }}" class="btn btn-soft-info btn-sm" title="View Profile">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-users"></i></div>
                    <h6>No patients yet</h6>
                    <p>Patients you treat will appear here.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-3" data-aos="fade-up" data-aos-delay="75">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-bolt"></i> Quick Actions</span>
            </div>
            <div class="card-body-custom">
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('doctor.appointments') }}" class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:var(--primary-bg);transition:var(--transition);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform=''">
                        <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#eef2ff,#e0e7ff);color:#4f46e5;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div>
                            <div class="fw-semibold" style="font-size:0.82rem;color:var(--gray-700);">Appointments</div>
                            <div style="font-size:0.68rem;color:var(--gray-400);">Manage schedule</div>
                        </div>
                    </a>
                    <a href="{{ route('doctor.patients') }}" class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:var(--success-bg);transition:var(--transition);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform=''">
                        <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#d1fae5,#a7f3d0);color:#059669;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <div class="fw-semibold" style="font-size:0.82rem;color:var(--gray-700);">My Patients</div>
                            <div style="font-size:0.68rem;color:var(--gray-400);">View patient list</div>
                        </div>
                    </a>
                    <a href="{{ route('doctor.schedule') }}" class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:var(--warning-bg);transition:var(--transition);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform=''">
                        <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#fef3c7,#fde68a);color:#d97706;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <div class="fw-semibold" style="font-size:0.82rem;color:var(--gray-700);">My Schedule</div>
                            <div style="font-size:0.68rem;color:var(--gray-400);">Set availability</div>
                        </div>
                    </a>
                    <a href="{{ route('doctor.profile') }}" class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:var(--info-bg);transition:var(--transition);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform=''">
                        <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#dbeafe,#bfdbfe);color:#2563eb;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div>
                            <div class="fw-semibold" style="font-size:0.82rem;color:var(--gray-700);">Profile</div>
                            <div style="font-size:0.68rem;color:var(--gray-400);">Update your info</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3" data-aos="fade-up" data-aos-delay="150">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-bell"></i> Notifications</span>
            </div>
            <div class="card-body-custom p-0">
                @php
                    $notifications = collect();
                    if ($pendingAppointments > 0) {
                        $notifications->push(['icon'=>'fa-hourglass-half','iconBg'=>'var(--warning-bg)','iconColor'=>'#d97706','text'=>"$pendingAppointments pending appointment".($pendingAppointments>1?'s':'').' requiring action','time'=>'Now']);
                    }
                    if ($todayCount > 0) {
                        $notifications->push(['icon'=>'fa-calendar-day','iconBg'=>'var(--success-bg)','iconColor'=>'#059669','text'=>"$todayCount appointment".($todayCount>1?'s':'').' scheduled for today','time'=>'Today']);
                    }
                    $notifications->push(['icon'=>'fa-clock','iconBg'=>'var(--primary-bg)','iconColor'=>'#4f46e5','text'=>'Clinic closes at 6:00 PM','time'=>'End of day']);
                @endphp
                @if($notifications->count() > 0)
                    @foreach($notifications as $notif)
                    <div class="d-flex align-items-start gap-3 px-3 py-3 border-bottom" style="border-color:var(--gray-100);">
                        <div style="width:34px;height:34px;border-radius:50%;background:{{ $notif['iconBg'] }};color:{{ $notif['iconColor'] }};display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:0.75rem;">
                            <i class="fas {{ $notif['icon'] }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div style="font-size:0.8rem;color:var(--gray-600);">{{ $notif['text'] }}</div>
                            <div style="font-size:0.65rem;color:var(--gray-400);margin-top:0.15rem;">{{ $notif['time'] }}</div>
                        </div>
                    </div>
                    @endforeach
                @else
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-bell-slash"></i></div>
                    <h6>All clear</h6>
                    <p>No new notifications.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Performance Summary Row --}}
<div class="row g-3 mt-3" data-aos="fade-up" data-aos-delay="100">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-chart-bar"></i> Performance Summary</span>
            </div>
            <div class="card-body-custom">
                <div class="row g-3">
                    <div class="col-md-3 col-6">
                        <div class="text-center p-2">
                            <div class="text-muted" style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.04em;">This Week</div>
                            <div style="font-size:1.5rem;font-weight:700;color:var(--gray-800);">{{ $thisWeekCount }}</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-center p-2">
                            <div class="text-muted" style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.04em;">Total Patients</div>
                            <div style="font-size:1.5rem;font-weight:700;color:var(--gray-800);">{{ $totalPatients }}</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-center p-2">
                            <div class="text-muted" style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.04em;">Completion Rate</div>
                            <div style="font-size:1.5rem;font-weight:700;color:var(--gray-800);">
                                {{ $totalAppointmentsAll > 0 ? round(($completedAppointments / $totalAppointmentsAll) * 100) : 0 }}%
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-center p-2">
                            <div class="text-muted" style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.04em;">Cancelled</div>
                            <div style="font-size:1.5rem;font-weight:700;color:var(--gray-800);">{{ $cancelledCount }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection