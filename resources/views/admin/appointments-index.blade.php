@extends('layouts.app')
@section('title', 'Appointments')
@section('page-title', 'Appointments')
@section('page-subtitle', 'Manage all appointments')
@section('content')
<div class="card-custom">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>All Appointments</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-custom datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $apt)
                    <tr>
                        <td>{{ $apt->id }}</td>
                        <td><a href="{{ route('admin.patients.show', $apt->patient) }}" class="text-dark fw-medium">{{ $apt->patient->first_name ?? 'N/A' }} {{ $apt->patient->last_name ?? '' }}</a></td>
                        <td>{{ $apt->doctor->user->name ?? 'N/A' }}</td>
                        <td>{{ $apt->appointment_date?->format('M d, Y') }}</td>
                        <td>{{ $apt->appointment_time?->format('h:i A') }}</td>
                        <td>
                            <select class="form-select form-select-sm status-update" style="width: auto; border-radius: 20px; font-size: 0.75rem;" data-id="{{ $apt->id }}" data-url="{{ route('admin.appointments.status', $apt) }}">
                                <option value="pending" {{ $apt->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $apt->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="completed" {{ $apt->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $apt->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.appointments.show', $apt) }}" class="btn btn-soft-info btn-sm" title="View"><i class="fas fa-eye"></i></a>
                                <a href="#" class="btn btn-soft-danger btn-sm delete-btn" data-url="{{ route('admin.appointments.destroy', $apt) }}" title="Delete"><i class="fas fa-trash"></i></a>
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
        $('.datatable').DataTable({
            order: [[3, 'desc']],
            pageLength: 25,
            language: { search: 'Search appointments...' },
            paging: false,
            info: false,
        });
        $(document).on('change', '.status-update', function() {
            const select = $(this);
            const url = select.data('url');
            const status = select.val();
            showSpinner();
            $.ajax({
                url: url,
                method: 'PATCH',
                data: { status: status },
                success: function(response) { showToast(response.message || 'Status updated'); },
                error: function() { showToast('Failed to update status', 'error'); },
                complete: function() { hideSpinner(); }
            });
        });
    });
</script>
@endpush
