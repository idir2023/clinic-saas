@extends('layouts.app')
@section('title', 'My Invoices')
@section('page-title', 'My Invoices')
@section('page-subtitle', 'View your billing history')
@section('content')
<div class="card-custom">
    <div class="card-header"><span>Invoices</span></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-custom datatable">
                <thead>
                    <tr><th>Invoice #</th><th>Date</th><th>Total</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($invoices as $inv)
                    <tr>
                        <td><a href="{{ route('patient.billing.show', $inv) }}" class="text-primary fw-medium">{{ $inv->invoice_number }}</a></td>
                        <td>{{ $inv->created_at?->format('M d, Y') }}</td>
                        <td class="fw-semibold">${{ number_format($inv->total, 2) }}</td>
                        <td><span class="badge-status status-{{ $inv->status }}">{{ ucfirst($inv->status) }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('patient.billing.show', $inv) }}" class="btn btn-soft-info btn-sm"><i class="fas fa-eye"></i></a>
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
        $('.datatable').DataTable({ order: [[1, 'desc']], pageLength: 25, language: { search: 'Search...' }, paging: false, info: false });
    });
</script>
@endpush
