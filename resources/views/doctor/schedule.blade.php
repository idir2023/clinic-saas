@extends('layouts.app')
@section('title', 'My Schedule')
@section('page-title', 'My Schedule')
@section('page-subtitle', 'Manage your appointments and working hours')
@push('styles')
<style>
:root {
    --cal-border: #e2e8f0;
    --cal-bg: #fff;
    --cal-header-bg: #f8fafc;
    --cal-today-bg: #eef2ff;
    --cal-time-color: #64748b;
}
.calendar-container { background: var(--cal-bg); border-radius: 16px; border: 1px solid var(--cal-border); overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
.calendar-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--cal-border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; }
.calendar-nav { display: flex; align-items: center; gap: 0.75rem; }
.calendar-nav .nav-btn { width: 36px; height: 36px; border-radius: 10px; border: 1px solid var(--cal-border); background: var(--cal-bg); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; color: #475569; }
.calendar-nav .nav-btn:hover { background: #f1f5f9; border-color: #94a3b8; }
.calendar-nav .date-label { font-weight: 600; font-size: 1.1rem; color: #0f172a; min-width: 200px; text-align: center; }
.view-tabs { display: flex; gap: 4px; background: #f1f5f9; padding: 4px; border-radius: 10px; }
.view-tab { padding: 6px 16px; border-radius: 8px; border: none; background: transparent; font-weight: 500; font-size: 0.85rem; color: #64748b; cursor: pointer; transition: all 0.2s; }
.view-tab.active { background: var(--cal-bg); color: #4f46e5; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
.view-tab:hover:not(.active) { color: #334155; }
.view-tab .badge-count { display: inline-flex; align-items: center; justify-content: center; min-width: 18px; height: 18px; border-radius: 9px; font-size: 0.65rem; font-weight: 600; padding: 0 5px; margin-left: 4px; background: #4f46e5; color: #fff; }

/* Filter bar */
.filter-bar { padding: 1rem 1.5rem; border-bottom: 1px solid var(--cal-border); display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center; }
.filter-bar select, .filter-bar input { border: 1px solid var(--cal-border); border-radius: 8px; padding: 0.4rem 0.75rem; font-size: 0.85rem; color: #334155; background: var(--cal-bg); }
.filter-bar select:focus, .filter-bar input:focus { outline: none; border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,0.1); }
.filter-bar .filter-label { font-size: 0.8rem; font-weight: 500; color: #64748b; margin-right: 0.25rem; }

/* Legend */
.calendar-legend { display: flex; gap: 1rem; padding: 0.75rem 1.5rem; border-bottom: 1px solid var(--cal-border); flex-wrap: wrap; }
.legend-item { display: flex; align-items: center; gap: 0.4rem; font-size: 0.78rem; font-weight: 500; color: #475569; }
.legend-dot { width: 10px; height: 10px; border-radius: 50%; }

/* Calendar grid */
.calendar-body { position: relative; overflow: auto; }
.calendar-grid { display: grid; min-width: 100%; }

/* Day view */
.day-view { display: grid; grid-template-columns: 60px 1fr; }
.time-column { border-right: 1px solid var(--cal-border); }
.time-slot { height: 48px; border-bottom: 1px solid #f1f5f9; padding: 0 8px; display: flex; align-items: flex-start; justify-content: flex-end; font-size: 0.75rem; color: var(--cal-time-color); font-weight: 500; padding-top: -8px; position: relative; }
.appointments-column { position: relative; min-height: 576px; }
.appt-block { position: absolute; left: 4px; right: 4px; border-radius: 8px; padding: 4px 8px; cursor: pointer; overflow: hidden; transition: all 0.2s; z-index: 2; min-height: 24px; }
.appt-block:hover { transform: scale(1.02); z-index: 5; box-shadow: 0 4px 12px rgba(0,0,0,0.12); }
.appt-block .appt-time { font-size: 0.7rem; font-weight: 600; opacity: 0.85; }
.appt-block .appt-patient { font-size: 0.8rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.appt-block .appt-type { font-size: 0.65rem; opacity: 0.75; }

/* Status colors */
.appt-confirmed { background: #dcfce7; color: #166534; border-left: 3px solid #16a34a; }
.appt-pending { background: #fef3c7; color: #92400e; border-left: 3px solid #f59e0b; }
.appt-completed { background: #dbeafe; color: #1e40af; border-left: 3px solid #2563eb; }
.appt-cancelled { background: #fee2e2; color: #991b1b; border-left: 3px solid #dc2626; }
.appt-emergency { background: #f3e8ff; color: #6b21a8; border-left: 3px solid #9333ea; }

/* Current time indicator */
.current-time-line { position: absolute; left: 0; right: 0; height: 2px; background: #ef4444; z-index: 10; pointer-events: none; }
.current-time-line::before { content: ''; position: absolute; left: -4px; top: -4px; width: 10px; height: 10px; border-radius: 50%; background: #ef4444; }

/* Week view */
.week-view { display: grid; grid-template-columns: 50px repeat(7, 1fr); }
.week-header { text-align: center; padding: 10px 4px; border-bottom: 1px solid var(--cal-border); font-weight: 600; font-size: 0.8rem; color: #64748b; background: var(--cal-header-bg); }
.week-header.today { color: #4f46e5; background: var(--cal-today-bg); }
.week-header .day-num { display: block; font-size: 1.2rem; margin-top: 2px; }
.week-cell { min-height: 48px; border-bottom: 1px solid #f1f5f9; border-right: 1px solid #f1f5f9; position: relative; padding: 2px; }
.week-cell.today { background: var(--cal-today-bg); }
.week-appt { font-size: 0.7rem; padding: 2px 4px; border-radius: 4px; margin-bottom: 2px; cursor: pointer; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; transition: all 0.2s; }
.week-appt:hover { transform: translateX(2px); }

/* Month view */
.month-grid { display: grid; grid-template-columns: repeat(7, 1fr); }
.month-header { text-align: center; padding: 10px 4px; font-weight: 600; font-size: 0.8rem; color: #64748b; background: var(--cal-header-bg); border-bottom: 1px solid var(--cal-border); }
.month-cell { min-height: 90px; border-bottom: 1px solid #f1f5f9; border-right: 1px solid #f1f5f9; padding: 6px; cursor: pointer; transition: background 0.2s; }
.month-cell:hover { background: #f8fafc; }
.month-cell.other-month { opacity: 0.35; }
.month-cell.today { background: var(--cal-today-bg); }
.month-cell .day-number { font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 4px; }
.month-cell.today .day-number { color: #4f46e5; }
.month-appt-dot { display: inline-block; width: 6px; height: 6px; border-radius: 50%; margin-right: 3px; }
.month-appt-label { font-size: 0.65rem; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; cursor: pointer; padding: 1px 4px; border-radius: 3px; margin-bottom: 1px; }
.month-appt-label:hover { opacity: 0.8; }

/* Hover popup */
.appt-popup { position: fixed; z-index: 9999; background: #fff; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.12), 0 0 0 1px rgba(0,0,0,0.04); padding: 12px 16px; min-width: 200px; display: none; pointer-events: none; }
.appt-popup.show { display: block; }
.appt-popup .popup-header { font-weight: 600; font-size: 0.9rem; color: #0f172a; margin-bottom: 4px; }
.appt-popup .popup-row { font-size: 0.8rem; color: #64748b; margin-bottom: 2px; }
.appt-popup .popup-row i { width: 16px; margin-right: 4px; }

/* Schedule form (below calendar) */
.schedule-form-wrap { margin-top: 1.5rem; }

/* Status badges */
.status-badge { display: inline-flex; align-items: center; padding: 2px 10px; border-radius: 50px; font-size: 0.7rem; font-weight: 600; }
.status-confirmed { background: #dcfce7; color: #166534; }
.status-pending { background: #fef3c7; color: #92400e; }
.status-completed { background: #dbeafe; color: #1e40af; }
.status-cancelled { background: #fee2e2; color: #991b1b; }
.status-emergency { background: #f3e8ff; color: #6b21a8; }

/* Today badge */
.today-count { display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; }
.today-count i { font-size: 0.75rem; }

@keyframes fadeSlideIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
.calendar-view { animation: fadeSlideIn 0.3s ease; }

@media (max-width: 768px) {
    .calendar-header { flex-direction: column; }
    .calendar-nav .date-label { min-width: auto; font-size: 0.95rem; }
    .week-view { grid-template-columns: 40px repeat(7, 1fr); font-size: 0.7rem; }
    .week-cell { min-height: 36px; }
    .month-cell { min-height: 60px; padding: 4px; }
    .month-cell .day-number { font-size: 0.75rem; }
    .day-view { grid-template-columns: 40px 1fr; }
    .time-slot { height: 40px; font-size: 0.65rem; }
    .appointments-column { min-height: 480px; }
    .appt-block .appt-patient { font-size: 0.7rem; }
    .appt-block .appt-time { font-size: 0.6rem; }
}
</style>
@endpush

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="calendar-container" id="scheduleApp">
            {{-- Header --}}
            <div class="calendar-header">
                <div class="calendar-nav">
                    <button class="nav-btn" onclick="navigate(-1)" title="Previous"><i class="fas fa-chevron-left"></i></button>
                    <span class="date-label" id="dateLabel">{{ now()->format('F j, Y') }}</span>
                    <button class="nav-btn" onclick="navigate(1)" title="Next"><i class="fas fa-chevron-right"></i></button>
                    <button class="btn btn-soft-primary btn-sm ms-2" onclick="goToday()" style="border-radius: 8px;">Today</button>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="today-count bg-primary-subtle text-primary-emphasis" id="todayCount">
                        <i class="fas fa-calendar-day"></i> <span id="todayCountText">0 today</span>
                    </span>
                    <div class="view-tabs">
                        <button class="view-tab active" data-view="day" onclick="switchView('day')"><i class="fas fa-clock me-1"></i>Day</button>
                        <button class="view-tab" data-view="week" onclick="switchView('week')"><i class="fas fa-calendar-week me-1"></i>Week</button>
                        <button class="view-tab" data-view="month" onclick="switchView('month')"><i class="fas fa-calendar-alt me-1"></i>Month</button>
                    </div>
                </div>
            </div>

            {{-- Filter bar --}}
            <div class="filter-bar">
                <div>
                    <span class="filter-label"><i class="fas fa-filter me-1"></i>Status:</span>
                    <select id="statusFilter" onchange="applyFilters()">
                        <option value="">All</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="emergency">Emergency</option>
                    </select>
                </div>
                <div>
                    <span class="filter-label"><i class="fas fa-search me-1"></i>Patient:</span>
                    <input type="text" id="patientSearch" placeholder="Search patient..." oninput="applyFilters()" style="width: 180px;">
                </div>
            </div>

            {{-- Legend --}}
            <div class="calendar-legend">
                <span class="legend-item"><span class="legend-dot" style="background:#16a34a;"></span> Confirmed</span>
                <span class="legend-item"><span class="legend-dot" style="background:#f59e0b;"></span> Pending</span>
                <span class="legend-item"><span class="legend-dot" style="background:#2563eb;"></span> Completed</span>
                <span class="legend-item"><span class="legend-dot" style="background:#dc2626;"></span> Cancelled</span>
                <span class="legend-item"><span class="legend-dot" style="background:#9333ea;"></span> Emergency</span>
            </div>

            {{-- Calendar body --}}
            <div class="calendar-body" id="calendarBody">
                <div class="calendar-view" id="calendarView"></div>
            </div>
        </div>
    </div>

    {{-- Weekly Schedule Form --}}
    <div class="col-12">
        <div class="schedule-form-wrap">
            <div class="card-custom">
                <div class="card-header">
                    <span><i class="fas fa-clock me-2"></i>Weekly Availability</span>
                    <span class="text-muted" style="font-size: 0.8rem; font-weight: 400;">Set your regular working hours</span>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('doctor.schedule.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr><th>Day</th><th>Start Time</th><th>End Time</th><th>Available</th></tr>
                                </thead>
                                <tbody>
                                    @php $days = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday']; @endphp
                                    @foreach($days as $i => $day)
                                    @php $schedule = $schedules->firstWhere('day_of_week', $day); @endphp
                                    <tr>
                                        <td class="fw-medium text-capitalize">{{ $day }}</td>
                                        <td>
                                            <input type="hidden" name="schedules[{{ $i }}][day_of_week]" value="{{ $day }}">
                                            <input type="time" name="schedules[{{ $i }}][start_time]" class="form-control form-control-sm" value="{{ $schedule?->start_time?->format('H:i') ?? '09:00' }}" style="width: 150px;">
                                        </td>
                                        <td>
                                            <input type="time" name="schedules[{{ $i }}][end_time]" class="form-control form-control-sm" value="{{ $schedule?->end_time?->format('H:i') ?? '17:00' }}" style="width: 150px;">
                                        </td>
                                        <td>
                                            <select name="schedules[{{ $i }}][is_active]" class="form-select form-select-sm" style="width: auto;">
                                                <option value="1" {{ $schedule?->is_active ? 'selected' : '' }}>Yes</option>
                                                <option value="0" {{ $schedule && !$schedule->is_active ? 'selected' : '' }}>No</option>
                                            </select>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary-custom"><i class="fas fa-save me-1"></i> Save Schedule</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Appointment Detail Modal --}}
<div class="modal fade" id="appointmentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.15);">
            <div class="modal-header" style="border-bottom: 1px solid #e2e8f0; padding: 1.25rem 1.5rem;">
                <h5 class="modal-title fw-bold" id="modalTitle"><i class="fas fa-calendar-check me-2"></i>Appointment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding: 1.5rem;" id="modalBody">
                <div class="text-center py-4 text-muted"><i class="fas fa-spinner fa-spin fa-2x"></i></div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e2e8f0; padding: 1rem 1.5rem;" id="modalFooter">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- Hover popup --}}
<div class="appt-popup" id="apptPopup"></div>
@endsection

@push('scripts')
<script>
// ===== STATE =====
const state = {
    view: 'day',
    currentDate: new Date(),
    appointments: {},
    filtered: [],
    todayStr: '{{ now()->format("Y-m-d") }}',
};

const daysShort = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
const daysFull = ['sunday','monday','tuesday','wednesday','thursday','friday','saturday'];
const statusColors = {
    confirmed: { bg: '#dcfce7', text: '#166534', dot: '#16a34a' },
    pending: { bg: '#fef3c7', text: '#92400e', dot: '#f59e0b' },
    completed: { bg: '#dbeafe', text: '#1e40af', dot: '#2563eb' },
    cancelled: { bg: '#fee2e2', text: '#991b1b', dot: '#dc2626' },
    emergency: { bg: '#f3e8ff', text: '#6b21a8', dot: '#9333ea' },
};

// ===== HELPERS =====
function fmtDate(d) {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
}

function parseDate(str) {
    const [y, m, d] = str.split('-').map(Number);
    return new Date(y, m - 1, d);
}

function addDays(d, n) { const r = new Date(d); r.setDate(r.getDate() + n); return r; }

function startOfWeek(d) {
    const r = new Date(d);
    const day = r.getDay();
    r.setDate(r.getDate() - day);
    return r;
}

function daysInMonth(y, m) { return new Date(y, m + 1, 0).getDate(); }

function getStatusClass(status) {
    const map = { pending: 'appt-pending', confirmed: 'appt-confirmed', completed: 'appt-completed', cancelled: 'appt-cancelled', emergency: 'appt-emergency' };
    return map[status] || 'appt-pending';
}

function getStatusBadge(status) {
    const map = { pending: 'status-pending', confirmed: 'status-confirmed', completed: 'status-completed', cancelled: 'status-cancelled', emergency: 'status-emergency' };
    return map[status] || 'status-pending';
}

function formatTime(timeStr) {
    if (!timeStr) return '';
    const parts = timeStr.split(':');
    const h = parseInt(parts[0]);
    const m = parts[1];
    const ampm = h >= 12 ? 'PM' : 'AM';
    const h12 = h > 12 ? h - 12 : (h === 0 ? 12 : h);
    return `${h12}:${m} ${ampm}`;
}

function getTodayCount() {
    let count = 0;
    const today = state.todayStr;
    const apps = state.appointments[today] || [];
    apps.forEach(a => { if (a.status !== 'cancelled') count++; });
    return count;
}

// ===== FETCH =====
function fetchAppointments(start, end) {
    return $.get('{{ route("doctor.schedule.data") }}', { start, end });
}

function loadAppointments(callback) {
    const range = getViewRange();
    console.log('[Schedule] Fetching appointments:', range);
    fetchAppointments(range.start, range.end).done(function(data) {
        console.log('[Schedule] Appointments loaded:', data);
        state.appointments = data;
        state.filtered = flattenAppointments(data);
        updateTodayCount();
        render();
        if (callback) callback();
    }).fail(function(xhr) {
        console.error('[Schedule] AJAX error:', xhr.responseJSON || xhr);
    });
}

function flattenAppointments(data) {
    let all = [];
    Object.values(data).forEach(dayApps => {
        dayApps.forEach(a => all.push(a));
    });
    return all;
}

function getViewRange() {
    let start, end;
    if (state.view === 'day') {
        start = fmtDate(state.currentDate);
        end = start;
    } else if (state.view === 'week') {
        const sw = startOfWeek(state.currentDate);
        start = fmtDate(sw);
        end = fmtDate(addDays(sw, 6));
    } else {
        const y = state.currentDate.getFullYear();
        const m = state.currentDate.getMonth();
        start = fmtDate(new Date(y, m, 1));
        end = fmtDate(new Date(y, m, daysInMonth(y, m)));
    }
    return { start, end };
}

// ===== RENDER =====
function render() {
    const $view = $('#calendarView');
    if (state.view === 'day') renderDay($view);
    else if (state.view === 'week') renderWeek($view);
    else renderMonth($view);
    updateDateLabel();
}

function renderDay($view) {
    const dateStr = fmtDate(state.currentDate);
    const apps = state.filtered.filter(a => a.appointment_date === dateStr);
    const dayName = daysFull[state.currentDate.getDay()];

    let html = `<div class="day-view">`;
    html += `<div class="time-column">`;
    for (let h = 8; h <= 18; h++) {
        html += `<div class="time-slot">${h > 12 ? h - 12 : h}:00 ${h >= 12 ? 'PM' : 'AM'}</div>`;
        if (h < 18) html += `<div class="time-slot" style="border-bottom-color:transparent;height:24px;font-size:0.6rem;color:#cbd5e1;">${h > 12 ? h - 12 : h}:30</div>`;
    }
    html += `</div>`;
    html += `<div class="appointments-column" id="apptsCol">`;

    // Current time indicator
    if (dateStr === state.todayStr) {
        const now = new Date();
        const mins = (now.getHours() - 8) * 60 + now.getMinutes();
        const topPx = (mins / 30) * 24 + (mins / 60) * 24;
        if (now.getHours() >= 8 && now.getHours() < 18) {
            html += `<div class="current-time-line" style="top:${topPx}px;"></div>`;
        }
    }

    if (apps.length === 0) {
        html += `
            <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;color:#94a3b8;">
                <i class="fas fa-calendar-day" style="font-size:2.5rem;margin-bottom:0.75rem;opacity:0.5;"></i>
                <p style="font-weight:500;font-size:0.95rem;">No appointments scheduled</p>
                <p style="font-size:0.8rem;">This day looks clear</p>
            </div>
        `;
    } else {
        apps.forEach(a => {
            const timeParts = a.appointment_time.split(':');
            const h = parseInt(timeParts[0]);
            const m = parseInt(timeParts[1]);
            const fromStart = ((h - 8) * 60 + m) / 30;
            const top = fromStart * 24;
            const duration = 30;
            const height = Math.max(24, duration / 30 * 24);

            html += `
                <div class="appt-block ${getStatusClass(a.status)}"
                     style="top:${top}px;height:${height}px;"
                     data-id="${a.id}"
                     onclick="openModal(${a.id})"
                     onmouseenter="showPopup(event, ${a.id})"
                     onmouseleave="hidePopup()">
                    <div class="appt-time">${formatTime(a.appointment_time)}</div>
                    <div class="appt-patient">${a.patient_name || 'Patient'}</div>
                    <div class="appt-type">${a.type || 'Check-up'}</div>
                </div>
            `;
        });
    }

    html += `</div></div>`;
    $view.html(html);
    updateDateLabel();
}

function renderWeek($view) {
    const sw = startOfWeek(state.currentDate);
    const allApps = state.filtered;
    const hasApps = allApps.length > 0;

    let html = `<div class="week-view">`;
    html += `<div class="week-header" style="background:transparent;border-bottom-color:transparent;"></div>`;
    for (let i = 0; i < 7; i++) {
        const d = addDays(sw, i);
        const ds = fmtDate(d);
        const isToday = ds === state.todayStr;
        html += `<div class="week-header ${isToday ? 'today' : ''}">${daysShort[d.getDay()]} <span class="day-num">${d.getDate()}</span></div>`;
    }

    for (let h = 8; h <= 18; h++) {
        const timeLabel = `${h > 12 ? h - 12 : h}:00 ${h >= 12 ? 'PM' : 'AM'}`;
        html += `<div class="time-slot" style="height:auto;padding:8px 4px;border-bottom:1px solid #e2e8f0;font-size:0.65rem;">${timeLabel}</div>`;
        for (let i = 0; i < 7; i++) {
            const d = addDays(sw, i);
            const ds = fmtDate(d);
            const isToday = ds === state.todayStr;
            const dayApps = allApps.filter(a => a.appointment_date === ds && a.appointment_time && a.appointment_time.startsWith(String(h).padStart(2,'0')));
            html += `<div class="week-cell ${isToday ? 'today' : ''}">`;
            dayApps.forEach(a => {
                html += `<div class="week-appt ${getStatusClass(a.status)}" onclick="openModal(${a.id})" onmouseenter="showPopup(event,${a.id})" onmouseleave="hidePopup()">${formatTime(a.appointment_time)} ${a.patient_name}</div>`;
            });
            html += `</div>`;
        }
    }
    html += `</div>`;

    if (!hasApps) {
        html += `<div style="grid-column:1/-1;text-align:center;padding:2rem;color:#94a3b8;">
            <i class="fas fa-calendar-week" style="font-size:2rem;margin-bottom:0.5rem;opacity:0.5;"></i>
            <p style="font-weight:500;">No appointments this week</p>
        </div>`;
    }

    $view.html(html);
    updateDateLabel();
}

function renderMonth($view) {
    const y = state.currentDate.getFullYear();
    const m = state.currentDate.getMonth();
    const firstDay = new Date(y, m, 1).getDay();
    const totalDays = daysInMonth(y, m);
    const prevMonthDays = daysInMonth(y, m - 1);

    let html = `<div class="month-grid">`;
    daysShort.forEach(d => { html += `<div class="month-header">${d}</div>`; });

    for (let i = 0; i < firstDay; i++) {
        const day = prevMonthDays - firstDay + 1 + i;
        html += `<div class="month-cell other-month"><div class="day-number">${day}</div></div>`;
    }

    for (let d = 1; d <= totalDays; d++) {
        const ds = `${y}-${String(m+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
        const isToday = ds === state.todayStr;
        const dayApps = state.filtered.filter(a => a.appointment_date === ds);

        html += `<div class="month-cell ${isToday ? 'today' : ''}" onclick="gotoDay('${ds}')">`;
        html += `<div class="day-number">${d}</div>`;
        if (dayApps.length > 0) {
            const limited = dayApps.slice(0, 3);
            limited.forEach(a => {
                const sc = statusColors[a.status] || statusColors.pending;
                html += `<div class="month-appt-label" style="background:${sc.bg};color:${sc.text};" onclick="event.stopPropagation();openModal(${a.id})" onmouseenter="showPopup(event,${a.id})" onmouseleave="hidePopup()"><span class="month-appt-dot" style="background:${sc.dot};"></span>${formatTime(a.appointment_time)} ${a.patient_name}</div>`;
            });
            if (dayApps.length > 3) {
                html += `<div style="font-size:0.65rem;color:#64748b;font-weight:500;">+${dayApps.length - 3} more</div>`;
            }
        }
        html += `</div>`;
    }

    const remaining = (7 - ((firstDay + totalDays) % 7)) % 7;
    for (let i = 1; i <= remaining; i++) {
        html += `<div class="month-cell other-month"><div class="day-number">${i}</div></div>`;
    }

    html += `</div>`;
    $view.html(html);
    updateDateLabel();
}

// ===== NAVIGATION =====
function navigate(dir) {
    if (state.view === 'day') state.currentDate = addDays(state.currentDate, dir);
    else if (state.view === 'week') state.currentDate = addDays(state.currentDate, dir * 7);
    else {
        const y = state.currentDate.getFullYear();
        const m = state.currentDate.getMonth() + dir;
        state.currentDate = new Date(y, m, 1);
    }
    loadAppointments(() => render());
}

function goToday() {
    state.currentDate = new Date();
    loadAppointments(() => render());
}

function gotoDay(dateStr) {
    state.currentDate = parseDate(dateStr);
    state.view = 'day';
    $('.view-tab').removeClass('active');
    $(`.view-tab[data-view="day"]`).addClass('active');
    loadAppointments(() => render());
}

function switchView(view) {
    state.view = view;
    $('.view-tab').removeClass('active');
    $(`.view-tab[data-view="${view}"]`).addClass('active');
    loadAppointments(() => render());
}

function updateDateLabel() {
    const d = state.currentDate;
    const opts = { year: 'numeric', month: 'long', day: 'numeric' };
    let label;
    if (state.view === 'day') {
        label = d.toLocaleDateString('en-US', opts);
    } else if (state.view === 'week') {
        const sw = startOfWeek(d);
        const ew = addDays(sw, 6);
        if (sw.getMonth() === ew.getMonth()) {
            label = `${sw.toLocaleDateString('en-US', { month: 'long' })} ${sw.getDate()} - ${ew.getDate()}, ${sw.getFullYear()}`;
        } else {
            label = `${sw.toLocaleDateString('en-US', { month: 'short' })} ${sw.getDate()} - ${ew.toLocaleDateString('en-US', { month: 'short' })} ${ew.getDate()}, ${ew.getFullYear()}`;
        }
    } else {
        label = d.toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    }
    $('#dateLabel').text(label);
}

function updateTodayCount() {
    const count = getTodayCount();
    $('#todayCountText').text(`${count} appointment${count !== 1 ? 's' : ''} today`);
}

// ===== FILTERS =====
function applyFilters() {
    const statusVal = $('#statusFilter').val().toLowerCase();
    const searchVal = $('#patientSearch').val().toLowerCase().trim();
    state.filtered = flattenAppointments(state.appointments).filter(a => {
        if (statusVal && a.status !== statusVal) return false;
        if (searchVal && (!a.patient_name || !a.patient_name.toLowerCase().includes(searchVal))) return false;
        return true;
    });
    render();
}

// ===== MODAL =====
function openModal(id) {
    const allApps = flattenAppointments(state.appointments);
    const a = allApps.find(x => x.id === id);
    if (!a) return;

    const sc = statusColors[a.status] || statusColors.pending;
    const statusLabel = a.status.charAt(0).toUpperCase() + a.status.slice(1);
    const body = `
        <div style="text-align:center;margin-bottom:1.5rem;">
            <div style="width:64px;height:64px;border-radius:50%;background:${sc.bg};color:${sc.text};display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;margin:0 auto 0.75rem;">${(a.patient_name || 'P').charAt(0)}</div>
            <h5 class="fw-bold mb-1">${a.patient_name || 'Unknown Patient'}</h5>
            <span class="status-badge ${getStatusBadge(a.status)}">${statusLabel}</span>
        </div>
        <div style="display:grid;gap:0.75rem;">
            <div style="display:flex;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid #f1f5f9;">
                <span style="color:#64748b;"><i class="fas fa-calendar me-2"></i>Date</span>
                <span style="font-weight:500;">${a.appointment_date || '-'}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid #f1f5f9;">
                <span style="color:#64748b;"><i class="fas fa-clock me-2"></i>Time</span>
                <span style="font-weight:500;">${formatTime(a.appointment_time)}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid #f1f5f9;">
                <span style="color:#64748b;"><i class="fas fa-stethoscope me-2"></i>Type</span>
                <span style="font-weight:500;">${a.type || 'General Check-up'}</span>
            </div>
            ${a.notes ? `
            <div style="display:flex;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid #f1f5f9;">
                <span style="color:#64748b;"><i class="fas fa-comment me-2"></i>Notes</span>
                <span style="font-weight:500;text-align:right;max-width:200px;">${a.notes}</span>
            </div>` : ''}
        </div>
    `;

    $('#modalBody').html(body);
    const modal = new bootstrap.Modal(document.getElementById('appointmentModal'));
    modal.show();
}

// ===== POPUP =====
let popupTimer;

function showPopup(e, id) {
    const allApps = flattenAppointments(state.appointments);
    const a = allApps.find(x => x.id === id);
    if (!a) return;

    const sc = statusColors[a.status] || statusColors.pending;
    clearTimeout(popupTimer);
    const $popup = $('#apptPopup');
    $popup.html(`
        <div class="popup-header">${a.patient_name || 'Unknown'}</div>
        <div class="popup-row"><i class="fas fa-clock"></i>${formatTime(a.appointment_time)}</div>
        <div class="popup-row"><i class="fas fa-stethoscope"></i>${a.type || 'Check-up'}</div>
        <div class="popup-row"><span class="status-badge ${getStatusBadge(a.status)}" style="font-size:0.65rem;">${a.status.charAt(0).toUpperCase() + a.status.slice(1)}</span></div>
    `);
    $popup.addClass('show');

    const x = e.clientX + 12;
    const y = e.clientY - 10;
    const pw = $popup.outerWidth();
    const ph = $popup.outerHeight();
    const wx = $(window).width();
    const wy = $(window).height();
    $popup.css({
        left: (x + pw > wx ? x - pw - 24 : x) + 'px',
        top: (y + ph > wy ? y - ph - 10 : y) + 'px',
    });
}

function hidePopup() {
    popupTimer = setTimeout(() => {
        $('#apptPopup').removeClass('show');
    }, 100);
}

// ===== INIT =====
@php
$initialAppsJson = $appointments->map(fn($a) => [
    'id' => $a->id,
    'patient_name' => $a->patient?->user?->name ?? 'Unknown',
    'appointment_date' => $a->appointment_date->format('Y-m-d'),
    'appointment_time' => $a->appointment_time?->format('H:i'),
    'status' => $a->status,
    'type' => $a->type,
    'notes' => $a->notes,
])->values();
@endphp
$(function() {
    const initialApps = @json($initialAppsJson);
    console.log('[Schedule] Initial appointments:', initialApps);

    if (initialApps && initialApps.length > 0) {
        state.appointments[state.todayStr] = initialApps;
    }
    state.filtered = flattenAppointments(state.appointments);
    console.log('[Schedule] Filtered appointments:', state.filtered);
    updateTodayCount();
    render();
});
</script>
@endpush
