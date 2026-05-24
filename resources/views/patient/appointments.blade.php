@extends('layouts.app')
@section('title', 'My Appointments')
@section('page-title', 'My Appointments')
@section('page-subtitle', 'Manage your appointments')
@section('content')
<div class="mb-4">
    <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary-custom"><i class="fas fa-plus me-1"></i> Book New Appointment</a>
</div>
<div class="card-custom">
    <div class="card-header"><span>Appointments</span></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-custom datatable">
                <thead>
                    <tr><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($appointments as $apt)
                    <tr>
                        <td>{{ $apt->doctor->user->name ?? 'N/A' }}</td>
                        <td>{{ $apt->appointment_date?->format('M d, Y') }}</td>
                        <td>{{ $apt->appointment_time?->format('h:i A') }}</td>
                        <td><span class="badge-status status-{{ $apt->status }}">{{ ucfirst($apt->status) }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('patient.appointments.show', $apt) }}" class="btn btn-soft-info btn-sm" title="View"><i class="fas fa-eye"></i></a>
                                @if(in_array($apt->status, ['pending', 'confirmed']))
                                <button class="btn btn-soft-danger btn-sm px-3 cancel-btn" data-url="{{ route('patient.appointments.cancel', $apt) }}" title="Cancel"><i class="fas fa-times"></i></button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $appointments->links() }}</div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('.datatable').DataTable({ order: [[1, 'desc']], pageLength: 25, language: { search: 'Search...' }, paging: false, info: false });
        $(document).on('click', '.cancel-btn', function() {
            const url = $(this).data('url');
            Swal.fire({
                title: 'Cancel Appointment?', text: 'Enter reason for cancellation:', icon: 'warning',
                input: 'text', inputPlaceholder: 'Reason (optional)',
                showCancelButton: true, confirmButtonColor: '#ef4444', confirmButtonText: 'Yes, cancel it'
            }).then((result) => {
                if (result.isConfirmed) {
                    showSpinner();
                    $.ajax({
                        url, method: 'PATCH', data: { reason: result.value || '' },
                        success: function(r) { showToast(r.message); location.reload(); },
                        error: function() { showToast('Failed to cancel', 'error'); },
                        complete: function() { hideSpinner(); }
                    });
                }
            });
        });
    });
</script>
@endpush
