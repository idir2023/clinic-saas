@extends('layouts.app')
@section('title', 'Search')
@section('page-title', 'Global Search')
@section('page-subtitle', 'Find patients, doctors, appointments, and invoices')
@section('content')

<div class="row g-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body-custom">
                <div class="mb-4">
                    <div class="input-group">
                        <span class="input-group-text" style="border:none;background:var(--gray-50);border-radius:1rem 0 0 1rem;padding:0.75rem 1rem;">
                            <i class="fas fa-search" style="color:var(--gray-400);"></i>
                        </span>
                        <input type="text" id="search-input" class="form-control form-premium" placeholder="Search patients, doctors, appointments, invoices..." style="border:none;background:var(--gray-50);padding:0.75rem 0.5rem;font-size:0.95rem;">
                        <button class="btn btn-premium" style="border-radius:0 1rem 1rem 0;padding:0.75rem 1.5rem;" onclick="performSearch()">
                            <i class="fas fa-arrow-right me-1"></i> Search
                        </button>
                    </div>
                    <div class="d-flex gap-2 mt-2 flex-wrap" id="filter-tags">
                        <label class="form-check-label small" style="font-size:0.75rem;color:var(--gray-400);">Quick filters:</label>
                        <button class="btn btn-sm btn-ghost-premium filter-btn active" data-filter="all">All</button>
                        <button class="btn btn-sm btn-ghost-premium filter-btn" data-filter="patients">Patients</button>
                        <button class="btn btn-sm btn-ghost-premium filter-btn" data-filter="doctors">Doctors</button>
                        <button class="btn btn-sm btn-ghost-premium filter-btn" data-filter="appointments">Appointments</button>
                        <button class="btn btn-sm btn-ghost-premium filter-btn" data-filter="invoices">Invoices</button>
                    </div>
                </div>

                <div id="search-results">
                    <div class="text-center py-5" id="search-placeholder">
                        <div style="font-size:3rem;color:var(--gray-200);margin-bottom:1rem;"><i class="fas fa-search"></i></div>
                        <h5 style="color:var(--gray-400);">Enter a search term to begin</h5>
                        <p style="color:var(--gray-300);font-size:0.85rem;">Search by name, email, phone, specialty, or invoice number</p>
                    </div>
                    <div id="search-loading" class="text-center py-5" style="display:none;">
                        <div class="spinner-border" style="color:var(--primary);width:2.5rem;height:2.5rem;" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2" style="color:var(--gray-400);">Searching...</p>
                    </div>
                    <div id="search-result-content" style="display:none;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentFilter = 'all';

$('.filter-btn').on('click', function() {
    $('.filter-btn').removeClass('active');
    $(this).addClass('active');
    currentFilter = $(this).data('filter');
    const query = $('#search-input').val().trim();
    if (query.length >= 2) performSearch();
});

$('#search-input').on('keypress', function(e) {
    if (e.which === 13) performSearch();
});

