@extends('layouts.app')
@section('title', 'Book Appointment')
@push('styles')
<style>
    :root { --step-primary: #2563eb; --step-success: #16a34a; }
    .booking-wizard { max-width: 900px; margin: 0 auto; }
    .steps-bar { display: flex; justify-content: center; gap: 0; margin-bottom: 40px; position: relative; }
    .steps-bar::before { content: ''; position: absolute; top: 24px; left: 10%; right: 10%; height: 3px; background: #e2e8f0; z-index: 0; }
    .step-item { display: flex; flex-direction: column; align-items: center; position: relative; z-index: 1; flex: 1; }
    .step-circle { width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1rem; border: 3px solid #e2e8f0; background: #fff; color: #94a3b8; transition: all 0.4s ease; }
    .step-item.active .step-circle { border-color: var(--step-primary); background: var(--step-primary); color: #fff; box-shadow: 0 4px 15px rgba(37,99,235,0.3); }
    .step-item.completed .step-circle { border-color: var(--step-success); background: var(--step-success); color: #fff; }
    .step-label { font-size: 0.75rem; font-weight: 600; color: #94a3b8; margin-top: 8px; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s; }
    .step-item.active .step-label { color: var(--step-primary); }
    .step-item.completed .step-label { color: var(--step-success); }
    .step-content { display: none; animation: fadeInUp 0.4s ease; }
    .step-content.active { display: block; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .specialty-chip { display: inline-flex; align-items: center; gap: 10px; padding: 14px 24px; border: 2px solid #e2e8f0; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.95rem; background: #fff; }
    .specialty-chip:hover { border-color: var(--step-primary); background: #f0f7ff; }
    .specialty-chip.selected { border-color: var(--step-primary); background: var(--step-primary); color: #fff; box-shadow: 0 4px 15px rgba(37,99,235,0.25); }
    .specialty-chip i { font-size: 1.1rem; }

    .doctor-select-card { background: #fff; border: 2px solid #e2e8f0; border-radius: 16px; padding: 20px; cursor: pointer; transition: all 0.3s ease; }
    .doctor-select-card:hover { border-color: #93c5fd; box-shadow: 0 8px 25px rgba(0,0,0,0.06); transform: translateY(-2px); }
    .doctor-select-card.selected { border-color: var(--step-primary); box-shadow: 0 0 0 4px rgba(37,99,235,0.1); }
    .doctor-select-card .avatar-lg { width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; color: #fff; background: linear-gradient(135deg, var(--step-primary), #6366f1); }

    .time-slot-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 10px; }
    .time-slot { padding: 12px; text-align: center; border: 2px solid #e2e8f0; border-radius: 12px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.9rem; background: #fff; }
    .time-slot:hover:not(.unavailable) { border-color: var(--step-primary); background: #f0f7ff; }
    .time-slot.selected { border-color: var(--step-primary); background: var(--step-primary); color: #fff; }
    .time-slot.unavailable { opacity: 0.35; cursor: not-allowed; text-decoration: line-through; }

    .summary-card { background: #fff; border-radius: 20px; border: 2px solid #e2e8f0; overflow: hidden; }
    .summary-card .header { background: linear-gradient(135deg, var(--step-primary), #6366f1); color: #fff; padding: 24px; }
    .summary-card .body { padding: 24px; }
    .summary-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f1f5f9; }
    .summary-row:last-child { border-bottom: none; }
    .summary-label { color: #64748b; font-weight: 500; }
    .summary-value { font-weight: 600; color: #0f172a; }

    .calendar-input { position: relative; }
    .calendar-input input { border: 2px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; font-size: 1rem; width: 100%; transition: border-color 0.3s; cursor: pointer; }
    .calendar-input input:focus { border-color: var(--step-primary); outline: none; box-shadow: 0 0 0 4px rgba(37,99,235,0.1); }
    .calendar-input input::-webkit-calendar-picker-indicator { font-size: 1.2rem; cursor: pointer; padding: 4px; }

    .date-preset { padding: 10px 18px; border: 2px solid #e2e8f0; border-radius: 50px; cursor: pointer; font-weight: 500; font-size: 0.85rem; transition: all 0.3s; background: #fff; }
    .date-preset:hover { border-color: var(--step-primary); }
    .date-preset.active { border-color: var(--step-primary); background: var(--step-primary); color: #fff; }

    .loading-dots::after { content: ''; animation: dots 1.5s infinite; }
    @keyframes dots { 0% { content: ''; } 33% { content: '.'; } 66% { content: '..'; } 100% { content: '...'; } }

    .btn-step { padding: 14px 36px; border-radius: 50px; font-weight: 600; font-size: 0.95rem; transition: all 0.3s; }
    .btn.btn-step-primary { background: var(--step-primary) !important; color: #fff !important; border: none !important; }
    .btn.btn-step-primary:hover { background: #1d4ed8 !important; color: #fff !important; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(37,99,235,0.3); }
    .btn.btn-step-primary:disabled { opacity: 0.65; background: #93c5fd !important; color: #1e3a5f !important; }
    .btn-step-outline { background: transparent; color: var(--step-primary); border: 2px solid #e2e8f0; }
    .btn-step-outline:hover { border-color: var(--step-primary); }

    .notes-textarea { border: 2px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; font-size: 0.95rem; width: 100%; transition: border-color 0.3s; resize: vertical; }
    .notes-textarea:focus { border-color: var(--step-primary); outline: none; box-shadow: 0 0 0 4px rgba(37,99,235,0.1); }

    @media (max-width: 576px) {
        .steps-bar::before { top: 18px; left: 5%; right: 5%; }
        .step-circle { width: 36px; height: 36px; font-size: 0.8rem; }
        .step-label { font-size: 0.6rem; }
        .time-slot-grid { grid-template-columns: repeat(3, 1fr); }
    }
</style>
@endpush

@section('content')
<div class="booking-wizard">
    <!-- Steps Bar -->
    <div class="steps-bar" id="stepsBar">
        @foreach([['Specialty', 'fa-stethoscope'], ['Doctor', 'fa-user-md'], ['Date', 'fa-calendar'], ['Time', 'fa-clock'], ['Confirm', 'fa-check-circle']] as $i => $step)
        <div class="step-item {{ $i === 0 ? 'active' : '' }}" data-step="{{ $i }}">
            <div class="step-circle">{{ $i + 1 }}</div>
            <div class="step-label"><i class="fas {{ $step[1] }} me-1 d-none d-sm-inline"></i>{{ $step[0] }}</div>
        </div>
        @endforeach
    </div>

    <!-- Step 1: Specialty -->
    <div class="step-content active" data-step="0">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Select a <span style="color: var(--step-primary);">Medical Specialty</span></h3>
            <p class="text-muted">Choose the medical field you need help with</p>
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-3" id="specialtyList">
            <div class="specialty-chip selected" data-specialty="all">
                <i class="fas fa-star-of-life"></i> All Specialties
            </div>
            @forelse($specialties as $spec)
            <div class="specialty-chip" data-specialty="{{ $spec }}">
                <i class="fas fa-stethoscope"></i> {{ $spec }}
            </div>
            @empty
            <div class="specialty-chip" data-specialty="General">
                <i class="fas fa-stethoscope"></i> General
            </div>
            <div class="specialty-chip" data-specialty="Cardiology">
                <i class="fas fa-heart"></i> Cardiology
            </div>
            <div class="specialty-chip" data-specialty="Dermatology">
                <i class="fas fa-hand-holding-heart"></i> Dermatology
            </div>
            <div class="specialty-chip" data-specialty="Pediatrics">
                <i class="fas fa-child"></i> Pediatrics
            </div>
            <div class="specialty-chip" data-specialty="Neurology">
                <i class="fas fa-brain"></i> Neurology
            </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <button class="btn btn-step btn-step-primary next-step">Continue <i class="fas fa-arrow-right ms-2"></i></button>
        </div>
    </div>

    <!-- Step 2: Doctor -->
    <div class="step-content" data-step="1">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Choose your <span style="color: var(--step-primary);">Doctor</span></h3>
            <p class="text-muted">Pick from our verified healthcare professionals</p>
        </div>
        <div class="row g-3" id="doctorList">
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="text-muted mt-2">Loading doctors...</p>
            </div>
        </div>
        <div class="d-flex justify-content-between mt-4">
            <button class="btn btn-step btn-step-outline prev-step"><i class="fas fa-arrow-left me-2"></i> Back</button>
            <button class="btn btn-step btn-step-primary next-step" disabled>Continue <i class="fas fa-arrow-right ms-2"></i></button>
        </div>
    </div>

    <!-- Step 3: Date -->
    <div class="step-content" data-step="2">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Select a <span style="color: var(--step-primary);">Date</span></h3>
            <p class="text-muted">Choose your preferred appointment day</p>
        </div>
        <div class="d-flex flex-wrap gap-2 justify-content-center mb-4" id="datePresets">
            @for($i = 0; $i < 7; $i++)
            @php $d = now()->addDays($i); $isToday = $i === 0; @endphp
            <div class="date-preset {{ $isToday ? 'active' : '' }}" data-date="{{ $d->format('Y-m-d') }}">
                <div class="fw-bold">{{ $d->format('D') }}</div>
                <div class="small">{{ $d->format('M d') }}</div>
            </div>
            @endfor
        </div>
        <div class="calendar-input" style="max-width: 400px; margin: 0 auto;">
            <input type="date" id="customDate" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
        </div>
        <div class="d-flex justify-content-between mt-4">
            <button class="btn btn-step btn-step-outline prev-step"><i class="fas fa-arrow-left me-2"></i> Back</button>
            <button class="btn btn-step btn-step-primary next-step">Continue <i class="fas fa-arrow-right ms-2"></i></button>
        </div>
    </div>

    <!-- Step 4: Time -->
    <div class="step-content" data-step="3">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Pick a <span style="color: var(--step-primary);">Time</span></h3>
            <p class="text-muted">Select an available time slot</p>
        </div>
        <div id="timeSlotContainer" class="text-center py-4">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="text-muted mt-2 loading-dots">Loading time slots</p>
        </div>
        <div class="d-flex justify-content-between mt-4">
            <button class="btn btn-step btn-step-outline prev-step"><i class="fas fa-arrow-left me-2"></i> Back</button>
            <button class="btn btn-step btn-step-primary next-step" disabled>Continue <i class="fas fa-arrow-right ms-2"></i></button>
        </div>
    </div>

    <!-- Step 5: Confirm -->
    <div class="step-content" data-step="4">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Confirm your <span style="color: var(--step-primary);">Booking</span></h3>
            <p class="text-muted">Review your appointment details before confirming</p>
        </div>
        <form method="POST" action="{{ route('patient.appointments.store') }}" id="bookingForm">
            @csrf
            <input type="hidden" name="doctor_id" id="confirmDoctorId">
            <input type="hidden" name="appointment_date" id="confirmDate">
            <input type="hidden" name="appointment_time" id="confirmTime">
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="summary-card">
                        <div class="header">
                            <h4 class="fw-bold mb-0"><i class="fas fa-check-circle me-2"></i> Appointment Summary</h4>
                        </div>
                        <div class="body">
                            <div class="summary-row">
                                <span class="summary-label"><i class="fas fa-user-md text-primary me-2"></i>Doctor</span>
                                <span class="summary-value" id="confirmDoctorName">—</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label"><i class="fas fa-stethoscope text-primary me-2"></i>Specialty</span>
                                <span class="summary-value" id="confirmSpecialty">—</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label"><i class="fas fa-calendar text-primary me-2"></i>Date</span>
                                <span class="summary-value" id="confirmDateDisplay">—</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label"><i class="fas fa-clock text-primary me-2"></i>Time</span>
                                <span class="summary-value" id="confirmTimeDisplay">—</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label"><i class="fas fa-dollar-sign text-primary me-2"></i>Fee</span>
                                <span class="summary-value" id="confirmFee">—</span>
                            </div>
                            <div class="mt-3">
                                <label class="fw-medium mb-2"><i class="fas fa-pen me-1"></i> Notes (optional)</label>
                                <textarea name="notes" class="notes-textarea" rows="3" placeholder="Any special requests or information for the doctor..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="summary-card">
                        <div class="header" style="background: linear-gradient(135deg, #16a34a, #15803d);">
                            <h5 class="fw-bold mb-0"><i class="fas fa-shield-alt me-2"></i> Why Choose Us</h5>
                        </div>
                        <div class="body">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <i class="fas fa-check-circle text-success" style="font-size: 1.25rem;"></i>
                                <span>Verified & licensed doctors</span>
                            </div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <i class="fas fa-check-circle text-success" style="font-size: 1.25rem;"></i>
                                <span>Secure & confidential</span>
                            </div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <i class="fas fa-check-circle text-success" style="font-size: 1.25rem;"></i>
                                <span>Free cancellation 24h before</span>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <i class="fas fa-check-circle text-success" style="font-size: 1.25rem;"></i>
                                <span>Instant confirmation</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <button class="btn btn-step btn-step-outline prev-step"><i class="fas fa-arrow-left me-2"></i> Back</button>
                <button type="submit" class="btn btn-step btn-step-primary" id="confirmBtn"><i class="fas fa-check-circle me-2"></i> Confirm Booking</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let selectedData = { specialty: 'all', doctorId: null, doctorName: '', specialtyName: '', fee: 0, date: '{{ date('Y-m-d') }}', time: null };

function goToStep(index) {
    $('.step-content').removeClass('active');
    $(`.step-content[data-step="${index}"]`).addClass('active');
    $('.step-item').removeClass('active completed');
    $('.step-item').each(function() {
        const s = parseInt($(this).data('step'));
        if (s < index) $(this).addClass('completed');
        else if (s === index) $(this).addClass('active');
    });
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Step 1: Specialty selection
$(document).on('click', '.specialty-chip', function() {
    $('.specialty-chip').removeClass('selected');
    $(this).addClass('selected');
    selectedData.specialty = $(this).data('specialty');
    loadDoctors();
});

// Step 1 → 2
$(document).on('click', '.next-step', function() {
    const current = $('.step-content.active').data('step');
    if (current === 0) {
        if (!selectedData.specialty) return showToast('Please select a specialty', 'warning');
        goToStep(1);
    } else if (current === 1) {
        if (!selectedData.doctorId) return showToast('Please select a doctor', 'warning');
        goToStep(2);
    } else if (current === 2) {
        if (!selectedData.date) return showToast('Please select a date', 'warning');
        loadTimeSlots();
        goToStep(3);
    } else if (current === 3) {
        if (!selectedData.time) return showToast('Please select a time slot', 'warning');
        updateSummary();
        goToStep(4);
    }
});

$(document).on('click', '.prev-step', function() {
    const current = $('.step-content.active').data('step');
    if (current > 0) goToStep(current - 1);
});

// Load doctors
function loadDoctors() {
    $('#doctorList').html(`
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="text-muted mt-2">Finding doctors...</p>
        </div>
    `);
    $.get('{{ route("patient.doctors.by-specialty") }}', { specialty: selectedData.specialty }, function(doctors) {
        if (!doctors.length) {
            $('#doctorList').html('<div class="col-12 text-center py-5"><i class="fas fa-user-md" style="font-size: 3rem; color: #cbd5e1;"></i><p class="text-muted mt-2">No doctors found for this specialty</p></div>');
            return;
        }
        let html = '';
        doctors.forEach(d => {
            html += `
                <div class="col-md-6">
                    <div class="doctor-select-card ${selectedData.doctorId === d.id ? 'selected' : ''}" data-doctor='${JSON.stringify(d)}'>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-lg flex-shrink-0">${d.avatar}</div>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-0">Dr. ${d.name}</h5>
                                <p class="text-muted mb-1">${d.specialty ?? 'General'}${d.qualification ? ' • ' + d.qualification : ''}</p>
                                <div class="d-flex align-items-center gap-3 small">
                                    <span><i class="fas fa-briefcase text-primary me-1"></i>${d.experience_years ?? 0}y exp</span>
                                    <span><i class="fas fa-dollar-sign text-success me-1"></i>$${(d.fee ?? 0).toFixed(2)}</span>
                                    ${d.available_today ? '<span class="badge bg-success-subtle text-success-emphasis rounded-pill"><i class="fas fa-check-circle me-1"></i>Available Today</span>' : ''}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        $('#doctorList').html(html);
        $('.step-content[data-step="1"] .next-step').prop('disabled', !selectedData.doctorId);
    });
}

// Step 2: Doctor selection
$(document).on('click', '.doctor-select-card', function() {
    $('.doctor-select-card').removeClass('selected');
    $(this).addClass('selected');
    const d = $(this).data('doctor');
    selectedData.doctorId = d.id;
    selectedData.doctorName = d.name;
    selectedData.specialtyName = d.specialty || 'General';
    selectedData.fee = d.fee || 0;
    $('.step-content[data-step="1"] .next-step').prop('disabled', false);
});

// Step 3: Date presets
$(document).on('click', '.date-preset', function() {
    $('.date-preset').removeClass('active');
    $(this).addClass('active');
    selectedData.date = $(this).data('date');
    $('#customDate').val(selectedData.date);
});

$('#customDate').on('change', function() {
    selectedData.date = $(this).val();
    $('.date-preset').removeClass('active');
    $('.date-preset').each(function() {
        if ($(this).data('date') === selectedData.date) $(this).addClass('active');
    });
});

// Step 4: Time slots
function loadTimeSlots() {
    $('#timeSlotContainer').html(`
        <div class="spinner-border text-primary" role="status"></div>
        <p class="text-muted mt-2">Loading available times...</p>
    `);
    $('.step-content[data-step="3"] .next-step').prop('disabled', true);
    $.get('{{ route("patient.time-slots") }}', { doctor_id: selectedData.doctorId, date: selectedData.date }, function(slots) {
        if (!slots || !slots.length) {
            $('#timeSlotContainer').html('<div class="py-4"><i class="fas fa-clock" style="font-size:2.5rem;color:#cbd5e1;"></i><p class="text-muted mt-2">No available time slots for this date. The doctor may be off or fully booked.</p></div>');
            return;
        }
        let html = '<div class="time-slot-grid">';
        slots.forEach(s => {
            var display = s.display || s.time.substring(0, 5);
            html += `<div class="time-slot ${s.available ? 'available' : 'unavailable'}" data-time="${s.time}">${display}</div>`;
        });
        html += '</div>';
        $('#timeSlotContainer').html(html);
    }).fail(function(xhr) {
        var msg = 'Failed to load time slots. Please try again.';
        if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
        $('#timeSlotContainer').html('<p class="text-danger py-3">' + msg + '</p>');
    });
}

$(document).on('click', '.time-slot.available', function() {
    $('.time-slot').removeClass('selected');
    $(this).addClass('selected');
    selectedData.time = $(this).data('time');
    $('.step-content[data-step="3"] .next-step').prop('disabled', false);
});

// Step 5: Summary
function updateSummary() {
    $('#confirmDoctorId').val(selectedData.doctorId);
    $('#confirmDate').val(selectedData.date);
    $('#confirmTime').val(selectedData.time);
    $('#confirmDoctorName').text('Dr. ' + selectedData.doctorName);
    $('#confirmSpecialty').text(selectedData.specialtyName);
    const d = new Date(selectedData.date + 'T12:00:00');
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    $('#confirmDateDisplay').text(d.toLocaleDateString('en-US', options));
    const [h, m] = selectedData.time.split(':');
    const hour = parseInt(h);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const hour12 = hour > 12 ? hour - 12 : (hour === 0 ? 12 : hour);
    $('#confirmTimeDisplay').text(`${hour12}:${m} ${ampm}`);
    $('#confirmFee').text('$' + (selectedData.fee).toFixed(2));
}

// Form submit with AJAX
$('#bookingForm').on('submit', function(e) {
    e.preventDefault();
    const btn = $('#confirmBtn');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Booking...');

    $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: $(this).serialize(),
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Appointment Booked!',
                html: `<div style="font-size: 1rem;">Your appointment has been confirmed.<br>You can view details in your appointments.</div>`,
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'View My Appointments',
                borderRadius: '16px',
                showCancelButton: true,
                cancelButtonText: 'Book Another',
                cancelButtonColor: '#64748b',
            }).then((result) => {
                if (result.isConfirmed) window.location.href = '{{ route("patient.appointments") }}';
                else location.reload();
            });
        },
        error: function(xhr) {
            btn.prop('disabled', false).html('<i class="fas fa-check-circle me-2"></i> Confirm Booking');
            const errors = xhr.responseJSON?.errors;
            if (errors) {
                let msg = '<ul class="mb-0 text-start">';
                Object.values(errors).forEach(e => { msg += `<li>${e[0]}</li>`; });
                msg += '</ul>';
                Swal.fire({ icon: 'error', title: 'Validation Error', html: msg, confirmButtonColor: '#2563eb', borderRadius: '16px' });
            } else {
                showToast(xhr.responseJSON?.message || 'Failed to book appointment', 'error');
            }
        }
    });
});

// Initial load
loadDoctors();
</script>
@endpush
