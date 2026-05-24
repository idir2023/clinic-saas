@extends('layouts.app')
@section('title', 'Invoice '.$invoice->invoice_number)
@section('page-title', 'Invoice '.$invoice->invoice_number)
@section('page-subtitle', 'Invoice details')
@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card-custom">
            <div class="card-header d-flex justify-content-between">
                <span>Invoice Items</span>
                <a href="{{ route('admin.billing.pdf', $invoice) }}" class="btn btn-soft-warning btn-sm" target="_blank"><i class="fas fa-file-pdf me-1"></i> PDF</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Description</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr></thead>
                        <tbody>
                            @foreach($invoice->items as $item)
                            <tr><td>{{ $item->description }}</td><td>{{ $item->quantity }}</td><td>${{ number_format($item->unit_price, 2) }}</td><td>${{ number_format($item->total, 2) }}</td></tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr><td colspan="3" class="text-end fw-semibold">Subtotal</td><td>${{ number_format($invoice->subtotal, 2) }}</td></tr>
                            <tr><td colspan="3" class="text-end fw-semibold">Tax</td><td>${{ number_format($invoice->tax, 2) }}</td></tr>
                            <tr class="fw-bold"><td colspan="3" class="text-end">Total</td><td>${{ number_format($invoice->total, 2) }}</td></tr>
                            @if($invoice->payments->sum('amount') > 0)
                            <tr><td colspan="3" class="text-end text-success fw-semibold">Paid</td><td class="text-success">${{ number_format($invoice->payments->sum('amount'), 2) }}</td></tr>
                            @endif
                            @if(($invoice->total - $invoice->payments->sum('amount')) > 0)
                            <tr class="fw-bold"><td colspan="3" class="text-end text-danger">Balance Due</td><td class="text-danger">${{ number_format($invoice->total - $invoice->payments->sum('amount'), 2) }}</td></tr>
                            @endif
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-custom">
            <div class="card-header"><span>Invoice Info</span></div>
            <div class="card-body">
                <div class="mb-2"><small class="text-muted d-block">Invoice #</small><span class="fw-semibold">{{ $invoice->invoice_number }}</span></div>
                <div class="mb-2"><small class="text-muted d-block">Date</small><span class="fw-semibold">{{ $invoice->created_at?->format('M d, Y') }}</span></div>
                <div class="mb-2"><small class="text-muted d-block">Due Date</small><span class="fw-semibold">{{ $invoice->due_date?->format('M d, Y') ?? 'N/A' }}</span></div>
                <div class="mb-2"><small class="text-muted d-block">Status</small><span class="badge-status status-{{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span></div>
            </div>
        </div>
        @if($invoice->appointment)
        <div class="card-custom mt-3">
            <div class="card-header"><span>Appointment</span></div>
            <div class="card-body">
                <div class="mb-2"><small class="text-muted d-block">Doctor</small><span class="fw-semibold">{{ $invoice->appointment->doctor->user->name ?? 'N/A' }}</span></div>
                <div class="mb-2"><small class="text-muted d-block">Date</small><span class="fw-semibold">{{ $invoice->appointment->appointment_date?->format('M d, Y') }}</span></div>
            </div>
        </div>
        @endif
    </div>
</div>
<div class="mt-4">
    <a href="{{ route('patient.billing') }}" class="btn btn-outline-custom"><i class="fas fa-arrow-left me-1"></i> Back</a>
</div>
@endsection