function performSearch() {
    const query = $('#search-input').val().trim();
    if (query.length < 2) {
        showToast('Please enter at least 2 characters.', 'warning');
        return;
    }

    $('#search-placeholder').hide();
    $('#search-loading').show();
    $('#search-result-content').hide().empty();

    const params = { query: query };
    if (currentFilter !== 'all') {
        params.types = currentFilter;
    }

    $.get('{{ route('search.query') }}', params, function(data) {
        $('#search-loading').hide();
        let html = '';

        if (data.patients && data.patients.length > 0) {
            html += '<div class="mb-4"><h6 class="fw-semibold mb-2" style="color:var(--gray-600);"><i class="fas fa-user-injured me-1" style="color:#14b8a6;"></i> Patients (' + data.patients.length + ')</h6>';
            html += '<div class="table-responsive"><table class="table table-premium mb-0"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Gender</th><th></th></tr></thead><tbody>';
            data.patients.forEach(function(p) {
                html += '<tr><td>' + (p.first_name || '') + ' ' + (p.last_name || '') + '</td><td>' + (p.email || '-') + '</td><td>' + (p.phone || '-') + '</td><td>' + (p.gender || '-') + '</td>';
                html += '<td><a href="/admin/patients/' + p.id + '" class="btn btn-soft-info btn-sm"><i class="fas fa-eye"></i></a></td></tr>';
            });
            html += '</tbody></table></div></div>';
        }

        if (data.doctors && data.doctors.length > 0) {
            html += '<div class="mb-4"><h6 class="fw-semibold mb-2" style="color:var(--gray-600);"><i class="fas fa-user-md me-1" style="color:#6366f1;"></i> Doctors (' + data.doctors.length + ')</h6>';
            html += '<div class="table-responsive"><table class="table table-premium mb-0"><thead><tr><th>Name</th><th>Specialty</th><th>Qualification</th><th>Fee</th><th></th></tr></thead><tbody>';
            data.doctors.forEach(function(d) {
                html += '<tr><td>' + (d.user?.name || 'N/A') + '</td><td>' + (d.specialty || '-') + '</td><td>' + (d.qualification || '-') + '</td><td>$' + (d.fee || 0) + '</td>';
                html += '<td><a href="/admin/doctors/' + d.id + '" class="btn btn-soft-info btn-sm"><i class="fas fa-eye"></i></a></td></tr>';
            });
            html += '</tbody></table></div></div>';
        }

        if (data.appointments && data.appointments.length > 0) {
            html += '<div class="mb-4"><h6 class="fw-semibold mb-2" style="color:var(--gray-600);"><i class="fas fa-calendar-check me-1" style="color:#f59e0b;"></i> Appointments (' + data.appointments.length + ')</h6>';
            html += '<div class="table-responsive"><table class="table table-premium mb-0"><thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Status</th><th></th></tr></thead><tbody>';
            data.appointments.forEach(function(a) {
                html += '<tr><td>' + (a.patient?.first_name || '') + ' ' + (a.patient?.last_name || '') + '</td><td>' + (a.doctor?.user?.name || 'N/A') + '</td><td>' + (a.appointment_date || '-') + '</td>';
                html += '<td><span class="badge-premium badge-' + a.status + '">' + (a.status || '') + '</span></td>';
                html += '<td><a href="/admin/appointments/' + a.id + '" class="btn btn-soft-info btn-sm"><i class="fas fa-eye"></i></a></td></tr>';
            });
            html += '</tbody></table></div></div>';
        }

        if (data.invoices && data.invoices.length > 0) {
            html += '<div class="mb-4"><h6 class="fw-semibold mb-2" style="color:var(--gray-600);"><i class="fas fa-file-invoice me-1" style="color:#8b5cf6;"></i> Invoices (' + data.invoices.length + ')</h6>';
            html += '<div class="table-responsive"><table class="table table-premium mb-0"><thead><tr><th>Invoice #</th><th>Patient</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>';
            data.invoices.forEach(function(inv) {
                html += '<tr><td>' + (inv.invoice_number || '-') + '</td><td>' + (inv.patient?.first_name || '') + ' ' + (inv.patient?.last_name || '') + '</td><td>$' + (inv.total || 0) + '</td>';
                html += '<td><span class="badge-premium badge-' + inv.status + '">' + (inv.status || '') + '</span></td>';
                html += '<td><a href="/admin/billing/' + inv.id + '" class="btn btn-soft-info btn-sm"><i class="fas fa-eye"></i></a></td></tr>';
            });
            html += '</tbody></table></div></div>';
        }

        if (!html) {
            html = '<div class="empty-state"><div class="empty-icon"><i class="fas fa-search-minus"></i></div><h6>No results found</h6><p>Try a different search term or adjust your filters.</p></div>';
        }

        $('#search-result-content').html(html).show();
    }).fail(function() {
        $('#search-loading').hide();
        showToast('Search failed. Please try again.', 'error');
    });
}
</script>
@endpush
