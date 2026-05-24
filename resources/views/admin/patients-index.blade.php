@extends('layouts.app')
@section('title', 'Patients')
@section('page-title', 'Patients')
@section('page-subtitle', 'Manage all patients')
@section('content')
<div class="card-custom">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>All Patients</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-custom datatable">
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>DOB</th><th>Gender</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($patients as $patient)
                    <tr>
                        <td>{{ $patient->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle bg-soft-primary text-primary avatar-sm">{{ substr($patient->first_name, 0, 1) }}{{ substr($patient->last_name, 0, 1) }}</div>
                                <a href="{{ route('admin.patients.show', $patient) }}" class="text-dark fw-medium">{{ $patient->first_name }} {{ $patient->last_name }}</a>
                            </div>
                        </td>
                        <td>{{ $patient->email ?? 'N/A' }}</td>
                        <td>{{ $patient->phone }}</td>
                        <td>{{ $patient->date_of_birth?->format('M d, Y') }}</td>
                        <td>{{ ucfirst($patient->gender ?? 'N/A') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.patients.show', $patient) }}" class="btn btn-soft-info btn-sm" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.patients.edit', $patient) }}" class="btn btn-soft-primary btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="#" class="btn btn-soft-danger btn-sm delete-btn" data-url="{{ route('admin.patients.destroy', $patient) }}" title="Delete"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $patients->links() }}</div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('.datatable').DataTable({ order: [[0, 'desc']], pageLength: 25, language: { search: 'Search patients...' }, paging: false, info: false });
    });
</script>
@endpush
