@extends('layouts.app')
@section('title', 'My Patients')
@section('page-title', 'My Patients')
@section('page-subtitle', 'Patients you have treated')
@section('content')
<div class="card-custom">
    <div class="card-header"><span>Patients</span></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-custom datatable">
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Phone</th><th>Appointments</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($patients as $patient)
                    <tr>
                        <td>{{ $patient->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle bg-soft-primary text-primary avatar-sm">{{ substr($patient->first_name, 0, 1) }}{{ substr($patient->last_name, 0, 1) }}</div>
                                <span class="fw-medium">{{ $patient->first_name }} {{ $patient->last_name }}</span>
                            </div>
                        </td>
                        <td>{{ $patient->phone }}</td>
                        <td>{{ $patient->appointments_count }}</td>
                        <td>
                            <a href="{{ route('doctor.patients.show', $patient) }}" class="btn btn-soft-info btn-sm"><i class="fas fa-eye"></i> View</a>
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
        $('.datatable').DataTable({ order: [[0, 'desc']], pageLength: 25, language: { search: 'Search...' }, paging: false, info: false });
    });
</script>
@endpush
