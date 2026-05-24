@extends('layouts.app')
@section('title', 'Invoice '.$invoice->invoice_number)
@section('page-title', 'Invoice '.$invoice->invoice_number)
@section('page-subtitle', 'Invoice details and payment history')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background: #d1fae5; color: #059669;"><i class="fas fa-dollar-sign"></i></div>
            <div><div class="label">Total</div><div class="value">${{ number_format($invoice->total, 2) }}</div></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background: #eef2ff; color: #4f46e5;"><i class="fas fa-hand-holding-usd"></i></div>
            <div><div class="label">Paid</div><div class="value">${{ number_format($invoice->payments->sum('amount'), 2) }}</div></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background: #fee2e2; color: #dc2626;"><i class="fas fa-exclamation-circle"></i></div>
            <div><div class="label">Balance Due</div><div class="value">${{ number_format($invoice->total - $invoice->payments->sum('amount'), 2) }}</div></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background: #fef3c7; color: #d97706;"><i class="fas fa-calendar"></i></div>
            <div><div class="label">Status</div><div><span class="badge-status status-{{ $invoice->status }} mt-1" style="font-size: 0.9rem;">{{ ucfirst($invoice->status) }}</span></div></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card-custom">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Invoice Items</span>
                <div class="d-flex gap-1">
                    <a href="{{ route('admin.billing.pdf', $invoice) }}" class="btn btn-soft-warning btn-sm" target="_blank"><i class="fas fa-file-pdf me-1"></i> PDF</a>
                    @if($invoice->status != 'paid')
                    <button class="btn btn-soft-success btn-sm pay-btn" data-url="{{ route('admin.billing.payment', $invoice) }}"><i class="fas fa-hand-holding-usd me-1"></i> Pay</button>
                    @endif
                </div>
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
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        @if($invoice->notes)
        <div class="card-custom mt-4">
            <div class="card-header"><span>Notes</span></div>
            <div class="card-body">{{ $invoice->notes }}</div>
        </div>
        @endif
    </div>
    <div class="col-md-4">
        <div class="card-custom mb-4">
            <div class="card-header"><span>Patient Info</span></div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="avatar-circle bg-primary text-white">{{ substr($invoice->patient->first_name ?? '?', 0, 1) }}{{ substr($invoice->patient->last_name ?? '?', 0, 1) }}</div>
                    <div><h6 class="mb-0">{{ $invoice->patient->first_name ?? 'N/A' }} {{ $invoice->patient->last_name ?? '' }}</h6><small class="text-muted">ID: #{{ $invoice->patient_id }}</small></div>
                </div>
                <a href="{{ route('admin.patients.show', $invoice->patient) }}" class="btn btn-soft-primary btn-sm mt-2 w-100">View Patient</a>
            </div>
        </div>
        <div class="card-custom mb-4">
            <div class="card-header"><span>Invoice Info</span></div>
            <div class="card-body">
                <div class="mb-2"><small class="text-muted d-block">Invoice Number</small><span class="fw-semibold">{{ $invoice->invoice_number }}</span></div>
                <div class="mb-2"><small class="text-muted d-block">Due Date</small><span class="fw-semibold">{{ $invoice->due_date?->format('M d, Y') ?? 'N/A' }}</span></div>
                @if($invoice->appointment)
                <div class="mb-2"><small class="text-muted d-block">Appointment</small><span class="fw-semibold">#{{ $invoice->appointment_id }}</span></div>
                @endif
            </div>
        </div>
        <div class="card-custom">
            <div class="card-header"><span>Payment History</span></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Date</th><th>Amount</th><th>Method</th></tr></thead>
                        <tbody>
                            @forelse($invoice->payments as $payment)
                            <tr><td>{{ $payment->created_at?->format('M d, Y') }}</td><td class="text-success fw-semibold">${{ number_format($payment->amount, 2) }}</td><td><span class="badge bg-light text-dark text-capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</span></td></tr>
                            @empty <tr><td colspan="3" class="text-center text-muted py-3">No payments recorded</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mt-4">
    <a href="{{ route('admin.billing.index') }}" class="btn btn-outline-custom"><i class="fas fa-arrow-left me-1"></i> Back</a>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $(document).on('click', '.pay-btn', function() {
            const url = $(this).data('url');
            Swal.fire({
                title: 'Record Payment',
                html: `
                    <div class="mb-3 text-start">
                        <label class="form-label fw-medium">Amount</label>
                        <input id="pay-amount" class="form-control" type="number" step="0.01" min="0.01" max="{{ $invoice->total - $invoice->payments->sum('amount') }}" value="{{ number_format($invoice->total - $invoice->payments->sum('amount'), 2) }}">
                    </div>
                    <div class="text-start">
                        <label class="form-label fw-medium">Payment Method</label>
                        <select id="pay-method" class="form-select">
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="insurance">Insurance</option>
                            <option value="other">Other</option>
                        </select>
                    </div>`,
                showCancelButton: true, confirmButtonText: 'Record Payment', confirmButtonColor: '#10b981', cancelButtonText: 'Cancel',
                preConfirm: () => {
                    const amount = Swal.getPopup().querySelector('#pay-amount').value;
                    const method = Swal.getPopup().querySelector('#pay-method').value;
                    if (!amount || amount <= 0) { Swal.showValidationMessage('Enter a valid amount'); }
                    return { amount, payment_method: method };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    showSpinner();
                    $.ajax({
                        url, method: 'POST',
                        data: { amount: result.value.amount, payment_method: result.value.payment_method, _token: $('meta[name="csrf-token"]').attr('content') },
                        success: function(r) { showToast(r.message || 'Payment recorded'); if (r.redirect) window.location.href = r.redirect; else location.reload(); },
                        error: function(xhr) { showToast(xhr.responseJSON?.message || 'Payment failed', 'error'); },
                        complete: function() { hideSpinner(); }
                    });
                }
            });
        });
    });
</script>
@endpush
