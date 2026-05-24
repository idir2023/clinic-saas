@extends('layouts.app')
@section('title', 'Doctors')
@section('page-title', 'Doctors')
@section('page-subtitle', 'Manage all doctors')
@section('content')
<div class="card-custom">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>All Doctors</span>
        <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary-custom btn-sm"><i class="fas fa-plus me-1"></i> New Doctor</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-custom datatable">
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Specialty</th><th>Email</th><th>Phone</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($doctors as $doctor)
                    <tr>
                        <td>{{ $doctor->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="background: #eef2ff; color: #4f46e5; width: 36px; height: 36px; font-size: 0.75rem;">{{ substr($doctor->user->name ?? 'D', 0, 1) }}</div>
                                <a href="{{ route('admin.doctors.show', $doctor) }}" class="text-dark fw-medium">{{ $doctor->user->name ?? 'N/A' }}</a>
                            </div>
                        </td>
                        <td>{{ $doctor->specialty }}</td>
                        <td>{{ $doctor->user->email ?? 'N/A' }}</td>
                        <td>{{ $doctor->user->phone ?? 'N/A' }}</td>
                        <td>
                            @if($doctor->is_active)
                                <span class="badge-status status-paid">Active</span>
                            @else
                                <span class="badge-status status-cancelled">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.doctors.show', $doctor) }}" class="btn btn-soft-info btn-sm" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-soft-primary btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                <button class="btn btn-soft-warning btn-sm toggle-status" data-url="{{ route('admin.doctors.toggle-status', $doctor) }}" title="Toggle Status"><i class="fas fa-power-off"></i></button>
                                <a href="#" class="btn btn-soft-danger btn-sm delete-btn" data-url="{{ route('admin.doctors.destroy', $doctor) }}" title="Delete"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $doctors->links() }}</div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('.datatable').DataTable({ order: [[0, 'desc']], pageLength: 25, language: { search: 'Search doctors...' }, paging: false, info: false });
        $(document).on('click', '.toggle-status', function() {
            const url = $(this).data('url');
            showSpinner();
            $.ajax({
                url, method: 'PATCH',
                success: function(r) { showToast(r.message); location.reload(); },
                error: function() { showToast('Error toggling status', 'error'); },
                complete: function() { hideSpinner(); }
            });
        });
    });
</script>
@endpush
