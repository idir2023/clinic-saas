@extends('layouts.app')
@section('title', 'Billing')
@section('page-title', 'Billing')
@section('page-subtitle', 'Manage invoices and payments')
@section('content')
<div class="card-custom">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>All Invoices</span>
        <a href="{{ route('admin.billing.create') }}" class="btn btn-primary-custom btn-sm"><i class="fas fa-plus me-1"></i> New Invoice</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-custom datatable">
                <thead>
                    <tr><th>Invoice #</th><th>Patient</th><th>Date</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($invoices as $inv)
                    <tr>
                        <td><a href="{{ route('admin.billing.show', $inv) }}" class="text-primary fw-medium">{{ $inv->invoice_number }}</a></td>
                        <td><a href="{{ route('admin.patients.show', $inv->patient) }}" class="text-dark">{{ $inv->patient->first_name ?? 'N/A' }} {{ $inv->patient->last_name ?? '' }}</a></td>
                        <td>{{ $inv->created_at?->format('M d, Y') }}</td>
                        <td class="fw-semibold">${{ number_format($inv->total, 2) }}</td>
                        <td>${{ number_format($inv->payments_sum_amount ?? 0, 2) }}</td>
                        <td>${{ number_format($inv->total - ($inv->payments_sum_amount ?? 0), 2) }}</td>
                        <td><span class="badge-status status-{{ $inv->status }}">{{ ucfirst($inv->status) }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.billing.show', $inv) }}" class="btn btn-soft-info btn-sm" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.billing.pdf', $inv) }}" class="btn btn-soft-warning btn-sm" title="PDF" target="_blank"><i class="fas fa-file-pdf"></i></a>
                                <a href="#" class="btn btn-soft-danger btn-sm delete-btn" data-url="{{ route('admin.billing.destroy', $inv) }}" title="Delete"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $invoices->links() }}</div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('.datatable').DataTable({ order: [[0, 'desc']], pageLength: 25, language: { search: 'Search invoices...' }, paging: false, info: false });
    });
</script>
@endpush
